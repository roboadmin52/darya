<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Database;
use App\Core\View;

class ShiftMiddleware {
    public function handle($next) {
        $db = Database::getInstance();
        $shift = $db->fetch("SELECT * FROM shifts WHERE staff_id = :staff_id AND status = 'open'", ['staff_id' => Auth::id()]);

        if (!$shift) {
            View::redirect('/shifts/open', ['error' => 'You must open a shift before performing this action.']);
        }
        return $next();
    }
}
