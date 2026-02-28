<?php

namespace App\Controllers;

use App\Services\ReportService;
use App\Core\View;

class ReportController {
    protected $reportService;

    public function __construct() {
        $this->reportService = new ReportService();
    }

    public function revenue() {
        $from = $_GET['from'] ?? date('Y-m-d 00:00:00');
        $to = $_GET['to'] ?? date('Y-m-d 23:59:59');

        $data = $this->reportService->revenueReport($from, $to);
        View::render('admin/reports/revenue', ['data' => $data, 'from' => $from, 'to' => $to, 'page_title' => 'تقارير الإيرادات']);
    }
}
