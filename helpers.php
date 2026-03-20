<?php
function getSetting($key)
{
    $database = new Database();
    $db = $database->getConnection();

    $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1");
    $stmt->execute([':key' => $key]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result ? $result['setting_value'] : '';
}

function url($path = '')
{
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    // Ensure path starts with /
    if (!empty($path) && $path[0] !== '/') {
        $path = '/' . $path;
    }

    // Check if path already starts with BASE_URL to prevent double prefixing
    if (strpos($path, BASE_URL) === 0) {
        return $protocol . "://" . $host . $path;
    }

    return $protocol . "://" . $host . BASE_URL . $path;
}

/**
 * Format date according to admin settings
 */
function formatDate($date)
{
    if (empty($date) || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
        return '';
    }
    $format = getSetting('date_format') ?: 'd/m/Y';
    return date($format, strtotime($date));
}

/**
 * Format time according to admin settings
 */
function formatTime($time)
{
    if (empty($time)) {
        return '';
    }
    $format = getSetting('time_format') == '24' ? 'H:i' : 'h:i A';
    return date($format, strtotime($time));
}

/**
 * Format date and time together
 */
function formatDateTime($datetime)
{
    if (empty($datetime) || $datetime === '0000-00-00 00:00:00') {
        return '';
    }
    return formatDate($datetime) . ' ' . formatTime($datetime);
}

function getCategoryIcon($name)
{
    $icons = [
        'beauty' => 'fa-scissors',
        'salon' => 'fa-scissors',
        'health' => 'fa-medkit',
        'medical' => 'fa-user-md',
        'legal' => 'fa-gavel',
        'consulting' => 'fa-briefcase',
        'fitness' => 'fa-heartbeat',
        'spa' => 'fa-leaf',
        'education' => 'fa-graduation-cap',
        'automotive' => 'fa-car',
        'cleaning' => 'fa-trash'
    ];

    $name = strtolower($name);
    foreach ($icons as $key => $icon) {
        if (strpos($name, $key) !== false) {
            return $icon;
        }
    }

    return 'fa-th-large'; // Default icon
}

/**
 * Format price with system currency
 */
function formatPrice($price)
{
    $currency = getSetting('currency') ?: '$';
    return $currency . number_format($price, 2);
}

function slugify($text)
{
    // Replace non letter or digits by -
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    // Transliterate
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    // Remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);
    // Trim
    $text = trim($text, '-');
    // Remove duplicate -
    $text = preg_replace('~-+~', '-', $text);
    // Lowercase
    $text = strtolower($text);

    if (empty($text)) {
        return 'n-a';
    }

    return $text;
}

function csrfTokenInput()
{
    return '<input type="hidden" name="csrf_token" value="' . ($_SESSION['csrf_token'] ?? '') . '">';
}
?>