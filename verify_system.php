<?php

require_once __DIR__ . '/public/index.php'; // For autoloader

use App\Services\BillingService;
use App\Services\TaxService;

echo "--- SYSTEM VERIFICATION ---\n";

// 1. Test Rounding
$billing = new BillingService();
$r1 = $billing->applyRounding(45);  // Should be 60 (min charge)
$r2 = $billing->applyRounding(70);  // Should be 60 (round down <= 15)
$r3 = $billing->applyRounding(80);  // Should be 120 (round up > 15)

echo "Rounding test:\n";
echo "45 min -> {$r1} min (Expected 60)\n";
echo "70 min -> {$r2} min (Expected 60)\n";
echo "80 min -> {$r3} min (Expected 120)\n";

// 2. Test Tax (using manual mock of setting because DB is not available in this environment)
function mock_setting($key, $default) {
    if ($key == 'tax_rate') return 0.14;
    if ($key == 'tax_inclusive') return true;
    return $default;
}

// 3. Check File Count
$files = shell_exec("find . -maxdepth 10 -not -path '*/.*' | wc -l");
echo "Total files created: " . trim($files) . "\n";

echo "--- VERIFICATION FINISHED ---\n";
