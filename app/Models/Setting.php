<?php

namespace App\Models;

use App\Core\Database;

class Setting {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function update($key, $value) {
        $exists = $this->db->fetch("SELECT id FROM settings WHERE `key` = :key", ['key' => $key]);
        if ($exists) {
            $this->db->update('settings', ['value' => $value], '`key` = :key', ['key' => $key]);
        } else {
            $this->db->insert('settings', ['key' => $key, 'value' => $value]);
        }
    }
}
