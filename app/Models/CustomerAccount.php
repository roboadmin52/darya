<?php

namespace App\Models;

use App\Core\Database;

class CustomerAccount {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByPhone($phone) {
        return $this->db->fetch("SELECT * FROM customer_accounts WHERE phone = :phone", ['phone' => $phone]);
    }

    public function create($data) {
        return $this->db->insert('customer_accounts', $data);
    }
}
