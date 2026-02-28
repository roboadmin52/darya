<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\View;

class AdminMiddleware {
    public function handle($next) {
        if (!Auth::isAdmin()) {
            View::redirect('/', ['error' => 'You do not have permission to access this area.']);
        }
        return $next();
    }
}
