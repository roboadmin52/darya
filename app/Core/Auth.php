<?php

namespace App\Core;

class Auth {
    protected static $user = null;

    public static function attempt($username, $password) {
        $db = Database::getInstance();
        $user = $db->fetch("SELECT * FROM staff WHERE username = :username AND is_active = 1", ['username' => $username]);

        if ($user && password_verify($password, $user['password'])) {
            Session::set('user_id', $user['id']);
            Session::set('user_role', $user['role']);
            self::$user = $user;
            return true;
        }
        return false;
    }

    public static function check() {
        return Session::has('user_id');
    }

    public static function user() {
        if (self::$user === null && self::check()) {
            $db = Database::getInstance();
            self::$user = $db->fetch("SELECT * FROM staff WHERE id = :id", ['id' => Session::get('user_id')]);
        }
        return self::$user;
    }

    public static function id() {
        return Session::get('user_id');
    }

    public static function role() {
        return Session::get('user_role');
    }

    public static function isAdmin() {
        return self::role() === 'admin';
    }

    public static function logout() {
        Session::remove('user_id');
        Session::remove('user_role');
        self::$user = null;
    }

    public static function verifyPin($pin) {
        $user = self::user();
        if (!$user) return false;

        $attempts = Session::get('pin_attempts', 0);
        $lockout = Session::get('pin_lockout_time');

        if ($lockout && time() < $lockout) {
            return false;
        }

        if (password_verify($pin, $user['pin_hash'])) {
            Session::remove('pin_attempts');
            Session::remove('pin_lockout_time');
            return true;
        }

        $attempts++;
        Session::set('pin_attempts', $attempts);
        if ($attempts >= 5) {
            Session::set('pin_lockout_time', time() + 600); // 10 min lockout
        }
        return false;
    }
}
