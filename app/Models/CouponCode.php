<?php

namespace App\Models;

use App\Core\Database;

class CouponCode {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByCode($code) {
        return $this->db->fetch("SELECT * FROM coupon_codes WHERE code = :code AND is_active = 1", ['code' => $code]);
    }

    public function incrementUses($id) {
        $this->db->query("UPDATE coupon_codes SET current_uses = current_uses + 1 WHERE id = :id", ['id' => $id]);
    }
}
