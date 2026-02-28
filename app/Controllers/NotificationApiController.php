<?php

namespace App\Controllers;

use App\Models\Notification;
use App\Core\View;
use App\Core\Auth;

class NotificationApiController {
    public function index() {
        $model = new Notification();
        $role = Auth::role();
        $notifications = $model->getUnread($role);

        View::json([
            'unreadCount' => count($notifications),
            'notifications' => $notifications
        ]);
    }
}
