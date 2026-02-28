<?php

namespace App\Models;

use App\Core\Database;

class LoyaltyTransaction {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        return $this->db->insert('loyalty_transactions', $data);
    }

    public function getByCustomer($customerId) {
        return $this->db->fetchAll("SELECT * FROM loyalty_transactions WHERE customer_id = :customer_id ORDER BY created_at DESC", ['customer_id' => $customerId]);
    }
}
