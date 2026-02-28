<?php

namespace App\Services;

class AuditService {
    public static function log($action, $modelType, $modelId, $oldValues = null, $newValues = null, $description = null) {
        $db = \App\Core\Database::getInstance();
        $staffId = \App\Core\Session::get('user_id');
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $db->insert('audit_logs', [
            'staff_id' => $staffId,
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => $ipAddress,
            'description' => $description,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
