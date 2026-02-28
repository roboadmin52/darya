<?php

namespace App\Controllers;

use App\Models\Room;
use App\Models\RoomPricingRule;
use App\Core\View;
use App\Services\AuditService;

class RoomController {
    protected $roomModel;
    protected $ruleModel;

    public function __construct() {
        $this->roomModel = new Room();
        $this->ruleModel = new RoomPricingRule();
    }

    public function index() {
        $rooms = $this->roomModel->getAll();
        View::render('admin/rooms/index', ['rooms' => $rooms, 'page_title' => 'إدارة الغرف']);
    }

    public function create() {
        View::render('admin/rooms/create', ['page_title' => 'إضافة غرفة']);
    }

    public function store() {
        $data = [
            'name' => $_POST['name'],
            'description' => $_POST['description'],
            'booking_mode' => $_POST['booking_mode'],
            'price_per_hour' => (float)$_POST['price_per_hour'],
            'full_day_price' => (float)$_POST['full_day_price'],
            'full_day_hours_threshold' => (int)$_POST['full_day_hours_threshold'],
            'use_full_day_pricing' => isset($_POST['use_full_day_pricing']) ? 1 : 0,
            'full_booking_price_per_hour' => (float)$_POST['full_booking_price_per_hour'],
            'full_booking_full_day_price' => (float)$_POST['full_booking_full_day_price'],
            'full_booking_full_day_threshold' => (int)$_POST['full_booking_full_day_threshold'],
            'included_people' => (int)$_POST['included_people'],
            'extra_person_price_per_hour' => (float)$_POST['extra_person_price_per_hour'],
            'extra_person_full_day_price' => (float)$_POST['extra_person_full_day_price'],
            'max_people' => (int)$_POST['max_people'],
            'capacity_soft' => (int)$_POST['capacity_soft'],
            'capacity_hard' => (int)$_POST['capacity_hard'],
            'status' => $_POST['status'],
            'cleaning_status' => 'ready'
        ];

        $id = $this->roomModel->create($data);
        AuditService::log('create', 'room', $id, null, $data, "Created room: " . $data['name']);
        View::redirect('/admin/rooms', ['success' => 'Room created successfully.']);
    }

    public function edit($id) {
        $room = $this->roomModel->find($id);
        $rules = $this->ruleModel->getActiveByRoom($id);
        View::render('admin/rooms/edit', ['room' => $room, 'rules' => $rules, 'page_title' => 'تعديل غرفة']);
    }

    public function update($id) {
        $data = [
            'name' => $_POST['name'],
            'description' => $_POST['description'],
            'booking_mode' => $_POST['booking_mode'],
            'price_per_hour' => (float)$_POST['price_per_hour'],
            'full_day_price' => (float)$_POST['full_day_price'],
            'full_day_hours_threshold' => (int)$_POST['full_day_hours_threshold'],
            'use_full_day_pricing' => isset($_POST['use_full_day_pricing']) ? 1 : 0,
            'full_booking_price_per_hour' => (float)$_POST['full_booking_price_per_hour'],
            'full_booking_full_day_price' => (float)$_POST['full_booking_full_day_price'],
            'full_booking_full_day_threshold' => (int)$_POST['full_booking_full_day_threshold'],
            'included_people' => (int)$_POST['included_people'],
            'extra_person_price_per_hour' => (float)$_POST['extra_person_price_per_hour'],
            'extra_person_full_day_price' => (float)$_POST['extra_person_full_day_price'],
            'max_people' => (int)$_POST['max_people'],
            'capacity_soft' => (int)$_POST['capacity_soft'],
            'capacity_hard' => (int)$_POST['capacity_hard'],
            'status' => $_POST['status']
        ];

        $oldValues = $this->roomModel->find($id);
        $this->roomModel->update($id, $data);
        AuditService::log('update', 'room', $id, $oldValues, $data, "Updated room: " . $data['name']);
        View::redirect('/admin/rooms', ['success' => 'Room updated successfully.']);
    }

    public function utilization($id) {
        $room = $this->roomModel->find($id);
        View::render('admin/rooms/utilization', ['room' => $room, 'page_title' => 'إحصائيات استخدام الغرفة']);
    }
}
