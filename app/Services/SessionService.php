<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Room;
use App\Models\Session;
use App\Models\SessionGuest;
use App\Models\SessionRoomSegment;
use App\Models\PartyChange;
use App\Core\Database;

class SessionService {
    protected $sessionModel;
    protected $guestModel;
    protected $segmentModel;
    protected $roomModel;
    protected $partyChangeModel;

    public function __construct() {
        $this->sessionModel = new Session();
        $this->guestModel = new SessionGuest();
        $this->segmentModel = new SessionRoomSegment();
        $this->roomModel = new Room();
        $this->partyChangeModel = new PartyChange();
    }

    public function createSession($data) {
        $db = Database::getInstance();
        return $db->transaction(function() use ($data) {
            $room = $this->roomModel->find($data['room_id']);
            if (!$room || $room['status'] !== 'active') {
                throw new \Exception("Room is not available.");
            }

            $openedAt = date('Y-m-d H:i:s');
            $sessionId = $this->sessionModel->create([
                'customer_id' => $data['customer_id'],
                'room_id' => $data['room_id'],
                'booking_id' => $data['booking_id'] ?? null,
                'staff_opened_id' => $data['staff_id'],
                'shift_id' => $data['shift_id'],
                'party_size' => $data['party_size'],
                'is_full_booking' => $data['is_full_booking'] ?? 0,
                'is_free_entry' => $data['is_free_entry'] ?? 0,
                'free_entry_plan_id' => $data['free_entry_plan_id'] ?? null,
                'included_people_snapshot' => $room['included_people'],
                'extra_person_rate_snapshot' => $room['extra_person_price_per_hour'],
                'extra_person_full_day_snapshot' => $room['extra_person_full_day_price'],
                'opened_at' => $openedAt,
                'status' => 'open'
            ]);

            $this->segmentModel->create([
                'session_id' => $sessionId,
                'room_id' => $data['room_id'],
                'start_time' => $openedAt,
                'price_per_hour_snapshot' => $room['price_per_hour'],
                'full_day_price_snapshot' => $room['full_day_price'],
                'full_booking_price_snapshot' => $room['full_booking_price_per_hour'],
                'is_full_booking_segment' => $data['is_full_booking'] ?? 0
            ]);

            // Add guests (party_size - 1 because the customer is the 1st person)
            for ($i = 1; $i < $data['party_size']; $i++) {
                $this->guestModel->create([
                    'session_id' => $sessionId,
                    'label' => "Guest " . $i,
                    'joined_at' => $openedAt,
                    'is_extra_person' => ($i + 1 > $room['included_people']) ? 1 : 0,
                    'extra_person_rate_snapshot' => $room['extra_person_price_per_hour'],
                    'extra_person_full_day_snapshot' => $room['extra_person_full_day_price']
                ]);
            }

            AuditService::log('create', 'session', $sessionId, null, $data, "Started session for customer #" . $data['customer_id'] . " in room " . $room['name']);
            return $sessionId;
        });
    }

    public function changeRoom($sessionId, $newRoomId) {
        $db = Database::getInstance();
        return $db->transaction(function() use ($sessionId, $newRoomId) {
            $session = $this->sessionModel->find($sessionId);
            $newRoom = $this->roomModel->find($newRoomId);
            if (!$newRoom || $newRoom['status'] !== 'active') throw new \Exception("New room not available.");

            $now = date('Y-m-d H:i:s');

            $lastSegment = $this->segmentModel->findLastActive($sessionId);
            $this->segmentModel->update($lastSegment['id'], ['end_time' => $now]);

            $this->segmentModel->create([
                'session_id' => $sessionId,
                'room_id' => $newRoomId,
                'start_time' => $now,
                'price_per_hour_snapshot' => $newRoom['price_per_hour'],
                'full_day_price_snapshot' => $newRoom['full_day_price'],
                'full_booking_price_snapshot' => $newRoom['full_booking_price_per_hour']
            ]);

            $this->sessionModel->update($sessionId, ['room_id' => $newRoomId]);
            $this->roomModel->update($session['room_id'], ['cleaning_status' => 'needs_cleaning']);

            AuditService::log('room_change', 'session', $sessionId, ['old_room_id' => $session['room_id']], ['new_room_id' => $newRoomId]);
            return true;
        });
    }

    public function updatePartySize($sessionId, $newCount, $staffId) {
        $db = Database::getInstance();
        return $db->transaction(function() use ($sessionId, $newCount, $staffId) {
            $session = $this->sessionModel->find($sessionId);
            $room = $this->roomModel->find($session['room_id']);

            if ($newCount < 1 || $newCount > $room['max_people']) {
                throw new \Exception("Invalid party size. Max allowed: " . $room['max_people']);
            }

            $oldCount = $session['party_size'];
            if ($newCount == $oldCount) return true;

            $this->partyChangeModel->create([
                'session_id' => $sessionId,
                'previous_count' => $oldCount,
                'new_count' => $newCount,
                'change' => $newCount - $oldCount,
                'staff_id' => $staffId
            ]);

            if ($newCount > $oldCount) {
                // Add guests
                for ($i = $oldCount; $i < $newCount; $i++) {
                    $this->guestModel->create([
                        'session_id' => $sessionId,
                        'label' => "Guest " . $i,
                        'joined_at' => date('Y-m-d H:i:s'),
                        'is_extra_person' => ($i + 1 > $room['included_people']) ? 1 : 0,
                        'extra_person_rate_snapshot' => $room['extra_person_price_per_hour'],
                        'extra_person_full_day_snapshot' => $room['extra_person_full_day_price']
                    ]);
                }
            } else {
                // Remove most recent active guests
                $activeGuests = $this->guestModel->getActiveBySession($sessionId);
                $toRemove = $oldCount - $newCount;
                // We actually want to close them
                for ($i = 0; $i < $toRemove && $i < count($activeGuests); $i++) {
                    $this->guestModel->update($activeGuests[count($activeGuests) - 1 - $i]['id'], [
                        'left_at' => date('Y-m-d H:i:s')
                    ]);
                }
            }

            $this->sessionModel->update($sessionId, ['party_size' => $newCount]);
            AuditService::log('party_change', 'session', $sessionId, ['old' => $oldCount], ['new' => $newCount]);
            return true;
        });
    }

    public function reopenSession($sessionId, $reason, $staffPin) {
        if (!\App\Core\Auth::isAdmin()) throw new \Exception("Admin only action.");
        if (!\App\Core\Auth::verifyPin($staffPin)) throw new \Exception("Invalid PIN.");
        if (strlen($reason) < 10) throw new \Exception("Reason must be at least 10 characters.");

        $session = $this->sessionModel->find($sessionId);
        if ($session['status'] !== 'closed') throw new \Exception("Session is not closed.");
        if (strtotime($session['closed_at']) < strtotime('-24 hours')) throw new \Exception("Cannot reopen sessions closed more than 24h ago.");
        if ($session['reopened']) throw new \Exception("Session already reopened once.");

        $db = Database::getInstance();
        return $db->transaction(function() use ($db, $sessionId, $reason) {
            // Reopen session
            $this->sessionModel->update($sessionId, [
                'status' => 'open',
                'closed_at' => null,
                'reopened' => 1,
                'reopen_reason' => $reason
            ]);

            // Reopen last segment
            $db->query("UPDATE session_room_segments SET end_time = NULL WHERE session_id = :id ORDER BY id DESC LIMIT 1", ['id' => $sessionId]);

            AuditService::log('reopen', 'session', $sessionId, null, ['reason' => $reason]);
            return true;
        });
    }
}
