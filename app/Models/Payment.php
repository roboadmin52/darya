<?php

namespace App\Models;

use App\Core\Database;

class Payment {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        return $this->db->insert('payments', $data);
    }

    public function find($id) {
        return $this->db->fetch("SELECT * FROM payments WHERE id = :id", ['id' => $id]);
    }

    public function update($id, $data) {
        return $this->db->update('payments', $data, 'id = :id', ['id' => $id]);
    }

    public function getSplits($paymentId) {
        return $this->db->fetchAll("SELECT * FROM payment_splits WHERE payment_id = :payment_id", ['payment_id' => $paymentId]);
    }
}
