<?php
require_once 'app/config/Database.php';
$db = (new Database())->getConnection();
try {
    $db->exec("ALTER TABLE provider_profiles ADD COLUMN is_onboarded BOOLEAN DEFAULT 0");
    echo "Column 'is_onboarded' added to provider_profiles.\n";
} catch (Exception $e) {
    echo "Error or column already exists: " . $e->getMessage() . "\n";
}
