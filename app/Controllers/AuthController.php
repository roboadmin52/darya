<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Core\CSRF;
use App\Core\Validator;

class AuthController {
    public function showLogin() {
        if (Auth::check()) {
            View::redirect('/');
        }
        View::render('auth/login', ['title' => 'Login | Dayra Space'], 'auth');
    }

    public function login() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (Auth::attempt($username, $password)) {
            View::redirect('/');
        } else {
            View::render('auth/login', ['error' => 'Invalid username or password', 'title' => 'Login | Dayra Space'], 'auth');
        }
    }

    public function logout() {
        Auth::logout();
        View::redirect('/login');
    }
}
