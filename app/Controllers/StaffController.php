<?php

namespace App\Controllers;

use App\Models\Staff;
use App\Core\View;
use App\Core\Auth;
use App\Services\AuditService;

class StaffController {
    protected $staffModel;

    public function __construct() {
        $this->staffModel = new Staff();
    }

    public function index() {
        $staff = $this->staffModel->getAll();
        View::render('admin/staff/index', ['staff' => $staff, 'page_title' => 'الموظفين']);
    }

    public function create() {
        View::render('admin/staff/create', ['page_title' => 'إضافة موظف']);
    }

    public function store() {
        $data = [
            'name' => $_POST['name'],
            'username' => $_POST['username'],
            'password' => password_hash($_POST['password'], PASSWORD_BCRYPT),
            'pin_hash' => password_hash($_POST['pin'], PASSWORD_BCRYPT),
            'role' => $_POST['role'],
            'phone' => $_POST['phone'],
            'email' => $_POST['email'],
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        $id = $this->staffModel->create($data);
        AuditService::log('create', 'staff', $id, null, $data, "Created staff: " . $data['name']);
        View::redirect('/admin/staff', ['success' => 'Staff created successfully.']);
    }

    public function edit($id) {
        $staff = $this->staffModel->find($id);
        View::render('admin/staff/edit', ['staff' => $staff, 'page_title' => 'تعديل موظف']);
    }

    public function update($id) {
        $data = [
            'name' => $_POST['name'],
            'username' => $_POST['username'],
            'role' => $_POST['role'],
            'phone' => $_POST['phone'],
            'email' => $_POST['email'],
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        if (!empty($_POST['password'])) {
            $data['password'] = password_hash($_POST['password'], PASSWORD_BCRYPT);
        }
        if (!empty($_POST['pin'])) {
            $data['pin_hash'] = password_hash($_POST['pin'], PASSWORD_BCRYPT);
        }

        $oldValues = $this->staffModel->find($id);
        $this->staffModel->update($id, $data);
        AuditService::log('update', 'staff', $id, $oldValues, $data, "Updated staff: " . $data['name']);
        View::redirect('/admin/staff', ['success' => 'Staff updated successfully.']);
    }
}
