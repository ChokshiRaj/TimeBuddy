<?php
class AuthController extends Controller
{

    public function index()
    {
        $this->view('auth/login');
    }
    public function login()
    {
        $this->view('auth/login');
    }
    public function registerCustomer()
    {
        $this->view('auth/register_customer');
    }
    public function registerProvider()
    {
        $categoryModel = new Category();
        $this->view('auth/register_provider', ['categories' => $categoryModel->getAll()]);
    }

    public function joinAsProvider()
    {
        $this->view('auth/provider_landing');
    }

    public function googleLogin()
    {
        $googleService = new GoogleService();
        header('Location: ' . $googleService->getLoginUrl());
        exit();
    }


    public function googleCallback()
    {
        if (isset($_GET['code'])) {
            try {
                $googleService = new GoogleService();
                $userInfo = $googleService->authenticate($_GET['code']);

                if ($userInfo) {
                    $userModel = new User();
                    $user = $userModel->findByEmail($userInfo->email);

                    if ($user) {
                        // Update google_id if not already set or link account
                        if (!$user['google_id']) {
                            $userModel->updateGoogleId($user['id'], $userInfo->id);
                        }
                    } else {
                        // Create new customer account via Google
                        $data = [
                            'full_name' => $userInfo->name,
                            'email' => $userInfo->email,
                            'password' => bin2hex(random_bytes(8)), // Random password for Google users
                            'role' => 'customer',
                            'google_id' => $userInfo->id,
                            'avatar' => $userInfo->picture
                        ];
                        if ($userModel->registerGoogle($data)) {
                            $user = $userModel->findByEmail($userInfo->email);
                        } else {
                            $_SESSION['login_error'] = "Failed to register via Google.";
                            header('Location: /TimeBuddy/auth/login');
                            exit();
                        }
                    }

                    // Redirection for suspended accounts is handled in redirectUser
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['status'] = $user['status'];
                    $_SESSION['full_name'] = $user['full_name'];
                    session_write_close();
                    $this->redirectUser($user['role'], $user['status']);
                } else {
                    $_SESSION['login_error'] = "Google authentication failed: No user info received.";
                    header('Location: /TimeBuddy/auth/login');
                    exit();
                }
            } catch (Exception $e) {
                $_SESSION['login_error'] = "Google authentication failed. Please try again or contact support.";
                header('Location: /TimeBuddy/auth/login');
                exit();
            }
        } else {
            header('Location: /TimeBuddy/auth/login');
            exit();
        }
    }
    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $password = trim($_POST['password']);
            if (empty($email) || empty($password)) {
                $_SESSION['login_error'] = "Both fields are required.";
                header('Location: /TimeBuddy/auth/login');
                exit();
            }
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            if ($user && password_verify($password, $user['password'])) {
                // Check if account is suspended
                // Allow suspended providers to login so they can view their profile/status
                // But we will handle redirection in the redirectUser method

                // Removed block on pending providers to allow status viewing

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['status'] = $user['status']; // Store status to handle restricted access
                $_SESSION['full_name'] = $user['full_name'];
                session_write_close();
                $this->redirectUser($user['role'], $user['status']);
            } else {
                $_SESSION['login_error'] = "Invalid email or password.";
                session_write_close(); // Close session before redirect
                header('Location: /TimeBuddy/auth/login');
                exit();
            }
        }
    }
    private function redirectUser($role, $status = 'active')
    {
        if ($role == 'admin') {
            header('Location: /TimeBuddy/admin/dashboard');
        } elseif ($role == 'provider') {
            if ($status == 'suspended') {
                header('Location: /TimeBuddy/provider/profile');
            } elseif ($status == 'rejected') {
                header('Location: /TimeBuddy/provider/resubmit');
            } elseif ($status == 'pending') {
                header('Location: /TimeBuddy/provider/awaitingApproval');
            } else {
                // Check if onboarded — fetch from DB if needed
                $db = (new Database())->getConnection();
                $stmt = $db->prepare("SELECT is_onboarded FROM provider_profiles WHERE user_id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $isOnboarded = $stmt->fetchColumn();

                if ($isOnboarded) {
                    header('Location: /TimeBuddy/provider/calendar');
                } else {
                    header('Location: /TimeBuddy/provider/dashboard');
                }
            }
        } else {
            header('Location: /TimeBuddy/booking/browse');
        }
        exit();
    }
    public function handleRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }

            $errors = [];
            $role = $_POST['role'] ?? 'customer';

            // Universal Validations
            if (empty(trim($_POST['full_name'])) || strlen(trim($_POST['full_name'])) < 3) {
                $errors['full_name'] = "Full name must be at least 3 characters.";
            }

            if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "Please enter a valid email address.";
            }

            if (empty($_POST['password']) || strlen($_POST['password']) < 6 || !preg_match('/[0-9]/', $_POST['password'])) {
                $errors['password'] = "Password must be at least 6 characters and contain at least one number.";
            }

            if ($_POST['password'] !== ($_POST['password_confirm'] ?? '')) {
                $errors['password_confirm'] = "Passwords do not match.";
            }

            // Role-Specific Validations
            if ($role === 'provider') {
                if (empty(trim($_POST['business_name']))) {
                    $errors['business_name'] = "Business name is required.";
                }
                if (empty($_POST['category_id'])) {
                    $errors['category_id'] = "Please select a business category.";
                }
                if (empty(trim($_POST['phone_number'])) || !preg_match('/^[0-9]{10}$/', trim($_POST['phone_number']))) {
                    $errors['phone_number'] = "Please enter a valid 10-digit phone number.";
                }
                if (empty(trim($_POST['address']))) {
                    $errors['address'] = "Business address is required.";
                }
                if (empty(trim($_POST['service_description'])) || strlen(trim($_POST['service_description'])) < 20) {
                    $errors['service_description'] = "Service description must be at least 20 characters.";
                }
                if (!isset($_POST['accept_terms'])) {
                    $errors['accept_terms'] = "You must accept the terms and conditions.";
                }
            }

            $userModel = new User();

            // Check if email exists
            if (!isset($errors['email']) && $userModel->findByEmail($_POST['email'])) {
                $errors['email'] = "This email is already registered.";
            }

            if (!empty($errors)) {
                $_SESSION['reg_errors'] = $errors;
                $_SESSION['old_input'] = $_POST;
                session_write_close();
                $redirect = ($role === 'provider') ? '/auth/registerProvider' : '/auth/registerCustomer';
                header('Location: /TimeBuddy' . $redirect);
                exit();
            }

            // Pass the entire $_POST array to the model
            // The model handles splitting data into 'users' and 'provider_profiles'
            if ($userModel->register($_POST)) {
                $mailService = new MailService();
                $emailData = [
                    'name' => $_POST['full_name'],
                    'site_name' => getSetting('site_name'),
                    'year' => date('Y'),
                    'login_url' => url('/auth/login')
                ];

                if ($_POST['role'] == 'provider') {
                    $mailService->sendTemplate('provider_pending', $_POST['email'], $emailData);

                    // NEW: Notify Admins about the new provider application
                    require_once 'app/models/Notification.php';
                    $notifModel = new Notification();
                    $admins = $userModel->getAllAdmins();
                    foreach ($admins as $admin) {
                        $notifModel->create(
                            $admin['id'],
                            'New Provider Application',
                            'A new provider, ' . $_POST['business_name'] . ', has registered and is awaiting approval.',
                            'provider_reg',
                            url('/admin/dashboard')
                        );
                    }
                } else {
                    $mailService->sendTemplate('customer_welcome', $_POST['email'], $emailData);
                }

                // AUTO-LOGIN: Fetch newly created user and start session
                $user = $userModel->findByEmail($_POST['email']);
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['status'] = $user['status'];
                    $_SESSION['full_name'] = $user['full_name'];
                    session_write_close();
                    $this->redirectUser($user['role'], $user['status']);
                }

                // Fallback (should not usually hit this)
                $_SESSION['reg_success'] = "Account created successfully! You can now login.";
                session_write_close();
                header('Location: /TimeBuddy/auth/login');
                exit();
            } else {
                // Failure: Redirect back with error
                $_SESSION['reg_error'] = "Registration failed due to a system error. Please try again.";

                // Redirect back to the correct page based on role
                if ($_POST['role'] == 'provider') {
                    session_write_close(); // Close session before redirect
                    header('Location: /TimeBuddy/auth/registerProvider');
                } else {
                    session_write_close(); // Close session before redirect
                    header('Location: /TimeBuddy/auth/registerCustomer');
                }
                exit();
            }
        }
    }

    public function checkEmailAvailability()
    {
        $email = filter_var($_GET['email'] ?? '', FILTER_VALIDATE_EMAIL);
        if (!$email) {
            echo json_encode(['available' => false, 'message' => 'Invalid email']);
            exit;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);
        echo json_encode(['available' => !$user]);
        exit;
    }
    public function logout()
    {
        session_destroy();
        session_write_close(); // Close session before redirect
        header('Location: /TimeBuddy/auth/login');
    }
    public function forgotPassword()
    {
        $this->view('auth/forgot_password');
    }
    public function resetPasswordForm()
    {
        $this->view('auth/reset_password');
    }
    public function forgotPasswordSuccess()
    {
        $this->view('auth/login', ['info_msg' => 'If that email is registered, you will receive a reset link shortly.']);
    }
    public function processForgotPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $userModel = new User();
            $user = $userModel->getUserByEmail($email);

            if ($user) {
                // 1. Generate a secure random token
                $token = bin2hex(random_bytes(32));
                $expires = date("Y-m-d H:i:s", strtotime('+1 hour'));

                // 2. Save token to database
                $userModel->updateResetToken($user['id'], $token, $expires);

                // 3. Send the Email automatically
                $mailService = new MailService();
                $mailService->sendTemplate('password_reset', $email, [
                    'name' => $user['full_name'],
                    'reset_link' => url("/auth/resetPasswordForm?token=" . $token),
                    'year' => date('Y')
                ]);
            }

            // Show success message even if email doesn't exist (for security)
            header('Location: ' . BASE_URL . '/auth/forgotPasswordSuccess');
            exit();
        }
    }

    public function updateNewPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $token = $_POST['token'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $userModel = new User();
            $user = $userModel->getUserByToken($token);

            if ($user && $userModel->resetPasswordByToken($token, $password, date('Y-m-d H:i:s'))) {

                // 2. Prepare the confirmation email
                $mailService = new MailService();
                $mailService->sendTemplate('password_changed', $user['email'], [
                    'name' => $user['full_name'],
                    'date' => date('M d, Y H:i'),
                    'login_link' => url("/auth/login"),
                    'year' => date('Y')
                ]);

                header('Location: ' . BASE_URL . '/auth/login?reset=success');
                exit();
            } else {
                die("Invalid or expired token.");
            }
        }
    }
}