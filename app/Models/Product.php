<?php

namespace App\Models;

use App\Core\Database;

class Product {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function find($id) {
        return $this->db->fetch("SELECT p.*, pc.name as category_name FROM products p LEFT JOIN product_categories pc ON p.category_id = pc.id WHERE p.id = :id", ['id' => $id]);
    }

    public function getAll($activeOnly = true) {
        $sql = "SELECT p.*, pc.name as category_name FROM products p LEFT JOIN product_categories pc ON p.category_id = pc.id";
        if ($activeOnly) $sql .= " WHERE p.is_active = 1";
        $sql .= " ORDER BY p.sort_order ASC, p.name ASC";
        return $this->db->fetchAll($sql);
    }

    public function create($data) {
        return $this->db->insert('products', $data);
    }

    public function update($id, $data) {
        return $this->db->update('products', $data, 'id = :id', ['id' => $id]);
    }

    public function delete($id) {
        return $this->db->delete('products', 'id = :id', ['id' => $id]);
    }
}
