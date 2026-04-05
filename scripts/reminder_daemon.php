<?php
/**
 * TimeBuddy Reminder Daemon
 * This script runs in a continuous loop to check for reminders every 15 minutes.
 * To stop it, creating a file at tmp/stop_daemon.txt will signal a clean exit.
 */
require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/Core/Model.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../app/services/MailService.php';
require_once __DIR__ . '/../app/services/ReminderEngine.php';

if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

$signalFile = __DIR__ . '/../tmp/stop_daemon.txt';
if (file_exists($signalFile)) @unlink($signalFile); 

echo "--------------------------------------------------\n";
echo "🚀 TimeBuddy Reminder Daemon is now ACTIVE\n";
echo "--------------------------------------------------\n";
echo "Status: Running background checks every 15 mins.\n";
echo "Do NOT close this window if you want reminders sent.\n";
echo "To stop this permanently, run stop_daemon.bat.\n\n";

while (true) {
    if (file_exists($signalFile)) {
        echo "[" . date('H:i:s') . "] 🛑 Stop signal received. Exiting daemon...\n";
        @unlink($signalFile);
        exit();
    }

    echo "[" . date('H:i:s') . "] Checking for reminders... ";
    try {
        $engine = new ReminderEngine();
        $engine->run();
        
        if (!is_dir(__DIR__ . '/../tmp')) mkdir(__DIR__ . '/../tmp', 0777, true);
        file_put_contents(__DIR__ . '/../tmp/last_run.txt', date('Y-m-d H:i:s'));
        echo "Done!\n";
    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n";
    }

    // Wait for 15 minutes before checking again
    sleep(900);
}
