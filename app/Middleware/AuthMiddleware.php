<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\View;

class AuthMiddleware {
    public function handle($next) {
        if (!Auth::check()) {
            View::redirect('/login', ['error' => 'Please login to access this page.']);
        }
        return $next();
    }
}
