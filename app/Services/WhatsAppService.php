<?php

namespace App\Services;

class WhatsAppService {
    public function sendMessage($phone, $message) {
        if (!setting('whatsapp_enabled', '0')) return false;

        $config = require __DIR__ . '/../../config/whatsapp.php';
        if (empty($config['api_url'])) return false;

        // Format Egyptian phone (01xxxxxxxxx -> 201xxxxxxxxx)
        if (str_starts_with($phone, '01')) {
            $phone = '2' . $phone;
        }

        try {
            $data = [
                'token' => $config['api_token'],
                'to' => $phone,
                'body' => $message
            ];

            $ch = curl_init($config['api_url']);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            $response = curl_exec($ch);
            curl_close($ch);

            return $response;
        } catch (\Exception $e) {
            app_log("WhatsApp Error: " . $e->getMessage());
            return false;
        }
    }
}
