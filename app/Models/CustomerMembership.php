<?php

namespace App\Models;

use App\Core\Database;

class CustomerMembership {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function find($id) {
        return $this->db->fetch("SELECT cm.*, mp.name as plan_name FROM customer_memberships cm JOIN membership_plans mp ON cm.plan_id = mp.id WHERE cm.id = :id", ['id' => $id]);
    }

    public function create($data) {
        return $this->db->insert('customer_memberships', $data);
    }

    public function update($id, $data) {
        return $this->db->update('customer_memberships', $data, 'id = :id', ['id' => $id]);
    }

    public function getExpiredButActive() {
        return $this->db->fetchAll("SELECT * FROM customer_memberships WHERE status = 'active' AND expires_at <= NOW()");
    }
}
