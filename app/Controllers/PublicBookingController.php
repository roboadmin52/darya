<?php

namespace App\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\PublicBookingService;
use App\Services\AvailabilityService;
use App\Core\View;

class PublicBookingController {
    protected $bookingService;
    protected $availabilityService;

    public function __construct() {
        $this->bookingService = new PublicBookingService();
        $this->availabilityService = new AvailabilityService();
    }

    public function showBookingForm() {
        $roomId = $_GET['room_id'] ?? null;
        $rooms = (new Room())->getAll('active');
        View::render('public/booking-form', ['roomId' => $roomId, 'rooms' => $rooms, 'title' => 'Book a Space | Dayra Space'], 'public');
    }

    public function storeBooking() {
        $data = [
            'name' => $_POST['name'],
            'phone' => $_POST['phone'],
            'room_id' => $_POST['room_id'],
            'start_time' => $_POST['date'] . ' ' . $_POST['start_time'],
            'end_time' => $_POST['date'] . ' ' . $_POST['end_time'],
            'party_size' => (int)$_POST['party_size'],
            'is_full_booking' => isset($_POST['is_full_booking']) ? 1 : 0
        ];

        try {
            $token = $this->bookingService->createBookingRequest($data);
            View::redirect("/public/booking/success/{$token}");
        } catch (\Exception $e) {
            View::redirect('/public/booking', ['error' => $e->getMessage()]);
        }
    }

    public function success($token) {
        $booking = (new Booking())->findByToken($token);
        View::render('public/booking-success', ['booking' => $booking, 'title' => 'Booking Received!'], 'public');
    }
}
