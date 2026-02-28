<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Customer;
use App\Core\View;

class QuickSaleController {
    public function index() {
        $productModel = new Product();
        $categoryModel = new ProductCategory();
        $customerModel = new Customer();

        $products = $productModel->getAll();
        $categories = $categoryModel->getAll();
        $customers = $customerModel->getAll();

        View::render('pos/quick-sale/index', [
            'products' => $products,
            'categories' => $categories,
            'customers' => $customers,
            'page_title' => 'بيع سريع (Quick Sale)'
        ]);
    }
}
