<?php
define('BASE_URL', '/TimeBuddy');

// Security Headers — applied to every page
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Fix for XAMPP session permission issues
if (!file_exists(__DIR__ . '/sessions')) {
    mkdir(__DIR__ . '/sessions', 0777, true);
}
session_save_path(__DIR__ . '/sessions');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => BASE_URL ?: '/',
    'domain' => '',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

spl_autoload_register(function ($class) {
    $paths = [
        'app/Core/',
        'app/controllers/',
        'app/models/',
        'app/config/',
        'app/services/'
    ];

    foreach ($paths as $path) {
        $file = __DIR__ . '/' . $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load Composer's autoloader
if (file_exists('vendor/autoload.php')) {
    require_once 'vendor/autoload.php';
}

// --- DB Migration for Short Links ---
try {
    $db_mig = new Database();
    $db_conn = $db_mig->getConnection();
    
    // 1. Service Slugs
    $check_table = $db_conn->query("SHOW COLUMNS FROM services LIKE 'slug'");
    if (!$check_table->fetch()) {
        $db_conn->exec("ALTER TABLE services ADD COLUMN slug VARCHAR(255) UNIQUE AFTER service_name");
    }

    $services_to_upd = $db_conn->query("SELECT id, service_name FROM services WHERE slug IS NULL OR slug = ''")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($services_to_upd as $s_item) {
        $base_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $s_item['service_name']), '-'));
        $stmt_check = $db_conn->prepare("SELECT id FROM services WHERE slug = ?");
        $stmt_check->execute([$base_slug]);
        $final_slug = (!$stmt_check->fetch()) ? $base_slug : $base_slug . '-' . $s_item['id'];
        $db_conn->prepare("UPDATE services SET slug = ? WHERE id = ?")->execute([$final_slug, $s_item['id']]);
    }

    // 2. Provider Profile Slugs
    $check_p_slug = $db_conn->query("SHOW COLUMNS FROM provider_profiles LIKE 'slug'");
    if (!$check_p_slug->fetch()) {
        $db_conn->exec("ALTER TABLE provider_profiles ADD COLUMN slug VARCHAR(255) UNIQUE AFTER business_name");
    }

    $providers_to_upd = $db_conn->query("SELECT id, business_name FROM provider_profiles WHERE slug IS NULL OR slug = ''")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($providers_to_upd as $p_item) {
        $base_p_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $p_item['business_name']), '-'));
        $stmt_p_check = $db_conn->prepare("SELECT id FROM provider_profiles WHERE slug = ?");
        $stmt_p_check->execute([$base_p_slug]);
        $final_p_slug = (!$stmt_p_check->fetch()) ? $base_p_slug : $base_p_slug . '-' . $p_item['id'];
        $db_conn->prepare("UPDATE provider_profiles SET slug = ? WHERE id = ?")->execute([$final_p_slug, $p_item['id']]);
    }
} catch (Exception $e) {
    // Silently log or ignore
}

// Load global helpers
require_once 'helpers.php';

// 4. Global Maintenance Guard
try {
    $database = new Database();
    $db = $database->getConnection();

    $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = 'maintenance_mode'");
    $stmt->execute();
    $isMaintenance = $stmt->fetchColumn();

    if ($isMaintenance === 'on') {
        $userRole = $_SESSION['role'] ?? 'guest';

        $requestUri = str_replace(BASE_URL, '', $_SERVER['REQUEST_URI']);
        $isAuthRequest = strpos(strtolower($requestUri), '/auth') !== false;

        if ($userRole !== 'admin' && !$isAuthRequest) {
            if (file_exists('app/views/maintenance.php')) {
                require_once 'app/views/maintenance.php';
            } else {
                echo "<div style='text-align:center; padding:100px; font-family:sans-serif;'>";
                echo "<h1 style='font-size:48px; color:#2c3e50;'>System Maintenance</h1>";
                echo "<p style='font-size:20px; color:#7f8c8d;'>We are currently updating the system. Please check back later.</p>";
                echo "</div>";
            }
            exit();
        }
    }

    $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = 'timezone'");
    $stmt->execute();
    $timezone = $stmt->fetchColumn() ?: 'UTC';
    date_default_timezone_set($timezone);

    // --- NEW: Passive Reminder Engine Trigger ---
    // This allows reminders to work without a Task Scheduler/Cron Job.
    // It runs once every 30 minutes when any user visits any page.
    $lastRunFile = __DIR__ . '/tmp/last_run.txt';
    if (!is_dir(__DIR__ . '/tmp')) mkdir(__DIR__ . '/tmp', 0777, true);
    
    $lastRun = file_exists($lastRunFile) ? file_get_contents($lastRunFile) : '2000-01-01 00:00:00';
    if ((time() - strtotime($lastRun)) > 1800) { // 30 minutes
        try {
            $reminderEngine = new ReminderEngine();
            $reminderEngine->run();
            file_put_contents($lastRunFile, date('Y-m-d H:i:s'));
        } catch (Throwable $e) {
            // Silently ignore to prevent user-facing errors
        }
    }

} catch (Throwable $e) {
    error_log("Database Error: " . $e->getMessage());
}


$request = str_replace(BASE_URL, '', $_SERVER['REQUEST_URI']);
$cleanRequest = explode('?', $request)[0];
$urlParams = explode('/', trim($cleanRequest, '/'));

// Define Controller and Method early
$controllerName = !empty($urlParams[0]) ? ucfirst($urlParams[0]) . 'Controller' : 'HomeController';
$methodName = isset($urlParams[1]) && !empty($urlParams[1]) ? $urlParams[1] : 'index';
$controllerFile = 'app/controllers/' . $controllerName . '.php';

// --- PRIORITIZE SHORT LINKS (Services & Providers) ---
if (!empty($urlParams[0]) && !file_exists($controllerFile)) {
    // 1. Check Service Slugs
    $serviceModel = new Service();
    $service = $serviceModel->getBySlug($urlParams[0]);
    if ($service) {
        $controller = new BookingController();
        $controller->service($service['id']);
        exit();
    }

    // 2. Check Provider Slugs
    $userModel = new User();
    $provider = $userModel->getProviderBySlug($urlParams[0]);
    if ($provider) {
        $controller = new BookingController();
        $controller->provider($provider['id']);
        exit();
    }
}

// 5. Centralized Admin Route Guard
if (isset($urlParams[0]) && strtolower($urlParams[0]) === 'admin') {
    if (($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: ' . BASE_URL . '/auth/login');
        exit();
    }
}

if (file_exists($controllerFile)) {
    $controller = new $controllerName();

    if (method_exists($controller, $methodName)) {
        // Pass any remaining URL parts as arguments
        $params = array_slice($urlParams, 2);
        call_user_func_array([$controller, $methodName], $params);
    } else {
        header("HTTP/1.0 404 Not Found");
        echo "<h1>404 - Action '$methodName' Not Found</h1>";
    }
} else {
    header("HTTP/1.0 404 Not Found");
    echo "<h1>404 - Controller '$controllerName' Not Found</h1>";
}
?>