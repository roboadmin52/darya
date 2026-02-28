<?php

namespace App\Controllers;

use App\Models\MembershipPlan;
use App\Services\MembershipService;
use App\Core\View;
use App\Services\AuditService;

class MembershipController {
    protected $planModel;
    protected $membershipService;

    public function __construct() {
        $this->planModel = new MembershipPlan();
        $this->membershipService = new MembershipService();
    }

    public function index() {
        $plans = $this->planModel->getAll(false);
        View::render('admin/memberships/index', ['plans' => $plans, 'page_title' => 'خطط العضوية']);
    }

    public function create() {
        View::render('admin/memberships/create', ['page_title' => 'إضافة خطة عضوية']);
    }

    public function store() {
        $data = [
            'name' => $_POST['name'],
            'price' => (float)$_POST['price'],
            'duration_days' => (int)$_POST['duration_days'],
            'free_entries' => (int)$_POST['free_entries'],
            'discount_rate' => (float)$_POST['discount_rate'],
            'description' => $_POST['description'],
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        $id = $this->planModel->create($data);
        AuditService::log('create', 'membership_plan', $id, null, $data, "Created plan: " . $data['name']);
        View::redirect('/admin/memberships', ['success' => 'Plan created successfully.']);
    }

    public function edit($id) {
        $plan = $this->planModel->find($id);
        View::render('admin/memberships/edit', ['plan' => $plan, 'page_title' => 'تعديل خطة عضوية']);
    }

    public function update($id) {
        $data = [
            'name' => $_POST['name'],
            'price' => (float)$_POST['price'],
            'duration_days' => (int)$_POST['duration_days'],
            'free_entries' => (int)$_POST['free_entries'],
            'discount_rate' => (float)$_POST['discount_rate'],
            'description' => $_POST['description'],
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        $oldValues = $this->planModel->find($id);
        $this->planModel->update($id, $data);
        AuditService::log('update', 'membership_plan', $id, $oldValues, $data, "Updated plan: " . $data['name']);
        View::redirect('/admin/memberships', ['success' => 'Plan updated successfully.']);
    }

    public function subscribe() {
        $customerId = $_POST['customer_id'];
        $planId = $_POST['plan_id'];
        $paidAmount = (float)$_POST['paid_amount'];

        try {
            $this->membershipService->subscribeCustomer($customerId, $planId, $paidAmount);
            View::redirect("/admin/customers/show/{$customerId}", ['success' => 'Customer subscribed successfully.']);
        } catch (\Exception $e) {
            View::redirect("/admin/customers/show/{$customerId}", ['error' => $e->getMessage()]);
        }
    }
}
