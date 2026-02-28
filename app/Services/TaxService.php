<?php

namespace App\Services;

class TaxService {
    public static function calculate($amount) {
        $taxRate = (float)setting('tax_rate', 0.14);
        $taxInclusive = (bool)setting('tax_inclusive', true);

        if ($taxInclusive) {
            $vat = $amount - ($amount / (1 + $taxRate));
            $net = $amount - $vat;
            $gross = $amount;
        } else {
            $vat = $amount * $taxRate;
            $net = $amount;
            $gross = $amount + $vat;
        }

        return [
            'net' => round($net, 2),
            'vat' => round($vat, 2),
            'gross' => round($gross, 2)
        ];
    }
}
