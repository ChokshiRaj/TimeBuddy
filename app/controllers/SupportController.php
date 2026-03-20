<?php

class SupportController extends Controller {

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        require_once 'app/models/User.php';
        $userModel = new User();
        $user = $userModel->getUserById($_SESSION['user_id']);

        $this->view('support/contact', ['user' => $user]);
    }

    public function submit() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            require_once 'app/models/SupportMessage.php';
            $supportModel = new SupportMessage();
            
            $userId = $_SESSION['user_id'];
            $name = $_POST['name'];
            $email = $_POST['email'];
            $message = $_POST['message'];

            if ($supportModel->createMessage($userId, $name, $email, $message)) {
                $role = $_SESSION['role'];
                if ($role == 'provider') {
                    header('Location: ' . BASE_URL . '/provider/dashboard?success=support_sent');
                } else {
                    header('Location: ' . BASE_URL . '/customer/profile?success=support_sent');
                }
                exit();
            } else {
                header('Location: ' . BASE_URL . '/support?error=submit_failed');
                exit();
            }
        }
    }

    public function admin() {
        if ($_SESSION['role'] !== 'admin') {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        require_once 'app/models/SupportMessage.php';
        $supportModel = new SupportMessage();
        $messages = $supportModel->getAllMessages();

        $this->view('admin/support_messages', ['messages' => $messages]);
    }

    public function viewMessage($id) {
        if ($_SESSION['role'] !== 'admin') {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        require_once 'app/models/SupportMessage.php';
        $supportModel = new SupportMessage();
        
        $message = $supportModel->getMessageById($id);
        
        if (!$message) {
            header('Location: ' . BASE_URL . '/support/admin?error=not_found');
            exit();
        }

        // Mark as read when admin views it
        if ($message['status'] == 'new') {
            $supportModel->markAsRead($id);
            $message['status'] = 'read';
        }

        $this->view('admin/support_message_detail', ['message' => $message]);
    }

    public function reply() {
        if ($_SESSION['role'] !== 'admin') {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $messageId = $_POST['message_id'];
            $email = $_POST['email'];
            $subject = $_POST['subject'];
            $replyBody = $_POST['reply_body'];

            // Send Email using MailService
            require_once 'app/services/MailService.php';
            $mailService = new MailService();
            // Assuming custom_mail template is available as seen in AdminController
            $mailService->sendTemplate('custom_mail', $email, [
                'subject' => $subject,
                'message' => nl2br(htmlspecialchars($replyBody)),
                'provider_name' => 'Admin Support',
                'dashboard_url' => url('/'),
                'site_name' => getSetting('site_name'),
                'year' => date('Y')
            ]);

            require_once 'app/models/SupportMessage.php';
            $supportModel = new SupportMessage();
            $supportModel->markAsReplied($messageId);

            header('Location: ' . BASE_URL . '/support/viewMessage/' . $messageId . '?success=replied');
            exit();
        }
    }
}
