<?php

namespace App\Services;

use App\Models\Feedback;
use App\Core\Database;

class FeedbackService {
    public function createFeedbackRequest($sessionId, $customerId) {
        $token = generate_token(32);
        $days = (int)setting('feedback_token_days', 7);
        $expiresAt = date('Y-m-d H:i:s', strtotime("+{$days} days"));

        $db = Database::getInstance();
        $db->insert('feedbacks', [
            'session_id' => $sessionId,
            'customer_id' => $customerId,
            'token' => $token,
            'token_expires_at' => $expiresAt
        ]);

        return $token;
    }
}
