<?php

namespace App\Models;

use App\Core\Database;

class QuickSaleItem {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        return $this->db->insert('quick_sale_items', $data);
    }
}
