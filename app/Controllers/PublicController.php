<?php

namespace App\Controllers;

use App\Models\Room;
use App\Core\View;

class PublicController {
    public function home() {
        $roomModel = new Room();
        $rooms = $roomModel->getAll('active');
        View::render('public/home', ['rooms' => $rooms, 'title' => 'Dayra Space | Premium Co-working'], 'public');
    }

    public function rooms() {
        $roomModel = new Room();
        $rooms = $roomModel->getAll('active');
        View::render('public/rooms', ['rooms' => $rooms, 'title' => 'Our Rooms | Dayra Space'], 'public');
    }
}
