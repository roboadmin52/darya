<?php

namespace App\Models;

use App\Core\Database;

class Shift {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function find($id) {
        return $this->db->fetch("SELECT * FROM shifts WHERE id = :id", ['id' => $id]);
    }

    public function findActiveByStaff($staffId) {
        return $this->db->fetch("SELECT * FROM shifts WHERE staff_id = :staff_id AND status = 'open'", ['staff_id' => $staffId]);
    }

    public function create($data) {
        return $this->db->insert('shifts', $data);
    }

    public function update($id, $data) {
        return $this->db->update('shifts', $data, 'id = :id', ['id' => $id]);
    }

    public function getCashPaymentsInShift($shiftId) {
        $sql = "SELECT SUM(p.amount) as total FROM payments p
                JOIN payment_splits ps ON p.id = ps.payment_id
                WHERE p.shift_id = :shift_id AND ps.method = 'cash' AND p.status = 'completed'";
        $result = $this->db->fetch($sql, ['shift_id' => $shiftId]);
        return $result['total'] ?? 0;
    }

    public function getCashRefundsInShift($shiftId) {
        $sql = "SELECT SUM(r.amount) as total FROM refunds r
                JOIN payments p ON r.payment_id = p.id
                WHERE p.shift_id = :shift_id AND r.method = 'cash' AND r.status = 'completed'";
        $result = $this->db->fetch($sql, ['shift_id' => $shiftId]);
        return $result['total'] ?? 0;
    }
}
