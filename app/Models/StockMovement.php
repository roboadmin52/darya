<?php

namespace App\Models;

use App\Core\Database;

class StockMovement {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        return $this->db->insert('stock_movements', $data);
    }
}
