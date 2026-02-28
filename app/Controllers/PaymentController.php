<?php

namespace App\Controllers;

use App\Models\Session;
use App\Models\Customer;
use App\Services\BillingService;
use App\Services\TaxService;
use App\Services\CheckoutService;
use App\Models\Shift;
use App\Core\Auth;
use App\Core\View;

class PaymentController {
    protected $sessionModel;
    protected $billingService;
    protected $checkoutService;

    public function __construct() {
        $this->sessionModel = new Session();
        $this->billingService = new BillingService();
        $this->checkoutService = new CheckoutService();
    }

    public function showCheckout($id) {
        $session = $this->sessionModel->find($id);
        if ($session['status'] !== 'open') View::redirect("/pos/sessions/show/{$id}");

        $bill = $this->billingService->calculateSessionBill($id);
        $tax = TaxService::calculate($bill['net_total']);
        $customer = (new Customer())->find($session['customer_id']);

        View::render('pos/sessions/checkout', [
            'session' => $session,
            'bill' => $bill,
            'tax' => $tax,
            'customer' => $customer,
            'page_title' => 'إتمام الدفع (Checkout): ' . $session['customer_name']
        ]);
    }

    public function processCheckout($id) {
        $shiftModel = new Shift();
        $shift = $shiftModel->findActiveByStaff(Auth::id());

        $paymentData = [
            'staff_id' => Auth::id(),
            'shift_id' => $shift['id'],
            'splits' => $_POST['splits'] // Array of method + amount
        ];

        try {
            $paymentId = $this->checkoutService->processCheckout($id, $paymentData);
            View::redirect("/pos/sessions/show/{$id}", ['success' => 'Checkout completed successfully.']);
        } catch (\Exception $e) {
            View::redirect("/pos/sessions/checkout/{$id}", ['error' => $e->getMessage()]);
        }
    }
}
