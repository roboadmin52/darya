<?php

namespace App\Models;

use App\Core\Database;

class QuickSale {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        return $this->db->insert('quick_sales', $data);
    }

    public function find($id) {
        return $this->db->fetch("SELECT * FROM quick_sales WHERE id = :id", ['id' => $id]);
    }
}
