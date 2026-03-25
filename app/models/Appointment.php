<?php
class Appointment extends Model
{

    public function __construct()
    {
        // Ensure the database connection from the parent Model is initialized
        parent::__construct();
    }
    // Get summary statistics for the Provider Dashboard
    public function getProviderStats($providerId)
    {
        $stats = [];

        // Count Pending Requests
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE provider_id = :pid AND status = 'pending'");
        $stmt->execute(['pid' => $providerId]);
        $stats['pending'] = $stmt->fetchColumn();

        // Count Today's Bookings
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE provider_id = :pid AND appointment_date = CURDATE()");
        $stmt->execute(['pid' => $providerId]);
        $stats['today'] = $stmt->fetchColumn();

        // Count Upcoming Bookings
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE provider_id = :pid AND appointment_date > CURDATE() AND status != 'cancelled'");
        $stmt->execute(['pid' => $providerId]);
        $stats['upcoming'] = $stmt->fetchColumn();

        // Calculate Total Earnings (from all completed payment transactions)
        $stmt = $this->db->prepare("SELECT SUM(amount) 
                                    FROM payments 
                                    WHERE provider_id = :pid AND status = 'completed'");
        $stmt->execute(['pid' => $providerId]);
        $stats['earnings'] = $stmt->fetchColumn() ?: 0;

        // NEW: This Month's Earnings
        $stmt = $this->db->prepare("SELECT SUM(amount) 
                                    FROM payments 
                                    WHERE provider_id = :pid 
                                    AND status = 'completed'
                                    AND MONTH(created_at) = MONTH(CURDATE()) 
                                    AND YEAR(created_at) = YEAR(CURDATE())");
        $stmt->execute(['pid' => $providerId]);
        $stats['earnings_month'] = $stmt->fetchColumn() ?: 0;

        // NEW: Last Month's Earnings
        $stmt = $this->db->prepare("SELECT SUM(amount) 
                                    FROM payments 
                                    WHERE provider_id = :pid 
                                    AND status = 'completed'
                                    AND MONTH(created_at) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))
                                    AND YEAR(created_at) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))");
        $stmt->execute(['pid' => $providerId]);
        $stats['earnings_last_month'] = $stmt->fetchColumn() ?: 0;

        // Calculate Growth
        if ($stats['earnings_last_month'] > 0) {
            $stats['growth'] = (($stats['earnings_month'] - $stats['earnings_last_month']) / $stats['earnings_last_month']) * 100;
        } else {
            $stats['growth'] = $stats['earnings_month'] > 0 ? 100 : 0;
        }

        // NEW: Pending Revenue (Upcoming confirmed bookings)
        $stmt = $this->db->prepare("SELECT SUM(total_amount) 
                                    FROM appointments 
                                    WHERE provider_id = :pid 
                                    AND status IN ('confirmed', 'pending_payment')
                                    AND appointment_date >= CURDATE()");
        $stmt->execute(['pid' => $providerId]);
        $stats['pending_revenue'] = $stmt->fetchColumn() ?: 0;

        return $stats;
    }

    // Get list of upcoming bookings for the dashboard table
    public function getUpcomingForProvider($providerId)
    {
        $sql = "SELECT a.*, a.appointment_date as date, a.start_time as time, u.full_name as customer_name, s.service_name 
                FROM appointments a
                JOIN users u ON a.customer_id = u.id
                JOIN services s ON a.service_id = s.id
                WHERE a.provider_id = :pid 
                AND a.appointment_date >= CURDATE()
                ORDER BY a.appointment_date ASC, a.start_time ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get all appointments for calendar
    public function getAllForProvider($providerId, $categoryId = null, $serviceId = null, $status = null)
    {
        $sql = "SELECT a.id, a.appointment_date as date, a.start_time as time, a.end_time, a.status, a.cancellation_reason, a.cancelled_by,
                       a.total_amount as price,
                       u.full_name as customer_name, u.email as customer_email, cp.mobile_number as customer_phone,
                       s.service_name, s.duration
                FROM appointments a
                JOIN users u ON a.customer_id = u.id
                LEFT JOIN customer_profiles cp ON u.id = cp.user_id 
                JOIN services s ON a.service_id = s.id
                WHERE a.provider_id = :pid";

        $params = [':pid' => $providerId];

        if ($categoryId) {
            $sql .= " AND s.category_id = :catid";
            $params[':catid'] = $categoryId;
        }

        if ($serviceId) {
            $sql .= " AND a.service_id = :sid";
            $params[':sid'] = $serviceId;
        }

        if ($status && $status !== 'all') {
            $sql .= " AND a.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY a.appointment_date ASC, a.start_time ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByIdForProvider($id, $providerId)
    {
        $sql = "SELECT a.*, u.full_name as customer_name, u.email as customer_email, u.avatar as customer_avatar, 
                       cp.mobile_number as customer_phone, cp.address as customer_address, cp.city as customer_city,
                       s.service_name, s.duration, s.price as price, p.business_name, p.address as business_address,
                       sm.name as mode_name
                FROM appointments a
                JOIN users u ON a.customer_id = u.id
                LEFT JOIN customer_profiles cp ON u.id = cp.user_id
                JOIN services s ON a.service_id = s.id
                JOIN provider_profiles p ON a.provider_id = p.user_id
                LEFT JOIN service_modes sm ON a.selected_mode_id = sm.id
                WHERE a.id = :id AND a.provider_id = :pid";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id, 'pid' => $providerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByIdForCustomer($id, $customerId)
    {
        $sql = "SELECT a.*, u.full_name as provider_name, u.email as provider_email, 
                       p.business_name, p.phone_number as provider_phone, p.address as business_address,
                       s.service_name, s.duration, s.price as price, s.image_path,
                       pm.refund_id, pm.refund_amount, pm.refund_policy_applied, pm.gateway_payment_id
                FROM appointments a
                JOIN users u ON a.provider_id = u.id
                JOIN provider_profiles p ON a.provider_id = p.user_id
                JOIN services s ON a.service_id = s.id
                LEFT JOIN payments pm ON a.id = pm.appointment_id AND (pm.status = 'refunded' OR pm.refund_id IS NOT NULL)
                WHERE a.id = :id AND a.customer_id = :cid
                ORDER BY pm.id DESC LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id, 'cid' => $customerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cancel($id, $userId, $reason, $cancelledBy = 'customer')
    {
        $sql = "UPDATE appointments SET status = 'cancelled', cancellation_reason = ?, cancelled_by = ? 
                WHERE id = ? AND (customer_id = ? OR provider_id = ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$reason, $cancelledBy, $id, $userId, $userId]);
    }

    public function reschedule($id, $customerId, $date, $startTime, $endTime)
    {
        $sql = "UPDATE appointments SET appointment_date = ?, start_time = ?, end_time = ?, status = 'pending' 
                WHERE id = ? AND customer_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$date, $startTime, $endTime, $id, $customerId]);
    }

    public function getDailyStats($providerId, $days = 7)
    {
        $sql = "SELECT appointment_date, COUNT(*) as count 
                FROM appointments 
                WHERE provider_id = :pid 
                AND appointment_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                GROUP BY appointment_date 
                ORDER BY appointment_date ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId, 'days' => (int) $days]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalRefunded($providerId)
    {
        $sql = "SELECT COALESCE(SUM(refund_amount), 0) FROM payments WHERE provider_id = :pid AND (status = 'refunded' OR refund_id IS NOT NULL)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        return (float) $stmt->fetchColumn();
    }

    public function getMonthlyEarningsTrend($providerId)
    {
        $sql = "SELECT DATE_FORMAT(created_at, '%b %Y') as month_label, 
                       SUM(amount) as earnings,
                       DATE_FORMAT(created_at, '%Y-%m') as month_sort
                FROM payments 
                WHERE provider_id = :pid AND status = 'completed'
                AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                GROUP BY month_label, month_sort 
                ORDER BY month_sort ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopServices($providerId)
    {
        $sql = "SELECT s.service_name, COUNT(a.id) as count 
                FROM appointments a 
                JOIN services s ON a.service_id = s.id 
                WHERE a.provider_id = :pid 
                GROUP BY s.id 
                ORDER BY count DESC 
                LIMIT 5";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopClients($providerId, $limit = 5)
    {
        $sql = "SELECT u.full_name, COUNT(a.id) as visit_count, SUM(a.total_amount) as total_spent
                FROM appointments a
                JOIN users u ON a.customer_id = u.id
                WHERE a.provider_id = :pid AND a.status = 'completed'
                GROUP BY u.id
                ORDER BY total_spent DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':pid', $providerId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPeakHours($providerId)
    {
        $sql = "SELECT HOUR(start_time) as hour, COUNT(*) as count 
                FROM appointments 
                WHERE provider_id = :pid 
                GROUP BY hour 
                ORDER BY hour";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        
        $hours = array_fill(0, 24, 0);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $hours[(int)$row['hour']] = (int)$row['count'];
        }
        return $hours;
    }

    public function getDayOfWeekStats($providerId)
    {
        $sql = "SELECT DAYNAME(appointment_date) as day, COUNT(*) as count 
                FROM appointments 
                WHERE provider_id = :pid 
                GROUP BY day";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        
        $days = [
            'Monday' => 0, 'Tuesday' => 0, 'Wednesday' => 0, 
            'Thursday' => 0, 'Friday' => 0, 'Saturday' => 0, 'Sunday' => 0
        ];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            if (isset($days[$row['day']])) {
                $days[$row['day']] = (int)$row['count'];
            }
        }
        return $days;
    }

    public function getDashboardAppointments($providerId, $filters = [])
    {
        $sql = "SELECT a.*, a.appointment_date as date, a.start_time as time, u.full_name as customer_name, s.service_name 
                FROM appointments a
                JOIN users u ON a.customer_id = u.id
                JOIN services s ON a.service_id = s.id
                WHERE a.provider_id = :pid";

        $params = [':pid' => $providerId];

        if (!empty($filters['date_range'])) {
            if ($filters['date_range'] === 'today') {
                $sql .= " AND a.appointment_date = CURDATE()";
            } elseif ($filters['date_range'] === 'upcoming') {
                $sql .= " AND a.appointment_date > CURDATE()";
            } elseif ($filters['date_range'] === 'today_upcoming') {
                $sql .= " AND a.appointment_date >= CURDATE()";
            } elseif ($filters['date_range'] === 'past') {
                $sql .= " AND a.appointment_date < CURDATE()";
            }
        }

        if (!empty($filters['service_id']) && $filters['service_id'] !== 'all') {
            $sql .= " AND a.service_id = :sid";
            $params[':sid'] = $filters['service_id'];
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $sql .= " AND a.status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (u.full_name LIKE :search OR s.service_name LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['date_range']) && $filters['date_range'] === 'past') {
            $sql .= " ORDER BY a.appointment_date DESC, a.start_time DESC";
        } else {
            $sql .= " ORDER BY a.appointment_date ASC, a.start_time ASC";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPaymentHistory($providerId, $limit = 10, $offset = 0)
    {
        $sql = "SELECT p.*, p.status as payment_status, u.full_name as customer_name, s.service_name, a.appointment_date, a.start_time
                FROM payments p
                JOIN users u ON p.customer_id = u.id
                JOIN appointments a ON p.appointment_id = a.id
                JOIN services s ON a.service_id = s.id
                WHERE p.provider_id = :pid
                ORDER BY p.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':pid', $providerId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPaymentCount($providerId)
    {
        $sql = "SELECT COUNT(*) FROM payments WHERE provider_id = :pid";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        return (int) $stmt->fetchColumn();
    }

    public function getDetailedRevenueAnalysis($providerId)
    {
        $sql = "SELECT DATE_FORMAT(appointment_date, '%b %Y') as month_label, 
                       SUM(total_amount) as revenue,
                       COUNT(*) as volume,
                       SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as successful,
                       SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
                FROM appointments 
                WHERE provider_id = :pid 
                AND appointment_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                GROUP BY month_label, DATE_FORMAT(appointment_date, '%Y-%m')
                ORDER BY DATE_FORMAT(appointment_date, '%Y-%m') ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStatsByService($providerId)
    {
        $sql = "SELECT s.service_name, 
                       COUNT(a.id) as total_bookings,
                       SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed_bookings,
                       SUM(a.total_amount) as total_revenue,
                       AVG(a.total_amount) as avg_price
                FROM services s
                LEFT JOIN appointments a ON s.id = a.service_id
                WHERE s.provider_id = :pid
                GROUP BY s.id
                ORDER BY total_revenue DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCustomerBookingsCount($customerId)
    {
        $sql = "SELECT COUNT(*) FROM appointments WHERE customer_id = :cid";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['cid' => $customerId]);
        return (int) $stmt->fetchColumn();
    }

    public function getByProviderAndDate($providerId, $date)
    {
        $sql = "SELECT a.*, u.full_name as customer_name, s.service_name 
                FROM appointments a
                JOIN users u ON a.customer_id = u.id
                JOIN services s ON a.service_id = s.id
                WHERE a.provider_id = :pid AND a.appointment_date = :date";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId, 'date' => $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStatusDistribution($providerId)
    {
        $sql = "SELECT status, COUNT(*) as count FROM appointments WHERE provider_id = :pid GROUP BY status";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
