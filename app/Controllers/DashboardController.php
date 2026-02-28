<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Database;
use App\Models\Room;

class DashboardController {
    public function index() {
        $db = Database::getInstance();
        $today = date('Y-m-d');

        // TOP ROW - Stats
        $revenue = $db->fetch("SELECT SUM(net_total) as total FROM sessions WHERE DATE(closed_at) = :today", ['today' => $today]);
        $activeSessions = $db->fetch("SELECT COUNT(*) as count FROM sessions WHERE status = 'open'");
        $pendingBookings = $db->fetch("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'");
        $customersToday = $db->fetch("SELECT COUNT(DISTINCT customer_id) as count FROM sessions WHERE DATE(opened_at) = :today", ['today' => $today]);

        // MIDDLE ROW - Room Overview
        $roomModel = new Room();
        $rooms = $roomModel->getAll();
        foreach ($rooms as &$room) {
            $session = $db->fetch("SELECT * FROM sessions WHERE room_id = :room_id AND status = 'open'", ['room_id' => $room['id']]);
            $room['active_session'] = $session;
            $room['occupancy'] = $session ? $session['party_size'] : 0;
        }

        // BOTTOM ROW - Recent Activity
        $recentActivity = $db->fetchAll("SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 10");

        View::render('dashboard/index', [
            'stats' => [
                'revenue' => $revenue['total'] ?? 0,
                'active_sessions' => $activeSessions['count'],
                'pending_bookings' => $pendingBookings['count'],
                'customers_today' => $customersToday['count']
            ],
            'rooms' => $rooms,
            'recent_activity' => $recentActivity,
            'page_title' => 'لوحة التحكم'
        ]);
    }
}
