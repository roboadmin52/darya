<?php

namespace App\Models;

use App\Core\Database;

class Session {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function find($id) {
        return $this->db->fetch("SELECT s.*, c.name as customer_name, c.phone as customer_phone, r.name as room_name
                                FROM sessions s
                                JOIN customers c ON s.customer_id = c.id
                                JOIN rooms r ON s.room_id = r.id
                                WHERE s.id = :id", ['id' => $id]);
    }

    public function getAllActive() {
        return $this->db->fetchAll("SELECT s.*, c.name as customer_name, r.name as room_name
                                    FROM sessions s
                                    JOIN customers c ON s.customer_id = c.id
                                    JOIN rooms r ON s.room_id = r.id
                                    WHERE s.status = 'open'
                                    ORDER BY s.opened_at DESC");
    }

    public function create($data) {
        return $this->db->insert('sessions', $data);
    }

    public function update($id, $data) {
        return $this->db->update('sessions', $data, 'id = :id', ['id' => $id]);
    }

    public function getSegments($sessionId) {
        return $this->db->fetchAll("SELECT * FROM session_room_segments WHERE session_id = :session_id ORDER BY start_time ASC", ['session_id' => $sessionId]);
    }

    public function getGuests($sessionId) {
        return $this->db->fetchAll("SELECT * FROM session_guests WHERE session_id = :session_id ORDER BY joined_at ASC", ['session_id' => $sessionId]);
    }
}
