<?php

namespace App\Services;

use App\Core\Database;

class ReportService {
    public function revenueReport($from, $to) {
        $db = Database::getInstance();
        $params = ['from' => $from, 'to' => $to];

        $timeRevenue = $db->fetch("SELECT SUM(time_cost) as total FROM sessions WHERE status = 'closed' AND closed_at BETWEEN :from AND :to", $params);
        $productsRevenue = $db->fetch("SELECT SUM(products_cost) as total FROM sessions WHERE status = 'closed' AND closed_at BETWEEN :from AND :to", $params);
        $quickSaleRevenue = $db->fetch("SELECT SUM(total) as total FROM quick_sales WHERE status = 'completed' AND created_at BETWEEN :from AND :to", $params);

        $paymentMethods = $db->fetchAll("SELECT ps.method, SUM(ps.amount) as total FROM payment_splits ps
                                        JOIN payments p ON ps.payment_id = p.id
                                        WHERE p.status = 'completed' AND p.created_at BETWEEN :from AND :to
                                        GROUP BY ps.method", $params);

        return [
            'time_revenue' => $timeRevenue['total'] ?? 0,
            'products_revenue' => $productsRevenue['total'] ?? 0,
            'quick_sale_revenue' => $quickSaleRevenue['total'] ?? 0,
            'payment_methods' => $paymentMethods,
            'total_revenue' => ($timeRevenue['total'] ?? 0) + ($productsRevenue['total'] ?? 0) + ($quickSaleRevenue['total'] ?? 0)
        ];
    }
}
