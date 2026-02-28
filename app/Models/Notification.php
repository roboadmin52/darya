<?php

namespace App\Models;

use App\Core\Database;

class Notification {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getUnread($role) {
        return $this->db->fetchAll("SELECT * FROM notifications WHERE (target_role = 'all' OR target_role = :role) AND is_read = 0 ORDER BY created_at DESC", ['role' => $role]);
    }

    public function markAsRead($id) {
        return $this->db->update('notifications', ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $id]);
    }
}
