<?php

use App\Core\Database;

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function app_log($message) {
    $date = date('Y-m-d H:i:s');
    $log = "[{$date}] {$message}" . PHP_EOL;
    file_put_contents(__DIR__ . '/../../storage/logs/app.log', $log, FILE_APPEND);
}

function generate_token($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

function setting($key, $default = null) {
    static $settings = null;
    if ($settings === null) {
        try {
            $db = Database::getInstance();
            $rows = $db->fetchAll("SELECT `key`, `value` FROM settings");
            $settings = [];
            foreach ($rows as $row) {
                $settings[$row['key']] = $row['value'];
            }
        } catch (\Exception $e) {
            return $default;
        }
    }
    return $settings[$key] ?? $default;
}

function format_currency($amount) {
    return number_format($amount, 2) . ' EGP';
}

function format_date($date, $format = 'Y-m-d H:i') {
    return date($format, strtotime($date));
}

function generate_receipt_number($prefix = 'QS') {
    return $prefix . '-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
}
