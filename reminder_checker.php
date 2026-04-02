<?php
// Reminder Diagnostic Tool for TimeBuddy
define('BASE_URL', '/TimeBuddy'); // Adjust if necessary
require_once __DIR__ . '/app/config/Database.php';
require_once __DIR__ . '/app/Core/Model.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/app/services/MailService.php';
require_once __DIR__ . '/app/services/ReminderEngine.php';
require_once __DIR__ . '/app/models/Notification.php';

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

$database = new Database();
$db = $database->getConnection();

// Sync Timezone for Diagnostic
$timezone = getSetting('timezone') ?: 'Asia/Kolkata';
date_default_timezone_set($timezone);

// 1. Check Settings
$smtp_host = getSetting('smtp_host');
$smtp_user = getSetting('smtp_user');
$smtp_pass = getSetting('smtp_pass');
$smtp_port = getSetting('smtp_port');

$settings_ok = !empty($smtp_host) && !empty($smtp_user) && !empty($smtp_pass);

// 2. Check Upcoming Appointments (ALL STATUSES)
$sql = "SELECT a.id, a.appointment_date, a.start_time, a.status, 
               a.remind_24h_sent, a.remind_6h_sent, a.remind_30m_sent,
               u.full_name as customer_name, u.email as customer_email,
               a.created_at
        FROM appointments a
        JOIN users u ON a.customer_id = u.id
        WHERE a.appointment_date >= CURDATE()
        ORDER BY a.appointment_date ASC, a.start_time ASC
        LIMIT 20";

$stmt = $db->prepare($sql);
$stmt->execute();
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. System Time Check
$db_time = $db->query("SELECT NOW() as now")->fetch(PDO::FETCH_ASSOC)['now'];
$php_time = date('Y-m-d H:i:s');
$timezone = getSetting('timezone') ?: 'UTC';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TimeBuddy Reminder Diagnostic</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; max-width: 800px; margin: 20px auto; padding: 20px; background: #f4f7f6; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1, h2 { color: #2c3e50; }
        .status { font-weight: bold; padding: 4px 8px; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; }
        .danger { background: #f8d7da; color: #721c24; }
        .warning { background: #fff3cd; color: #856404; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #eee; }
        pre { background: #eee; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .btn { display: inline-block; padding: 10px 20px; background: #3498db; color: #fff; text-decoration: none; border-radius: 4px; margin-top: 10px; border: none; cursor: pointer; }
        .btn:hover { background: #2980b9; }
    </style>
</head>
<body>
    <h1>Reminder Engine Diagnostic</h1>

    <div class="card" style="background: #fdfaf0; border-left: 5px solid #f1c40f;">
        <h2>🛠️ Automated Engine Status</h2>
        <?php
        $lastRunFile = __DIR__ . '/tmp/last_run.txt';
        $lastRun = file_exists($lastRunFile) ? file_get_contents($lastRunFile) : 'Never';
        $isStillRunning = $lastRun !== 'Never' && (time() - strtotime($lastRun)) < 3600;
        ?>
        <p><strong>System (Cron) Heartbeat:</strong> 
           <span class="status <?php echo $isStillRunning ? 'success' : 'warning'; ?>">
               <?php echo $isStillRunning ? 'Active' : 'Missing/Old'; ?>
           </span>
        </p>
        <p><strong>Last Background Run (Task Scheduler):</strong> <span style="font-weight: bold; color: #2c3e50;"><?php echo $lastRun; ?></span></p>
        <p style="font-size: 13px; color: #7f8c8d;">This time updates automatically in the background even if you close the browser.</p>
    </div>

    <div class="card">
        <h2>1. System Configuration</h2>
        <p><strong>Timezone:</strong> <?php echo $timezone; ?></p>
        <p><strong>PHP Server Time:</strong> <?php echo $php_time; ?></p>
        <p><strong>Database Time:</strong> <?php echo $db_time; ?></p>
        <?php if (abs(strtotime($php_time) - strtotime($db_time)) > 60): ?>
            <p class="status danger">Warning: PHP and Database clocks are out of sync!</p>
        <?php else: ?>
            <p class="status success">Clocks are in sync.</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>2. SMTP Email Settings</h2>
        <p><strong>Host:</strong> <?php echo $smtp_host ?: '<span class="status danger">Not Set</span>'; ?></p>
        <p><strong>Port:</strong> <?php echo $smtp_port ?: '587'; ?></p>
        <p><strong>User:</strong> <?php echo $smtp_user ?: '<span class="status danger">Not Set</span>'; ?></p>
        <p><strong>Password:</strong> <?php echo $smtp_pass ? '********' : '<span class="status danger">Not Set</span>'; ?></p>
        
        <?php if ($settings_ok): ?>
            <p class="status success">SMTP settings are present.</p>
        <?php else: ?>
            <p class="status danger">SMTP settings are missing! Reminders will not be sent.</p>
            <p>Go to <strong>Admin > Settings</strong> to configure SMTP.</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>3. Upcoming Reminders Queue</h2>
        <?php if (empty($appointments)): ?>
            <p>No upcoming confirmed appointments found in the next few days.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Created At</th>
                        <th>Status</th>
                        <th>Appointment Date & Time</th>
                        <th>Customer</th>
                        <th>24h</th>
                        <th>6h</th>
                        <th>30m</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $app): ?>
                    <tr>
                        <td><?php echo $app['id']; ?></td>
                        <td><?php echo $app['created_at']; ?></td>
                        <td>
                            <span class="status <?php echo ($app['status'] === 'confirmed') ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($app['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $app['appointment_date'] . ' ' . $app['start_time']; ?></td>
                        <td><?php echo $app['customer_name']; ?></td>
                        <td><?php echo $app['remind_24h_sent'] ? '✅' : (($app['status'] === 'confirmed') ? '⏳' : '❌'); ?></td>
                        <td><?php echo $app['remind_6h_sent'] ? '✅' : (($app['status'] === 'confirmed') ? '⏳' : '❌'); ?></td>
                        <td><?php echo $app['remind_30m_sent'] ? '✅' : (($app['status'] === 'confirmed') ? '⏳' : '❌'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="card" style="background: #e8f4fd; border: 2px solid #3498db;">
        <h2 style="color: #2980b9;">🚀 Quick Demo: Force Send Reminder</h2>
        <p>Use this for your boss! It will bypass all time checks and send a real reminder email immediately to the appointment you choose.</p>
        <form method="POST">
            <label>Select Appointment ID to Notify:</label><br>
            <select name="force_app_id" style="padding: 10px; width: 100%; margin: 10px 0; border-radius: 4px;">
                <?php foreach ($appointments as $app): ?>
                    <option value="<?php echo $app['id']; ?>">
                        ID: <?php echo $app['id']; ?> - <?php echo $app['customer_name']; ?> (<?php echo $app['appointment_date']; ?>)
                    </option>
                <?php endforeach; ?>
            </select><br>
            <label>Reminder Type:</label><br>
            <select name="reminder_type" style="padding: 10px; width: 100%; margin: 10px 0; border-radius: 4px;">
                <option value="reminder_24h">24 Hour Reminder</option>
                <option value="reminder_6h">6 Hour Reminder</option>
                <option value="reminder_30m">30 Minute Reminder (Final)</option>
            </select><br>
            <button type="submit" name="force_send" class="btn" style="background: #27ae60; border: none; padding: 12px 24px; color: white; cursor: pointer; border-radius: 5px;">
                Send Live Demo Email Now
            </button>
        </form>

        <?php
        if (isset($_POST['force_send'])) {
            $force_id = (int)$_POST['force_app_id'];
            $type = $_POST['reminder_type'];
            echo "<h3>Demo Result:</h3>";
            echo "<pre>";
            try {
                $sql_f = "SELECT a.*, u.full_name as customer_name, u.email as customer_email,
                               p.business_name, p.address as business_address, s.service_name
                        FROM appointments a
                        JOIN users u ON a.customer_id = u.id
                        JOIN provider_profiles p ON a.provider_id = p.user_id
                        JOIN services s ON a.service_id = s.id
                        WHERE a.id = ?";
                $stmt_f = $db->prepare($sql_f);
                $stmt_f->execute([$force_id]);
                $app_f = $stmt_f->fetch(PDO::FETCH_ASSOC);

                if ($app_f) {
                    $engine = new ReminderEngine();
                    // Using Reflection to call private sendReminder if needed, 
                    // or just mimicking the logic here for the demo.
                    
                    // Logic from ReminderEngine::sendReminder
                    $mailer = new MailService();
                    $demoData = [
                        'name'         => $app_f['customer_name'],
                        'service_name' => $app_f['service_name'],
                        'provider_name'=> $app_f['business_name'],
                        'date'         => date('l, d M Y', strtotime($app_f['appointment_date'])),
                        'time'         => date('h:i A', strtotime($app_f['start_time'])),
                        'address'      => $app_f['business_address'],
                        'dashboard_url'=> url('/customer/bookings'), // Use the helper
                        'year'         => date('Y')
                    ];

                    $sent = $mailer->sendTemplate($type, $app_f['customer_email'], $demoData);
                    
                    if ($sent) {
                        echo "✅ SUCCESS! Demo email sent to: " . $app_f['customer_email'] . "\n";
                        echo "Check the inbox now!";
                    } else {
                        echo "❌ FAILED! SMTP error. Check your credentials in Admin > Settings.";
                    }
                } else {
                    echo "❌ Invalid Appointment ID.";
                }
            } catch (Exception $e) {
                echo "ERROR: " . $e->getMessage();
            }
            echo "</pre>";
        }
        ?>
    </div>

    <div class="card">
        <h2>5. Automated Cron Setup</h2>
        <p>To make this work automatically on Windows, you must set up a <strong>Task Scheduler</strong> task:</p>
        <ol>
            <li>Open "Task Scheduler" in Windows.</li>
            <li>Create a new Task.</li>
            <li>In <strong>Triggers</strong>, set it to run "Daily" and repeat every 30 minutes.</li>
            <li>In <strong>Actions</strong>, set "Start a program":
                <ul>
                    <li>Program/script: <code>php.exe</code> (e.g., <code>C:\xampp\php\php.exe</code>)</li>
                    <li>Arguments: <code>"C:\xampp\htdocs\TimeBuddy\scripts\run_reminders.php"</code></li>
                </ul>
            </li>
        </ol>
    </div>
</body>
</html>
