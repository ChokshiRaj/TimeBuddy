<?php
require_once 'app/config/Database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    // Adding tracking columns to appointments table
    $sql = "ALTER TABLE appointments 
            ADD COLUMN remind_24h_sent TINYINT(1) DEFAULT 0,
            ADD COLUMN remind_6h_sent TINYINT(1) DEFAULT 0,
            ADD COLUMN remind_30m_sent TINYINT(1) DEFAULT 0";

    $db->exec($sql);
    echo "SUCCESS: Reminder columns added to appointments table.\n";

} catch (PDOException $e) {
    if ($e->getCode() == '42S21') {
        echo "NOTE: Columns already exist. Skipping migration.\n";
    } else {
        echo "ERROR: " . $e->getMessage() . "\n";
    }
}
?>
