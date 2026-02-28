<?php

namespace App\Models;

use App\Core\Database;

class Booking {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        return $this->db->insert('bookings', $data);
    }

    public function find($id) {
        return $this->db->fetch("SELECT b.*, c.name as customer_name, c.phone as customer_phone, r.name as room_name
                                FROM bookings b
                                JOIN customers c ON b.customer_id = c.id
                                JOIN rooms r ON b.room_id = r.id
                                WHERE b.id = :id", ['id' => $id]);
    }

    public function findByToken($token) {
        return $this->db->fetch("SELECT b.*, c.name as customer_name, r.name as room_name
                                FROM bookings b
                                JOIN customers c ON b.customer_id = c.id
                                JOIN rooms r ON b.room_id = r.id
                                WHERE b.booking_token = :token", ['token' => $token]);
    }

    public function getAll($status = null) {
        $sql = "SELECT b.*, c.name as customer_name, c.phone as customer_phone, r.name as room_name FROM bookings b
                JOIN customers c ON b.customer_id = c.id
                JOIN rooms r ON b.room_id = r.id";
        if ($status) $sql .= " WHERE b.status = :status";
        $sql .= " ORDER BY b.start_time ASC";
        return $this->db->fetchAll($sql, ['status' => $status]);
    }

    public function update($id, $data) {
        return $this->db->update('bookings', $data, 'id = :id', ['id' => $id]);
    }
}
