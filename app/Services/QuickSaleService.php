<?php

namespace App\Services;

use App\Models\QuickSale;
use App\Models\QuickSaleItem;
use App\Models\Payment;
use App\Models\PaymentSplit;
use App\Core\Database;

class QuickSaleService {
    protected $saleModel;
    protected $itemModel;
    protected $inventoryService;

    public function __construct() {
        $this->saleModel = new QuickSale();
        $this->itemModel = new QuickSaleItem();
        $this->inventoryService = new InventoryService();
    }

    public function createSale($staffId, $shiftId, $items, $paymentData, $customerId = null) {
        $db = Database::getInstance();
        return $db->transaction(function() use ($db, $staffId, $shiftId, $items, $paymentData, $customerId) {
            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            $tax = TaxService::calculate($subtotal);
            $receiptNumber = generate_receipt_number('QS');

            $saleId = $this->saleModel->create([
                'staff_id' => $staffId,
                'shift_id' => $shiftId,
                'customer_id' => $customerId,
                'receipt_number' => $receiptNumber,
                'subtotal' => $subtotal,
                'tax_amount' => $tax['vat'],
                'total' => $tax['gross'],
                'status' => 'completed'
            ]);

            foreach ($items as $item) {
                $this->itemModel->create([
                    'quick_sale_id' => $saleId,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'line_total' => $item['price'] * $item['quantity']
                ]);

                $this->inventoryService->stockOut($item['product_id'], $item['quantity'], 'quick_sale', $saleId, $staffId);
            }

            // Payment logic (similar to CheckoutService)
            $paymentId = (new Payment())->create([
                'payable_type' => 'quick_sale',
                'payable_id' => $saleId,
                'staff_id' => $staffId,
                'shift_id' => $shiftId,
                'amount' => $tax['gross'],
                'tax_amount' => $tax['vat'],
                'status' => 'completed'
            ]);

            foreach ($paymentData['splits'] as $split) {
                (new PaymentSplit())->create([
                    'payment_id' => $paymentId,
                    'method' => $split['method'],
                    'amount' => $split['amount']
                ]);
            }

            if ($customerId) {
                (new LoyaltyService())->earnPoints($customerId, $tax['gross'], null, $paymentId, $saleId);
            }

            AuditService::log('create', 'quick_sale', $saleId, null, ['receipt' => $receiptNumber]);

            return $saleId;
        });
    }
}
