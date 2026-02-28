<?php

namespace App\Models;

use App\Core\Database;

class RoomPricingRule {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getActiveByRoom($roomId) {
        return $this->db->fetchAll("SELECT * FROM room_pricing_rules WHERE room_id = :room_id AND is_active = 1 ORDER BY priority DESC, id DESC", ['room_id' => $roomId]);
    }

    public function create($data) {
        return $this->db->insert('room_pricing_rules', $data);
    }

    public function update($id, $data) {
        return $this->db->update('room_pricing_rules', $data, 'id = :id', ['id' => $id]);
    }

    public function delete($id) {
        return $this->db->delete('room_pricing_rules', 'id = :id', ['id' => $id]);
    }
}
