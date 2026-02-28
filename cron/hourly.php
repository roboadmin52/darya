<?php

require_once __DIR__ . '/../app/Helpers/functions.php';
require_once __DIR__ . '/../public/index.php'; // For autoloader

// Hourly tasks like checking long sessions
app_log("Hourly cron finished.");
