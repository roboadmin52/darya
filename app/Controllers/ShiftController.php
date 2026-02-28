<?php

namespace App\Controllers;

use App\Services\ShiftService;
use App\Models\Shift;
use App\Core\Auth;
use App\Core\View;
use App\Services\AuditService;

class ShiftController {
    protected $shiftService;
    protected $shiftModel;

    public function __construct() {
        $this->shiftService = new ShiftService();
        $this->shiftModel = new Shift();
    }

    public function open() {
        if ($this->shiftModel->findActiveByStaff(Auth::id())) {
            View::redirect('/', ['error' => 'Your shift is already open.']);
        }
        View::render('shifts/open', ['page_title' => 'فتح وردية']);
    }

    public function storeOpen() {
        $openingCash = (float)($_POST['opening_cash'] ?? 0);
        $id = $this->shiftService->openShift(Auth::id(), $openingCash);
        AuditService::log('open', 'shift', $id, null, ['opening_cash' => $openingCash], "Opened shift with cash: " . $openingCash);
        View::redirect('/', ['success' => 'Shift opened successfully.']);
    }

    public function close() {
        $shift = $this->shiftModel->findActiveByStaff(Auth::id());
        if (!$shift) {
            View::redirect('/shifts/open', ['error' => 'You do not have an open shift.']);
        }
        $summary = $this->shiftService->getShiftSummary($shift['id']);
        View::render('shifts/close', ['shift' => $shift, 'summary' => $summary, 'page_title' => 'إغلاق وردية']);
    }

    public function storeClose() {
        $shift = $this->shiftModel->findActiveByStaff(Auth::id());
        if (!$shift) {
            View::redirect('/shifts/open', ['error' => 'You do not have an open shift.']);
        }

        $countedCash = (float)($_POST['counted_cash'] ?? 0);
        $notes = $_POST['close_notes'] ?? '';
        $overrideReason = $_POST['override_reason'] ?? null;

        $result = $this->shiftService->closeShift($shift['id'], $countedCash, $notes, $overrideReason);
        if ($result['status'] === 'success') {
            AuditService::log('close', 'shift', $shift['id'], null, ['counted_cash' => $countedCash], "Closed shift with cash: " . $countedCash);
            View::redirect('/login', ['success' => 'Shift closed successfully.']);
        } else {
            $summary = $this->shiftService->getShiftSummary($shift['id']);
            View::render('shifts/close', [
                'shift' => $shift,
                'summary' => $summary,
                'page_title' => 'إغلاق وردية',
                'warning' => $result
            ]);
        }
    }
}
