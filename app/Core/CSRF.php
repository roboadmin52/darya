<?php

namespace App\Core;

class CSRF {
    public static function generate() {
        if (!Session::has('csrf_token')) {
            Session::set('csrf_token', bin2hex(random_bytes(32)));
        }
        return Session::get('csrf_token');
    }

    public static function field() {
        $token = self::generate();
        return "<input type=\"hidden\" name=\"csrf_token\" value=\"{$token}\">";
    }

    public static function verify() {
        $token = $_POST['csrf_token'] ?? '';
        if (!$token || $token !== Session::get('csrf_token')) {
            header("HTTP/1.0 403 Forbidden");
            die("CSRF token validation failed.");
        }
        return true;
    }
}
