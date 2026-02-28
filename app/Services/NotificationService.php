<?php

namespace App\Services;

use App\Models\Notification;
use App\Core\Database;

class NotificationService {
    public function create($type, $title, $body, $icon, $link = null, $targetRole = 'all') {
        $db = Database::getInstance();
        return $db->insert('notifications', [
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'icon' => $icon,
            'link' => $link,
            'target_role' => $targetRole,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
