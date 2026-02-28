<?php

namespace App\Models;

use App\Core\Database;

class LoyaltySetting {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function get() {
        try {
            return $this->db->fetch("SELECT * FROM loyalty_settings ORDER BY id DESC LIMIT 1");
        } catch (\Exception $e) {
            return null;
        }
    }

    public function update($id, $data) {
        return $this->db->update('loyalty_settings', $data, 'id = :id', ['id' => $id]);
    }
}
