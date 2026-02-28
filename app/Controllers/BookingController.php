<?php

namespace App\Controllers;

use App\Models\Booking;
use App\Core\View;
use App\Services\AuditService;

class BookingController {
    protected $bookingModel;

    public function __construct() {
        $this->bookingModel = new Booking();
    }

    public function index() {
        $bookings = $this->bookingModel->getAll();
        View::render('bookings/index', ['bookings' => $bookings, 'page_title' => 'إدارة الحجوزات']);
    }

    public function confirm($id) {
        $this->bookingModel->update($id, ['status' => 'confirmed']);
        AuditService::log('confirm', 'booking', $id, null, ['status' => 'confirmed'], "Confirmed booking #{$id}");
        View::redirect('/bookings', ['success' => 'Booking confirmed.']);
    }

    public function cancel($id) {
        $this->bookingModel->update($id, ['status' => 'canceled']);
        AuditService::log('cancel', 'booking', $id, null, ['status' => 'canceled'], "Canceled booking #{$id}");
        View::redirect('/bookings', ['success' => 'Booking canceled.']);
    }
}
