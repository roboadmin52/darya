<?php

namespace App\Models;

use App\Core\Database;

class Customer {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function find($id) {
        return $this->db->fetch("SELECT * FROM customers WHERE id = :id", ['id' => $id]);
    }

    public function findByPhone($phone) {
        return $this->db->fetch("SELECT * FROM customers WHERE phone = :phone", ['phone' => $phone]);
    }

    public function getAll() {
        return $this->db->fetchAll("SELECT * FROM customers ORDER BY created_at DESC");
    }

    public function create($data) {
        return $this->db->insert('customers', $data);
    }

    public function update($id, $data) {
        return $this->db->update('customers', $data, 'id = :id', ['id' => $id]);
    }

    public function getActiveMembership($customerId) {
        return $this->db->fetch("SELECT cm.*, mp.name as plan_name, mp.discount_rate as plan_discount
                                FROM customer_memberships cm
                                JOIN membership_plans mp ON cm.plan_id = mp.id
                                WHERE cm.customer_id = :customer_id AND cm.status = 'active' AND cm.expires_at > NOW()",
                                ['customer_id' => $customerId]);
    }
}
