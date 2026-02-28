<?php

namespace App\Controllers;

use App\Models\Customer;
use App\Models\StoreCreditTransaction;
use App\Models\LoyaltyTransaction;
use App\Core\View;
use App\Services\AuditService;

class CustomerController {
    protected $customerModel;
    protected $creditModel;
    protected $loyaltyModel;

    public function __construct() {
        $this->customerModel = new Customer();
        $this->creditModel = new StoreCreditTransaction();
        $this->loyaltyModel = new LoyaltyTransaction();
    }

    public function index() {
        $customers = $this->customerModel->getAll();
        View::render('admin/customers/index', ['customers' => $customers, 'page_title' => 'العملاء']);
    }

    public function create() {
        View::render('admin/customers/create', ['page_title' => 'إضافة عميل']);
    }

    public function store() {
        $data = [
            'name' => $_POST['name'],
            'phone' => $_POST['phone'],
            'email' => $_POST['email'],
            'qr_code_key' => generate_token(16)
        ];

        $id = $this->customerModel->create($data);
        AuditService::log('create', 'customer', $id, null, $data, "Created customer: " . $data['name']);
        View::redirect('/admin/customers', ['success' => 'Customer created successfully.']);
    }

    public function show($id) {
        $customer = $this->customerModel->find($id);
        $membership = $this->customerModel->getActiveMembership($id);
        $creditHistory = $this->creditModel->getByCustomer($id);
        $loyaltyHistory = $this->loyaltyModel->getByCustomer($id);

        View::render('admin/customers/show', [
            'customer' => $customer,
            'membership' => $membership,
            'credit_history' => $creditHistory,
            'loyalty_history' => $loyaltyHistory,
            'page_title' => 'ملف العميل'
        ]);
    }

    public function update($id) {
        $data = [
            'name' => $_POST['name'],
            'phone' => $_POST['phone'],
            'email' => $_POST['email']
        ];

        $oldValues = $this->customerModel->find($id);
        $this->customerModel->update($id, $data);
        AuditService::log('update', 'customer', $id, $oldValues, $data, "Updated customer: " . $data['name']);
        View::redirect("/admin/customers/show/{$id}", ['success' => 'Customer updated successfully.']);
    }
}
