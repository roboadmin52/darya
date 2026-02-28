<?php

require_once __DIR__ . '/../app/Helpers/functions.php';
require_once __DIR__ . '/../public/index.php'; // For autoloader

use App\Services\MembershipService;

$membershipService = new MembershipService();
$membershipService->checkAndExpireMemberships();

app_log("Daily cron finished: members expired.");
