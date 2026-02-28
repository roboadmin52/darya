<?php

namespace App\Middleware;

use App\Core\CSRF;

class CSRFMiddleware {
    public function handle($next) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::verify();
        }
        return $next();
    }
}
