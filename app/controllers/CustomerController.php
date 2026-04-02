<?php

class CustomerController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        // Ensure user is logged in and is a customer
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }
    }

    public function profile()
    {
        $userModel = new User();
        $userId = $_SESSION['user_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $currentProfile = $userModel->getCustomerProfile($userId);
            $avatarPath = $currentProfile['avatar']; // Default to current

            // Handle Avatar Upload
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $targetDir = "assets/uploads/avatars/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                $fileExtension = strtolower(pathinfo($_FILES["avatar"]["name"], PATHINFO_EXTENSION));
                $newFileName = "avatar_cust_" . $userId . "_" . time() . "." . $fileExtension;
                $targetFile = $targetDir . $newFileName;

                // Validate file type
                $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
                if (in_array($fileExtension, $allowedTypes)) {
                    if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $targetFile)) {
                        $avatarPath = $targetFile;
                    }
                }
            }

            $fullName = trim(($_POST['first_name'] ?? '') . ' ' . ($_POST['last_name'] ?? ''));
            
            $data = [
                'full_name' => $fullName,
                'first_name' => $_POST['first_name'],
                'last_name' => $_POST['last_name'],
                'mobile_number' => $_POST['mobile_number'],
                'age' => $_POST['age'],
                'gender' => $_POST['gender'],
                'address' => $_POST['address'],
                'city' => $_POST['city'],
                'pincode' => $_POST['pincode'],
                'avatar' => $avatarPath
            ];

            if ($userModel->updateCustomerProfile($userId, $data)) {
                $_SESSION['full_name'] = $fullName;
                $_SESSION['success'] = "Profile updated successfully!";
            } else {
                $_SESSION['error'] = "Failed to update profile.";
            }
            header('Location: ' . BASE_URL . '/customer/profile');
            exit();
        }

        $profile = $userModel->getCustomerProfile($userId);

        // Fetch Stats for Profile Dashboard
        $stats = [];
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE customer_id = ?");
        $stmt->execute([$userId]);
        $stats['total_bookings'] = $stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE customer_id = ? AND appointment_date >= CURDATE() AND status != 'cancelled'");
        $stmt->execute([$userId]);
        $stats['upcoming_bookings'] = $stmt->fetchColumn();

        // Calculate Profile Completion %
        $totalFields = 8; // full_name, first_name, last_name, mobile_number, age, gender, address, city, pincode (let's count main ones)
        $filledFields = 0;
        $fieldsToTrack = ['full_name', 'first_name', 'last_name', 'mobile_number', 'age', 'gender', 'address', 'city', 'pincode'];
        foreach ($fieldsToTrack as $f) {
            if (!empty($profile[$f]))
                $filledFields++;
        }
        $stats['completion_percent'] = round(($filledFields / count($fieldsToTrack)) * 100);

        $this->view('customer/profile', [
            'profile' => $profile,
            'stats' => $stats
        ]);
    }

    public function bookings()
    {
        $userId = $_SESSION['user_id'];
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
        $limit = 5;
        $offset = ($page - 1) * $limit;

        require_once 'app/models/Appointment.php';
        $appointmentModel = new Appointment();

        // Base query conditions
        $where = "WHERE a.customer_id = ?";
        $params = [$userId];

        // Apply filters
        if ($filter === 'today') {
            $where .= " AND a.appointment_date = CURDATE()";
        } elseif ($filter === 'upcoming') {
            $where .= " AND a.appointment_date > CURDATE() AND a.status != 'cancelled'";
        } elseif ($filter === 'completed') {
            $where .= " AND a.status = 'completed'";
        }

        // Get total count for filtered results
        $countQuery = "SELECT COUNT(*) FROM appointments a " . $where;
        $countStmt = $this->db->prepare($countQuery);
        $countStmt->execute($params);
        $totalBookings = (int) $countStmt->fetchColumn();
        $totalPages = ceil($totalBookings / $limit);

        // Fetch appointments for this customer with pagination and filter
        $query = "SELECT a.*, s.service_name, u.full_name as provider_name, p.business_name
                  FROM appointments a
                  JOIN services s ON a.service_id = s.id
                  JOIN users u ON a.provider_id = u.id
                  JOIN provider_profiles p ON u.id = p.user_id
                  " . $where . "
                  ORDER BY 
                    CASE 
                        WHEN a.appointment_date = CURDATE() THEN 1
                        WHEN a.appointment_date > CURDATE() THEN 2
                        ELSE 3
                    END ASC,
                    a.appointment_date ASC,
                    a.start_time ASC
                  LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Attach review info to each completed booking
        require_once 'app/models/Review.php';
        $reviewModel = new Review();
        foreach ($bookings as &$b) {
            if ($b['status'] === 'completed') {
                $b['review'] = $reviewModel->getByAppointmentId($b['id'], $userId);
            } else {
                $b['review'] = null;
            }
        }
        unset($b);

        $this->view('customer/bookings', [
            'bookings' => $bookings,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'activeFilter' => $filter
        ]);
    }

    public function cancelAppointment()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $appointmentId = $_POST['appointment_id'];
            $reason = trim($_POST['reason'] ?? '');
            $userId = $_SESSION['user_id'];

            require_once 'app/models/Appointment.php';
            $appointmentModel = new Appointment();
            $appointment = $appointmentModel->getByIdForCustomer($appointmentId, $userId);

            if (!$appointment) {
                $_SESSION['error'] = "Appointment not found.";
                header('Location: ' . BASE_URL . '/customer/bookings');
                exit();
            }

            // Check Cancellation Policy
            $stmt = $this->db->prepare("SELECT refund_policy FROM provider_settings WHERE provider_id = ?");
            $stmt->execute([$appointment['provider_id']]);
            $settings = $stmt->fetch(PDO::FETCH_ASSOC);
            $refundPolicy = $settings['refund_policy'] ?? 'standard';

            // STRIKT POLICY BLOCK:
            // For 'strict' policies, we block cancellation within 24 hours.
            // For 'standard' or 'flexible', we always allow cancellation (handled by PaymentController's refund tiers).
            if ($refundPolicy === 'strict') {
                $apptDatetime = strtotime($appointment['appointment_date'] . ' ' . $appointment['start_time']);
                $hoursRemaining = ($apptDatetime - time()) / 3600;

                if ($hoursRemaining < 24 && $appointment['status'] !== 'cancelled') {
                    $_SESSION['error'] = "Cancellation failed. This provider has a strict policy and requires at least 24 hours notice. Please contact them directly.";
                    header('Location: ' . BASE_URL . '/customer/bookings');
                    exit();
                }
            }

            if ($appointmentModel->cancel($appointmentId, $userId, $reason, 'customer')) {

                // Fetch full details for notifications + email
                $stmt = $this->db->prepare(
                    "SELECT a.id, a.provider_id, a.appointment_date, a.start_time,
                            s.service_name,
                            u_cust.full_name as customer_name, u_cust.email as customer_email,
                            p.business_name
                     FROM appointments a
                     JOIN services s ON a.service_id = s.id
                     JOIN users u_cust ON a.customer_id = u_cust.id
                     JOIN provider_profiles p ON a.provider_id = p.user_id
                     WHERE a.id = ?"
                );
                $stmt->execute([$appointmentId]);
                $details = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($details) {
                    // --- TIME-BASED AUTOMATED REFUND ON CANCELLATION ---
                    require_once 'app/controllers/PaymentController.php';
                    $paymentController = new PaymentController();
                    $refundResult = $paymentController->refundAdvance($appointmentId);

                    // Build refund info message for notifications
                    $refundMsg = '';
                    if ($refundResult['success']) {
                        $refundAmount = $refundResult['refund_amount'] ?? 0;
                        $policy = $refundResult['policy_applied'] ?? 'none';
                        if ($refundAmount > 0) {
                            $currency = getSetting('currency') ?: '₹';
                            $refundMsg = " Refund of {$currency}{$refundAmount} processed ({$policy} refund policy).";
                        } else {
                            $refundMsg = ' No refund applies per provider\'s cancellation policy (less than 24h notice).';
                        }
                    }

                    // --- Notify Provider ---
                    require_once 'app/models/Notification.php';
                    $notifModel = new Notification();
                    $msg = $details['customer_name'] . ' has cancelled their appointment for ' . $details['service_name'] . '.';
                    if ($reason)
                        $msg .= ' Reason: ' . $reason;
                    if ($refundMsg)
                        $msg .= $refundMsg;

                    $notifModel->create(
                        $details['provider_id'],
                        'Appointment Cancelled',
                        $msg,
                        'danger',
                        'provider/calendar'
                    );

                    // --- Notify Customer ---
                    $custMsg = 'Your appointment for ' . $details['service_name'] . ' at ' . $details['business_name'] . ' has been cancelled.';
                    if ($refundMsg) $custMsg .= $refundMsg;

                    $notifModel->create(
                        $userId,
                        'Booking Cancelled',
                        $custMsg,
                        'info',
                        'customer/bookings'
                    );

                    // --- Send cancellation email to customer ---
                    try {
                        require_once 'app/services/MailService.php';
                        require_once 'app/services/InvoiceService.php';
                        
                        $mailer = new MailService();
                        $invoiceService = new InvoiceService();
                        
                        $templateType = 'booking_cancelled'; // Always 'booking_cancelled' for this function

                        $attachment = [
                            'data' => $invoiceService->generateInvoice($appointmentId, false),
                            'filename' => "Cancellation_Notice_TB_{$appointmentId}.pdf",
                        ];

                        $emailData = [
                            'name' => $details['customer_name'], // For general use in templates
                            'full_name' => $details['customer_name'],
                            'customer_name' => $details['customer_name'],
                            'service_name' => $details['service_name'],
                            'date' => date('d M, Y', strtotime($details['appointment_date'])),
                            'appointment_date' => date('D, M d Y', strtotime($details['appointment_date'])),
                            'time' => date('h:i A', strtotime($details['start_time'])),
                            'appointment_time' => date('h:i A', strtotime($details['start_time'])),
                            'business_name' => $details['business_name'],
                            'reason' => $reason ?: 'No reason provided',
                            'cancelled_by' => 'You (Customer)',
                            'refund_status' => $refundMsg ?: 'N/A',
                            'appointment_link' => url('/customer/bookings') // Assuming url() helper exists
                        ];
                        $mailer->sendTemplate($templateType, $details['customer_email'], $emailData, $attachment);
                    } catch (\Throwable $e) {
                        error_log('Cancel email error: ' . $e->getMessage());
                    }
                }

                $_SESSION['success'] = 'Appointment cancelled successfully.' . ($refundMsg ?? '');
            } else {
                $_SESSION['error'] = 'Failed to cancel appointment.';
            }
            header('Location: ' . BASE_URL . '/customer/bookings');
            exit();
        }
    }

    public function addReview()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $userId = $_SESSION['user_id'];
            require_once 'app/models/Review.php';
            $reviewModel = new Review();

            $data = [
                'appointment_id' => $_POST['appointment_id'],
                'provider_id' => $_POST['provider_id'],
                'customer_id' => $userId,
                'service_id' => $_POST['service_id'],
                'rating' => $_POST['rating'],
                'review_text' => trim($_POST['review_text']),
                'status' => 'approved' // Auto-approve for now
            ];

            if ($reviewModel->create($data)) {
                // Update service stats (optional if we calculate live)
                $_SESSION['success'] = "Review submitted successfully! Thank you.";
            } else {
                $_SESSION['error'] = "Failed to submit review.";
            }
            header('Location: ' . BASE_URL . '/customer/bookings');
            exit();
        }
    }

    public function appointmentDetails($id)
    {
        require_once 'app/models/Appointment.php';
        $appointmentModel = new Appointment();
        $appointment = $appointmentModel->getByIdForCustomer($id, $_SESSION['user_id']);

        if (!$appointment) {
            echo json_encode(['error' => 'Appointment not found.']);
            exit();
        }

        header('Content-Type: application/json');
        echo json_encode($appointment);
    }

    public function downloadInvoice($appointmentId)
    {
        require_once 'app/services/InvoiceService.php';
        $invoiceService = new InvoiceService();

        // Ensure the appointment belongs to the logged-in user
        require_once 'app/models/Appointment.php';
        $appointmentModel = new Appointment();
        $appointment = $appointmentModel->getByIdForCustomer($appointmentId, $_SESSION['user_id']);

        if (!$appointment) {
            $_SESSION['error'] = "Invoice not found or access denied.";
            header('Location: ' . BASE_URL . '/customer/bookings');
            exit();
        }

        $invoiceService->generateInvoice($appointmentId, true);
    }

    public function getReview($appointmentId)
    {
        require_once 'app/models/Review.php';
        $reviewModel = new Review();
        $review = $reviewModel->getByAppointmentId($appointmentId, $_SESSION['user_id']);

        header('Content-Type: application/json');
        echo json_encode($review ?: ['error' => 'No review found']);
        exit();
    }
}
