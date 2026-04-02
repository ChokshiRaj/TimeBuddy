<?php

class ProviderController extends Controller
{

    public function __construct()
    {
        parent::__construct(); // Initialize database connection

        // Ensure only logged-in providers can access this controller
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        $currentAction = $_GET['url'] ?? '';
        $status = $_SESSION['status'] ?? 'active';

        // Strict Access Control based on Status
        if ($status === 'suspended') {
            $allowed = ['provider/profile', 'provider/updateProfile', 'provider/logout'];
            if (!in_array($currentAction, $allowed)) {
                header('Location: ' . BASE_URL . '/provider/profile');
                exit();
            }
        } elseif ($status === 'rejected') {
            $allowed = ['provider/resubmit', 'provider/handleResubmit', 'provider/logout'];
            if (!in_array($currentAction, $allowed)) {
                header('Location: ' . BASE_URL . '/provider/resubmit');
                exit();
            }
        } elseif ($status === 'pending') {
            $allowed = ['provider/awaitingApproval', 'provider/logout'];
            if (!in_array($currentAction, $allowed)) {
                header('Location: ' . BASE_URL . '/provider/awaitingApproval');
                exit();
            }
        }
    }

    public function dashboard()
    {
        $providerId = $_SESSION['user_id'];

        // --- NEW: Professional Onboarding Check ---
        $onboarding = $this->getOnboardingStatus($providerId);
        if (!$onboarding['is_onboarded']) {
            $data = ['onboarding' => $onboarding];
            $this->view('provider/onboarding_dashboard', $data);
            return;
        }

        $appointmentModel = new Appointment();
        $serviceModel = new Service();

        // Pagination for Payments
        $paymentPage = isset($_GET['pay_page']) ? (int)$_GET['pay_page'] : 1;
        $paymentLimit = 10;
        $paymentOffset = ($paymentPage - 1) * $paymentLimit;
        $totalPayments = $appointmentModel->getPaymentCount($providerId);
        $totalPaymentPages = ceil($totalPayments / $paymentLimit);

        $data = [
            'stats' => $appointmentModel->getProviderStats($providerId),
            'upcoming' => $appointmentModel->getDashboardAppointments($providerId, ['date_range' => 'today_upcoming']),
            'services' => $serviceModel->getAllByProvider($providerId),
            'services_count' => $serviceModel->countByProvider($providerId),
            'total_refunded' => $appointmentModel->getTotalRefunded($providerId),
            'status_distribution' => $appointmentModel->getStatusDistribution($providerId),
            'top_services' => $appointmentModel->getTopServices($providerId),
            'capacity' => $this->calculateCapacity($providerId, date('Y-m-d')),
            'monthly_trend' => $appointmentModel->getMonthlyEarningsTrend($providerId),
            'payments' => $appointmentModel->getPaymentHistory($providerId, $paymentLimit, $paymentOffset),
            'payment_pagination' => [
                'current_page' => $paymentPage,
                'total_pages' => $totalPaymentPages,
                'total_records' => $totalPayments
            ]
        ];

        $this->view('provider/dashboard', $data);
    }

    public function refund($id)
    {
        $providerId = $_SESSION['user_id'];

        $stmt = $this->db->prepare("SELECT p.id, a.provider_id FROM payments p JOIN appointments a ON p.appointment_id = a.id WHERE p.id = ?");
        $stmt->execute([$id]);
        $payment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$payment || $payment['provider_id'] != $providerId) {
            header('Location: ' . BASE_URL . '/provider/dashboard?error=access_denied');
            exit();
        }

        require_once 'app/controllers/PaymentController.php';
        $paymentController = new PaymentController();
        // Provider-initiated refund always gives 100% back to customer
        $result = $paymentController->refundByPaymentId($id, null, true);

        if ($result['success']) {
            $msg = urlencode($result['message'] ?? 'Refund processed.');
            header('Location: ' . BASE_URL . '/provider/dashboard?success=refunded&msg=' . $msg);
        } else {
            $err = urlencode($result['message'] ?? 'Refund failed.');
            header('Location: ' . BASE_URL . '/provider/dashboard?error=' . $err);
        }
        exit();
    }

    public function analytics()
    {
        $appointmentModel = new Appointment();
        $providerId = $_SESSION['user_id'];

        // ── Core Stats ──────────────────────────────────────────────────
        $stats            = $appointmentModel->getProviderStats($providerId);
        $monthly_analysis = $appointmentModel->getDetailedRevenueAnalysis($providerId);
        $service_stats    = $appointmentModel->getStatsByService($providerId);
        $total_refunded   = $appointmentModel->getTotalRefunded($providerId);
        $recent_payments  = $appointmentModel->getPaymentHistory($providerId, 100);

        // ── Cancellation Rate ────────────────────────────────────────────
        $stmtTotal = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE provider_id = ?");
        $stmtTotal->execute([$providerId]);
        $total_bookings = (int) $stmtTotal->fetchColumn();

        $stmtCancelled = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE provider_id = ? AND status = 'cancelled'");
        $stmtCancelled->execute([$providerId]);
        $total_cancelled = (int) $stmtCancelled->fetchColumn();

        $stmtCompleted = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE provider_id = ? AND status = 'completed'");
        $stmtCompleted->execute([$providerId]);
        $total_completed = (int) $stmtCompleted->fetchColumn();

        $cancellation_rate = $total_bookings > 0 ? round(($total_cancelled / $total_bookings) * 100, 1) : 0;
        $completion_rate   = $total_bookings > 0 ? round(($total_completed / $total_bookings) * 100, 1) : 0;

        // ── Average Rating ───────────────────────────────────────────────
        $stmtRating = $this->db->prepare("SELECT COALESCE(AVG(rating), 0), COUNT(*) FROM reviews WHERE provider_id = ? AND status = 'approved'");
        $stmtRating->execute([$providerId]);
        [$avg_rating, $total_reviews] = $stmtRating->fetch(PDO::FETCH_NUM);

        // ── Top Customers ────────────────────────────────────────────────
        $stmtTopClients = $this->db->prepare("
            SELECT u.full_name, COUNT(a.id) as visit_count, SUM(a.total_amount) as total_spent
            FROM appointments a
            JOIN users u ON a.customer_id = u.id
            WHERE a.provider_id = ? AND a.status = 'completed'
            GROUP BY a.customer_id
            ORDER BY total_spent DESC
            LIMIT 5
        ");
        $stmtTopClients->execute([$providerId]);
        $top_clients = $stmtTopClients->fetchAll(PDO::FETCH_ASSOC);

        // ── Peak Hours ───────────────────────────────────────────────────
        $stmtPeak = $this->db->prepare("
            SELECT HOUR(start_time) as hour, COUNT(*) as count
            FROM appointments
            WHERE provider_id = ?
            GROUP BY hour ORDER BY hour ASC
        ");
        $stmtPeak->execute([$providerId]);
        $peak_raw = $stmtPeak->fetchAll(PDO::FETCH_ASSOC);
        $peak_hours = array_fill(0, 24, 0);
        foreach ($peak_raw as $p) { $peak_hours[(int)$p['hour']] = (int)$p['count']; }

        // ── Day of Week Distribution ─────────────────────────────────────
        $stmtDow = $this->db->prepare("
            SELECT DAYNAME(appointment_date) as day_name, COUNT(*) as count
            FROM appointments WHERE provider_id = ? AND status = 'completed'
            GROUP BY DAYOFWEEK(appointment_date), day_name
            ORDER BY DAYOFWEEK(appointment_date) ASC
        ");
        $stmtDow->execute([$providerId]);
        $dow_raw = $stmtDow->fetchAll(PDO::FETCH_ASSOC);
        $days_of_week = ['Monday'=>0,'Tuesday'=>0,'Wednesday'=>0,'Thursday'=>0,'Friday'=>0,'Saturday'=>0,'Sunday'=>0];
        foreach ($dow_raw as $d) { $days_of_week[$d['day_name']] = (int)$d['count']; }

        // ── Status Distribution ──────────────────────────────────────────
        $stmtStatus = $this->db->prepare("
            SELECT status, COUNT(*) as count FROM appointments
            WHERE provider_id = ? GROUP BY status
        ");
        $stmtStatus->execute([$providerId]);
        $status_dist_raw = $stmtStatus->fetchAll(PDO::FETCH_ASSOC);
        $status_dist = [];
        foreach ($status_dist_raw as $s) { $status_dist[$s['status']] = (int)$s['count']; }

        $data = [
            'stats'             => $stats,
            'monthly_analysis'  => $monthly_analysis,
            'service_stats'     => $service_stats,
            'total_refunded'    => $total_refunded,
            'recent_payments'   => $recent_payments,
            'total_bookings'    => $total_bookings,
            'total_completed'   => $total_completed,
            'total_cancelled'   => $total_cancelled,
            'cancellation_rate' => $cancellation_rate,
            'completion_rate'   => $completion_rate,
            'avg_rating'        => round((float)$avg_rating, 1),
            'total_reviews'     => (int)$total_reviews,
            'top_clients'       => $top_clients,
            'peak_hours'        => array_values($peak_hours),
            'days_of_week'      => $days_of_week,
            'status_dist'       => $status_dist,
        ];

        $this->view('provider/analytics', $data);
    }

    public function downloadReport($type = 'earnings')
    {
        require_once 'app/services/ReportService.php';
        $reportService = new ReportService();
        $providerId = $_SESSION['user_id'];

        switch ($type) {
            case 'earnings':
                $reportService->providerEarnings($providerId);
                break;
            case 'appointments':
                $reportService->providerAppointments($providerId);
                break;
            case 'refunds':
                $reportService->providerRefunds($providerId);
                break;
            case 'performance':
                $reportService->providerServicePerformance($providerId);
                break;
            default:
                $reportService->providerEarnings($providerId);
        }
    }

    public function addService()
    {
        $userModel = new User();
        $profile = $userModel->getProfile($_SESSION['user_id']);

        $serviceModel = new Service();
        $data = [
            'category_id' => $profile['category_id'],
            'category_name' => $profile['category_name'],
            'modes' => $serviceModel->getAllModes()
        ];
        $this->view('provider/add_service', $data);
    }

    public function storeService()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $serviceModel = new Service();
            $userModel = new User();
            $profile = $userModel->getProfile($_SESSION['user_id']);

<<<<<<< HEAD
            // Basic Server-side Validation
            $name = trim($_POST['service_name'] ?? '');
            $duration = intval($_POST['duration'] ?? 0);
            $price = floatval($_POST['price'] ?? 0);

            if (strlen($name) < 3 || $duration <= 0 || $price <= 0) {
                header('Location: ' . BASE_URL . '/provider/addService?error=invalid_data');
=======
            $errors = [];
            $serviceName = trim($_POST['service_name']);
            $description = trim($_POST['description']);
            $duration = (int)$_POST['duration'];
            $price = (float)$_POST['price'];
            $contactPhone = trim($_POST['contact_phone']);
            $locationAddress = trim($_POST['location_address']);
            $bufferTime = (int)$_POST['buffer_time'];
            $maxAttendees = (int)$_POST['max_attendees'];

            // Validations
            if (empty($serviceName) || strlen($serviceName) < 3) {
                $errors['service_name'] = "Service name must be at least 3 characters.";
            }
            if ($duration <= 0) {
                $errors['duration'] = "Duration must be greater than 0.";
            }
            if ($price <= 0) {
                $errors['price'] = "Price must be greater than 0.";
            }
            if (empty($contactPhone) || !preg_match('/^[0-9+ ]{10,15}$/', $contactPhone)) {
                $errors['contact_phone'] = "Please enter a valid contact number (10 digits).";
            }
            if (empty($locationAddress)) {
                $errors['location_address'] = "Location address is required.";
            }
            if (empty($description) || strlen($description) < 20) {
                $errors['description'] = "Description must be at least 20 characters.";
            }
            if ($bufferTime < 0) {
                $errors['buffer_time'] = "Buffer time cannot be negative.";
            }
            if ($maxAttendees <= 0) {
                $errors['max_attendees'] = "Max attendees must be at least 1.";
            }
            if (empty($_FILES['service_image']['name'])) {
                $errors['service_image'] = "Main image is required.";
            }

            if (!empty($errors)) {
                $_SESSION['form_errors'] = $errors;
                $_SESSION['old_input'] = $_POST;
                header('Location: ' . BASE_URL . '/provider/addService');
>>>>>>> bdc669a8a5c332763ddbfa28175760f80e9763a1
                exit();
            }

            // Handle Image Uploads
<<<<<<< HEAD
            $imagePath = null;
            $imagePath2 = null;
            $imagePath3 = null;
            $targetDir = "assets/uploads/services/";
            if (!is_dir($targetDir))
                mkdir($targetDir, 0777, true);
=======
            $imagePath = null; $imagePath2 = null; $imagePath3 = null;
            $targetDir = "assets/uploads/services/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
>>>>>>> bdc669a8a5c332763ddbfa28175760f80e9763a1

            if (!empty($_FILES['service_image']['name'])) {
                $fileName = time() . '_1_' . basename($_FILES["service_image"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                if ($this->uploadAndResizeImage($_FILES["service_image"], $targetFilePath, 1200, 800)) { $imagePath = $targetFilePath; }
            }
            if (!empty($_FILES['service_image_2']['name'])) {
                $fileName = time() . '_2_' . basename($_FILES["service_image_2"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                if ($this->uploadAndResizeImage($_FILES["service_image_2"], $targetFilePath, 1200, 800)) { $imagePath2 = $targetFilePath; }
            }
            if (!empty($_FILES['service_image_3']['name'])) {
                $fileName = time() . '_3_' . basename($_FILES["service_image_3"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                if ($this->uploadAndResizeImage($_FILES["service_image_3"], $targetFilePath, 1200, 800)) { $imagePath3 = $targetFilePath; }
            }

            $data = [
                'provider_id' => $_SESSION['user_id'],
                'category_id' => $profile['category_id'],
                'service_mode_id' => $_POST['service_mode_id'],
                'service_name' => $serviceName,
                'description' => $description,
                'duration' => $duration,
                'price' => $price,
                'contact_phone' => $contactPhone,
                'location_address' => $locationAddress,
                'buffer_time' => $bufferTime,
                'max_attendees' => $maxAttendees,
                'status' => $_POST['status'],
                'image_path' => $imagePath,
                'image_path_2' => $imagePath2,
                'image_path_3' => $imagePath3
            ];

            if ($serviceModel->add($data)) {
                require_once 'app/models/Notification.php';
                $notifModel = new Notification();
                $admins = $userModel->getAllAdmins();
                foreach ($admins as $admin) {
                    $notifModel->create($admin['id'], 'New Service Added', $profile['business_name'] . ' has added a new service: ' . $data['service_name'], 'service_added', url('/admin/services'));
                }
                header('Location: ' . BASE_URL . '/provider/services?success=added');
                exit();
            }
        }
    }

    public function services()
    {
        $serviceModel = new Service();
        $this->view('provider/manage_services', ['services' => $serviceModel->getAllByProvider($_SESSION['user_id'])]);
    }

    public function toggleServiceStatus($id)
    {
        $this->db->prepare("UPDATE services SET status = IF(status='active', 'inactive', 'active') WHERE id = :id AND provider_id = :pid")->execute(['id' => $id, 'pid' => $_SESSION['user_id']]);
        header('Location: ' . BASE_URL . '/provider/services');
        exit();
    }

    public function editService($id)
    {
        $serviceModel = new Service();
        $userModel = new User();
        $profile = $userModel->getProfile($_SESSION['user_id']);
        $service = $serviceModel->getById($id, $_SESSION['user_id']);
        if (!$service) die("Service not found or unauthorized.");
        $this->view('provider/edit_service', ['service' => $service, 'category_name' => $profile['category_name'], 'modes' => $serviceModel->getAllModes()]);
    }

    public function updateService()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $serviceModel = new Service();
            $userModel = new User();
            $profile = $userModel->getProfile($_SESSION['user_id']);
            $id = $_POST['id'];

<<<<<<< HEAD
            // Basic Server-side Validation
            $name = trim($_POST['service_name'] ?? '');
            $duration = intval($_POST['duration'] ?? 0);
            $price = floatval($_POST['price'] ?? 0);

            if (strlen($name) < 3 || $duration <= 0 || $price <= 0) {
                header('Location: ' . BASE_URL . '/provider/editService/' . $id . '?error=invalid_data');
                exit();
            }

            // Handle Image Uploads if provided
            $imagePath = null;
            $imagePath2 = null;
            $imagePath3 = null;
=======
            $errors = [];
            $serviceName = trim($_POST['service_name']);
            $description = trim($_POST['description']);
            $duration = (int)$_POST['duration'];
            $price = (float)$_POST['price'];
            $contactPhone = trim($_POST['contact_phone']);
            $locationAddress = trim($_POST['location_address']);
            $bufferTime = (int)$_POST['buffer_time'];
            $maxAttendees = (int)$_POST['max_attendees'];

            if (empty($serviceName) || strlen($serviceName) < 3) $errors['service_name'] = "Service name must be at least 3 characters.";
            if ($duration <= 0) $errors['duration'] = "Duration must be greater than 0.";
            if ($price <= 0) $errors['price'] = "Price must be greater than 0.";
            if (empty($contactPhone) || !preg_match('/^[0-9+ ]{10,15}$/', $contactPhone)) $errors['contact_phone'] = "Please enter a valid contact number (10 digits).";
            if (empty($locationAddress)) $errors['location_address'] = "Location address is required.";
            if (empty($description) || strlen($description) < 20) $errors['description'] = "Description must be at least 20 characters.";
            if ($bufferTime < 0) $errors['buffer_time'] = "Buffer time cannot be negative.";
            if ($maxAttendees <= 0) $errors['max_attendees'] = "Max attendees must be at least 1.";

            if (!empty($errors)) {
                $_SESSION['form_errors'] = $errors;
                $_SESSION['old_input'] = $_POST;
                header('Location: ' . BASE_URL . '/provider/editService/' . $id);
                exit();
            }

            $imagePath = null; $imagePath2 = null; $imagePath3 = null;
>>>>>>> bdc669a8a5c332763ddbfa28175760f80e9763a1
            $targetDir = "assets/uploads/services/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

            if (!empty($_FILES['service_image']['name'])) {
                $fileName = time() . '_1_' . basename($_FILES["service_image"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                if ($this->uploadAndResizeImage($_FILES["service_image"], $targetFilePath, 1200, 800)) $imagePath = $targetFilePath;
            }
            if (!empty($_FILES['service_image_2']['name'])) {
                $fileName = time() . '_2_' . basename($_FILES["service_image_2"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                if ($this->uploadAndResizeImage($_FILES["service_image_2"], $targetFilePath, 1200, 800)) $imagePath2 = $targetFilePath;
            }
            if (!empty($_FILES['service_image_3']['name'])) {
                $fileName = time() . '_3_' . basename($_FILES["service_image_3"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                if ($this->uploadAndResizeImage($_FILES["service_image_3"], $targetFilePath, 1200, 800)) $imagePath3 = $targetFilePath;
            }

            $data = [
                'id' => $id, 'service_mode_id' => $_POST['service_mode_id'], 'service_name' => $serviceName, 'category_id' => $profile['category_id'],
                'duration' => $duration, 'price' => $price, 'contact_phone' => $contactPhone, 'location_address' => $locationAddress,
                'description' => $description, 'buffer_time' => $bufferTime, 'max_attendees' => $maxAttendees, 'status' => $_POST['status'],
                'provider_id' => $_SESSION['user_id'], 'image_path' => $imagePath, 'image_path_2' => $imagePath2, 'image_path_3' => $imagePath3
            ];

            if ($serviceModel->update($data)) {
                header('Location: ' . BASE_URL . '/provider/services?success=updated');
                exit();
            }
        }
    }

    public function deleteService($id)
    {
        $serviceModel = new Service();
        if ($serviceModel->delete($id, $_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/provider/services?success=deleted');
        } else {
            die("Error: Could not delete service.");
        }
        exit();
    }

    public function profile()
    {
        $userModel = new User();
        $serviceModel = new Service();
        $appointmentModel = new Appointment();

        $providerId = $_SESSION['user_id'];

        // Get total bookings count
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE provider_id = :pid");
        $stmt->execute(['pid' => $providerId]);
        $totalBookings = $stmt->fetchColumn();

        $data = [
            'profile' => $userModel->getProfile($providerId),
            'services_count' => $serviceModel->countByProvider($providerId),
            'total_bookings' => $totalBookings,
            'onboarding' => $this->getOnboardingStatus($providerId)
        ];
        $this->view('provider/profile', $data);
    }

    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = new User();
            $providerId = $_SESSION['user_id'];
            $currentProfile = $userModel->getProfile($providerId);

            $avatarPath = $currentProfile['avatar']; // Default to current

            // Handle Avatar Upload
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $targetDir = "assets/uploads/avatars/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                $fileExtension = strtolower(pathinfo($_FILES["avatar"]["name"], PATHINFO_EXTENSION));
                $newFileName = "avatar_" . $providerId . "_" . time() . "." . $fileExtension;
                $targetFile = $targetDir . $newFileName;

                // Validate file type
                $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
                if (in_array($fileExtension, $allowedTypes)) {
                    if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $targetFile)) {
                        $avatarPath = $targetFile;

                        // Optionally delete old file if it exists and isn't a default
                        if (!empty($currentProfile['avatar']) && file_exists($currentProfile['avatar'])) {
                            // unlink($currentProfile['avatar']); 
                        }
                    }
                }
            }

            $data = [
                'full_name' => trim($_POST['full_name']),
                'business_name' => trim($_POST['business_name']),
                'phone_number' => trim($_POST['phone_number']),
                'address' => trim($_POST['address']),
                'service_description' => trim($_POST['service_description']),
                'years_experience' => intval($_POST['years_experience'] ?? 0),
                'instagram_link' => trim($_POST['instagram_link']),
                'facebook_link' => trim($_POST['facebook_link']),
                'twitter_link' => trim($_POST['twitter_link']),
                'website_link' => trim($_POST['website_link']),
                'latitude' => $_POST['latitude'] ?? null,
                'longitude' => $_POST['longitude'] ?? null,
                'avatar' => $avatarPath
            ];

            // VALIDATION: Required fields for Launchpad Step 1
            if (empty($data['phone_number']) || empty($data['address']) || $data['years_experience'] <= 0) {
                header('Location: ' . BASE_URL . '/provider/profile?error=required_fields');
                exit();
            }

            if ($userModel->updateProfile($providerId, $data)) {
                $_SESSION['full_name'] = $data['full_name']; // Update session name too
                header('Location: ' . BASE_URL . '/provider/profile?success=1');
            } else {
                header('Location: ' . BASE_URL . '/provider/profile?error=1');
            }
            exit();
        }
    }

    public function calendar()
    {
        $serviceModel = new Service();
        $providerId = $_SESSION['user_id'];

        $data = [
            'services' => $serviceModel->getAllByProvider($providerId)
        ];

        $this->view('provider/calendar', $data);
    }

    public function getCalendarEvents()
    {
        $appointmentModel = new Appointment();
        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== 'all' ? $_GET['category_id'] : null;
        $serviceId = isset($_GET['service_id']) && $_GET['service_id'] !== 'all' ? $_GET['service_id'] : null;
        $status = isset($_GET['status']) ? $_GET['status'] : 'all';

        $appointments = $appointmentModel->getAllForProvider($_SESSION['user_id'], $categoryId, $serviceId, $status);

        $events = [];

        // Add appointment events
        foreach ($appointments as $app) {
            $events[] = [
                'id' => $app['id'],
                'title' => $app['service_name'] . ' - ' . $app['customer_name'],
                'start' => $app['date'] . ' ' . $app['time'],
                'end' => $app['date'] . ' ' . $app['end_time'],
                'extendedProps' => [
                    'customer' => $app['customer_name'],
                    'service_name' => $app['service_name'],
                    'phone' => $app['customer_phone'] ?? 'N/A',
                    'email' => $app['customer_email'],
                    'price' => $app['price'],
                    'status' => ucfirst($app['status']),
                    'cancellation_reason' => $app['cancellation_reason'],
                    'cancelled_by' => $app['cancelled_by'] ?? null
                ],
                'backgroundColor' => $this->getStatusColor($app['status']),
                'borderColor' => $this->getStatusColor($app['status']),
                'textColor' => '#ffffff'
            ];
        }

        // Add schedule-based events (days off and special dates)
        require_once 'app/models/Schedule.php';
        $scheduleModel = new Schedule($this->db);
        $providerId = $_SESSION['user_id'];

        // Get date range from request (FullCalendar sends start and end dates)
        $start = isset($_GET['start']) ? $_GET['start'] : date('Y-m-d');
        $end = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d', strtotime('+1 month'));

        // Add special dates (holidays, custom hours)
        $specialDates = $scheduleModel->getSpecialDates($providerId, $start, $end);
        foreach ($specialDates as $sd) {
            if (!$sd['is_available']) {
                // Day off / Holiday
                $events[] = [
                    'title' => 'OFF ' . ($sd['reason'] ?: 'Day Off'),
                    'start' => $sd['date'],
                    'allDay' => true,
                    'display' => 'background',
                    'backgroundColor' => '#fee2e2',
                    'borderColor' => '#ef4444',
                    'textColor' => '#991b1b',
                    'classNames' => ['day-off-event']
                ];
            } else {
                // Custom hours
                $events[] = [
                    'title' => 'CH ' . ($sd['reason'] ?: 'Custom Hours'),
                    'start' => $sd['date'],
                    'allDay' => true,
                    'display' => 'background',
                    'backgroundColor' => '#dbeafe',
                    'borderColor' => '#3b82f6',
                    'textColor' => '#1e40af',
                    'classNames' => ['custom-hours-event']
                ];
            }
        }

        // Get weekly schedule for break times and working hours
        $weeklySchedule = $scheduleModel->getWeeklySchedule($providerId);
        $daysMap = [
            'sunday' => 0,
            'monday' => 1,
            'tuesday' => 2,
            'wednesday' => 3,
            'thursday' => 4,
            'friday' => 5,
            'saturday' => 6
        ];

        // Generate events for the visible date range
        $currentDate = new DateTime($start);
        $endDate = new DateTime($end);

        while ($currentDate <= $endDate) {
            $dayOfWeek = strtolower($currentDate->format('l'));
            $dateStr = $currentDate->format('Y-m-d');

            // Find if there's a special date override for this specific day
            $specialDate = null;
            foreach ($specialDates as $sd) {
                if ($sd['date'] === $dateStr) {
                    $specialDate = $sd;
                    break;
                }
            }

            if ($specialDate) {
                // If it's Custom Hours, show the working boundaries for those hours
                if ($specialDate['is_available'] && $specialDate['start_time'] && $specialDate['end_time']) {
                    // Before custom hours (unavailable)
                    $events[] = [
                        'start' => $dateStr . ' 00:00:00',
                        'end' => $dateStr . ' ' . $specialDate['start_time'],
                        'display' => 'background',
                        'backgroundColor' => '#f9fafb',
                        'borderColor' => '#e5e7eb',
                        'classNames' => ['non-working-hours']
                    ];

                    // After custom hours (unavailable)
                    $events[] = [
                        'start' => $dateStr . ' ' . $specialDate['end_time'],
                        'end' => $dateStr . ' 23:59:59',
                        'display' => 'background',
                        'backgroundColor' => '#f9fafb',
                        'borderColor' => '#e5e7eb',
                        'classNames' => ['non-working-hours']
                    ];
                }
                // If it's a holiday (is_available = 0), the first loop already added a full-day background
            } else if (isset($weeklySchedule[$dayOfWeek])) {
                $daySchedule = $weeklySchedule[$dayOfWeek];

                // Check if this day is marked as unavailable
                if (!$daySchedule['is_available']) {
                    $events[] = [
                        'title' => 'Weekly Off',
                        'start' => $dateStr,
                        'allDay' => true,
                        'display' => 'background',
                        'backgroundColor' => '#f3f4f6',
                        'borderColor' => '#9ca3af',
                        'textColor' => '#6b7280',
                        'classNames' => ['weekly-off-event']
                    ];
                } else {
                    // Day is available - show working hours and breaks from weekly schedule

                    // Add break time as a blocking event
                    if ($daySchedule['break_start'] && $daySchedule['break_end']) {
                        $events[] = [
                            'title' => 'Break Time',
                            'start' => $dateStr . ' ' . $daySchedule['break_start'],
                            'end' => $dateStr . ' ' . $daySchedule['break_end'],
                            'display' => 'background',
                            'backgroundColor' => '#ffffffff',
                            'borderColor' => '#fbfbfbff',
                            'textColor' => '#92400e',
                            'classNames' => ['break-time-event']
                        ];
                    }

                    // Add working hours boundaries as background events
                    if ($daySchedule['start_time'] && $daySchedule['end_time']) {
                        // Before working hours (unavailable)
                        $events[] = [
                            'start' => $dateStr . ' 00:00:00',
                            'end' => $dateStr . ' ' . $daySchedule['start_time'],
                            'display' => 'background',
                            'backgroundColor' => '#f9fafb',
                            'borderColor' => '#e5e7eb',
                            'classNames' => ['non-working-hours']
                        ];

                        // After working hours (unavailable)
                        $events[] = [
                            'start' => $dateStr . ' ' . $daySchedule['end_time'],
                            'end' => $dateStr . ' 23:59:59',
                            'display' => 'background',
                            'backgroundColor' => '#f9fafb',
                            'borderColor' => '#e5e7eb',
                            'classNames' => ['non-working-hours']
                        ];
                    }
                }
            }

            $currentDate->modify('+1 day');
        }

        header('Content-Type: application/json');
        echo json_encode($events);
        exit();
    }

    private function getStatusColor($status)
    {
        switch ($status) {
            case 'pending':
                return '#f59e0b'; // Amber
            case 'confirmed':
                return '#3b82f6'; // Blue
            case 'completed':
                return '#10b981'; // Green
            case 'cancelled':
                return '#ef4444'; // Red
            case 'rescheduled':
                return '#8b5cf6'; // Purple
            default:
                return '#6b7280'; // Gray
        }
    }

    public function updateAppointmentStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => 'Security validation failed.']);
                exit();
            }

            $appointmentId = $_POST['appointment_id'];
            $newStatus = $_POST['status'];
            $reason = $_POST['reason'] ?? null;
            $providerId = $_SESSION['user_id'];

            // Time gate for completed status: prevent marking as completed BEFORE start time
            if ($newStatus === 'completed') {
                $stmt_check = $this->db->prepare("SELECT appointment_date, start_time FROM appointments WHERE id = ? AND provider_id = ?");
                $stmt_check->execute([$appointmentId, $providerId]);
                $app_data = $stmt_check->fetch(PDO::FETCH_ASSOC);

                if ($app_data) {
                    $appStart = strtotime($app_data['appointment_date'] . ' ' . $app_data['start_time']);
                    if (time() < $appStart) {
                        header('Content-Type: application/json');
                        echo json_encode([
                            'success' => false,
                            'error' => "This appointment hasn't started yet. You can only mark it as completed once it begins (" . date('h:i A', $appStart) . ")"
                        ]);
                        exit();
                    }
                }
            }

            if ($newStatus === 'cancelled') {
                if (empty($reason)) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'error' => 'Cancellation reason is required.']);
                    exit();
                }
                $stmt = $this->db->prepare("UPDATE appointments SET status = ?, cancellation_reason = ?, cancelled_by = 'provider' WHERE id = ? AND provider_id = ?");
                $result = $stmt->execute([$newStatus, $reason, $appointmentId, $providerId]);
            } else {
                $stmt = $this->db->prepare("UPDATE appointments SET status = ? WHERE id = ? AND provider_id = ?");
                $result = $stmt->execute([$newStatus, $appointmentId, $providerId]);
            }

            if ($result) {
                // Fetch appointment details for notification and email
                $stmt = $this->db->prepare("SELECT a.*, s.service_name, u_cust.email as customer_email, u_cust.full_name as customer_name,
                                           p.business_name, p.address as business_address, sm.name as mode_name
                                           FROM appointments a 
                                           JOIN services s ON a.service_id = s.id
                                           JOIN users u_cust ON a.customer_id = u_cust.id
                                           JOIN provider_profiles p ON a.provider_id = p.user_id
                                           LEFT JOIN service_modes sm ON a.selected_mode_id = sm.id
                                           WHERE a.id = ?");
                $stmt->execute([$appointmentId]);
                $details = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($details) {
                    require_once 'app/models/Notification.php';
                    $notifModel = new Notification();

                    $title = 'Appointment ' . ucfirst($newStatus);
                    $msg = 'Your appointment for ' . $details['service_name'] . ' with ' . $details['business_name'] . ' has been ' . $newStatus . '.';

                    if ($newStatus === 'cancelled' && $reason) {
                        $msg .= ' Reason: ' . $reason;
                    }

                    // Map status to notification type color
                    if (in_array($newStatus, ['confirmed', 'completed'])) {
                        $notifType = 'success';
                    } elseif ($newStatus === 'cancelled') {
                        $notifType = 'danger';
                    } else {
                        $notifType = 'info';
                    }

                    $notifModel->create(
                        $details['customer_id'],
                        $title,
                        $msg,
                        $notifType,
                        'customer/bookings'
                    );

                    // --- AUTOMATED REFUND on provider cancellation → always 100% back to customer ---
                    if ($newStatus === 'cancelled') {
                        require_once 'app/controllers/PaymentController.php';
                        $paymentController = new PaymentController();
                        $refundResult = $paymentController->refundAdvance($appointmentId, true); // cancelledByProvider = true

                        if ($refundResult['success'] && $refundResult['refund_amount'] > 0) {
                            $currency = getSetting('currency') ?: '₹';
                            $refundMsg = "Your advance payment of {$currency}" . number_format($refundResult['refund_amount'], 2) . " for {$details['service_name']} has been fully refunded.";
                            $notifModel->create(
                                $details['customer_id'],
                                "💸 Advance Payment Refunded",
                                $refundMsg,
                                'success',
                                '/customer/bookings'
                            );
                        }
                    }

                    // --- HANDLE REMAINING PAYMENT ON COMPLETION ---
                    if ($newStatus === 'completed' && isset($details['remaining_amount']) && $details['remaining_amount'] > 0) {
                        $remaining = $details['remaining_amount'];

                        // 1. Create a payment record for the settlement (typically offline at service)
                        $stmtPay = $this->db->prepare("INSERT INTO payments (appointment_id, customer_id, provider_id, amount, payment_type, payment_method, status, created_at) VALUES (?, ?, ?, ?, 'full', 'offline', 'completed', NOW())");
                        $stmtPay->execute([$appointmentId, $details['customer_id'], $details['provider_id'], $remaining]);

                        // 2. Update appointment financials
                        $stmtUpdateApp = $this->db->prepare("UPDATE appointments SET advance_paid = total_amount, remaining_amount = 0, payment_status = 'paid' WHERE id = ?");
                        $stmtUpdateApp->execute([$appointmentId]);
                    }

                    // Send Email to Customer
                    try {
                        require_once 'app/services/MailService.php';
                        require_once 'app/services/InvoiceService.php';

                        $mailService = new MailService();
                        $invoiceService = new InvoiceService();
                        $templateType = ($newStatus === 'confirmed') ? 'booking_confirmed' : (($newStatus === 'cancelled') ? 'booking_cancelled' : null);

                        if ($templateType) {
                            $attachment = [
                                'data' => $invoiceService->generateInvoice($appointmentId, false),
                                'filename' => ($newStatus === 'cancelled' ? "Cancellation_Notice" : "Invoice") . "_TB_{$appointmentId}.pdf",
                            ];

                            $emailData = [
                                'name' => $details['customer_name'],
                                'full_name' => $details['customer_name'],
                                'customer_name' => $details['customer_name'],
                                'service_name' => $details['service_name'],
                                'service_mode' => $details['mode_name'],
                                'address' => ($details['selected_mode_id'] == 2) ? $details['service_address'] : $details['business_address'],
                                'date' => date('d M, Y', strtotime($details['appointment_date'])),
                                'appointment_date' => date('D, M d Y', strtotime($details['appointment_date'])),
                                'time' => date('h:i A', strtotime($details['start_time'])),
                                'appointment_time' => date('h:i A', strtotime($details['start_time'])),
                                'business_name' => $details['business_name'],
                                'reason' => $reason ?: 'N/A',
                                'cancelled_by' => 'Provider (' . $details['business_name'] . ')',
                                'appointment_link' => url('/customer/bookings')
                            ];
                            $mailService->sendTemplate($templateType, $details['customer_email'], $emailData, $attachment);
                        }
                    } catch (Exception $e) {
                        error_log('Provider state change email error: ' . $e->getMessage());
                    }
                }

                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
            exit();
        }
    }

    // My Schedule - View and manage availability
    public function mySchedule()
    {
        require_once 'app/models/Schedule.php';
        $scheduleModel = new Schedule($this->db);
        $providerId = $_SESSION['user_id'];

        $data = [
            'weekly_schedule' => $scheduleModel->getWeeklySchedule($providerId),
            'special_dates' => $scheduleModel->getSpecialDates($providerId),
            'onboarding' => $this->getOnboardingStatus($providerId)
        ];

        $this->view('provider/my_schedule', $data);
    }

    // Save weekly schedule
    public function saveSchedule()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            require_once 'app/models/Schedule.php';
            $scheduleModel = new Schedule($this->db);
            $providerId = $_SESSION['user_id'];

            $scheduleData = $_POST['schedule'] ?? [];

            if ($scheduleModel->saveWeeklySchedule($providerId, $scheduleData)) {
                header('Location: ' . BASE_URL . '/provider/mySchedule?success=saved');
            } else {
                header('Location: ' . BASE_URL . '/provider/mySchedule?error=failed');
            }
            exit();
        }
    }

    // Add special date (holiday or custom hours)
    public function addSpecialDate()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            require_once 'app/models/Schedule.php';
            $scheduleModel = new Schedule($this->db);
            $providerId = $_SESSION['user_id'];

            $date = $_POST['date'];
            $is_available = isset($_POST['is_available']) ? 1 : 0;
            $start_time = $_POST['start_time'] ?? null;
            $end_time = $_POST['end_time'] ?? null;
            $reason = htmlspecialchars($_POST['reason'] ?? '');

            if ($scheduleModel->addSpecialDate($providerId, $date, $is_available, $start_time, $end_time, $reason)) {
                header('Location: ' . BASE_URL . '/provider/mySchedule?success=date_added');
            } else {
                header('Location: ' . BASE_URL . '/provider/mySchedule?error=date_failed');
            }
            exit();
        }
    }

    // Add vacation period (date range)
    public function addVacationPeriod()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            require_once 'app/models/Schedule.php';
            $scheduleModel = new Schedule($this->db);
            $providerId = $_SESSION['user_id'];

            $startDate = $_POST['start_date'];
            $endDate = $_POST['end_date'];
            $reason = htmlspecialchars($_POST['reason'] ?? 'Vacation');

            // Validate dates
            if (strtotime($endDate) < strtotime($startDate)) {
                header('Location: ' . BASE_URL . '/provider/mySchedule?error=invalid_dates');
                exit();
            }

            // Add each day in the range as a special date (day off)
            $currentDate = new DateTime($startDate);
            $endDateTime = new DateTime($endDate);
            $success = true;

            while ($currentDate <= $endDateTime) {
                $dateStr = $currentDate->format('Y-m-d');

                // Add as unavailable day (is_available = 0)
                if (!$scheduleModel->addSpecialDate($providerId, $dateStr, 0, null, null, $reason)) {
                    $success = false;
                }

                $currentDate->modify('+1 day');
            }

            if ($success) {
                header('Location: ' . BASE_URL . '/provider/mySchedule?success=vacation_added');
            } else {
                header('Location: ' . BASE_URL . '/provider/mySchedule?error=vacation_failed');
            }
            exit();
        }
    }


    // Delete special date
    public function deleteSpecialDate($id)
    {
        require_once 'app/models/Schedule.php';
        $scheduleModel = new Schedule($this->db);
        $providerId = $_SESSION['user_id'];

        if ($scheduleModel->deleteSpecialDate($id, $providerId)) {
            header('Location: ' . BASE_URL . '/provider/mySchedule?success=date_deleted');
        } else {
            header('Location: ' . BASE_URL . '/provider/mySchedule?error=delete_failed');
        }
        exit();
    }

    // ==================== REVIEWS & RATINGS ====================

    // View all reviews and ratings
    public function reviews()
    {
        require_once 'app/models/Review.php';
        require_once 'app/models/Service.php';
        $reviewModel = new Review();
        $serviceModel = new Service();
        $providerId = $_SESSION['user_id'];

        // Get service filter from query string
        $service_id = $_GET['service_id'] ?? 'all';

        $data = [
            'reviews' => $reviewModel->getProviderReviews($providerId, null, 'all', $service_id),
            'stats' => $reviewModel->getProviderStats($providerId),
            'featured' => $reviewModel->getFeaturedReviews($providerId),
            'services' => $serviceModel->getAllByProvider($providerId),
            'service_id' => $service_id
        ];

        $this->view('provider/reviews', $data);
    }



    // Toggle featured status for testimonials
    public function toggleFeaturedReview($reviewId)
    {
        require_once 'app/models/Review.php';
        $reviewModel = new Review();
        $providerId = $_SESSION['user_id'];

        if ($reviewModel->toggleFeatured($reviewId, $providerId)) {
            header('Location: ' . BASE_URL . '/provider/reviews?success=featured_updated');
        } else {
            header('Location: ' . BASE_URL . '/provider/reviews?error=featured_failed');
        }
        exit();
    }

    // ==================== PROVIDER SETTINGS ====================

    // Display the settings page
    public function settings()
    {
        require_once 'app/models/ProviderSetting.php';
        require_once 'app/models/AdvancePaymentOption.php';
        $settingsModel = new ProviderSetting();
        $optionModel = new AdvancePaymentOption();
        $providerId = $_SESSION['user_id'];

        $settings = $settingsModel->getByProvider($providerId);
        $advanceOptions = $optionModel->getAll();

        $this->view('provider/settings', [
            'settings' => $settings,
            'advanceOptions' => $advanceOptions,
            'onboarding' => $this->getOnboardingStatus($providerId)
        ]);
    }

    // Handle settings update
    public function updateSettings()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            require_once 'app/models/ProviderSetting.php';
            $settingsModel = new ProviderSetting();
            $providerId = $_SESSION['user_id'];

            // VALIDATION: Razorpay Keys mandatory for Step 2
            if (empty($_POST['razorpay_key_id']) || empty($_POST['razorpay_key_secret'])) {
                header('Location: ' . BASE_URL . '/provider/settings?error=keys_required');
                exit();
            }

            if ($settingsModel->update($providerId, $_POST)) {
                header('Location: ' . BASE_URL . '/provider/settings?success=settings_updated');
            } else {
                header('Location: ' . BASE_URL . '/provider/settings?error=update_failed');
            }
            exit();
        }
    }

    // ==================== CRM & CLIENT DIRECTORY ====================

    public function clients()
    {
        require_once 'app/models/CRM.php';
        $crmModel = new CRM();
        $clients = $crmModel->getProviderClients($_SESSION['user_id']);

        $this->view('provider/clients', ['clients' => $clients]);
    }

    public function clientProfile($id)
    {
        require_once 'app/models/CRM.php';
        $crmModel = new CRM();
        $profile = $crmModel->getClientProfile($_SESSION['user_id'], $id);

        if (!$profile) {
            header('Location: ' . BASE_URL . '/provider/clients?error=client_not_found');
            exit();
        }

        $this->view('provider/client_profile', ['profile' => $profile]);
    }

    public function addClientNote($clientId)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['note'])) {
            require_once 'app/models/CRM.php';
            $crmModel = new CRM();
            $crmModel->addNote($_SESSION['user_id'], $clientId, $_POST['note']);
            header('Location: ' . BASE_URL . '/provider/clientProfile/' . $clientId . '?success=note_added');
            exit();
        }
    }

    public function deleteClientNote($noteId, $clientId)
    {
        require_once 'app/models/CRM.php';
        $crmModel = new CRM();
        $crmModel->deleteNote($noteId, $_SESSION['user_id']);
        header('Location: ' . BASE_URL . '/provider/clientProfile/' . $clientId . '?success=note_deleted');
        exit();
    }

    public function viewAppointment($id)
    {
        $appointmentModel = new Appointment();
        $appointment = $appointmentModel->getByIdForProvider($id, $_SESSION['user_id']);

        if (!$appointment) {
            header('Location: ' . BASE_URL . '/provider/dashboard?error=not_found');
            exit();
        }

        // Derive the real payment status directly from the payments table
        // This fixes any stale `payment_status` in the appointments table
        $stmtPay = $this->db->prepare("
            SELECT id as payment_id, status, amount, payment_type, transaction_id
            FROM payments
            WHERE appointment_id = ?
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $stmtPay->execute([$id]);
        $paymentRecord = $stmtPay->fetch(PDO::FETCH_ASSOC);

        if ($paymentRecord) {
            if ($paymentRecord['status'] === 'refunded') {
                $appointment['payment_status'] = 'refunded';
            } elseif ($paymentRecord['status'] === 'completed') {
                // Has an advance payment completed — check if fully paid
                $remaining = (float) ($appointment['remaining_amount'] ?? 0);
                $appointment['payment_status'] = ($remaining <= 0) ? 'paid' : 'partially_paid';
            } else {
                // Payment record exists but is still pending (order created, not yet paid)
                $appointment['payment_status'] = 'unpaid';
            }
            $appointment['payment_record'] = $paymentRecord;
        } else {
            // No payment record at all — truly unpaid / pay at service
            $appointment['payment_status'] = 'unpaid';
            $appointment['payment_record'] = null;
        }

        $this->view('provider/view_appointment', ['appointment' => $appointment]);
    }

    public function downloadReportLegacy($type)
    {
        $providerId = $_SESSION['user_id'];
        $sections = [];
        $title = "";

        if ($type === 'today_agenda') {
            $today = date('Y-m-d');
            $title = "Your Daily Appointment - " . date('F j, Y');

            $query = "SELECT a.*, u.full_name as customer_name, u.email as customer_email, 
                             cp.mobile_number as customer_phone, s.service_name 
                      FROM appointments a
                      JOIN users u ON a.customer_id = u.id
                      LEFT JOIN customer_profiles cp ON u.id = cp.user_id
                      JOIN services s ON a.service_id = s.id
                      WHERE a.provider_id = ? AND a.appointment_date = ?
                      ORDER BY a.start_time ASC";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$providerId, $today]);
            $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $rows = [];
            foreach ($appointments as $a) {
                $contact = $a['customer_email'] . ($a['customer_phone'] ? "<br>" . $a['customer_phone'] : "");
                $rows[] = [
                    date('g:i A', strtotime($a['start_time'])),
                    $a['customer_name'],
                    $a['service_name'],
                    $contact,
                    ucfirst($a['status'])
                ];
            }

            $sections[] = [
                'title' => 'Scheduled Appointments for Today',
                'headers' => ['Time', 'Customer', 'Service', 'Contact Info', 'Status'],
                'rows' => !empty($rows) ? $rows : [['', 'No appointments for today', '', '', '']]
            ];
        } elseif ($type === 'services') {
            $title = "My Services Catalog Report";
            $serviceModel = new Service();
            $services = $serviceModel->getAllByProvider($providerId);

            $rows = [];
            foreach ($services as $s) {
                $stmt = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE service_id = ?");
                $stmt->execute([$s['id']]);
                $count = $stmt->fetchColumn();
                $rows[] = [$s['id'], $s['service_name'], $s['category_name'], $s['duration'] . " mins", formatPrice($s['price']), $s['status'], $count . " Bookings"];
            }

            $sections[] = [
                'title' => 'Self-Managed Service Inventory',
                'headers' => ['ID', 'Service Name', 'Category', 'Duration', 'Price', 'Status', 'Total Volume'],
                'rows' => $rows
            ];
        }

        $this->generatePDF($title, $sections, [], "provider_" . $type . "_report.pdf");
    }

    private function generatePDF($title, $sections_or_headers, $rows = [], $filename = 'report.pdf')
    {
        $sections = [];
        $isHeadersArray = is_array($sections_or_headers) && !empty($sections_or_headers) && !is_array($sections_or_headers[0]);

        if (is_string($sections_or_headers) || $isHeadersArray) {
            $sections[] = [
                'title'   => '',
                'headers' => is_string($sections_or_headers) ? [$sections_or_headers] : $sections_or_headers,
                'rows'    => $rows
            ];
        } else {
            $sections = $sections_or_headers;
        }

        $html = '<!DOCTYPE html><html><head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
            <style>
                body { font-family: "DejaVu Sans", sans-serif; color: #333; margin: 0; padding: 0; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #3b7d7a; padding-bottom: 10px; }
                .title { font-size: 24px; font-weight: bold; color: #1e293b; margin-bottom: 5px; }
                .date { font-size: 11px; color: #64748b; }
                .section { margin-top: 30px; }
                .section-header { font-size: 16px; font-weight: bold; color: #3b7d7a; margin-bottom: 10px; border-left: 4px solid #3b7d7a; padding-left: 10px; }
                table { width: 100%; border-collapse: collapse; margin-top: 5px; }
                th { background-color: #f8fafc; color: #3b7d7a; font-size: 11px; text-transform: uppercase; text-align: left; padding: 10px; border-bottom: 1px solid #e2e8f0; }
                td { padding: 10px; border-bottom: 1px solid #f1f5f9; font-size: 12px; vertical-align: top; }
                tr:nth-child(even) { background-color: #fafafa; }
                .footer { position: fixed; bottom: -20px; left: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; padding: 10px 0; border-top: 1px solid #f1f5f9; }
                .chart-img { max-width: 100%; height: auto; border: 1px solid #eee; border-radius: 8px; }
            </style></head><body>
            <div class="header">
                <div class="title">' . $title . '</div>
                <div class="date">Generated on: ' . date('Y-m-d H:i') . '</div>
            </div>';

        foreach ($sections as $section) {
            $html .= '<div class="section">';
            if (!empty($section['title'])) {
                $html .= '<div class="section-header">' . $section['title'] . '</div>';
            }
            if (isset($section['type']) && $section['type'] === 'chart') {
                $html .= '<div style="text-align:center;margin-top:20px;"><img class="chart-img" src="' . $section['url'] . '"></div>';
            } else {
                $html .= '<table><thead><tr>';
                foreach ($section['headers'] as $h) { $html .= '<th>' . $h . '</th>'; }
                $html .= '</tr></thead><tbody>';
                foreach ($section['rows'] as $row) {
                    $html .= '<tr>';
                    foreach ($row as $cell) { $html .= '<td>' . $cell . '</td>'; }
                    $html .= '</tr>';
                }
                $html .= '</tbody></table>';
            }
            $html .= '</div>';
        }

        $html .= '<div class="footer">TimeBuddy Provider Portal &copy; ' . date('Y') . '</div></body></html>';

        $dompdf = new \Dompdf\Dompdf();
        $options = $dompdf->getOptions();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf->setOptions($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($filename, ["Attachment" => true]);
        exit();
    }

    public function getCapacityData()
    {
        $date      = $_GET['date'] ?? date('Y-m-d');
        $serviceId = $_GET['service_id'] ?? null;
        $providerId = $_SESSION['user_id'];
        $data = $this->calculateCapacity($providerId, $date, $serviceId);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    private function calculateCapacity($providerId, $date, $serviceId = null)
    {
        $serviceModel     = new Service();
        $appointmentModel = new Appointment();

        if ($serviceId && $serviceId !== 'all') {
            $services = [$serviceModel->getById($serviceId, $providerId)];
            if (!$services[0]) $services = $serviceModel->getAllByProvider($providerId);
        } else {
            $services = $serviceModel->getAllByProvider($providerId);
        }

        $appointments = $appointmentModel->getByProviderAndDate($providerId, $date);
        $dayName = strtolower(date('l', strtotime($date)));

        $stmt = $this->db->prepare("SELECT * FROM provider_special_dates WHERE provider_id = :pid AND date = :date");
        $stmt->execute(['pid' => $providerId, 'date' => $date]);
        $special = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($special) {
            $isAvailable = (bool)$special['is_available'];
            $start = $special['start_time'];
            $end   = $special['end_time'];
            $breakStart = null; $breakEnd = null;
        } else {
            $stmt = $this->db->prepare("SELECT * FROM provider_schedules WHERE provider_id = :pid AND day_of_week = :day");
            $stmt->execute(['pid' => $providerId, 'day' => $dayName]);
            $schedule = $stmt->fetch(PDO::FETCH_ASSOC);
            $isAvailable = $schedule ? (bool)$schedule['is_available'] : false;
            $start      = $schedule['start_time'] ?? null;
            $end        = $schedule['end_time'] ?? null;
            $breakStart = $schedule['break_start'] ?? null;
            $breakEnd   = $schedule['break_end'] ?? null;
        }

        $capacityData = [
            'date'          => $date,
            'is_available'  => $isAvailable,
            'working_hours' => ($isAvailable && $start && $end) ? formatTime($start) . ' - ' . formatTime($end) : 'Off Day',
            'services'      => []
        ];

        if (!$isAvailable || !$start || !$end) {
            foreach ($services as $svc) {
                if (!$svc) continue;
                $capacityData['services'][] = ['id' => $svc['id'], 'name' => $svc['service_name'], 'total_slots' => 0, 'booked' => 0, 'available' => 0, 'occupancy' => 0, 'details' => []];
            }
            return $capacityData;
        }

        $workStart = strtotime($start);
        $workEnd   = strtotime($end);

        foreach ($services as $svc) {
            if (!$svc) continue;
            $duration = (int)$svc['duration'];
            if ($duration <= 0) $duration = 30;
            $buffer = (int)($svc['buffer_time'] ?? 0);

            $bookedSlots = [];
            foreach ($appointments as $app) {
                if ($app['service_id'] == $svc['id'] && in_array(strtolower($app['status']), ['pending', 'confirmed', 'completed'])) {
                    $bookedSlots[] = [
                        'id'        => $app['id'],
                        'customer'  => $app['customer_name'],
                        'start_raw' => $app['start_time'],
                        'end_raw'   => $app['end_time'],
                        'start'     => formatTime($app['start_time']),
                        'end'       => formatTime($app['end_time']),
                        'status'    => $app['status']
                    ];
                }
            }

            $timeline    = [];
            $currentTime = $workStart;

            while ($currentTime + ($duration * 60) <= $workEnd) {
                $slotStart = date('H:i:s', $currentTime);
                $slotEnd   = date('H:i:s', $currentTime + ($duration * 60));
                $isPast    = false;

                if ($date === date('Y-m-d')) {
                    if (strtotime($slotStart) < strtotime(date('H:i:s'))) {
                        $isPast = true;
                    }
                }

                $nextTime = $currentTime + ($duration + $buffer) * 60;
                $isBreak  = false;
                if ($breakStart && $breakEnd) {
                    $bStart = strtotime($breakStart);
                    $bEnd   = strtotime($breakEnd);
                    if (!($currentTime + ($duration * 60) <= $bStart || $currentTime >= $bEnd)) {
                        $isBreak  = true;
                        $nextTime = $bEnd;
                    }
                }

                if (!$isPast) {
                    $booking = null;
                    foreach ($bookedSlots as $bs) {
                        if (!($currentTime + ($duration * 60) <= strtotime($bs['start_raw']) || $currentTime >= strtotime($bs['end_raw']))) {
                            $booking = $bs; break;
                        }
                    }
                    $timeline[] = ['start' => formatTime($slotStart), 'end' => formatTime($slotEnd), 'is_break' => $isBreak, 'booking' => $booking];
                }

                $currentTime = $nextTime;
            }

            $totalSlotsCount = 0; $bookedCount = 0; $available = 0;
            foreach ($timeline as $slot) {
                if (!$slot['is_break']) {
                    $totalSlotsCount++;
                    if ($slot['booking']) $bookedCount++; else $available++;
                }
            }

            $daily_total_slots = 0;
            $currentCalcTime   = $workStart;
            while ($currentCalcTime + ($duration * 60) <= $workEnd) {
                $isBreakCalc  = false;
                $nextCalcTime = $currentCalcTime + ($duration + $buffer) * 60;
                if ($breakStart && $breakEnd) {
                    $bStart = strtotime($breakStart); $bEnd = strtotime($breakEnd);
                    if (!($currentCalcTime + ($duration * 60) <= $bStart || $currentCalcTime >= $bEnd)) {
                        $isBreakCalc  = true;
                        $nextCalcTime = $bEnd;
                    }
                }
                if (!$isBreakCalc) $daily_total_slots++;
                $currentCalcTime = $nextCalcTime;
            }

            $occupancy = $totalSlotsCount > 0 ? round(($bookedCount / $totalSlotsCount) * 100) : 0;

            $capacityData['services'][] = [
                'id'               => $svc['id'],
                'name'             => $svc['service_name'],
                'duration'         => $duration,
                'total_slots'      => $totalSlotsCount,
                'daily_total_slots'=> $daily_total_slots,
                'booked'           => $bookedCount,
                'available'        => $available,
                'occupancy'        => $occupancy,
                'details'          => $bookedSlots,
                'timeline'         => $timeline
            ];
        }

        return $capacityData;
    }

    public function getFilteredAppointments()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            return;
        }

        $appointmentModel = new Appointment();
        $providerId = $_SESSION['user_id'];

        $filters = [
            'date_range' => $_GET['date_range'] ?? 'today_upcoming',
            'service_id' => $_GET['service_id'] ?? 'all',
            'status' => $_GET['status'] ?? 'all',
            'search' => $_GET['search'] ?? ''
        ];

        $appointments = $appointmentModel->getDashboardAppointments($providerId, $filters);

        // Format data for JSON
        foreach ($appointments as &$app) {
            $app['formatted_date'] = formatDate($app['date']);
            $app['formatted_time'] = formatTime($app['time']);
            $app['status_html'] = '<span class="status-badge status-' . strtolower($app['status']) . '">' . ucfirst($app['status']) . '</span>';
            $app['view_url'] = BASE_URL . '/provider/viewAppointment/' . $app['id'];
        }

        header('Content-Type: application/json');
        echo json_encode($appointments);
    }

    public function resubmit()
    {
        $userModel = new User();
        $categoryModel = new Category();
        $profile = $userModel->getProfile($_SESSION['user_id']);
        
        $data = [
            'profile' => $profile,
            'categories' => $categoryModel->getAll(),
            'rejection_reason' => $profile['rejection_reason']
        ];
        
        $this->view('provider/resubmit', $data);
    }

    public function handleResubmit()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = new User();
            $userId = $_SESSION['user_id'];
            
            $data = [
                'business_name' => trim($_POST['business_name']),
                'category_id' => $_POST['category_id'],
                'phone_number' => trim($_POST['phone_number']),
                'address' => trim($_POST['address']),
                'service_description' => trim($_POST['service_description'])
            ];

            if ($userModel->resubmitApplication($userId, $data)) {
                $_SESSION['status'] = 'pending'; // Update session
                header('Location: ' . BASE_URL . '/provider/awaitingApproval');
                exit();
            } else {
                header('Location: ' . BASE_URL . '/provider/resubmit?error=1');
                exit();
            }
        }
    }

    public function awaitingApproval()
    {
        $this->view('provider/awaiting_approval');
    }

    // --- NEW: Onboarding Methods ---

    public function launchBusiness()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $providerId = $_SESSION['user_id'];
            $status = $this->getOnboardingStatus($providerId);

            if ($status['is_launch_ready']) {
                $stmt = $this->db->prepare("UPDATE provider_profiles SET is_onboarded = 1 WHERE user_id = ?");
                $stmt->execute([$providerId]);
                header('Location: ' . BASE_URL . '/provider/dashboard?success=launched');
            } else {
                header('Location: ' . BASE_URL . '/provider/dashboard?error=not_ready');
            }
            exit();
        }
    }

    private function getOnboardingStatus($providerId)
    {
        $userModel = new User();
        $profile = $userModel->getProfile($providerId);

        // 1. Identity Check (Phone, Address, and Experience)
        $identity = !empty($profile['phone_number']) && !empty($profile['address']) && ($profile['years_experience'] !== null && $profile['years_experience'] !== '');

        // 2. Operations Check (Razorpay Keys configured)
        require_once 'app/models/ProviderSetting.php';
        $settingModel = new ProviderSetting();
        $settings = $settingModel->getByProvider($providerId);
        $operations = !empty($settings['razorpay_key_id']) && !empty($settings['razorpay_key_secret']);

        // 3. Availability Check (Any active schedule entry)
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM provider_schedules WHERE provider_id = ? AND is_available = 1");
        $stmt->execute([$providerId]);
        $availability = $stmt->fetchColumn() > 0;

        $steps_done = ($identity ? 1 : 0) + ($operations ? 1 : 0) + ($availability ? 1 : 0);
        $percent = round(($steps_done / 3) * 100);

        $is_onboarded = (bool) ($profile['is_onboarded'] ?? false);

        // --- LEGACY AUTO-FIX: For users who were already using TimeBuddy ---
        if (!$is_onboarded && ($profile['status'] ?? '') === 'active') {
            $stmtServices = $this->db->prepare("SELECT COUNT(*) FROM services WHERE provider_id = ?");
            $stmtServices->execute([$providerId]);
            if ($stmtServices->fetchColumn() > 0) {
                // Permanently bridge the status so they don't see onboarding again
                $this->db->prepare("UPDATE provider_profiles SET is_onboarded = 1 WHERE user_id = ?")->execute([$providerId]);
                $is_onboarded = true;
            }
        }

        return [
            'identity' => $identity,
            'operations' => $operations,
            'availability' => $availability,
            'steps_done' => $steps_done,
            'percent_complete' => $percent,
            'is_launch_ready' => ($identity && $operations && $availability),
            'is_onboarded' => $is_onboarded
        ];
    }
}

