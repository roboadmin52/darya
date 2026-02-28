<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\MembershipPlan;
use App\Models\CustomerMembership;
use App\Core\Database;

class MembershipService {
    protected $customerModel;
    protected $planModel;
    protected $membershipModel;

    public function __construct() {
        $this->customerModel = new Customer();
        $this->planModel = new MembershipPlan();
        $this->membershipModel = new CustomerMembership();
    }

    public function createPlan($data) {
        return $this->planModel->create($data);
    }

    public function subscribeCustomer($customerId, $planId, $paidAmount) {
        $db = Database::getInstance();
        return $db->transaction(function() use ($customerId, $planId, $paidAmount) {
            $active = $this->customerModel->getActiveMembership($customerId);
            if ($active) {
                throw new \Exception("Customer already has an active membership.");
            }

            $plan = $this->planModel->find($planId);
            if (!$plan) throw new \Exception("Plan not found.");

            $startedAt = date('Y-m-d H:i:s');
            $expiresAt = date('Y-m-d H:i:s', strtotime("+{$plan['duration_days']} days"));

            $membershipId = $this->membershipModel->create([
                'customer_id' => $customerId,
                'plan_id' => $planId,
                'started_at' => $startedAt,
                'expires_at' => $expiresAt,
                'free_entries_total' => $plan['free_entries'],
                'free_entries_used' => 0,
                'status' => 'active',
                'paid_amount' => $paidAmount
            ]);

            $this->customerModel->update($customerId, [
                'is_member' => 1,
                'membership_discount_rate' => $plan['discount_rate']
            ]);

            AuditService::log('subscribe', 'customer_membership', $membershipId, null, ['plan_id' => $planId], "Subscribed customer to plan: " . $plan['name']);

            return $membershipId;
        });
    }

    public function hasFreeEntries($customerId) {
        $active = $this->customerModel->getActiveMembership($customerId);
        if (!$active) return false;
        return $active['free_entries_used'] < $active['free_entries_total'];
    }

    public function useFreeEntry($customerId, $sessionId) {
        $active = $this->customerModel->getActiveMembership($customerId);
        if (!$active || $active['free_entries_used'] >= $active['free_entries_total']) {
            throw new \Exception("No free entries available.");
        }

        $this->membershipModel->update($active['id'], [
            'free_entries_used' => $active['free_entries_used'] + 1
        ]);

        AuditService::log('use_free_entry', 'session', $sessionId, null, ['membership_id' => $active['id']], "Used free entry for session");
    }

    public function checkAndExpireMemberships() {
        $expiredMemberships = $this->membershipModel->getExpiredButActive();
        foreach ($expiredMemberships as $membership) {
            $this->membershipModel->update($membership['id'], ['status' => 'expired']);

            // Re-check if customer has another active membership before setting is_member = 0
            $stillActive = $this->customerModel->getActiveMembership($membership['customer_id']);
            if (!$stillActive) {
                $this->customerModel->update($membership['customer_id'], [
                    'is_member' => 0,
                    'membership_discount_rate' => 0
                ]);
            }
        }
    }
}
