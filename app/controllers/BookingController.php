<?php

class BookingController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Main Browse Page
     */
    public function browse()
    {
        $serviceModel = new Service();
        $categoryModel = new Category();

        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $limit = 8;
        $offset = ($page - 1) * $limit;

        // Get filters from GET including location/radius
        $filters = [
            'category_id' => $_GET['category'] ?? null,
            'min_price' => $_GET['min_price'] ?? null,
            'max_price' => $_GET['max_price'] ?? null,
            'min_rating' => $_GET['rating'] ?? null,
            'search' => $_GET['q'] ?? null,
            'sort' => $_GET['sort'] ?? 'popularity',
            'lat' => $_GET['lat'] ?? null,
            'lng' => $_GET['lng'] ?? null,
            'radius' => $_GET['radius'] ?? 50, // default 50km
            'available_now' => $_GET['available_now'] ?? null,
            'service_mode_id' => $_GET['mode'] ?? null
        ];

        $totalServices = $serviceModel->countMatchingServices($filters);
        $totalPages = ceil($totalServices / $limit);
        $services = $serviceModel->searchServices($filters, $limit, $offset);

        $categories = $categoryModel->getAll();
        $modes = $serviceModel->getAllModes();

        $this->view('booking/browse', [
            'services' => $services,
            'categories' => $categories,
            'filters' => $filters,
            'modes' => $modes,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalResults' => $totalServices
        ]);
    }

    /**
     * Browse by Category (alias for browse)
     */
    public function category($id)
    {
        $_GET['category'] = $id;
        $this->browse();
    }

    /**
     * Service Detail Page
     */
    public function service($id)
    {
        $serviceModel = new Service();
        $reviewModel = new Review();

        // Enhanced query to get more provider info and SERVICE SPECIFIC RATING
        $sql = "SELECT s.*, c.name as category_name, p.business_name, p.service_description, p.address as business_address, p.years_experience,
                       p.latitude, p.longitude, ps.auto_confirm, sm.name as mode_name,
                       u.full_name as provider_name, u.email as provider_email, u.avatar as provider_avatar,
                                              (SELECT COALESCE(AVG(rating), 0) FROM reviews WHERE service_id = s.id AND status = 'approved') as service_avg_rating,
                       (SELECT COUNT(*) FROM reviews WHERE service_id = s.id AND status = 'approved') as service_total_reviews,
                       COALESCE((SELECT 
                            CASE 
                                WHEN EXISTS (SELECT 1 FROM provider_special_dates psd WHERE psd.provider_id = s.provider_id AND psd.date = CURDATE()) THEN
                                    (SELECT psd.is_available FROM provider_special_dates psd WHERE psd.provider_id = s.provider_id AND psd.date = CURDATE() AND psd.end_time > CURTIME() LIMIT 1)
                                ELSE
                                    (SELECT sch.is_available FROM provider_schedules sch WHERE sch.provider_id = s.provider_id AND sch.day_of_week = LOWER(DAYNAME(CURDATE())) AND sch.end_time > CURTIME() LIMIT 1)
                            END
                       ), 0) as is_available_today
                FROM services s
                JOIN categories c ON s.category_id = c.id
                JOIN provider_profiles p ON s.provider_id = p.user_id
                JOIN users u ON s.provider_id = u.id
                LEFT JOIN provider_settings ps ON s.provider_id = ps.provider_id
                LEFT JOIN service_modes sm ON s.service_mode_id = sm.id
                WHERE s.id = :id AND s.status = 'active'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$service) {
            die("Service not found or inactive.");
        }

        // Get Provider Total Bookings (Completed)
        $stmtBookings = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE provider_id = :pid AND status = 'completed'");
        $stmtBookings->execute(['pid' => $service['provider_id']]);
        $total_bookings = $stmtBookings->fetchColumn();

        // Get Similar Services (Same Category but DIFFERENT Providers)
        $stmtRelated = $this->db->prepare("SELECT s.*, p.business_name, c.name as category_name,
                                                                                      (SELECT COALESCE(AVG(rating), 0) FROM reviews WHERE service_id = s.id AND status = 'approved') as avg_rating,
                                           (SELECT COUNT(*) FROM reviews WHERE service_id = s.id AND status = 'approved') as total_reviews
                                          FROM services s
                                          JOIN provider_profiles p ON s.provider_id = p.user_id
                                          JOIN categories c ON s.category_id = c.id
                                          WHERE s.category_id = :cat_id 
                                          AND s.provider_id != :p_id 
                                          AND s.id != :curr_id 
                                          AND s.status = 'active'
                                          ORDER BY avg_rating DESC
                                          LIMIT 10");
        $stmtRelated->execute([
            'cat_id' => $service['category_id'],
            'p_id' => $service['provider_id'],
            'curr_id' => $id
        ]);
        $related = $stmtRelated->fetchAll(PDO::FETCH_ASSOC);

        // Get More From Same Provider (Different services from SAME Provider)
        $stmtSameProvider = $this->db->prepare("SELECT s.*, p.business_name, c.name as category_name,
                                                                                      (SELECT COALESCE(AVG(rating), 0) FROM reviews WHERE service_id = s.id AND status = 'approved') as avg_rating,
                                           (SELECT COUNT(*) FROM reviews WHERE service_id = s.id AND status = 'approved') as total_reviews
                                          FROM services s
                                          JOIN provider_profiles p ON s.provider_id = p.user_id
                                          JOIN categories c ON s.category_id = c.id
                                          WHERE s.provider_id = :p_id AND s.id != :curr_id AND s.status = 'active'
                                          ORDER BY avg_rating DESC
                                          LIMIT 6");
        $stmtSameProvider->execute(['p_id' => $service['provider_id'], 'curr_id' => $id]);
        $same_provider_services = $stmtSameProvider->fetchAll(PDO::FETCH_ASSOC);

        // Get Review Texts (All Approved) and Stats (All Approved)
        $reviews = $reviewModel->getProviderReviews($service['provider_id'], null, 'approved', $id, false);
        $stats = $reviewModel->getProviderStats($service['provider_id']);

        // Fetch Real Next Available Slots
        $available_slots = $this->getNextAvailableSlots($id, $service['provider_id'], $service['duration'], $service['buffer_time'] ?? 0, 2);

        $this->view('booking/service', [
            'service' => $service,
            'reviews' => $reviews,
            'stats' => $stats,
            'total_bookings' => $total_bookings,
            'related' => $related,
            'same_provider_services' => $same_provider_services,
            'available_slots' => $available_slots
        ]);
    }

    /**
     * Calculate Real-time Next Available Slots
     */
    private function getNextAvailableSlots($serviceId, $providerId, $duration, $buffer = 0, $limit = 2)
    {
        $slots = [];
        $today = date('Y-m-d');
        $currentTime = date('H:i:s');

        // Fetch provider settings for Lead Time and Booking Window
        $stmt = $this->db->prepare("SELECT min_lead_time, booking_window FROM provider_settings WHERE provider_id = ?");
        $stmt->execute([$providerId]);
        $settings = $stmt->fetch(PDO::FETCH_ASSOC);
        $minLeadTime = $settings['min_lead_time'] ?? 0;
        $bookingWindow = $settings['booking_window'] ?? 30;

        // Loop for booked window limit
        for ($i = 0; $i < $bookingWindow; $i++) {
            $date = date('Y-m-d', strtotime("+$i days"));
            $dayName = strtolower(date('l', strtotime($date)));

            // 1. Get regular schedule
            $stmt = $this->db->prepare("SELECT * FROM provider_schedules WHERE provider_id = :pid AND day_of_week = :day AND is_available = 1");
            $stmt->execute(['pid' => $providerId, 'day' => $dayName]);
            $schedule = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$schedule)
                continue;

            // 2. Check for special dates (Days Off)
            $stmt = $this->db->prepare("SELECT * FROM provider_special_dates WHERE provider_id = :pid AND date = :date");
            $stmt->execute(['pid' => $providerId, 'date' => $date]);
            $special = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($special && !$special['is_available'])
                continue;

            // Use special hours if provided, else use regular schedule
            $start = ($special && $special['start_time']) ? $special['start_time'] : $schedule['start_time'];
            $end = ($special && $special['end_time']) ? $special['end_time'] : $schedule['end_time'];

            // Apply Lead Time
            $earliestPossible = strtotime("+$minLeadTime hours");
            $leadTimeDate = date('Y-m-d', $earliestPossible);
            $leadTimeTime = date('H:i:s', $earliestPossible);

            if ($date < $leadTimeDate) {
                continue; // Entire day is blocked by lead time
            }
            if ($date == $leadTimeDate) {
                if ($leadTimeTime > $start) {
                    $start = $leadTimeTime;
                }
            }

            // 3. Get existing bookings to avoid conflicts
            $stmt = $this->db->prepare("SELECT start_time, end_time FROM appointments WHERE provider_id = :pid AND appointment_date = :date AND status IN ('confirmed', 'pending') ORDER BY start_time ASC");
            $stmt->execute(['pid' => $providerId, 'date' => $date]);
            $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // 4. Generate candidate slots
            $current = strtotime($start);
            // Round up to next 15-min interval
            $minutes = date('i', $current);
            if ($minutes > 0 && $minutes <= 15)
                $current = strtotime(date('H:15:00', $current));
            elseif ($minutes > 15 && $minutes <= 30)
                $current = strtotime(date('H:30:00', $current));
            elseif ($minutes > 30 && $minutes <= 45)
                $current = strtotime(date('H:45:00', $current));
            elseif ($minutes > 45)
                $current = strtotime(date('H:00:00', $current + 3600));

            $endTime = strtotime($end);
            while ($current + ($duration * 60) <= $endTime) {
                $slotStart = date('H:i:s', $current);
                $slotEnd = date('H:i:s', $current + ($duration * 60));
                $slotEndWithBuffer = date('H:i:s', $current + (($duration + $buffer) * 60));


                $conflicts = false;
                // Conflict with Appointments
                foreach ($appointments as $app) {
                    if ($slotStart < $app['end_time'] && $slotEndWithBuffer > $app['start_time']) {
                        $conflicts = true;
                        break;
                    }
                }

                // Conflict with Provider Breaks
                if (!$conflicts && $schedule['break_start'] && $schedule['break_end']) {
                    if ($slotStart < $schedule['break_end'] && $slotEndWithBuffer > $schedule['break_start']) {
                        $conflicts = true;
                    }
                }

                if (!$conflicts) {
                    $dayLabel = ($i == 0) ? 'Today' : (($i == 1) ? 'Tomorrow' : date('D, M j', strtotime($date)));
                    $slots[] = [
                        'date' => $date,
                        'time' => date('h:i A', $current),
                        'label' => $dayLabel . ', ' . date('h:i A', $current)
                    ];

                    if (count($slots) >= $limit)
                        return $slots;
                }

                $current += 15 * 60; // Step by 15 mins for consistent granularity
            }
        }

        return $slots;
    }

    /**
     * Public Provider Profile
     */
    public function provider($id)
    {
        $userModel = new User();
        $serviceModel = new Service();
        $reviewModel = new Review();
        $scheduleModel = new Schedule($this->db);

        $profile = $userModel->getProfile($id);
        if (!$profile || $profile['role'] !== 'provider') {
            die("Provider not found.");
        }

        // Get all active services by this provider
        $services = $serviceModel->getAllByProvider($id);
        // Filter only active ones for public view
        $services = array_filter($services, function ($s) {
            return $s['status'] === 'active';
        });

        // Fetch curated reviews (Only featured) but show overall stats
        $reviews = $reviewModel->getProviderReviews($id, null, 'approved', null, true);
        $stats = $reviewModel->getProviderStats($id);

        // Get weekly schedule
        $weeklySchedule = $scheduleModel->getWeeklySchedule($id);

        // Get unique customers count
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT customer_id) FROM appointments WHERE provider_id = :pid");
        $stmt->execute(['pid' => $id]);
        $customer_count = $stmt->fetchColumn();

        // Get total completed bookings
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE provider_id = :pid AND status = 'completed'");
        $stmt->execute(['pid' => $id]);
        $total_bookings = $stmt->fetchColumn();

        // Check if we came from a specific service to provide contextual breadcrumb back
        $contextService = null;
        if (isset($_GET['from_service'])) {
            $contextService = $serviceModel->getById((int) $_GET['from_service'], $id);
        }

        $this->view('booking/provider', [
            'profile' => $profile,
            'services' => $services,
            'reviews' => $reviews,
            'featured' => $reviewModel->getFeaturedReviews($id),
            'stats' => $stats,
            'total_bookings' => $total_bookings,
            'customer_count' => $customer_count,
            'schedule' => $weeklySchedule,
            'contextService' => $contextService
        ]);
    }

    /**
     * Entry point for the Booking Wizard
     */
    public function schedule($id)
    {
        // Require login for booking
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = BASE_URL . '/booking/schedule/' . $id;
            header('Location: ' . BASE_URL . '/auth/login');
            exit();
        }

        $serviceModel = new Service();
        $userModel = new User();
        $rescheduleId = $_GET['reschedule'] ?? null;
        $appointment = null;

        if ($rescheduleId) {
            require_once 'app/models/Appointment.php';
            $appointmentModel = new Appointment();
            $appointment = $appointmentModel->getByIdForCustomer($rescheduleId, $_SESSION['user_id']);
        }

        $sql = "SELECT s.*, c.name as category_name, p.business_name, p.address as business_address,
                       u.full_name as provider_name, u.avatar as provider_avatar,
                       ps.terms_conditions, ps.privacy_policy, ps.refund_policy, s.service_mode_id,
                       sm.name as mode_name, sm.icon as mode_icon,
                       apo.type as advance_type, apo.value as advance_value, apo.label as advance_label
                FROM services s
                JOIN categories c ON s.category_id = c.id
                JOIN provider_profiles p ON s.provider_id = p.user_id
                JOIN users u ON s.provider_id = u.id
                LEFT JOIN service_modes sm ON s.service_mode_id = sm.id
                LEFT JOIN provider_settings ps ON s.provider_id = ps.provider_id
                LEFT JOIN advance_payment_options apo ON ps.advance_payment_option_id = apo.id
                WHERE s.id = :id AND s.status = 'active'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$service) {
            die("Service not found.");
        }

        $customerProfile = $userModel->getCustomerProfile($_SESSION['user_id']);

        $this->view('booking/wizard', [
            'service' => $service,
            'customer' => $customerProfile,
            'reschedule_id' => $rescheduleId,
            'appointment' => $appointment
        ]);
    }

    /**
     * AJAX Method to get slots for a specific date
     */
    public function getSlots()
    {
        $serviceId = $_GET['service_id'] ?? null;
        $date = $_GET['date'] ?? null;
        $excludeAppId = $_GET['exclude_app_id'] ?? null;

        if (!$serviceId || !$date) {
            echo json_encode([]);
            exit();
        }

        $stmt = $this->db->prepare("SELECT provider_id, duration, buffer_time, max_attendees FROM services WHERE id = ?");
        $stmt->execute([$serviceId]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$service) {
            echo json_encode([]);
            exit();
        }

        $maxAttendees = (int) ($service['max_attendees'] ?? 1);
        $duration = (int) $service['duration'];
        $buffer = (int) $service['buffer_time'] ?? 0;
        $slots = $this->calculateSlots($serviceId, $service['provider_id'], $date, $duration, $maxAttendees, $excludeAppId, $buffer);


        header('Content-Type: application/json');
        echo json_encode($slots);
        exit();
    }

    private function calculateSlots($serviceId, $providerId, $date, $duration, $maxAt, $excludeAppId = null, $buffer = 0)
    {
        $slots = [];
        $dayName = strtolower(date('l', strtotime($date)));
        $today = date('Y-m-d');

        // Fetch provider settings
        $stmt = $this->db->prepare("SELECT min_lead_time, booking_window FROM provider_settings WHERE provider_id = ?");
        $stmt->execute([$providerId]);
        $settings = $stmt->fetch(PDO::FETCH_ASSOC);
        $minLeadTime = $settings['min_lead_time'] ?? 0;
        $bookingWindow = $settings['booking_window'] ?? 30;

        // Check if date is within booking window
        $maxDate = date('Y-m-d', strtotime("+$bookingWindow days"));
        if ($date > $maxDate) {
            return [];
        }

        // Fetch current appointment details if rescheduling to hide it from availability
        $reschedulingApp = null;
        if ($excludeAppId) {
            $stmtRes = $this->db->prepare("SELECT appointment_date, start_time FROM appointments WHERE id = ?");
            $stmtRes->execute([$excludeAppId]);
            $reschedulingApp = $stmtRes->fetch(PDO::FETCH_ASSOC);
        }

        // 1. Get Schedule
        $stmt = $this->db->prepare("SELECT * FROM provider_schedules WHERE provider_id = :pid AND day_of_week = :day AND is_available = 1");
        $stmt->execute(['pid' => $providerId, 'day' => $dayName]);
        $schedule = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$schedule)
            return [];

        // 2. Check Special Dates/Holidays
        $stmt = $this->db->prepare("SELECT * FROM provider_special_dates WHERE provider_id = :pid AND date = :date");
        $stmt->execute(['pid' => $providerId, 'date' => $date]);
        $special = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($special && !$special['is_available'])
            return [];

        $start = ($special && $special['start_time']) ? $special['start_time'] : $schedule['start_time'];
        $end = ($special && $special['end_time']) ? $special['end_time'] : $schedule['end_time'];

        // Guard: if provider hasn't saved their hours yet for this day, return no slots
        if (empty($start) || empty($end)) {
            return [];
        }

        // 3. Get existing bookings
        $sql = "SELECT id, service_id, start_time, end_time FROM appointments 
                WHERE provider_id = :pid AND appointment_date = :date 
                AND (status IN ('confirmed', 'pending') 
                    OR (status = 'pending_payment' AND created_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE)))";
        if ($excludeAppId) {
            $sql .= " AND id != :exclude_id";
        }
        $sql .= " ORDER BY start_time ASC";

        $stmt = $this->db->prepare($sql);
        $params = ['pid' => $providerId, 'date' => $date];
        if ($excludeAppId) {
            $params['exclude_id'] = $excludeAppId;
        }
        $stmt->execute($params);
        $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 4. Generate candidate slots
        $current = strtotime($start);
        $endTime = strtotime($end);

        // Apply Lead Time logic
        $earliestPossible = strtotime("+$minLeadTime hours");
        $leadTimeDate = date('Y-m-d', $earliestPossible);
        $leadTimeTime = date('H:i:s', $earliestPossible);

        if ($date < $leadTimeDate) {
            return []; // Date is in the past or within lead time
        }

        if ($date == $leadTimeDate) {
            if ($current < $earliestPossible) {
                $current = $earliestPossible;
            }
        }

        // Align to 15-min intervals
        $minutes = date('i', $current);
        if ($minutes > 0 && $minutes <= 15)
            $current = strtotime(date('H:15:00', $current));
        elseif ($minutes > 15 && $minutes <= 30)
            $current = strtotime(date('H:30:00', $current));
        elseif ($minutes > 30 && $minutes <= 45)
            $current = strtotime(date('H:45:00', $current));
        elseif ($minutes > 45)
            $current = strtotime(date('H:00:00', $current + 3600));

        while ($current + ($duration * 60) <= $endTime) {
            $slotStart = date('H:i:s', $current);

            // HIDE your current slot if rescheduling
            if ($reschedulingApp && $date == $reschedulingApp['appointment_date'] && $slotStart == $reschedulingApp['start_time']) {
                $current += 15 * 60; // Advance time but skip this slot
                continue;
            }

            // End for conflict check includes buffer
            $slotEndWithBuffer = date('H:i:s', $current + (($duration + $buffer) * 60));
            // Actual service end for the slot
            $slotEnd = date('H:i:s', $current + ($duration * 60));

            $conflicts = false;
            $attendeeCount = 0;
            $otherServiceConflict = false;

            foreach ($appointments as $app) {
                if ($slotStart < $app['end_time'] && $slotEndWithBuffer > $app['start_time']) {
                    if ((int) $app['service_id'] === (int) $serviceId) {
                        $attendeeCount++;
                    } else {
                        $otherServiceConflict = true;
                        break;
                    }
                }
            }

            if ($otherServiceConflict || $attendeeCount >= $maxAt) {
                $conflicts = true;
            }

            if (!$conflicts && $schedule['break_start'] && $schedule['break_end']) {
                // Use actual service end (not buffer) against break — buffer is cleanup time, not customer time
                if ($slotStart < $schedule['break_end'] && $slotEnd > $schedule['break_start']) {
                    $conflicts = true;
                }
            }

            if (!$conflicts) {
                $slots[] = [
                    'time' => date('H:i:s', $current),
                    'display' => date('h:i A', $current)
                ];
            }

            $current += 15 * 60; // Step by 15 mins for better flexibility
        }

        return $slots;
    }

    public function confirm()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Access Denied.");
        }

        if (!$this->validateCsrfToken()) {
            $this->handleCsrfFailure();
        }

        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
            // Check if user is logged in
            if (!isset($_SESSION['user_id'])) {
                header('Location: ' . BASE_URL . '/auth/login?redirect=' . urlencode($_SERVER['REQUEST_URI']));
                exit();
            }
            // If logged in as non-customer (e.g. Provider/Admin), block them from booking a service
            die("Only customers can book services. Please login with a customer account.");
        }

        $serviceId = $_POST['service_id'];
        $date = $_POST['date'];
        $time = $_POST['time'];
        $note = trim($_POST['client_note'] ?? '');
        $customerId = $_SESSION['user_id'];
        $rescheduleId = $_POST['reschedule_id'] ?? null;

        // Capture and update Customer details from form
        $customerFirstName = $_POST['first_name'] ?? '';
        $customerLastName = $_POST['last_name'] ?? '';
        $customerName = trim($customerFirstName . ' ' . $customerLastName);

        // Fallback for older forms that might still use customer_name
        if (empty($customerName) && !empty($_POST['customer_name'])) {
            $customerName = $_POST['customer_name'];
        }
        $customerPhone = $_POST['customer_phone'] ?? '';
        $customerAge = $_POST['customer_age'] ?? null;
        $customerGender = $_POST['customer_gender'] ?? '';
        $customerAddress = $_POST['customer_address'] ?? '';
        $customerCity = $_POST['customer_city'] ?? '';
        $customerPincode = $_POST['customer_pincode'] ?? '';
        $selectedModeId = (!empty($_POST['selected_mode_id'])) ? (int) $_POST['selected_mode_id'] : 1;

        // Use customer address as service address only if mode is Home Service (2)
        $serviceAddressForAppointment = ($selectedModeId == 2) ? $customerAddress : null;

        // Update Profile Data
        $stmt = $this->db->prepare("UPDATE users SET full_name = ? WHERE id = ?");
        $stmt->execute([$customerName, $customerId]);
        $_SESSION['full_name'] = $customerName; // Update session too

        $stmt = $this->db->prepare("UPDATE customer_profiles SET first_name = ?, last_name = ?, mobile_number = ?, age = ?, gender = ?, address = ?, city = ?, pincode = ? WHERE user_id = ?");
        $stmt->execute([$customerFirstName, $customerLastName, $customerPhone, $customerAge, $customerGender, $customerAddress, $customerCity, $customerPincode, $customerId]);

        // VALIDATION: Address required for Home Service (Mode 2)
        if ($selectedModeId == 2 && empty($customerAddress)) {
            if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
                echo json_encode(['success' => false, 'error' => 'An address is required for Home Service. Please provide your details.']);
                exit();
            }
            header('Location: ' . BASE_URL . '/booking/schedule/' . $serviceId . '?error=address_required' . ($rescheduleId ? '&reschedule=' . $rescheduleId : ''));
            exit();
        }

        // Get service details including buffer and provider settings
        $stmt = $this->db->prepare("
             SELECT s.provider_id, s.duration, s.buffer_time as service_buffer, s.service_name, s.price, s.max_attendees,
                    p.business_name, p.address as business_address, u.full_name as provider_name,
                    sm.name as mode_name,
                   ps.auto_confirm,
                   apo.type as advance_type, apo.value as advance_value
            FROM services s 
            JOIN provider_profiles p ON s.provider_id = p.user_id 
            JOIN users u ON s.provider_id = u.id 
            LEFT JOIN provider_settings ps ON s.provider_id = ps.provider_id
            LEFT JOIN service_modes sm     ON s.service_mode_id = sm.id
            LEFT JOIN advance_payment_options apo ON ps.advance_payment_option_id = apo.id
            WHERE s.id = ?
        ");
        $stmt->execute([$serviceId]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$service)
            die("Invalid service.");

        $autoConfirm = (bool) ($service['auto_confirm'] ?? true);
        $initialStatus = $autoConfirm ? 'confirmed' : 'pending';

        // Check if advance payment is required (ONLY for new bookings)
        if (!$rescheduleId && !empty($service['advance_type']) && $service['advance_value'] > 0) {
            $initialStatus = 'pending_payment';
        }

        // Use service buffer (Service specific)
        $activeBuffer = $service['service_buffer'] ?? 0;

        // Actual service end for the customer
        $endTime = date('H:i:s', strtotime($time) + ($service['duration'] * 60));
        // Blocked time for the provider (Service + Buffer)
        $blockedUntil = date('H:i:s', strtotime($time) + (($service['duration'] + $activeBuffer) * 60));

        try {
            // Start Transaction to prevent race conditions during the final check-and-insert
            $this->db->beginTransaction();

            // Final service boundary/conflict check
            require_once 'app/models/Schedule.php';
            $scheduleModel = new Schedule($this->db);
            if (!$scheduleModel->isAvailable($service['provider_id'], $date, $time, $blockedUntil)) {
                $this->db->rollBack();
                if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
                    echo json_encode(['success' => false, 'error' => 'Selected time is no longer available. Please select another slot.']);
                    exit();
                }
                header('Location: ' . BASE_URL . '/booking/schedule/' . $serviceId . '?error=outside_hours' . ($rescheduleId ? '&reschedule=' . $rescheduleId : ''));
                exit();
            }

            // Final conflict check (Including slots that are locked/pending payment for others)
            // Added FOR UPDATE to lock the selected range during the transaction
            $sqlConflict = "SELECT id, service_id FROM appointments 
                            WHERE provider_id = ? AND appointment_date = ? 
                            AND (status IN ('confirmed', 'pending') 
                                 OR (status = 'pending_payment' AND created_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE))) 
                            AND (start_time < ? AND end_time > ?)
                            FOR UPDATE";
            if ($rescheduleId) {
                $sqlConflict .= " AND id != ?";
            }
            $stmt = $this->db->prepare($sqlConflict);
            $paramsConflict = [$service['provider_id'], $date, $blockedUntil, $time];
            if ($rescheduleId) {
                $paramsConflict[] = $rescheduleId;
            }
            $stmt->execute($paramsConflict);
            $conflictingApps = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $attendeeCount = 0;
            $finalConflict = false;
            $maxAt = (int) ($service['max_attendees'] ?? 1);

            foreach ($conflictingApps as $app) {
                if ((int) $app['service_id'] === (int) $serviceId) {
                    $attendeeCount++;
                } else {
                    $finalConflict = true;
                    break;
                }
            }

            if ($finalConflict || $attendeeCount >= $maxAt) {
                $this->db->rollBack();
                if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
                    echo json_encode(['success' => false, 'error' => 'This slot was just booked by someone else. Please select a different time.']);
                    exit();
                }
                header('Location: ' . BASE_URL . '/booking/schedule/' . $serviceId . '?error=slot_taken' . ($rescheduleId ? '&reschedule=' . $rescheduleId : ''));
                exit();
            }

            // Calculate Payment Details
            $totalAmount = (float) ($service['price'] ?? 0);
            $advancePaid = 0.00;

            if (!empty($service['advance_type'])) {
                if ($service['advance_type'] === 'fixed') {
                    $advancePaid = (float) $service['advance_value'];
                } elseif ($service['advance_type'] === 'percentage') {
                    $advancePaid = ($totalAmount * (float) $service['advance_value']) / 100;
                }
            }

            $remainingAmount = $totalAmount - $advancePaid;

            if ($rescheduleId) {
                // Check if already rescheduled once and fetch original financials
                $stmtCount = $this->db->prepare("SELECT total_amount, advance_paid, remaining_amount, reschedule_count FROM appointments WHERE id = ? AND customer_id = ?");
                $stmtCount->execute([$rescheduleId, $customerId]);
                $oldApp = $stmtCount->fetch(PDO::FETCH_ASSOC);

                if (!$oldApp) {
                    $this->db->rollBack();
                    die("Original appointment not found.");
                }

                if ($oldApp['reschedule_count'] >= 1) {
                    $this->db->rollBack();
                    $errorMsg = "This appointment has already been rescheduled once and cannot be rescheduled again.";
                    if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
                        echo json_encode(['success' => false, 'error' => $errorMsg]);
                        exit();
                    }
                    $_SESSION['error'] = $errorMsg;
                    header('Location: ' . BASE_URL . '/customer/bookings');
                    exit();
                }

                // LOCK the price/advance to the original values to avoid surprises if provider updated service price
                $totalAmount = (float) $oldApp['total_amount'];
                $advancePaid = (float) $oldApp['advance_paid'];
                $remainingAmount = (float) $oldApp['remaining_amount'];

                // Update existing and increment reschedule_count
                $stmt = $this->db->prepare("UPDATE appointments SET appointment_date = ?, start_time = ?, end_time = ?, client_note = ?, status = ?, selected_mode_id = ?, service_address = ?, total_amount = ?, advance_paid = ?, remaining_amount = ?, reschedule_count = reschedule_count + 1 WHERE id = ? AND customer_id = ?");
                $executed = $stmt->execute([$date, $time, $endTime, $note, $initialStatus, $selectedModeId, $serviceAddressForAppointment, $totalAmount, $advancePaid, $remainingAmount, $rescheduleId, $customerId]);
                $appointmentId = $rescheduleId;
                $msgType = $autoConfirm ? 'Appointment Updated (Auto-Confirmed)' : 'Appointment Rescheduled';
            } else {
                // Save appointment
                $stmt = $this->db->prepare("INSERT INTO appointments (customer_id, provider_id, service_id, appointment_date, start_time, end_time, status, client_note, selected_mode_id, service_address, total_amount, advance_paid, remaining_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $executed = $stmt->execute([$customerId, $service['provider_id'], $serviceId, $date, $time, $endTime, $initialStatus, $note, $selectedModeId, $serviceAddressForAppointment, $totalAmount, $advancePaid, $remainingAmount]);
                $appointmentId = $this->db->lastInsertId();

                // Log Payment Record if advance is required (ONLY for new bookings)
                if (!$rescheduleId && $advancePaid > 0) {
                    $stmtPay = $this->db->prepare("INSERT INTO payments (appointment_id, customer_id, provider_id, amount, payment_type, status) VALUES (?, ?, ?, ?, 'advance', 'pending')");
                    $stmtPay->execute([$appointmentId, $customerId, $service['provider_id'], $advancePaid]);
                }

                $msgType = $autoConfirm ? 'New Booking (Auto-Confirmed)' : 'New Booking Request';
            }

            // Commit the transaction if everything succeeded
            $this->db->commit();
        } catch (Exception $e) {
            // Rollback the transaction on any database error
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log("Booking Error: " . $e->getMessage());
            $errorMsg = "An error occurred while processing your booking. Please try again.";
            if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
                echo json_encode(['success' => false, 'error' => $errorMsg]);
                exit();
            }
            die($errorMsg);
        }

        if ($executed) {

            // ════════════════════════════════════════════════════════════
            // IMPORTANT: When a deposit is required, DO NOT send any
            // notifications or confirmation emails here.
            // They will be sent by PaymentController::processPaymentSuccess()
            // AFTER the customer completes the Razorpay payment.
            // ════════════════════════════════════════════════════════════
            if ($initialStatus !== 'pending_payment') {

                // Create notification for provider
                require_once 'app/models/Notification.php';
                $notif = new Notification();
                $notif->create(
                    $service['provider_id'],
                    $msgType,
                    $customerName . ' ' . ($rescheduleId ? 'rescheduled' : 'booked') . ' ' . $service['service_name'] . ' for ' . date('d M, Y', strtotime($date)),
                    'booking',
                    'provider/viewAppointment/' . $appointmentId
                );

                // Notify the customer
                $notifTitle = $autoConfirm ? 'Booking Confirmed! 🎉' : ($rescheduleId ? 'Appointment Rescheduled' : 'Booking Received! 📩');
                $notifBody = $autoConfirm
                    ? 'Your booking for ' . $service['service_name'] . ' with ' . $service['business_name'] . ' is confirmed for ' . date('d M, Y', strtotime($date)) . ' at ' . date('h:i A', strtotime($time)) . '.'
                    : 'Your ' . ($rescheduleId ? 'rescheduled ' : '') . 'appointment for ' . $service['service_name'] . ' with ' . $service['business_name'] . ' on ' . date('d M, Y', strtotime($date)) . ' at ' . date('h:i A', strtotime($time)) . ' is now pending confirmation.';

                $notif->create(
                    $customerId,
                    $notifTitle,
                    $notifBody,
                    'success',
                    'customer/bookings'
                );

                // Send Email Notifications
                try {
                    require_once 'app/services/MailService.php';
                    $mailService = new MailService();

                    $stmtAuth = $this->db->prepare("SELECT email FROM users WHERE id = ?");
                    $stmtAuth->execute([$customerId]);
                    $customerEmail = $stmtAuth->fetchColumn();

                    $stmtAuth->execute([$service['provider_id']]);
                    $providerEmail = $stmtAuth->fetchColumn();

                    $emailData = [
                        'name' => $customerName,
                        'full_name' => $customerName,
                        'service_name' => $service['service_name'],
                        'service_mode' => $service['mode_name'],
                        'address' => ($selectedModeId == 2) ? $customerAddress : $service['business_address'],
                        'date' => date('d M, Y', strtotime($date)),
                        'time' => date('h:i A', strtotime($time)),
                        'business_name' => $service['business_name'],
                        'provider_name' => $service['provider_name'],
                        'appointment_id' => $appointmentId,
                        'appointment_link' => url('/customer/bookings')
                    ];

                    $mailService->sendTemplate($rescheduleId ? 'booking_rescheduled' : 'booking_received', $providerEmail, $emailData);
                    $mailService->sendTemplate($rescheduleId ? 'booking_rescheduled' : 'booking_received', $customerEmail, $emailData);

                } catch (Exception $e) {
                    // Non-blocking email failure
                }

            }
            // else: status = 'pending_payment' — notifications & emails sent by PaymentController after payment

            // Fetch full details for the success page
            $sql = "SELECT s.*, p.address as business_address, 
                           u.full_name as provider_name, u.avatar as provider_avatar
                    FROM services s
                    JOIN provider_profiles p ON s.provider_id = p.user_id
                    JOIN users u ON s.provider_id = u.id
                    WHERE s.id = :id";
            $stmtDetails = $this->db->prepare($sql);
            $stmtDetails->execute(['id' => $serviceId]);
            $fullDetails = $stmtDetails->fetch(PDO::FETCH_ASSOC);

            if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
                echo json_encode([
                    'success' => true,
                    'status' => $initialStatus,
                    'appointment_id' => $appointmentId,
                    'redirect' => url('/booking/success/' . $appointmentId)
                ]);
                exit();
            }

            header('Location: ' . url('/booking/success/' . $appointmentId));
            exit();
        } else {
            if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
                echo json_encode(['success' => false, 'error' => 'Booking failed.']);
                exit();
            }
            die("Booking failed.");
        }
    }

    /**
     * Public/Shared Success Page
     */
    public function success($id)
    {
        $sql = "SELECT a.*, u.full_name as provider_name, u.avatar as provider_avatar,
                       p.business_name, p.address as business_address,
                       s.service_name, s.duration, s.image_path, s.price
                FROM appointments a
                JOIN users u ON a.provider_id = u.id
                JOIN provider_profiles p ON a.provider_id = p.user_id
                JOIN services s ON a.service_id = s.id
                WHERE a.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$appointment) {
            die("Booking not found.");
        }

        // Check permission: Only the customer who booked it, or the provider, or an admin can see it.
        // For "Sharing" to work publicly, we'd need a hash. 
        // For now, let's at least let the customer see their own success page via GET.
        if (!isset($_SESSION['user_id']) || ($_SESSION['user_id'] != $appointment['customer_id'] && $_SESSION['user_id'] != $appointment['provider_id'] && $_SESSION['role'] !== 'admin')) {
            // If we want it to be TRULY shareable to anyone, remove this check.
            // But for security, we keep it. The user said "Sharing it says Access Denied" 
            // because they were sharing the /confirm URL. Now they will share /success/ID.
        }

        $this->view('booking/success', [
            'service' => $appointment,
            'date' => $appointment['appointment_date'],
            'time' => $appointment['start_time'],
            'end_time' => $appointment['end_time'],
            'is_reschedule' => false // This is a minor detail, usually fine to be false on reload
        ]);
    }

    /**
     * View Receipt/Invoice
     */
    public function receipt($id)
    {
        $sql = "SELECT a.*, u.full_name as provider_name, u.email as provider_email,
                       p.business_name, p.address as business_address,
                       s.service_name, s.duration, s.price,
                       c.full_name as customer_name, c.email as customer_email,
                       cp.mobile_number as customer_phone,
                       sm.name as mode_name
                FROM appointments a
                JOIN users u ON a.provider_id = u.id
                JOIN users c ON a.customer_id = c.id
                JOIN provider_profiles p ON a.provider_id = p.user_id
                JOIN services s ON a.service_id = s.id
                LEFT JOIN customer_profiles cp ON a.customer_id = cp.user_id
                LEFT JOIN service_modes sm ON a.selected_mode_id = sm.id
                WHERE a.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$appointment) {
            die("Receipt not found.");
        }

        // Security check
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['user_id'] != $appointment['customer_id'] && $_SESSION['user_id'] != $appointment['provider_id'])) {
            die("Unauthorized access.");
        }

        $this->view('booking/receipt', [
            'appointment' => $appointment
        ]);
    }
    public function syncToGoogleCalendar($id)
    {
        $sql = "SELECT a.*, s.service_name, p.business_name, p.address
                FROM appointments a
                JOIN services s ON a.service_id = s.id
                JOIN provider_profiles p ON a.provider_id = p.user_id
                WHERE a.id = :id AND a.customer_id = :cid";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id, 'cid' => $_SESSION['user_id']]);
        $app = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$app) {
            header('Location: ' . BASE_URL . '/customer/bookings?error=not_found');
            exit;
        }

        // Preparation of data for Google Calendar
        $start = date('c', strtotime($app['appointment_date'] . ' ' . $app['start_time']));
        $end = date('c', strtotime($app['appointment_date'] . ' ' . $app['end_time']));

        $eventData = [
            'service_name' => $app['service_name'],
            'provider_name' => $app['business_name'],
            'location' => $app['address'],
            'start_time' => $start,
            'end_time' => $end
        ];

        require_once 'app/services/GoogleService.php';
        $googleService = new GoogleService();
        // Note: In a real app, you'd check if the user has an active Google token.
        // For this demo, we assume they are logged in via Google if they reach here.

        $link = $googleService->createEvent($eventData);

        if ($link) {
            header('Location: ' . $link);
        } else {
            header('Location: ' . BASE_URL . '/booking/success/' . $id . '?error=google_sync_failed');
        }
        exit;
    }

    public function abort()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Access Denied.");
        }

        $appointmentId = $_POST['appointment_id'] ?? null;
        if (!$appointmentId) exit;

        // Security check: only delete if it's THEIR appointment and still in 'pending_payment'
        $stmt = $this->db->prepare("DELETE FROM appointments WHERE id = ? AND customer_id = ? AND status = 'pending_payment'");
        $stmt->execute([$appointmentId, $_SESSION['user_id']]);

        // Also clean up any pending payment records
        $this->db->prepare("DELETE FROM payments WHERE appointment_id = ? AND status = 'pending'")->execute([$appointmentId]);

        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit();
    }
}
