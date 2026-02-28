<?php

namespace App\Services;

use App\Models\Session;
use App\Models\Booking;
use App\Models\Room;
use App\Core\Database;

class AvailabilityService {
    public function checkAvailability($roomId, $startTime, $endTime, $partySize) {
        $db = Database::getInstance();
        $room = (new Room())->find($roomId);

        // Count people in OPEN sessions overlapping time window
        // Note: For now we just check currently open sessions in that room
        $sessionQuery = "SELECT SUM(party_size) as count FROM sessions WHERE room_id = :room_id AND status = 'open'";
        $sessions = $db->fetch($sessionQuery, ['room_id' => $roomId]);
        $sessionsPeople = $sessions['count'] ?? 0;

        // Count people in pending/confirmed bookings overlapping time window
        $bookingQuery = "SELECT SUM(party_size) as count FROM bookings
                         WHERE room_id = :room_id
                         AND status IN ('pending', 'confirmed')
                         AND ((start_time BETWEEN :start AND :end) OR (end_time BETWEEN :start AND :end))";
        $bookings = $db->fetch($bookingQuery, [
            'room_id' => $roomId,
            'start' => $startTime,
            'end' => $endTime
        ]);
        $bookingsPeople = $bookings['count'] ?? 0;

        $projected = $sessionsPeople + $bookingsPeople;

        if ($projected + $partySize <= $room['capacity_soft']) {
            return ['status' => 'available'];
        } elseif ($projected + $partySize <= $room['capacity_hard']) {
            return ['status' => 'warning', 'message' => "This slot is filling up (Nearly full)"];
        } else {
            return ['status' => 'full'];
        }
    }
}
