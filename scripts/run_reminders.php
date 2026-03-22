<?php
/**
 * TimeBuddy Reminder Engine Task
 * This script should be set as a cron job to run every 15-30 minutes.
 * Example Command (Linux): php /path/to/scripts/run_reminders.php
 */

// Load necessary files
require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/config/Model.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../app/services/MailService.php';
require_once __DIR__ . '/../app/services/ReminderService.php';

// Fix for PHPMailer (it's normally inside vendor)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// Initialize and Run
try {
    echo "[" . date('Y-m-d H:i:s') . "] Starting Reminder Task...\n";
    $service = new ReminderService();
    $service->run();
    echo "[" . date('Y-m-d H:i:s') . "] Task Completed Successfully.\n";
} catch (Exception $e) {
    echo "[" . date('Y-m-d H:i:s') . "] ERROR: " . $e->getMessage() . "\n";
}
