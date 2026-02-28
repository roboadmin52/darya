<?php

namespace App\Services;

use App\Models\Session;
use App\Models\Payment;
use App\Models\PaymentSplit;
use App\Models\Customer;
use App\Models\Room;
use App\Core\Database;

class CheckoutService {
    protected $sessionModel;
    protected $paymentModel;
    protected $splitModel;
    protected $customerModel;
    protected $billingService;

    public function __construct() {
        $this->sessionModel = new Session();
        $this->paymentModel = new Payment();
        $this->splitModel = new PaymentSplit();
        $this->customerModel = new Customer();
        $this->billingService = new BillingService();
    }

    public function processCheckout($sessionId, $paymentData) {
        $db = Database::getInstance();
        return $db->transaction(function() use ($db, $sessionId, $paymentData) {
            // 1. Lock session
            $session = $db->fetch("SELECT * FROM sessions WHERE id = :id FOR UPDATE", ['id' => $sessionId]);
            if ($session['status'] !== 'open') throw new \Exception("Session already closed.");

            $now = date('Y-m-d H:i:s');

            // 2. Close remaining guests and segments
            $db->query("UPDATE session_guests SET left_at = :now WHERE session_id = :id AND left_at IS NULL", ['now' => $now, 'id' => $sessionId]);
            $db->query("UPDATE session_room_segments SET end_time = :now WHERE session_id = :id AND end_time IS NULL", ['now' => $now, 'id' => $sessionId]);

            // 3. Final calculation
            $bill = $this->billingService->calculateSessionBill($sessionId, $now);
            $tax = TaxService::calculate($bill['net_total']);

            // 4. Validate payment
            $totalPaid = array_sum(array_column($paymentData['splits'], 'amount'));
            if (abs($totalPaid - $tax['gross']) > 0.01) {
                throw new \Exception("Payment mismatch. Total due: {$tax['gross']}, Total paid: {$totalPaid}");
            }

            // 5. Create Payment record
            $paymentId = $this->paymentModel->create([
                'payable_type' => 'session',
                'payable_id' => $sessionId,
                'staff_id' => $paymentData['staff_id'],
                'shift_id' => $paymentData['shift_id'],
                'amount' => $tax['gross'],
                'tax_amount' => $tax['vat'],
                'status' => 'completed'
            ]);

            // 6. Create Splits
            foreach ($paymentData['splits'] as $split) {
                $this->splitModel->create([
                    'payment_id' => $paymentId,
                    'method' => $split['method'],
                    'amount' => $split['amount'],
                    'reference' => $split['reference'] ?? null
                ]);

                if ($split['method'] === 'store_credit') {
                    $customer = $this->customerModel->find($session['customer_id']);
                    if ($customer['store_credit_balance'] < $split['amount']) throw new \Exception("Insufficient store credit.");
                    $this->customerModel->update($session['customer_id'], ['store_credit_balance' => $customer['store_credit_balance'] - $split['amount']]);
                    (new \App\Models\StoreCreditTransaction())->create([
                        'customer_id' => $session['customer_id'],
                        'type' => 'debit',
                        'amount' => $split['amount'],
                        'balance_after' => $customer['store_credit_balance'] - $split['amount'],
                        'reference_type' => 'payment',
                        'reference_id' => $paymentId,
                        'description' => 'Payment for session #' . $sessionId
                    ]);
                }
            }

            // 7. Loyalty Points
            $loyaltyService = new LoyaltyService();
            $paidExclPoints = $tax['gross'] - (array_sum(array_map(fn($s) => $s['method'] === 'loyalty_points' ? $s['amount'] : 0, $paymentData['splits'])));
            $loyaltyService->earnPoints($session['customer_id'], $paidExclPoints, $sessionId, $paymentId);

            // 8. Update Session
            $this->sessionModel->update($sessionId, [
                'status' => 'closed',
                'closed_at' => $now,
                'staff_closed_id' => $paymentData['staff_id'],
                'time_cost' => $bill['time_cost'],
                'member_discount_amount' => $bill['member_discount'],
                'tax_amount' => $tax['vat'],
                'net_total' => $tax['gross']
            ]);

            // 9. Customer Stats
            $customer = $this->customerModel->find($session['customer_id']);
            $this->customerModel->update($session['customer_id'], [
                'total_visits' => $customer['total_visits'] + 1,
                'total_spending' => $customer['total_spending'] + $tax['gross'],
                'last_visit_at' => $now
            ]);

            // 10. Room Status
            $db->query("UPDATE rooms SET cleaning_status = 'needs_cleaning' WHERE id = :id", ['id' => $session['room_id']]);

            AuditService::log('checkout', 'session', $sessionId, null, ['payment_id' => $paymentId], "Completed checkout for session #" . $sessionId);

            return $paymentId;
        });
    }
}
