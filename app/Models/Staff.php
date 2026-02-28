<?php

namespace App\Models;

use App\Core\Database;

class Staff {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function find($id) {
        return $this->db->fetch("SELECT * FROM staff WHERE id = :id", ['id' => $id]);
    }

    public function getAll() {
        return $this->db->fetchAll("SELECT * FROM staff ORDER BY created_at DESC");
    }

    public function create($data) {
        return $this->db->insert('staff', $data);
    }

    public function update($id, $data) {
        return $this->db->update('staff', $data, 'id = :id', ['id' => $id]);
    }

    public function delete($id) {
        return $this->db->delete('staff', 'id = :id', ['id' => $id]);
    }
}
