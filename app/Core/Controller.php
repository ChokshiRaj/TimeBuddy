<?php
class Controller
{
    /** @var PDO|null */
    protected $db;

    public function __construct()
    {
        // Database is automatically loaded by the index.php autoloader
        $database = new Database();
        $this->db = $database->getConnection();

        // Initialize session if not started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Generate CSRF token if not exists
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    protected function generateCsrfToken()
    {
        return $_SESSION['csrf_token'];
    }

    protected function validateCsrfToken($token = null)
    {
        if ($token === null) {
            $token = $_POST['csrf_token'] ?? '';
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    protected function handleCsrfFailure()
    {
        $_SESSION['error'] = "Security validation failed. Please try again.";
        $redirect = $_SERVER['HTTP_REFERER'] ?? BASE_URL;
        header('Location: ' . $redirect);
        exit();
    }

    protected function csrfTokenInput()
    {
        return '<input type="hidden" name="csrf_token" value="' . $this->generateCsrfToken() . '">';
    }

    // Helper to load views with data
    public function view($view, $data = [])
    {
        extract($data);
        if (file_exists('app/views/' . $view . '.php')) {
            require_once 'app/views/' . $view . '.php';
        } else {
            die("View $view not found.");
        }
    }

    protected function uploadAndResizeImage($fileInfo, $targetFilePath, $maxWidth = 1200, $maxHeight = 800)
    {
        $imageInfo = @getimagesize($fileInfo['tmp_name']);
        if (!$imageInfo) {
            return move_uploaded_file($fileInfo['tmp_name'], $targetFilePath);
        }

        list($origWidth, $origHeight, $type) = $imageInfo;

        $ratio = min($maxWidth / $origWidth, $maxHeight / $origHeight);

        // If the image is smaller than max size or GD extension is missing, just move it directly
        if ($ratio >= 1 || !function_exists('imagecreatetruecolor')) {
            return move_uploaded_file($fileInfo['tmp_name'], $targetFilePath);
        }

        $newWidth = round($origWidth * $ratio);
        $newHeight = round($origHeight * $ratio);

        $thumb = imagecreatetruecolor($newWidth, $newHeight);

        switch ($type) {
            case IMAGETYPE_JPEG:
                $source = imagecreatefromjpeg($fileInfo['tmp_name']);
                break;
            case IMAGETYPE_PNG:
                $source = imagecreatefrompng($fileInfo['tmp_name']);
                imagealphablending($thumb, false);
                imagesavealpha($thumb, true);
                break;
            case IMAGETYPE_WEBP:
                $source = imagecreatefromwebp($fileInfo['tmp_name']);
                imagealphablending($thumb, false);
                imagesavealpha($thumb, true);
                break;
            default:
                return move_uploaded_file($fileInfo['tmp_name'], $targetFilePath);
        }

        imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

        $result = false;
        switch ($type) {
            case IMAGETYPE_JPEG:
                $result = imagejpeg($thumb, $targetFilePath, 90);
                break;
            case IMAGETYPE_PNG:
                $result = imagepng($thumb, $targetFilePath, 8);
                break;
            case IMAGETYPE_WEBP:
                $result = imagewebp($thumb, $targetFilePath, 90);
                break;
        }

        return $result;
    }
}