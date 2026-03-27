<?php
use Dompdf\Dompdf;

class AdminController extends Controller
{

    public function dashboard()
    {
        $userModel = new User();
        $data = [
            'stats' => $userModel->getStats(),
            'pendingProviders' => $userModel->getPendingProviders(),
            'analytics' => $userModel->getBookingAnalytics()
        ];

        $this->view('admin/dashboard', $data);
    }

    public function categories()
    {
        $categoryModel = new Category();
        $serviceModel = new Service();
        $data = [
            'categories' => $categoryModel->getAll(),
            'service_modes' => $serviceModel->getAllModes()
        ];

        $this->view('admin/categories', $data);
    }

    public function addCategory()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!$this->validateCsrfToken()) {
                $_SESSION['error'] = "Security validation failed. Please try again.";
                header('Location: ' . BASE_URL . '/admin/dashboard');
                exit();
            }
            $name = trim($_POST['name']);
            if (empty($name)) {
                $_SESSION['error'] = "Category name is required.";
                header('Location: ' . BASE_URL . '/admin/categories');
                exit();
            }

            $is_featured = isset($_POST['is_featured']) ? 1 : 0;
            $categoryModel = new Category();
            if ($categoryModel->addFull($name, $is_featured)) {
                header('Location: ' . BASE_URL . '/admin/categories?success=added');
                exit();
            } else {
                $_SESSION['error'] = "Error adding category.";
                header('Location: ' . BASE_URL . '/admin/categories');
                exit();
            }
        }
    }

    public function updateCategory()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $id = $_POST['id'];
            $name = trim($_POST['name']);
            if (empty($name)) {
                $_SESSION['error'] = "Category name is required.";
                header('Location: ' . BASE_URL . '/admin/categories');
                exit();
            }
            $is_featured = isset($_POST['is_featured']) ? 1 : 0;
            $categoryModel = new Category();
            if ($categoryModel->updateFull($id, $name, $is_featured)) {
                header('Location: ' . BASE_URL . '/admin/categories?success=updated');
                exit();
            }
        }
    }

    public function deleteCategory()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $id = $_POST['id'];
            $categoryModel = new Category();
            if ($categoryModel->delete($id)) {
                header('Location: ' . BASE_URL . '/admin/categories?success=deleted');
                exit();
            }
        }
    }

    public function toggleFeaturedCategory()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $id = $_POST['id'];
            $categoryModel = new Category();
            if ($categoryModel->toggleFeatured($id)) {
                header('Location: ' . BASE_URL . '/admin/categories?success=updated');
                exit();
            }
        }
    }

    // ==================== SERVICE MODES MANAGEMENT ====================

    public function addServiceMode()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $name = trim($_POST['name']);
            if (empty($name)) {
                header('Location: ' . BASE_URL . '/admin/categories?error=mode_name_required');
                exit();
            }
            $icon = $_POST['icon'] ?? 'fa-briefcase';
            $description = $_POST['description'] ?? '';

            $stmt = $this->db->prepare("INSERT INTO service_modes (name, icon, description) VALUES (:name, :icon, :description)");
            if ($stmt->execute(['name' => $name, 'icon' => $icon, 'description' => $description])) {
                header('Location: ' . BASE_URL . '/admin/categories?success=mode_added');
                exit();
            }
        }
    }

    public function updateServiceMode()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $id = $_POST['id'];
            $name = trim($_POST['name']);
            if (empty($name)) {
                header('Location: ' . BASE_URL . '/admin/categories?error=mode_name_required');
                exit();
            }
            $icon = $_POST['icon'] ?? 'fa-briefcase';
            $description = $_POST['description'] ?? '';

            $stmt = $this->db->prepare("UPDATE service_modes SET name = :name, icon = :icon, description = :description WHERE id = :id");
            if ($stmt->execute(['name' => $name, 'icon' => $icon, 'description' => $description, 'id' => $id])) {
                header('Location: ' . BASE_URL . '/admin/categories?success=mode_updated');
                exit();
            }
        }
    }

    public function deleteServiceMode()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $id = $_POST['id'];
            $stmt = $this->db->prepare("DELETE FROM service_modes WHERE id = :id");
            if ($stmt->execute(['id' => $id])) {
                header('Location: ' . BASE_URL . '/admin/categories?success=mode_deleted');
                exit();
            }
        }
    }

    public function approveProvider()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $id = $_POST['id'];
            $userModel = new User();
            $user = $userModel->getUserById($id);
            if ($user && $userModel->updateStatus($id, 'active')) {
                $mailService = new MailService();
                $mailService->sendTemplate('provider_approved', $user['email'], [
                    'name' => $user['full_name'],
                    'login_url' => url('/auth/login')
                ]);

                // Notify Provider via In-App Notification
                require_once 'app/models/Notification.php';
                $notifModel = new Notification();
                $notifModel->create(
                    $id,
                    'Account Approved!',
                    'Welcome to TimeBuddy! Your provider account has been approved. You can now start adding services.',
                    'account_status',
                    url('/provider/calendar')
                );

                header('Location: ' . BASE_URL . '/admin/providers?success=approved');
                exit();
            }
        }
    }

    public function suspendProvider()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $id = $_POST['id'];
            $userModel = new User();
            $user = $userModel->getUserById($id);
            if ($user && $userModel->updateStatus($id, 'suspended')) {
                $mailService = new MailService();
                $mailService->sendTemplate('account_status', $user['email'], [
                    'name' => $user['full_name'],
                    'status' => 'Suspended',
                    'message' => 'Your provider account has been suspended by the administration. Please contact support for more details.',
                    'year' => date('Y')
                ]);

                // Notify Provider via In-App Notification
                require_once 'app/models/Notification.php';
                $notifModel = new Notification();
                $notifModel->create(
                    $id,
                    'Account Suspended',
                    'Your provider account has been suspended by the administrator.',
                    'account_status'
                );

                header('Location: ' . BASE_URL . '/admin/providers?success=suspended');
                exit();
            }
        }
    }

    public function reactivateProvider()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $id = $_POST['id'];
            $userModel = new User();
            $user = $userModel->getUserById($id);
            if ($user && $userModel->updateStatus($id, 'active')) {
                $mailService = new MailService();
                $mailService->sendTemplate('account_reactivated', $user['email'], [
                    'name' => $user['full_name'],
                    'login_url' => url('/auth/login'),
                    'year' => date('Y')
                ]);

                // Notify Provider via In-App Notification
                require_once 'app/models/Notification.php';
                $notifModel = new Notification();
                $notifModel->create(
                    $id,
                    'Account Reactivated',
                    'Your provider account has been reactivated. You can now resume your services.',
                    'account_status',
                    url('/provider/calendar')
                );

                header('Location: ' . BASE_URL . '/admin/providers?success=reactivated');
                exit();
            }
        }
    }

    public function rejectProvider()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $id = $_POST['id'];
            $userModel = new User();
            $user = $userModel->getUserById($id);

            if ($user) {
                $reason = trim($_POST['reason'] ?? '');
                if (empty($reason)) {
                    header('Location: ' . BASE_URL . '/admin/providers?error=reason_required');
                    exit();
                }

                if ($userModel->rejectProvider($id, $reason)) {
                    // Send Rejection Email with Reason
                    $mailService = new MailService();
                    $mailService->sendTemplate('provider_rejected', $user['email'], [
                        'name' => $user['full_name'],
                        'reason' => $reason,
                        'site_name' => getSetting('site_name'),
                        'year' => date('Y')
                    ]);

                    // Create Notification
                    require_once 'app/models/Notification.php';
                    $notifModel = new Notification();
                    $notifModel->create(
                        $id,
                        'Application Rejected',
                        'Your provider application was rejected. Reason: ' . $reason,
                        'account_status',
                        url('/provider/profile') // They'll be forced to resubmit here
                    );

                    header('Location: ' . BASE_URL . '/admin/providers?success=rejected');
                    exit();
                }
            }
        }
        header('Location: ' . BASE_URL . '/admin/providers?error=rejection_failed');
        exit();
    }

    public function users()
    {
        $userModel = new User();
        $data = [
            'users' => $userModel->getAllUsers()
        ];
        $this->view('admin/users', $data);
    }

    public function toggleUserStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $id = $_POST['id'];
            $currentStatus = $_POST['status'] ?? null;
            $userModel = new User();

            // If status wasn't passed, fetch it from DB
            if ($currentStatus === null) {
                $user = $userModel->getUserById($id);
                if (!$user) {
                    header('Location: ' . BASE_URL . '/admin/users');
                    exit();
                }
                $currentStatus = $user['status'];
            }

            $newStatus = ($currentStatus == 'active') ? 'suspended' : 'active';
            if ($userModel->updateStatus($id, $newStatus)) {
                header('Location: ' . BASE_URL . '/admin/users?success=status_updated');
                exit();
            }
        }
    }

    public function deleteUser()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            $id = $_POST['id'];
            $userModel = new User();
            // Defensive check: Don't delete self or admins if accidental
            $user = $userModel->getUserById($id);
            if ($user && $user['role'] !== 'admin') {
                if ($userModel->delete($id)) {
                    header('Location: ' . BASE_URL . '/admin/users?success=deleted');
                    exit();
                }
            }
        }
        header('Location: ' . BASE_URL . '/admin/users?error=delete_failed');
        exit();
    }

    public function providers()
    {
        $userModel = new User();
        $categoryModel = new Category();

        $data = [
            'active' => $userModel->getProvidersByStatus('active'),
            'suspended' => $userModel->getProvidersByStatus('suspended'),
            'categories' => $categoryModel->getAll()
        ];

        $this->view('admin/providers', $data);
    }
    public function customerProfile($id)
    {
        $sql = "SELECT u.*, cp.mobile_number as phone, cp.age, cp.gender, cp.address, cp.city, cp.pincode
                FROM users u
                LEFT JOIN customer_profiles cp ON u.id = cp.user_id
                WHERE u.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || ($user['role'] !== 'customer' && $user['role'] !== 'guest' && $user['role'] !== 'provider')) {
            header('Location: ' . BASE_URL . '/admin/users?error=not_found');
            exit;
        }

        // Stats: Total Spend (LTV)
        $sqlLtv = "SELECT SUM(total_amount) as total_spent, COUNT(id) as total_bookings
                    FROM appointments 
                    WHERE customer_id = :id AND status = 'completed'";
        $stmtLtv = $this->db->prepare($sqlLtv);
        $stmtLtv->execute([':id' => $id]);
        $stats = $stmtLtv->fetch(PDO::FETCH_ASSOC);

        // Stats: Booking Success Rate
        $sqlRatio = "SELECT 
                        COUNT(id) as total,
                        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
                     FROM appointments 
                     WHERE customer_id = :id";
        $stmtRatio = $this->db->prepare($sqlRatio);
        $stmtRatio->execute([':id' => $id]);
        $ratio = $stmtRatio->fetch(PDO::FETCH_ASSOC);

        // Stats: Favorite Provider (most booked)
        $sqlFav = "SELECT p.business_name, COUNT(a.id) as count
                   FROM appointments a
                   JOIN provider_profiles p ON a.provider_id = p.user_id
                   WHERE a.customer_id = :id
                   GROUP BY a.provider_id
                   ORDER BY count DESC
                   LIMIT 1";
        $stmtFav = $this->db->prepare($sqlFav);
        $stmtFav->execute([':id' => $id]);
        $favProvider = $stmtFav->fetch(PDO::FETCH_ASSOC);

        // Redirect providers to their specialized profile
        if ($user['role'] === 'provider') {
            header('Location: ' . BASE_URL . '/admin/providerProfile/' . $id);
            exit;
        }

        // Pagination for Bookings
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        // Total count for pagination
        $sqlCount = "SELECT COUNT(*) FROM appointments WHERE customer_id = :id";
        $stmtC = $this->db->prepare($sqlCount);
        $stmtC->execute([':id' => $id]);
        $totalBookings = $stmtC->fetchColumn();
        $totalPages = ceil($totalBookings / $limit);

        // Fetch Bookings history (Fixed amount visibility with fallback)
        $sql = "SELECT a.*, s.service_name, p.business_name as provider_name, 
                       COALESCE(NULLIF(a.total_amount, 0), s.price, 0) as amount, 
                       p.user_id as prov_id
                FROM appointments a
                JOIN services s ON a.service_id = s.id
                JOIN provider_profiles p ON a.provider_id = p.user_id
                WHERE a.customer_id = :id
                ORDER BY a.appointment_date DESC, a.start_time DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $data = [
            'customer' => $user,
            'bookings' => $bookings,
            'stats' => $stats,
            'ratio' => $ratio,
            'favProvider' => $favProvider,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalBookings' => $totalBookings
        ];

        $this->view('admin/customer_profile', $data);
    }

    public function providerProfile($id)
    {
        $userModel = new User();
        $categoryModel = new Category();
        $serviceModel = new Service();
        require_once 'app/models/ProviderSetting.php';
        require_once 'app/models/Schedule.php';
        require_once 'app/models/Review.php';
        $settingsModel = new ProviderSetting();
        $scheduleModel = new Schedule($this->db);
        $reviewModel = new Review();

        // 1. Get Basic Provider Info
        $sqlInfo = "SELECT u.id, u.full_name, u.email, u.status, u.avatar, p.business_name, p.phone_number, p.address, p.service_description,
                           p.instagram_link, p.facebook_link, p.twitter_link, p.website_link,
                           p.years_experience, p.latitude, p.longitude, p.created_at,
                           c.name as category_name 
                    FROM users u
                    JOIN provider_profiles p ON u.id = p.user_id
                    LEFT JOIN categories c ON p.category_id = c.id
                    WHERE u.id = :id AND u.role = 'provider'";
        $stmtInfo = $this->db->prepare($sqlInfo);
        $stmtInfo->execute([':id' => $id]);
        $provider = $stmtInfo->fetch(PDO::FETCH_ASSOC);

        if (!$provider) {
            header('Location: ' . BASE_URL . '/admin/providers?error=not_found');
            exit;
        }

        // 2. Get Services
        $services = $serviceModel->getAllByProvider($id);

        // 3. Get Settings & Policies
        $settings = $settingsModel->getByProvider($id);

        // 4. Financial Statistics
        $sqlStats = "SELECT 
                        SUM(CASE WHEN status = 'completed' THEN amount ELSE 0 END) as total_revenue,
                        SUM(CASE WHEN status = 'refunded' THEN amount ELSE 0 END) as total_refunds,
                        COUNT(id) as total_transactions
                     FROM payments 
                     WHERE provider_id = :id";
        $stmtStats = $this->db->prepare($sqlStats);
        $stmtStats->execute([':id' => $id]);
        $paymentStats = $stmtStats->fetch(PDO::FETCH_ASSOC);

        // 5. Recent Payments History
        $sqlRecentPay = "SELECT p.*, s.service_name, u.full_name as customer_name
                         FROM payments p
                         JOIN appointments a ON p.appointment_id = a.id
                         JOIN services s ON a.service_id = s.id
                         JOIN users u ON a.customer_id = u.id
                         WHERE p.provider_id = :id
                         ORDER BY p.id DESC
                         LIMIT 10";
        $stmtRPP = $this->db->prepare($sqlRecentPay);
        $stmtRPP->execute([':id' => $id]);
        $recentPayments = $stmtRPP->fetchAll(PDO::FETCH_ASSOC);

        // 6. Monthly Growth for Chart
        // Note: Using id based ordering if created_at is missing, but usually created_at exists. 
        // We will assume created_at exists given the context of other tables.
        $sqlMonthly = "SELECT DATE_FORMAT(created_at, '%b %Y') as month, 
                              SUM(amount) as revenue
                       FROM payments 
                       WHERE provider_id = :id AND status = 'completed'
                       GROUP BY month
                       ORDER BY MIN(created_at) DESC
                       LIMIT 6";
        $monthlyRevenue = [];
        try {
            $stmtM = $this->db->prepare($sqlMonthly);
            $stmtM->execute([':id' => $id]);
            $monthlyRevenue = array_reverse($stmtM->fetchAll(PDO::FETCH_ASSOC));
        } catch (Exception $e) {
            // Fallback if created_at doesn't exist or SQL fails
            $monthlyRevenue = [];
        }

        // 7. Weekly Schedule
        $schedule = $scheduleModel->getWeeklySchedule($id);

        // 8. Review Management
        $reviewStats = $reviewModel->getProviderStats($id);
        $reviews = $reviewModel->getProviderReviews($id, 10, 'all'); // Get last 10 reviews (all statuses)

        // 9. Overall Appointment Performance
        $sqlPerf = "SELECT 
                        COUNT(id) as total,
                        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                        SUM(CASE WHEN status IN ('pending', 'confirmed') THEN 1 ELSE 0 END) as active
                     FROM appointments 
                     WHERE provider_id = :id";
        $stmtPerf = $this->db->prepare($sqlPerf);
        $stmtPerf->execute([':id' => $id]);
        $perfStats = $stmtPerf->fetch(PDO::FETCH_ASSOC);

        $data = [
            'provider' => $provider,
            'services' => $services,
            'settings' => $settings,
            'paymentStats' => $paymentStats,
            'recentPayments' => $recentPayments,
            'monthlyRevenue' => $monthlyRevenue,
            'schedule' => $schedule,
            'reviewStats' => $reviewStats,
            'reviews' => $reviews,
            'perfStats' => $perfStats
        ];

        $this->view('admin/provider_profile', $data);
    }

    public function getProviderFullDetails($id)
    {
        header('Content-Type: application/json');

        try {
            // 1. Get Basic Provider Info by joining users and provider_profiles
            $sqlInfo = "SELECT u.full_name, u.email, p.business_name, p.phone_number, p.address, p.service_description,
                               c.name as category_name 
                        FROM users u
                        JOIN provider_profiles p ON u.id = p.user_id
                        LEFT JOIN categories c ON p.category_id = c.id
                        WHERE u.id = :id AND u.role = 'provider'";
            $stmtInfo = $this->db->prepare($sqlInfo);
            $stmtInfo->execute([':id' => $id]);
            $providerInfo = $stmtInfo->fetch(PDO::FETCH_ASSOC);

            if (!$providerInfo) {
                echo json_encode(['error' => 'Provider not found']);
                exit;
            }

            // 2. Get Services linked to this Provider using price
            $sqlServices = "SELECT s.service_name, s.price, s.duration, c.name as category_name
                            FROM services s
                            JOIN categories c ON s.category_id = c.id
                            WHERE s.provider_id = :id
                            ORDER BY c.name ASC";
            $stmtServ = $this->db->prepare($sqlServices);
            $stmtServ->execute([':id' => $id]);
            $services = $stmtServ->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                'info' => $providerInfo,
                'services' => $services
            ]);

        } catch (PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
    }

    public function settings($status = null)
    {
        // Fetch all settings using $this->db
        $stmt = $this->db->prepare("SELECT setting_key, setting_value FROM settings");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Map settings for easier use in the view
        $settingsMap = [];
        foreach ($rows as $row) {
            $settingsMap[$row['setting_key']] = $row['setting_value'];
        }

        $this->view('admin/settings', [
            'settings' => $settingsMap,
            'status' => $status
        ]);
    }

    public function updateSettings()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['settings'])) {
            if (!$this->validateCsrfToken()) {
                $this->handleCsrfFailure();
            }
            try {
                $this->db->beginTransaction();

                $stmt = $this->db->prepare("REPLACE INTO settings (setting_key, setting_value) VALUES (:key, :val)");

                foreach ($_POST['settings'] as $key => $value) {
                    $stmt->execute([
                        ':val' => trim($value),
                        ':key' => $key
                    ]);
                }

                $this->db->commit();
                header('Location: ' . BASE_URL . '/admin/settings/success');
                exit();

            } catch (Exception $e) {
                if ($this->db->inTransaction())
                    $this->db->rollBack();
                die("Database Error: " . $e->getMessage());
            }
        } else {
            die("No data received.");
        }
    }


    public function approveAppointment($email, $name, $service_name, $date, $time)
    {
        $mailService = new MailService();
        $mailService->sendTemplate('booking_confirmed', $email, [
            'name' => $name,
            'service_name' => $service_name,
            'date' => $date,
            'time' => $time,
            'dashboard_url' => url('/customer/bookings'),
            'site_name' => getSetting('site_name'),
            'year' => date('Y')
        ]);
    }

    // This is the method for the automatic custom mail you mentioned
    public function sendManualEmail()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $to = $_POST['email'];
            $subject = $_POST['subject'];
            $message = $_POST['message'];
            $provider_name = $_POST['provider_name'] ?? ''; // Assuming provider_name might be sent or default to empty

            $mailService = new MailService();
            $mailService->sendTemplate('custom_mail', $to, [
                'subject' => $subject,
                'message' => $message,
                'provider_name' => $provider_name,
                'dashboard_url' => url('/customer/bookings'),
                'site_name' => getSetting('site_name'),
                'year' => date('Y')
            ]);

            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit();
        }
    }

    // ==================== PAYMENT MANAGEMENT ====================
    public function payments()
    {
        $search = $_GET['search'] ?? '';
        $fromDate = $_GET['from_date'] ?? '';
        $toDate = $_GET['to_date'] ?? '';

        // Base Where Clause for Filters
        $where = " WHERE 1=1 ";
        $params = [];

        if (!empty($search)) {
            $where .= " AND (p.transaction_id LIKE :search OR p.appointment_id LIKE :search OR cust.full_name LIKE :search) ";
            $params[':search'] = "%$search%";
        }

        if (!empty($fromDate)) {
            $where .= " AND p.created_at >= :from ";
            $params[':from'] = $fromDate . ' 00:00:00';
        }

        if (!empty($toDate)) {
            $where .= " AND p.created_at <= :to ";
            $params[':to'] = $toDate . ' 23:59:59';
        }

        // 1. Global Financial Stats (filtered by current date/search if applied, or total if preferred)
        // Usually, stats should reflect the current filter if one is applied
        $sqlStats = "SELECT 
                        SUM(CASE WHEN p.status = 'completed' THEN p.amount ELSE 0 END) as gross_volume,
                        SUM(COALESCE(p.refund_amount, 0)) as total_refunds,
                        COUNT(p.id) as total_transactions
                     FROM payments p
                     JOIN appointments a ON p.appointment_id = a.id
                     JOIN users cust ON a.customer_id = cust.id" . $where;

        $stmtStats = $this->db->prepare($sqlStats);
        $stmtStats->execute($params);
        $results = $stmtStats->fetch(PDO::FETCH_ASSOC);

        $globalStats = [
            'total_revenue' => ($results['gross_volume'] ?? 0) - ($results['total_refunds'] ?? 0),
            'total_refunds' => ($results['total_refunds'] ?? 0),
            'total_transactions' => ($results['total_transactions'] ?? 0)
        ];

        // 2. All Payments with Provider and Customer info
        $sqlAllPay = "SELECT p.*, s.service_name, cust.full_name as customer_name, prov.business_name as provider_name,
                             a.customer_id, a.provider_id
                      FROM payments p
                      JOIN appointments a ON p.appointment_id = a.id
                      JOIN services s ON a.service_id = s.id
                      JOIN users cust ON a.customer_id = cust.id
                      JOIN provider_profiles prov ON a.provider_id = prov.user_id " .
            $where . " ORDER BY p.id DESC";

        $stmtAll = $this->db->prepare($sqlAllPay);
        $stmtAll->execute($params);
        $payments = $stmtAll->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/payments', [
            'stats' => $globalStats,
            'payments' => $payments,
            'filters' => [
                'search' => $search,
                'from_date' => $fromDate,
                'to_date' => $toDate
            ]
        ]);
    }

    public function exportPayments()
    {
        $search = $_GET['search'] ?? '';
        $fromDate = $_GET['from_date'] ?? '';
        $toDate = $_GET['to_date'] ?? '';

        $where = " WHERE 1=1 ";
        $params = [];

        if (!empty($search)) {
            $where .= " AND (p.transaction_id LIKE :search OR p.appointment_id LIKE :search OR cust.full_name LIKE :search) ";
            $params[':search'] = "%$search%";
        }

        if (!empty($fromDate)) {
            $where .= " AND p.created_at >= :from ";
            $params[':from'] = $fromDate . ' 00:00:00';
        }

        if (!empty($toDate)) {
            $where .= " AND p.created_at <= :to ";
            $params[':to'] = $toDate . ' 23:59:59';
        }

        $sql = "SELECT p.id, p.transaction_id, p.appointment_id, p.amount, p.refund_amount, p.status, p.created_at,
                       cust.full_name as customer_name, prov.business_name as provider_name, s.service_name
                FROM payments p
                JOIN appointments a ON p.appointment_id = a.id
                JOIN services s ON a.service_id = s.id
                JOIN users cust ON a.customer_id = cust.id
                JOIN provider_profiles prov ON a.provider_id = prov.user_id " .
            $where . " ORDER BY p.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Generate CSV
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="payments_export_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Date', 'Transaction ID', 'Booking ID', 'Customer', 'Provider', 'Service', 'Amount', 'Refunded', 'Status']);

        foreach ($payments as $pay) {
            fputcsv($output, [
                $pay['id'],
                $pay['created_at'],
                $pay['transaction_id'],
                $pay['appointment_id'],
                $pay['customer_name'],
                $pay['provider_name'],
                $pay['service_name'],
                $pay['amount'],
                $pay['refund_amount'],
                strtoupper($pay['status'])
            ]);
        }
        fclose($output);
        exit();
    }

    public function refund($id)
    {
        require_once 'app/controllers/PaymentController.php';
        $paymentCont = new PaymentController();

        // Admin refund is treated as a full override (similar to provider-initiated cancellation)
        $result = $paymentCont->refundByPaymentId($id, null, true);

        if ($result['success']) {
            $msg = urlencode($result['message']);
            header('Location: ' . $_SERVER['HTTP_REFERER'] . (strpos($_SERVER['HTTP_REFERER'], '?') !== false ? '&' : '?') . 'success=refunded&msg=' . $msg);
        } else {
            $error = urlencode($result['message']);
            header('Location: ' . $_SERVER['HTTP_REFERER'] . (strpos($_SERVER['HTTP_REFERER'], '?') !== false ? '&' : '?') . 'error=refund_failed&msg=' . $error);
        }
        exit();
    }


    public function downloadInvoice($appointmentId)
    {
        require_once 'app/services/InvoiceService.php';
        $invoiceService = new InvoiceService();
        $invoiceService->generateInvoice($appointmentId, true);
    }

    // ==================== SERVICE MANAGEMENT ====================

    public function services()
    {
        $serviceModel = new Service();
        $categoryModel = new Category();
        $userModel = new User();

        $filters = [
            'category_id' => $_GET['category_id'] ?? null,
            'provider_id' => $_GET['provider_id'] ?? null,
            'status' => $_GET['status'] ?? null,
            'search' => $_GET['search'] ?? null
        ];

        $data = [
            'services' => $serviceModel->getAllServicesAdmin($filters),
            'categories' => $categoryModel->getAll(),
            'providers' => $userModel->getProvidersByStatus('all'),
            'analytics' => $serviceModel->getServiceAnalytics(),
            'filters' => $filters
        ];

        $this->view('admin/services', $data);
    }

    public function toggleFeaturedService($id)
    {
        $serviceModel = new Service();
        if ($serviceModel->toggleFeaturedAdmin($id)) {
            header('Location: ' . BASE_URL . '/admin/services?success=featured_toggled');
        } else {
            header('Location: ' . BASE_URL . '/admin/services?error=featured_failed');
        }
        exit();
    }

    public function updateServiceStatus($id, $status)
    {
        $serviceModel = new Service();
        if ($serviceModel->updateStatusAdmin($id, $status)) {
            header('Location: ' . BASE_URL . '/admin/services?success=status_updated');
        } else {
            header('Location: ' . BASE_URL . '/admin/services?error=status_failed');
        }
        exit();
    }

    public function downloadReportLegacy($type)
    {
        $title = "";
        $headers = [];
        $rows = [];

        if ($type === 'overview') {
            $title = "TimeBuddy Platform Overview Report";
            $userModel = new User();
            $stats = $userModel->getStats();
            $analytics = $userModel->getBookingAnalytics();

            // Detailed Data Fetching
            $total_c = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
            $active_c = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'customer' AND status = 'active'")->fetchColumn();
            $inactive_c = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'customer' AND status != 'active'")->fetchColumn();
            $active_p = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'provider' AND status = 'active'")->fetchColumn();
            $suspended_p = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'provider' AND status = 'suspended'")->fetchColumn();
            $total_s = $this->db->query("SELECT COUNT(*) FROM services")->fetchColumn();
            $active_s = $this->db->query("SELECT COUNT(*) FROM services WHERE status = 'active'")->fetchColumn();
            $inactive_s = $this->db->query("SELECT COUNT(*) FROM services WHERE status != 'active'")->fetchColumn();
            $total_b = $this->db->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
            $success_b = $this->db->query("SELECT COUNT(*) FROM appointments WHERE status = 'completed'")->fetchColumn();
            $cancel_b = $this->db->query("SELECT COUNT(*) FROM appointments WHERE status = 'cancelled'")->fetchColumn();
            $confirmed_b = $this->db->query("SELECT COUNT(*) FROM appointments WHERE status = 'confirmed'")->fetchColumn();

            // Section 1: Detailed KPIs
            $sections = [];
            $sections[] = [
                'title' => 'Platform Key Performance Indicators',
                'headers' => ['Category', 'Metric', 'Count'],
                'rows' => [
                    ['Customers', 'Total Registered', $total_c],
                    ['Customers', 'Active', $active_c],
                    ['Customers', 'In-active/Suspended', $inactive_c],
                    ['Providers', 'Active Providers', $active_p],
                    ['Providers', 'Suspended Providers', $suspended_p],
                    ['Services', 'Total Services', $total_s],
                    ['Services', 'Active Services', $active_s],
                    ['Services', 'Inactive Services', $inactive_s],
                    ['Bookings', 'Total Bookings', $total_b],
                    ['Bookings', 'Successful Bookings', $success_b],
                    ['Bookings', 'Cancelled Bookings', $cancel_b]
                ]
            ];

            // Section 2: Data Collection
            $growthRows = [];
            for ($i = 0; $i < 6; $i++) {
                $monthStart = date('Y-m-01 00:00:00', strtotime("-$i months"));
                $monthEnd = date('Y-m-t 23:59:59', strtotime("-$i months"));
                $monthLabel = date('F Y', strtotime("-$i months"));

                // Customers
                $newUsersStmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role = 'customer' AND created_at BETWEEN ? AND ?");
                $newUsersStmt->execute([$monthStart, $monthEnd]);
                $uCount = $newUsersStmt->fetchColumn();

                // Providers
                $newProvidersStmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role = 'provider' AND created_at BETWEEN ? AND ?");
                $newProvidersStmt->execute([$monthStart, $monthEnd]);
                $pCount = $newProvidersStmt->fetchColumn();

                // Bookings
                $newBookingsStmt = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE created_at BETWEEN ? AND ?");
                $newBookingsStmt->execute([$monthStart, $monthEnd]);
                $bCount = $newBookingsStmt->fetchColumn();

                $growthRows[] = [$monthLabel, $uCount, $pCount, $bCount];
            }

            // Table shows ONLY current month (index 0)
            $sections[] = [
                'title' => 'Current Month Performance',
                'headers' => ['Month', 'New Customers', 'New Providers', 'New Bookings'],
                'rows' => [$growthRows[0]]
            ];

            // Section 3: Professional Growth Chart
            $labels = array_reverse(array_column($growthRows, 0));
            $customerData = array_reverse(array_column($growthRows, 1));
            $providerData = array_reverse(array_column($growthRows, 2));
            $bookingData = array_reverse(array_column($growthRows, 3));

            $chartConfig = [
                'type' => 'bar',
                'data' => [
                    'labels' => $labels,
                    'datasets' => [
                        ['label' => 'Customers', 'backgroundColor' => 'rgba(79, 70, 229, 0.7)', 'data' => $customerData],
                        ['label' => 'Providers', 'backgroundColor' => 'rgba(245, 158, 11, 0.7)', 'data' => $providerData],
                        ['label' => 'Bookings', 'backgroundColor' => 'rgba(16, 185, 129, 0.7)', 'data' => $bookingData]
                    ]
                ],
                'options' => [
                    'title' => ['display' => true, 'text' => '6-Month Platform Growth Trend']
                ]
            ];

            // Defensive Image Logic
            $hasGD = function_exists('imagecreatefrompng');
            $chartProcessed = false;

            if ($hasGD) {
                $chartUrl = "https://quickchart.io/chart?c=" . urlencode(json_encode($chartConfig));
                $ctx = stream_context_create(["ssl" => ["verify_peer" => false, "verify_peer_name" => false], "http" => ["timeout" => 7]]);
                $imageData = @file_get_contents($chartUrl, false, $ctx);
                if ($imageData) {
                    $sections[] = [
                        'title' => '6-Month Growth Visualization',
                        'type' => 'chart',
                        'url' => 'data:image/png;base64,' . base64_encode($imageData),
                        'headers' => [],
                        'rows' => []
                    ];
                    $chartProcessed = true;
                }
            }

            if (!$chartProcessed) {
                $chartUrlSvg = "https://quickchart.io/chart?format=svg&c=" . urlencode(json_encode($chartConfig));
                $ctx = stream_context_create(["ssl" => ["verify_peer" => false, "verify_peer_name" => false], "http" => ["timeout" => 5]]);
                $svgCode = @file_get_contents($chartUrlSvg, false, $ctx);
                if ($svgCode && strpos($svgCode, '<svg') !== false) {
                    $sections[] = ['title' => 'Growth Trend (Vector View)', 'type' => 'chart', 'url' => $svgCode, 'headers' => [], 'rows' => []];
                    $chartProcessed = true;
                }
            }

            if (!$chartProcessed) {
                // HTML Bar Chart Fallback
                $maxVal = 1;
                foreach ($growthRows as $r) {
                    $maxVal = max($maxVal, $r[1], $r[2], $r[3]);
                }
                $htmlChartRows = [];
                foreach (array_reverse($growthRows) as $r) {
                    $uW = ($r[1] / $maxVal) * 100;
                    $pW = ($r[2] / $maxVal) * 100;
                    $bW = ($r[3] / $maxVal) * 100;
                    $chartHtml = '<div style="margin-bottom:10px; border-bottom:1px solid #f1f5f9; padding-bottom:5px;">
                        <div style="font-size:10px; color:#64748b; margin-bottom:3px;">' . $r[0] . '</div>
                        <div style="margin-bottom:2px;"><div style="display:inline-block; width:' . $uW . '%; background:#4f46e5; height:10px; border-radius:2px;"></div> <span style="font-size:9px;">' . $r[1] . ' Customers</span></div>
                        <div style="margin-bottom:2px;"><div style="display:inline-block; width:' . $pW . '%; background:#f59e0b; height:10px; border-radius:2px;"></div> <span style="font-size:9px;">' . $r[2] . ' Providers</span></div>
                        <div><div style="display:inline-block; width:' . $bW . '%; background:#10b981; height:10px; border-radius:2px;"></div> <span style="font-size:9px;">' . $r[3] . ' Bookings</span></div>
                    </div>';
                    $htmlChartRows[] = [$chartHtml];
                }
                $sections[] = ['title' => 'Growth Visualization (Platform Stats)', 'headers' => ['Performance Trend'], 'rows' => $htmlChartRows];
            }

            // Section 4: Booking Success Rate Pie Chart
            $pieConfig = [
                'type' => 'pie',
                'data' => [
                    'labels' => ['Confirmed', 'Cancelled', 'Completed'],
                    'datasets' => [
                        [
                            'data' => [(int) $confirmed_b, (int) $cancel_b, (int) $success_b],
                            'backgroundColor' => ['#4f46e5', '#ef4444', '#10b981']
                        ]
                    ]
                ],
                'options' => [
                    'title' => ['display' => true, 'text' => 'Booking Success Ratio Analysis']
                ]
            ];

            $pieProcessed = false;
            if ($hasGD) {
                $url = "https://quickchart.io/chart?c=" . urlencode(json_encode($pieConfig));
                $data = @file_get_contents($url, false, stream_context_create(["ssl" => ["verify_peer" => false, "verify_peer_name" => false], "http" => ["timeout" => 7]]));
                if ($data) {
                    $sections[] = ['title' => 'Booking Success Rate', 'type' => 'chart', 'url' => 'data:image/png;base64,' . base64_encode($data), 'headers' => [], 'rows' => []];
                    $pieProcessed = true;
                }
            }
            if (!$pieProcessed) {
                $url = "https://quickchart.io/chart?format=svg&c=" . urlencode(json_encode($pieConfig));
                $svg = @file_get_contents($url, false, stream_context_create(["ssl" => ["verify_peer" => false, "verify_peer_name" => false], "http" => ["timeout" => 5]]));
                if ($svg && strpos($svg, '<svg') !== false) {
                    $sections[] = ['title' => 'Booking Success Rate (Vector)', 'type' => 'chart', 'url' => $svg, 'headers' => [], 'rows' => []];
                    $pieProcessed = true;
                }
            }

            $this->generatePDF($title, $sections, [], "admin_platform_overview.pdf");
            return;
        } elseif ($type === 'providers') {
            $title = "Service Providers Performance Report";
            $sections = [];

            // 1. KPI Data
            $total_p = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'provider'")->fetchColumn();
            $active_p = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'provider' AND status = 'active'")->fetchColumn();
            $pending_p = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'provider' AND status = 'pending'")->fetchColumn();
            $total_s = $this->db->query("SELECT COUNT(*) FROM services")->fetchColumn();

            $sections[] = [
                'title' => 'Provider Network Key Indicators',
                'headers' => ['Metric', 'Value'],
                'rows' => [
                    ['Total Providers Registered', $total_p],
                    ['Active Partners', $active_p],
                    ['Pending Applications', $pending_p],
                    ['Total Services Hosted', $total_s]
                ]
            ];

            // 2. Special List: Top 5 Most Booked Providers
            $top_p_query = "SELECT p.business_name, u.full_name, COUNT(a.id) as booking_count 
                           FROM provider_profiles p 
                           JOIN users u ON p.user_id = u.id 
                           LEFT JOIN appointments a ON p.user_id = a.provider_id 
                           GROUP BY p.user_id 
                           ORDER BY booking_count DESC LIMIT 5";
            $top_p = $this->db->query($top_p_query)->fetchAll(PDO::FETCH_ASSOC);

            $topRows = [];
            foreach ($top_p as $tp) {
                $topRows[] = [$tp['business_name'], $tp['full_name'], $tp['booking_count'] . " Bookings"];
            }

            $sections[] = [
                'title' => 'Top 5 Most Productive Providers',
                'headers' => ['Business Name', 'Owner', 'Total Bookings'],
                'rows' => $topRows
            ];

            // 3. Detailed Performance Directory
            $perf_query = "SELECT u.id, u.full_name, p.business_name, c.name as category_name, u.status, u.created_at,
                                 (SELECT COUNT(*) FROM services s WHERE s.provider_id = u.id) as service_count,
                                 (SELECT COUNT(*) FROM appointments a WHERE a.provider_id = u.id) as booking_count
                          FROM users u
                          JOIN provider_profiles p ON u.id = p.user_id
                          LEFT JOIN categories c ON p.category_id = c.id
                          WHERE u.role = 'provider'
                          ORDER BY booking_count DESC";
            $providers = $this->db->query($perf_query)->fetchAll(PDO::FETCH_ASSOC);

            $perfRows = [];
            foreach ($providers as $p) {
                $perfRows[] = [
                    $p['id'],
                    $p['business_name'] . "<br><small>" . $p['full_name'] . "</small>",
                    $p['category_name'] ?: 'N/A',
                    $p['service_count'] . " Services",
                    $p['booking_count'] . " Bookings",
                    $p['status'],
                    date('Y-m-d', strtotime($p['created_at']))
                ];
            }

            $sections[] = [
                'title' => 'Provider Performance Metrics Directory',
                'headers' => ['ID', 'Provider/Business', 'Category', 'Services', 'Bookings', 'Status', 'Registered'],
                'rows' => $perfRows
            ];

            // 4. Charts (At the End)
            $growthRows = [];
            for ($i = 0; $i < 6; $i++) {
                $mStart = date('Y-m-01 00:00:00', strtotime("-$i months"));
                $mEnd = date('Y-m-t 23:59:59', strtotime("-$i months"));
                $mLabel = date('F Y', strtotime("-$i months"));
                $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role = 'provider' AND created_at BETWEEN ? AND ?");
                $stmt->execute([$mStart, $mEnd]);
                $growthRows[] = ['label' => $mLabel, 'count' => $stmt->fetchColumn()];
            }
            $growthRows = array_reverse($growthRows);

            // Chart 1: Growth Trend
            $chartConfig1 = [
                'type' => 'bar',
                'data' => [
                    'labels' => array_column($growthRows, 'label'),
                    'datasets' => [['label' => 'New Provider Registrations', 'backgroundColor' => '#f59e0b', 'data' => array_column($growthRows, 'count')]]
                ],
                'options' => ['title' => ['display' => true, 'text' => '6-Month Provider Growth Trend']]
            ];

            // Chart 2: Category Distribution
            $cat_data = $this->db->query("SELECT c.name, COUNT(p.user_id) as count FROM categories c JOIN provider_profiles p ON c.id = p.category_id GROUP BY c.id")->fetchAll(PDO::FETCH_ASSOC);
            $chartConfig2 = [
                'type' => 'pie',
                'data' => [
                    'labels' => array_column($cat_data, 'name'),
                    'datasets' => [['data' => array_column($cat_data, 'count'), 'backgroundColor' => ['#4f46e5', '#f59e0b', '#10b981', '#ef4444', '#0ea5e9']]]
                ],
                'options' => ['title' => ['display' => true, 'text' => 'Provider Category Distribution']]
            ];

            $ctx = stream_context_create(["ssl" => ["verify_peer" => false, "verify_peer_name" => false], "http" => ["timeout" => 7]]);

            // Render Trend Chart
            $url1 = "https://quickchart.io/chart?c=" . urlencode(json_encode($chartConfig1));
            $img1 = @file_get_contents($url1, false, $ctx);
            if ($img1) {
                $sections[] = ['title' => 'Growth Visualization', 'type' => 'chart', 'url' => 'data:image/png;base64,' . base64_encode($img1), 'headers' => [], 'rows' => []];
            }

            // Render Category Chart
            $url2 = "https://quickchart.io/chart?c=" . urlencode(json_encode($chartConfig2));
            $img2 = @file_get_contents($url2, false, $ctx);
            if ($img2) {
                $sections[] = ['title' => 'Category diversity', 'type' => 'chart', 'url' => 'data:image/png;base64,' . base64_encode($img2), 'headers' => [], 'rows' => []];
            }

            $this->generatePDF($title, $sections, [], "admin_providers_performance_report.pdf");
            return;
        } elseif ($type === 'bookings') {
            $title = "Official Appointments & Bookings Analysis";
            $sections = [];

            // 1. KPI Data
            $total_b = $this->db->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
            $completed_b = $this->db->query("SELECT COUNT(*) FROM appointments WHERE status = 'completed'")->fetchColumn();
            $cancelled_b = $this->db->query("SELECT COUNT(*) FROM appointments WHERE status = 'cancelled'")->fetchColumn();

            $successRate = $total_b > 0 ? number_format(($completed_b / $total_b) * 100, 1) . "%" : "0%";

            $sections[] = [
                'title' => 'Operational Key Performance Indicators',
                'headers' => ['Metric', 'Value'],
                'rows' => [
                    ['Total Bookings Processed', $total_b],
                    ['Platform Success Rate', $successRate],
                    ['Cancelled Appointments', $cancelled_b]
                ]
            ];

            // 2. Activity Log (Table)
            $query = "SELECT a.id, a.appointment_date, a.start_time, a.created_at, u.full_name as customer_name, 
                             p.business_name as provider_name, s.service_name, a.status 
                      FROM appointments a
                      JOIN users u ON a.customer_id = u.id
                      JOIN provider_profiles p ON a.provider_id = p.user_id
                      JOIN services s ON a.service_id = s.id
                      ORDER BY a.appointment_date DESC";
            $bookings = $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);

            $bookingRows = [];
            foreach ($bookings as $b) {
                $bookingRows[] = [
                    $b['id'],
                    $b['appointment_date'] . "<br><small>at " . $b['start_time'] . "</small>",
                    $b['customer_name'],
                    $b['provider_name'],
                    $b['service_name'],
                    $b['status'],
                    date('Y-m-d', strtotime($b['created_at']))
                ];
            }

            $sections[] = [
                'title' => 'Detailed Appointments Activity Log',
                'headers' => ['ID', 'Appt Date/Time', 'Customer', 'Provider', 'Service', 'Status', 'Booked On'],
                'rows' => $bookingRows
            ];

            // 3. Visuals (Charts)
            $ctx = stream_context_create(["ssl" => ["verify_peer" => false, "verify_peer_name" => false], "http" => ["timeout" => 7]]);

            // Status Distribution Chart
            $status_data = $this->db->query("SELECT status, COUNT(*) as count FROM appointments GROUP BY status")->fetchAll(PDO::FETCH_ASSOC);
            $chartConfig1 = [
                'type' => 'doughnut',
                'data' => [
                    'labels' => array_column($status_data, 'status'),
                    'datasets' => [['data' => array_column($status_data, 'count'), 'backgroundColor' => ['#10b981', '#f59e0b', '#ef4444', '#4f46e5', '#3b82f6']]]
                ],
                'options' => ['title' => ['display' => true, 'text' => 'Booking Status Distribution']]
            ];

            $url1 = "https://quickchart.io/chart?c=" . urlencode(json_encode($chartConfig1));
            $img1 = @file_get_contents($url1, false, $ctx);
            if ($img1) {
                $sections[] = ['title' => 'Operational Health Visualization', 'type' => 'chart', 'url' => 'data:image/png;base64,' . base64_encode($img1), 'headers' => [], 'rows' => []];
            }

            $this->generatePDF($title, $sections, [], "admin_bookings_log.pdf");
            return;
        } elseif ($type === 'users') {
            $title = "Registered Customers Detailed Report";

            // 1. KPI Data
            $total_c = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
            $active_c = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'customer' AND status = 'active'")->fetchColumn();
            $monthStart = date('Y-m-01 00:00:00');
            $new_c = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'customer' AND created_at >= '$monthStart'")->fetchColumn();

            // Top customer (most bookings)
            $top_customer_query = "SELECT u.full_name, COUNT(a.id) as booking_count 
                                  FROM users u 
                                  JOIN appointments a ON u.id = a.customer_id 
                                  WHERE u.role = 'customer' 
                                  GROUP BY u.id 
                                  ORDER BY booking_count DESC LIMIT 1";
            $top_customer = $this->db->query($top_customer_query)->fetch(PDO::FETCH_ASSOC);

            $sections = [];
            $sections[] = [
                'title' => 'Customer Key Performance Indicators',
                'headers' => ['Metric', 'Value'],
                'rows' => [
                    ['Total Registered Customers', $total_c],
                    ['Active Customers', $active_c],
                    ['New Customers (This Month)', $new_c],
                    ['Most Frequent Customer', ($top_customer ? $top_customer['full_name'] . " (" . $top_customer['booking_count'] . " bookings)" : 'None')]
                ]
            ];

            // 2. Customer List
            $userModel = new User();
            $users = $userModel->getAllUsers();
            $customerList = [];
            foreach ($users as $u) {
                if ($u['role'] === 'customer') {
                    $customerList[] = [
                        $u['id'],
                        $u['full_name'],
                        $u['email'],
                        $u['status'],
                        date('Y-m-d', strtotime($u['created_at']))
                    ];
                }
            }

            $sections[] = [
                'title' => 'Registered Customers Directory',
                'headers' => ['ID', 'Full Name', 'Email', 'Status', 'Registered At'],
                'rows' => $customerList
            ];

            // 3. Registration Trend (Chart Data)
            $growthRows = [];
            for ($i = 0; $i < 6; $i++) {
                $mStart = date('Y-m-01 00:00:00', strtotime("-$i months"));
                $mEnd = date('Y-m-t 23:59:59', strtotime("-$i months"));
                $mLabel = date('F Y', strtotime("-$i months"));

                $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role = 'customer' AND created_at BETWEEN ? AND ?");
                $stmt->execute([$mStart, $mEnd]);
                $growthRows[] = ['label' => $mLabel, 'count' => $stmt->fetchColumn()];
            }
            $growthRows = array_reverse($growthRows);

            $chartConfig = [
                'type' => 'line',
                'data' => [
                    'labels' => array_column($growthRows, 'label'),
                    'datasets' => [
                        [
                            'label' => 'New Customer Registrations',
                            'borderColor' => '#4f46e5',
                            'backgroundColor' => 'rgba(79, 70, 229, 0.1)',
                            'data' => array_column($growthRows, 'count'),
                            'fill' => true,
                            'lineTension' => 0.4
                        ]
                    ]
                ],
                'options' => [
                    'title' => ['display' => true, 'text' => '6-Month Customer Registration Trend']
                ]
            ];

            $chartUrl = "https://quickchart.io/chart?c=" . urlencode(json_encode($chartConfig));
            $ctx = stream_context_create(["ssl" => ["verify_peer" => false, "verify_peer_name" => false], "http" => ["timeout" => 7]]);

            $hasGD = function_exists('imagecreatefrompng');
            $chartProcessed = false;

            if ($hasGD) {
                $imageData = @file_get_contents($chartUrl, false, $ctx);
                if ($imageData) {
                    $sections[] = [
                        'title' => 'Customer Growth Visualization',
                        'type' => 'chart',
                        'url' => 'data:image/png;base64,' . base64_encode($imageData),
                        'headers' => [],
                        'rows' => []
                    ];
                    $chartProcessed = true;
                }
            }

            if (!$chartProcessed) {
                $chartUrlSvg = "https://quickchart.io/chart?format=svg&c=" . urlencode(json_encode($chartConfig));
                $svgCode = @file_get_contents($chartUrlSvg, false, $ctx);
                if ($svgCode && strpos($svgCode, '<svg') !== false) {
                    $sections[] = ['title' => 'Customer Growth (Vector View)', 'type' => 'chart', 'url' => $svgCode, 'headers' => [], 'rows' => []];
                    $chartProcessed = true;
                }
            }

            if (!$chartProcessed) {
                // HTML Bar Chart Fallback
                $maxVal = 1;
                foreach ($growthRows as $r) {
                    $maxVal = max($maxVal, $r['count']);
                }
                $htmlChartRows = [];
                foreach ($growthRows as $r) {
                    $width = ($r['count'] / $maxVal) * 100;
                    $chartHtml = '<div style="margin-bottom:8px; border-bottom:1px solid #f1f5f9; padding-bottom:4px;">
                        <div style="font-size:10px; color:#64748b; margin-bottom:2px;">' . $r['label'] . '</div>
                        <div style="display:inline-block; width:' . $width . '%; background:#4f46e5; height:12px; border-radius:2px;"></div>
                        <span style="font-size:10px; margin-left:5px;">' . $r['count'] . ' Users</span>
                    </div>';
                    $htmlChartRows[] = [$chartHtml];
                }
                $sections[] = ['title' => 'Customer Registration Trend (Platform Stats)', 'headers' => ['Performance Trend'], 'rows' => $htmlChartRows];
            }

            $this->generatePDF($title, $sections, [], "admin_customers_report.pdf");
            return;
        } elseif ($type === 'services') {
            $title = "Platform Services Performance Catalog";
            $sections = [];

            // 1. KPI Data
            $total_s = $this->db->query("SELECT COUNT(*) FROM services")->fetchColumn();
            $active_s = $this->db->query("SELECT COUNT(*) FROM services WHERE status = 'active'")->fetchColumn();
            $avg_price = $this->db->query("SELECT AVG(price) FROM services")->fetchColumn();

            // Highest Rated Service
            $high_rated_query = "SELECT s.service_name, AVG(r.rating) as avg_r 
                                FROM services s 
                                JOIN reviews r ON s.id = r.service_id 
                                GROUP BY s.id 
                                ORDER BY avg_r DESC LIMIT 1";
            $top_rated = $this->db->query($high_rated_query)->fetch(PDO::FETCH_ASSOC);

            $sections[] = [
                'title' => 'Service Catalog Key Indicators',
                'headers' => ['Metric', 'Value'],
                'rows' => [
                    ['Total Services Listed', $total_s],
                    ['Active Services', $active_s],
                    ['Average Service Price', formatPrice($avg_price)],
                    ['Highest Rated Service', ($top_rated ? $top_rated['service_name'] . " (" . number_format($top_rated['avg_r'], 1) . "★)" : 'No ratings yet')]
                ]
            ];

            // 2. Special List: Top 5 Most Booked Services
            $top_svc_query = "SELECT s.service_name, u.full_name as provider_name, 
                                    COUNT(a.id) as booking_count,
                                    AVG(r.rating) as avg_rating
                             FROM services s 
                             JOIN users u ON s.provider_id = u.id 
                             LEFT JOIN appointments a ON s.id = a.service_id 
                             LEFT JOIN reviews r ON s.id = r.service_id 
                             GROUP BY s.id 
                             ORDER BY booking_count DESC LIMIT 5";
            $top_svc = $this->db->query($top_svc_query)->fetchAll(PDO::FETCH_ASSOC);

            $topRows = [];
            foreach ($top_svc as $ts) {
                $rText = $ts['avg_rating'] ? number_format($ts['avg_rating'], 1) . "★" : "N/A";
                $topRows[] = [$ts['service_name'], $ts['provider_name'], $ts['booking_count'] . " Bookings", $rText];
            }

            $sections[] = [
                'title' => 'Top 5 Most Popular Services',
                'headers' => ['Service Name', 'Provider', 'Total Bookings', 'Rating'],
                'rows' => $topRows
            ];

            // 3. Detailed Service Directory
            $svc_query = "SELECT s.*, c.name as category_name, u.full_name as provider_name,
                                (SELECT COUNT(*) FROM appointments a WHERE a.service_id = s.id) as booking_count,
                                (SELECT AVG(rating) FROM reviews r WHERE r.service_id = s.id) as avg_rating
                         FROM services s
                         JOIN categories c ON s.category_id = c.id
                         JOIN users u ON s.provider_id = u.id
                         ORDER BY booking_count DESC";
            $services = $this->db->query($svc_query)->fetchAll(PDO::FETCH_ASSOC);

            $svcRows = [];
            foreach ($services as $s) {
                $rating = $s['avg_rating'] ? number_format($s['avg_rating'], 1) . " ★" : "No ratings";
                $svcRows[] = [
                    $s['id'],
                    $s['service_name'],
                    $s['provider_name'],
                    $s['category_name'],
                    formatPrice($s['price']),
                    $rating,
                    $s['booking_count'] . " Bookings",
                    $s['status']
                ];
            }

            $sections[] = [
                'title' => 'Complete Service Performance Directory',
                'headers' => ['ID', 'Service Name', 'Provider', 'Category', 'Price', 'Rating', 'Bookings', 'Status'],
                'rows' => $svcRows
            ];

            // 4. Charts (At the End)
            $ctx = stream_context_create(["ssl" => ["verify_peer" => false, "verify_peer_name" => false], "http" => ["timeout" => 7]]);

            // Chart 1: Top 5 Services Bar Chart
            $chartConfig1 = [
                'type' => 'bar',
                'data' => [
                    'labels' => array_column($top_svc, 'service_name'),
                    'datasets' => [['label' => 'Total Bookings', 'backgroundColor' => '#4f46e5', 'data' => array_column($top_svc, 'booking_count')]]
                ],
                'options' => ['title' => ['display' => true, 'text' => 'Top 5 Services Performance']]
            ];
            $url1 = "https://quickchart.io/chart?c=" . urlencode(json_encode($chartConfig1));
            $img1 = @file_get_contents($url1, false, $ctx);
            if ($img1) {
                $sections[] = ['title' => 'Service Popularity Visualization', 'type' => 'chart', 'url' => 'data:image/png;base64,' . base64_encode($img1), 'headers' => [], 'rows' => []];
            }

            // Chart 2: Category Distribution
            $cat_data = $this->db->query("SELECT c.name, COUNT(s.id) as count FROM categories c JOIN services s ON c.id = s.category_id GROUP BY c.id")->fetchAll(PDO::FETCH_ASSOC);
            $chartConfig2 = [
                'type' => 'pie',
                'data' => [
                    'labels' => array_column($cat_data, 'name'),
                    'datasets' => [['data' => array_column($cat_data, 'count'), 'backgroundColor' => ['#4f46e5', '#f59e0b', '#10b981', '#ef4444', '#0ea5e9']]]
                ],
                'options' => ['title' => ['display' => true, 'text' => 'Services by Category']]
            ];
            $url2 = "https://quickchart.io/chart?c=" . urlencode(json_encode($chartConfig2));
            $img2 = @file_get_contents($url2, false, $ctx);
            if ($img2) {
                $sections[] = ['title' => 'Catalog diversity', 'type' => 'chart', 'url' => 'data:image/png;base64,' . base64_encode($img2), 'headers' => [], 'rows' => []];
            }

            $this->generatePDF($title, $sections, [], "admin_services_catalog_report.pdf");
            return;

        }

        $this->generatePDF($title, $headers, $rows, "admin_" . $type . "_report.pdf");
    }

    private function generatePDF($title, $sections_or_headers, $rows = [], $filename = 'report.pdf')
    {
        $sections = [];
        // Handle backward compatibility: detect if it's a list of sections or just a header array
        $isHeadersArray = is_array($sections_or_headers) && !empty($sections_or_headers) && !is_array($sections_or_headers[0]);

        if (is_string($sections_or_headers) || $isHeadersArray) {
            $sections[] = [
                'title' => '',
                'headers' => is_string($sections_or_headers) ? [$sections_or_headers] : $sections_or_headers,
                'rows' => $rows
            ];
        } else {
            $sections = $sections_or_headers;
        }

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
            <style>
                body { font-family: "DejaVu Sans", sans-serif; color: #333; margin: 0; padding: 0; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
                .title { font-size: 24px; font-weight: bold; color: #1e1b4b; margin-bottom: 5px; }
                .date { font-size: 11px; color: #64748b; }
                .section { margin-top: 30px; }
                .section-title { font-size: 16px; font-weight: bold; color: #4f46e5; margin-bottom: 10px; border-left: 4px solid #4f46e5; padding-left: 10px; }
                table { width: 100%; border-collapse: collapse; margin-top: 5px; page-break-inside: auto; }
                th { background-color: #f8fafc; color: #4f46e5; font-size: 11px; text-transform: uppercase; text-align: left; padding: 10px; border-bottom: 1px solid #e2e8f0; }
                td { padding: 10px; border-bottom: 1px solid #f1f5f9; font-size: 12px; vertical-align: top; }
                tr:nth-child(even) { background-color: #fafafa; }
                .footer { position: fixed; bottom: -20px; left: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; padding: 10px 0; border-top: 1px solid #f1f5f9; }
                @page { margin: 40px 40px 60px 40px; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="title">' . $title . '</div>
                <div class="date">Official Platform Report - Generated on ' . date('Y-m-d H:i') . '</div>
            </div>';

        foreach ($sections as $section) {
            $html .= '<div class="section">';
            if (!empty($section['title'])) {
                $html .= '<div class="section-title">' . $section['title'] . '</div>';
            }

            if (isset($section['type']) && $section['type'] === 'chart') {
                $html .= '<div style="text-align: center; margin-top: 10px; width: 100%; max-width: 700px; margin-left: auto; margin-right: auto;">';
                if (strpos($section['url'], '<svg') !== false) {
                    // Embedding SVG directly (higher compatibility)
                    $html .= $section['url'];
                } else {
                    $html .= '<img src="' . $section['url'] . '" style="width: 100%; height: auto; border: 1px solid #e2e8f0; border-radius: 8px;">';
                }
                $html .= '</div>';
            } else {
                $html .= '<table>
                    <thead>
                        <tr>';
                foreach ($section['headers'] as $h) {
                    $html .= '<th>' . $h . '</th>';
                }
                $html .= '  </tr>
                    </thead>
                    <tbody>';
                foreach ($section['rows'] as $row) {
                    $html .= '<tr>';
                    foreach ($row as $cell) {
                        $html .= '<td>' . $cell . '</td>';
                    }
                    $html .= '</tr>';
                }
                $html .= '
                        </tbody>
                    </table>';
            }
            $html .= '</div>';
        }

        $html .= '
            <div class="footer">
                TimeBuddy Platform - Confidential Internal Document
            </div>
        </body>
        </html>';

        $dompdf = new Dompdf();
        $options = $dompdf->getOptions();
        $options->set('isRemoteEnabled', true);
        $dompdf->setOptions($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');

        try {
            $dompdf->render();
        } catch (Exception $e) {
            // Handle GD errors or other rendering exceptions gracefully
            if (strpos($e->getMessage(), 'GD extension') !== false) {
                // Remove the chart and try to render again without it
                $html = preg_replace('/<img[^>]+type="chart"[^>]*>/i', '<p style="color:red;">[Chart could not be rendered: GD extension missing]</p>', $html);
                $dompdf->loadHtml($html);
                $dompdf->render();
            } else {
                throw $e; // Re-throw if it's something else
            }
        }

        $dompdf->stream($filename, ["Attachment" => true]);
        exit();
    }

    // ==================== ADVANCE PAYMENT OPTIONS MANAGEMENT ====================
    public function advancePaymentOptions()
    {
        require_once 'app/models/AdvancePaymentOption.php';
        $optionModel = new AdvancePaymentOption();

        // Fetch Refund Policy Clusters
        $stmt = $this->db->prepare("
            SELECT 
                ps.refund_policy, 
                pp.business_name,
                pp.user_id as provider_id
            FROM provider_profiles pp
            JOIN users u ON pp.user_id = u.id
            LEFT JOIN provider_settings ps ON pp.user_id = ps.provider_id
            WHERE u.status = 'active'
        ");
        $stmt->execute();
        $policyRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Group by policy
        $refundPolicies = [
            'standard' => ['label' => 'Standard Policy', 'providers' => []],
            'flexible' => ['label' => 'Flexible Policy', 'providers' => []],
            'strict' => ['label' => 'Strict Policy', 'providers' => []]
        ];

        foreach ($policyRows as $row) {
            $policy = $row['refund_policy'] ?: 'standard';
            if (isset($refundPolicies[$policy])) {
                $refundPolicies[$policy]['providers'][] = $row;
            }
        }

        $this->view('admin/advance_payment_options', [
            'options' => $optionModel->getAll(),
            'refundPolicies' => $refundPolicies
        ]);
    }

    public function addAdvancePaymentOption()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $type = $_POST['type'];
            $value = $_POST['value'];
            $label = trim($_POST['label']);

            require_once 'app/models/AdvancePaymentOption.php';
            $optionModel = new AdvancePaymentOption();
            if ($optionModel->add($type, $value, $label)) {
                header('Location: ' . BASE_URL . '/admin/advancePaymentOptions?success=added');
                exit();
            }
        }
    }

    public function updateAdvancePaymentOption()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $type = $_POST['type'];
            $value = $_POST['value'];
            $label = trim($_POST['label']);

            require_once 'app/models/AdvancePaymentOption.php';
            $optionModel = new AdvancePaymentOption();
            if ($optionModel->update($id, $type, $value, $label)) {
                header('Location: ' . BASE_URL . '/admin/advancePaymentOptions?success=updated');
                exit();
            }
        }
    }

    public function deleteAdvancePaymentOption($id)
    {
        require_once 'app/models/AdvancePaymentOption.php';
        $optionModel = new AdvancePaymentOption();
        if ($optionModel->delete($id)) {
            header('Location: ' . BASE_URL . '/admin/advancePaymentOptions?success=deleted');
            exit();
        }
    }

    // ── PDF REPORT DOWNLOADS ─────────────────────────────────────────────────
    public function downloadReport($type = 'revenue')
    {
        require_once 'app/services/ReportService.php';
        $reportService = new ReportService();

        switch ($type) {
            case 'revenue':
                $reportService->adminPlatformRevenue();
                break;
            case 'performance':
                $reportService->adminProviderPerformance();
                break;
            case 'refunds':
                $reportService->adminRefunds();
                break;
            default:
                $reportService->adminPlatformRevenue();
        }
    }
}
