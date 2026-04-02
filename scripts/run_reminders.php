<?php
/**
 * TimeBuddy Reminder Engine Task
 * This script should be set as a cron job to run every 15-30 minutes.
 * Example Command (Linux): php /path/to/scripts/run_reminders.php
 */

// CLI-only guard: Prevent this script from being run via a web browser.
// Accessing it via HTTP would execute in the wrong scope and pollute view variables.
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the command line.');
}

// Load necessary files
require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/Core/Model.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../app/services/MailService.php';
require_once __DIR__ . '/../app/services/ReminderEngine.php';

// Fix for PHPMailer (it's normally inside vendor)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// Initialize and Run
try {
    echo "[" . date('Y-m-d H:i:s') . "] Starting Reminder Task...\n";
    $reminderEngine = new ReminderEngine();
    $reminderEngine->run();
    
    // SAVE THE LAST RUN TIME FOR THE ADMIN DASHBOARD
    file_put_contents(__DIR__ . '/../tmp/last_run.txt', date('Y-m-d H:i:s'));
    
    echo "[" . date('Y-m-d H:i:s') . "] Task Completed Successfully.\n";
} catch (Exception $e) {
    echo "[" . date('Y-m-d H:i:s') . "] ERROR: " . $e->getMessage() . "\n";
}
