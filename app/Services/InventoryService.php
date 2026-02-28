<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Core\Database;

class InventoryService {
    protected $productModel;
    protected $movementModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->movementModel = new StockMovement();
    }

    public function stockOut($productId, $qty, $referenceType, $referenceId, $staffId) {
        $db = Database::getInstance();
        $product = $this->productModel->find($productId);
        if (!$product) throw new \Exception("Product not found.");

        if ($product['track_inventory']) {
            if ($product['stock_quantity'] < $qty) {
                throw new \Exception("Insufficient stock for: " . $product['name']);
            }

            $newBalance = $product['stock_quantity'] - $qty;
            $this->productModel->update($productId, ['stock_quantity' => $newBalance]);

            $this->movementModel->create([
                'product_id' => $productId,
                'type' => 'stock_out',
                'quantity' => $qty,
                'balance_after' => $newBalance,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'staff_id' => $staffId
            ]);

            // Alert for low stock could be added here
        }
    }

    public function stockIn($productId, $qty, $costPerUnit, $staffId, $notes = '') {
        $product = $this->productModel->find($productId);
        $newBalance = $product['stock_quantity'] + $qty;

        $this->productModel->update($productId, ['stock_quantity' => $newBalance]);

        $this->movementModel->create([
            'product_id' => $productId,
            'type' => 'stock_in',
            'quantity' => $qty,
            'balance_after' => $newBalance,
            'cost_per_unit' => $costPerUnit,
            'staff_id' => $staffId,
            'notes' => $notes
        ]);
    }
}
