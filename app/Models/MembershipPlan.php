<?php

namespace App\Models;

use App\Core\Database;

class MembershipPlan {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function find($id) {
        return $this->db->fetch("SELECT * FROM membership_plans WHERE id = :id", ['id' => $id]);
    }

    public function getAll($activeOnly = true) {
        $sql = "SELECT mp.*, (SELECT COUNT(*) FROM customer_memberships cm WHERE cm.plan_id = mp.id AND cm.status = 'active') as active_subscribers
                FROM membership_plans mp";
        if ($activeOnly) {
            $sql .= " WHERE mp.is_active = 1";
        }
        $sql .= " ORDER BY mp.price ASC";
        return $this->db->fetchAll($sql);
    }

    public function create($data) {
        return $this->db->insert('membership_plans', $data);
    }

    public function update($id, $data) {
        return $this->db->update('membership_plans', $data, 'id = :id', ['id' => $id]);
    }
}
