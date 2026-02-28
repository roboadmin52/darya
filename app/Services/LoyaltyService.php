<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\LoyaltySetting;
use App\Models\LoyaltyTransaction;
use App\Core\Database;

class LoyaltyService {
    protected $customerModel;
    protected $settingModel;
    protected $transactionModel;

    public function __construct() {
        $this->customerModel = new Customer();
        $this->settingModel = new LoyaltySetting();
        $this->transactionModel = new LoyaltyTransaction();
    }

    public function earnPoints($customerId, $paidAmount, $sessionId = null, $paymentId = null, $quickSaleId = null) {
        $settings = $this->settingModel->get();
        if (!$settings || !$settings['earning_enabled']) return 0;

        $points = floor($paidAmount / $settings['points_per_amount']);
        if ($points <= 0) return 0;

        $customer = $this->customerModel->find($customerId);
        $newBalance = $customer['loyalty_points'] + $points;

        $this->customerModel->update($customerId, [
            'loyalty_points' => $newBalance,
            'lifetime_points' => $customer['lifetime_points'] + $points
        ]);

        $this->transactionModel->create([
            'customer_id' => $customerId,
            'type' => 'earned',
            'points' => $points,
            'balance_after' => $newBalance,
            'session_id' => $sessionId,
            'payment_id' => $paymentId,
            'quick_sale_id' => $quickSaleId,
            'description' => 'Earned points from payment'
        ]);

        return $points;
    }

    public function redeemPoints($customerId, $pointsToRedeem) {
        $settings = $this->settingModel->get();
        if (!$settings || !$settings['redemption_enabled']) {
            throw new \Exception("Loyalty points redemption is disabled.");
        }

        $customer = $this->customerModel->find($customerId);
        if ($customer['loyalty_points'] < $pointsToRedeem) {
            throw new \Exception("Insufficient points.");
        }

        if ($pointsToRedeem < $settings['min_redeem_points']) {
            throw new \Exception("Minimum redemption points: " . $settings['min_redeem_points']);
        }

        $moneyValue = $pointsToRedeem * $settings['amount_per_point_redeem'];
        $newBalance = $customer['loyalty_points'] - $pointsToRedeem;

        $this->customerModel->update($customerId, [
            'loyalty_points' => $newBalance
        ]);

        $this->transactionModel->create([
            'customer_id' => $customerId,
            'type' => 'redeemed',
            'points' => $pointsToRedeem,
            'balance_after' => $newBalance,
            'description' => 'Redeemed points for money value: ' . $moneyValue . ' EGP'
        ]);

        return $moneyValue;
    }

    public function reversePoints($customerId, $originalPoints, $refundAmount, $originalPayment) {
        $reversed = floor($originalPoints * ($refundAmount / $originalPayment));
        if ($reversed <= 0) return 0;

        $customer = $this->customerModel->find($customerId);
        $newBalance = max(0, $customer['loyalty_points'] - $reversed);

        $this->customerModel->update($customerId, [
            'loyalty_points' => $newBalance
        ]);

        $this->transactionModel->create([
            'customer_id' => $customerId,
            'type' => 'reversed',
            'points' => $reversed,
            'balance_after' => $newBalance,
            'description' => 'Reversed points due to refund'
        ]);

        return $reversed;
    }
}
