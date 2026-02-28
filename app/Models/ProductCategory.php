<?php

namespace App\Models;

use App\Core\Database;

class ProductCategory {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($activeOnly = true) {
        $sql = "SELECT * FROM product_categories";
        if ($activeOnly) $sql .= " WHERE is_active = 1";
        $sql .= " ORDER BY sort_order ASC, name ASC";
        return $this->db->fetchAll($sql);
    }
}
