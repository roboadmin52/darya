<?php

namespace App\Models;

use App\Core\Database;

class RoomImage {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        return $this->db->insert('room_images', $data);
    }

    public function delete($id) {
        return $this->db->delete('room_images', 'id = :id', ['id' => $id]);
    }

    public function setPrimary($id, $roomId) {
        $this->db->update('room_images', ['is_primary' => 0], 'room_id = :room_id', ['room_id' => $roomId]);
        $this->db->update('room_images', ['is_primary' => 1], 'id = :id', ['id' => $id]);
    }
}
