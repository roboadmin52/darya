<?php

namespace App\Controllers;

use App\Models\Setting;
use App\Core\View;
use App\Services\AuditService;

class SettingsController {
    public function index() {
        // Read all settings
        $db = \App\Core\Database::getInstance();
        $settings = $db->fetchAll("SELECT * FROM settings");
        $data = [];
        foreach ($settings as $s) {
            $data[$s['key']] = $s['value'];
        }

        View::render('admin/settings/general', ['settings' => $data, 'page_title' => 'الإعدادات العامة']);
    }

    public function store() {
        $model = new Setting();
        foreach ($_POST as $key => $value) {
            if ($key === 'csrf_token') continue;
            $model->update($key, $value);
        }
        AuditService::log('update', 'settings', 0, null, $_POST, "Updated global settings");
        View::redirect('/admin/settings', ['success' => 'Settings updated successfully.']);
    }
}
