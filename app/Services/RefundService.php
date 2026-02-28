<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Refund;
use App\Core\Auth;
use App\Core\Database;

class RefundService {
    protected $paymentModel;
    protected $refundModel;

    public function __construct() {
        $this->paymentModel = new Payment();
        $this->refundModel = new Refund();
    }

    public function voidPayment($paymentId, $staffPin, $reason) {
        if (!Auth::verifyPin($staffPin)) throw new \Exception("Invalid PIN.");
        if (strlen($reason) < 5) throw new \Exception("Reason must be at least 5 characters.");

        $payment = $this->paymentModel->find($paymentId);
        if (!$payment || $payment['status'] !== 'completed') throw new \Exception("Payment not found or already voided/refunded.");

        $db = Database::getInstance();
        return $db->transaction(function() use ($db, $paymentId, $payment, $reason) {
            $this->paymentModel->update($paymentId, ['status' => 'voided', 'notes' => $reason]);

            $refundId = $this->refundModel->create([
                'payment_id' => $paymentId,
                'staff_id' => Auth::id(),
                'type' => 'void',
                'method' => $payment['payment_method'] ?: 'cash', // Simplified
                'amount' => $payment['amount'],
                'tax_amount' => $payment['tax_amount'],
                'reason' => $reason,
                'status' => 'completed'
            ]);

            AuditService::log('void', 'payment', $paymentId, null, ['refund_id' => $refundId], "Voided payment #" . $paymentId);
            return $refundId;
        });
    }
}
