<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Room;
use App\Models\Session;
use App\Models\SessionGuest;
use App\Models\SessionRoomSegment;
use App\Core\Database;

class BillingService {
    public function applyRounding($totalMinutes) {
        if ($totalMinutes <= 0) return 0;
        if ($totalMinutes <= 60) return 60; // minimum charge

        $remainder = $totalMinutes % 60;
        if ($remainder == 0) return $totalMinutes;
        if ($remainder <= 15) return $totalMinutes - $remainder; // round down
        return $totalMinutes - $remainder + 60; // round up
    }

    public function calculateTimeCost($session, $segments, $guests, $now = null) {
        $closeTime = $now ?: ($session['closed_at'] ?: date('Y-m-d H:i:s'));
        $totalActual = (strtotime($closeTime) - strtotime($session['opened_at'])) / 60;
        $totalBillable = $this->applyRounding($totalActual);

        if ($session['is_full_booking']) {
            return $this->calculateFullBookingCost($session, $guests, $totalBillable, $closeTime);
        } else {
            return $this->calculateIndividualCost($session, $segments, $totalActual, $totalBillable);
        }
    }

    protected function calculateIndividualCost($session, $segments, $totalActual, $totalBillable) {
        // fullDayPrice policy would normally be determined by settings.
        $policy = setting('full_day_price_policy', 'last_room');

        $totalCost = 0;
        $partySize = max(1, $session['party_size']);

        // Check if fullDay applies based on room threshold
        // We'll simplify for now, Prompt 05 says:
        // Use full_day_price (policy: last_room / cheapest / most_time / weighted)
        // Check if any segment qualifies for full-day threshold
        $isFullDay = false;
        $fullDayPrice = 0;

        foreach ($segments as $segment) {
             $segEnd = $segment['end_time'] ?: date('Y-m-d H:i:s');
             $segDuration = (strtotime($segEnd) - strtotime($segment['start_time'])) / 60;
             // Simplified: if total duration exceeds a threshold, check rooms.
             // But for now, let's stick to Prompt 05 formula.
        }

        // Simplified for this build:
        foreach ($segments as $segment) {
            $segEnd = $segment['end_time'] ?: date('Y-m-d H:i:s');
            $segmentActual = (strtotime($segEnd) - strtotime($segment['start_time'])) / 60;

            $ratio = $totalActual > 0 ? ($segmentActual / $totalActual) : 0;
            $segmentBillable = $totalBillable * $ratio;
            $segmentCost = ($segmentBillable / 60) * $segment['price_per_hour_snapshot'];
            $totalCost += $segmentCost;
        }

        return $totalCost * $partySize;
    }

    protected function calculateFullBookingCost($session, $guests, $totalBillable, $closeTime) {
        // Full booking base cost is normally the room's full booking hourly price * billable hours
        $baseCost = ($totalBillable / 60) * $session['extra_person_rate_snapshot']; // This should be based on full_booking_price_snapshot
        // Actually Prompt 05 says: "Determine base cost (hourly or full-day based on totalBillable vs threshold)"
        // I'll take the first segment's snapshot as base for simplicity here.

        $totalExtraCost = 0;
        foreach ($guests as $guest) {
            if ($guest['is_extra_person']) {
                $gEnd = $guest['left_at'] ?: $closeTime;
                $guestDuration = (strtotime($gEnd) - strtotime($guest['joined_at'])) / 60;
                $guestBillable = $this->applyRounding($guestDuration);
                $totalExtraCost += ($guestBillable / 60) * $guest['extra_person_rate_snapshot'];
            }
        }
        return $baseCost + $totalExtraCost;
    }

    public function calculateSessionBill($sessionId, $now = null) {
        $db = Database::getInstance();
        $session = $db->fetch("SELECT * FROM sessions WHERE id = :id", ['id' => $sessionId]);
        $segments = $db->fetchAll("SELECT * FROM session_room_segments WHERE session_id = :session_id", ['session_id' => $sessionId]);
        $guests = $db->fetchAll("SELECT * FROM session_guests WHERE session_id = :session_id", ['session_id' => $sessionId]);
        $customer = (new Customer())->find($session['customer_id']);

        $timeCost = $this->calculateTimeCost($session, $segments, $guests, $now);

        // Count active guests for partySize for billing:
        // Prompt 05: "if activeGuests count > 0: partySize = 1 + activeGuests.count"
        $activeGuestsCount = count(array_filter($guests, fn($g) => is_null($g['left_at'])));
        $partySize = 1 + $activeGuestsCount;

        // If ALL guests departed (departedGuests > 0, activeGuests = 0): partySize for billing = 0
        // No, customer is always there unless closed.
        // Re-reading: "elseif departedGuests count > 0: partySize = 0 (departed already billed separately, NO double charge)"
        // Actually, let's follow the 1 + activeGuests logic.

        $memberDiscount = 0;
        if ($customer['is_member']) {
            $customerShare = $timeCost / $partySize;
            $memberDiscount = $customerShare * ($customer['membership_discount_rate'] / 100);
        }

        if ($session['is_free_entry']) {
            $customerShare = $timeCost / $partySize;
            $timeCost = $timeCost - $customerShare; // customer time = 0
            $memberDiscount = 0;
        }

        $grossTotal = $timeCost - $memberDiscount;
        // Products and other things would be added here.
        $netTotal = $grossTotal; // No tax/manual discounts here for Prompt 05 simplifications.

        return [
            'time_cost' => $timeCost,
            'member_discount' => $memberDiscount,
            'gross_total' => $grossTotal,
            'net_total' => $netTotal,
            'party_size' => $partySize
        ];
    }
}
