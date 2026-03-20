<?php

class NotificationController extends Controller
{
    protected $notificationModel;

    public function __construct()
    {
        parent::__construct();
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        // Load model once in constructor
        require_once 'app/models/Notification.php';
        $this->notificationModel = new Notification();
    }

    public function markAllRead()
    {
        $this->notificationModel->markAllAsRead($_SESSION['user_id']);

        $role = $_SESSION['role'] ?? 'customer';
        if ($role === 'admin') {
            $fallback = BASE_URL . '/admin/dashboard';
        } elseif ($role === 'provider') {
            $fallback = BASE_URL . '/provider/dashboard';
        } else {
            $fallback = BASE_URL . '/customer/bookings';
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? $fallback;
        header('Location: ' . $referer);
        exit();
    }

    public function markAllReadAjax()
    {
        $this->notificationModel->markAllAsRead($_SESSION['user_id']);

        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit();
    }

    public function markAsRead($id)
    {
        if (!$id) {
            header('Location: ' . BASE_URL . '/');
            exit();
        }

        $this->notificationModel->markAsRead($id, $_SESSION['user_id']);

        // If called via AJAX (fetch), just return JSON success
        if ($this->isAjax()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit();
        }

        // Otherwise do the redirect flow (regular <a> click fallback)
        if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {
            header('Location: ' . $_GET['redirect']);
            exit();
        }

        $role = $_SESSION['role'] ?? 'customer';
        if ($role === 'admin') {
            $fallback = BASE_URL . '/admin/dashboard';
        } elseif ($role === 'provider') {
            $fallback = BASE_URL . '/provider/dashboard';
        } else {
            $fallback = BASE_URL . '/customer/bookings';
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? $fallback;
        header('Location: ' . $referer);
        exit();
    }

    private function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    public function getCount()
    {
        $count = $this->notificationModel->getUnreadCount($_SESSION['user_id']);

        header('Content-Type: application/json');
        echo json_encode(['unread_count' => (int) $count]);
        exit();
    }

    public function getLatest()
    {
        $notifications = $this->notificationModel->getUnread($_SESSION['user_id']);
        $count = count($notifications);

        header('Content-Type: application/json');
        echo json_encode([
            'unread_count' => (int) $count,
            'notifications' => $notifications
        ]);
        exit();
    }
}
