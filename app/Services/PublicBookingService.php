<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Customer;
use App\Core\Database;

class PublicBookingService {
    public function createBookingRequest($data) {
        $db = Database::getInstance();
        return $db->transaction(function() use ($data) {
            $customerModel = new Customer();
            $customer = $customerModel->findByPhone($data['phone']);

            if (!$customer) {
                $customerId = $customerModel->create([
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'qr_code_key' => generate_token(16)
                ]);
            } else {
                $customerId = $customer['id'];
            }

            $bookingToken = generate_token(32);
            $bookingId = (new Booking())->create([
                'customer_id' => $customerId,
                'room_id' => $data['room_id'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'party_size' => $data['party_size'],
                'is_full_booking' => $data['is_full_booking'] ?? 0,
                'booking_token' => $bookingToken,
                'status' => 'pending'
            ]);

            // Create notification for staff
            (new NotificationService())->create('booking_new', 'New Booking Request', "{$data['name']} wants to book for {$data['party_size']} people.", 'calendar', "/bookings");

            return $bookingToken;
        });
    }
}
