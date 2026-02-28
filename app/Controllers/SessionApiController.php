<?php

namespace App\Controllers;

use App\Services\BillingService;
use App\Models\Session;
use App\Core\View;

class SessionApiController {
    protected $billingService;
    protected $sessionModel;

    public function __construct() {
        $this->billingService = new BillingService();
        $this->sessionModel = new Session();
    }

    public function getBill($id) {
        $bill = $this->billingService->calculateSessionBill($id);
        View::json($bill);
    }

    public function updatePartySize($id) {
        $sessionId = $id;
        $newCount = (int)$_POST['party_size'];
        $staffId = \App\Core\Session::get('user_id');

        try {
            $sessionService = new \App\Services\SessionService();
            $sessionService->updatePartySize($sessionId, $newCount, $staffId);
            $bill = $this->billingService->calculateSessionBill($id);
            View::json(['success' => true, 'bill' => $bill]);
        } catch (\Exception $e) {
            View::json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function getCustomerStatus($id) {
        $membershipService = new \App\Services\MembershipService();
        $hasFree = $membershipService->hasFreeEntries($id);

        $customerModel = new \App\Models\Customer();
        $membership = $customerModel->getActiveMembership($id);

        View::json([
            'hasFree' => $hasFree,
            'freeCount' => $membership ? ($membership['free_entries_total'] - $membership['free_entries_used']) : 0
        ]);
    }
}
