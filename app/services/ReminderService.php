<?php

class ReminderService
{
    private $db;
    private $mailer;
    private $notif;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        require_once __DIR__ . '/MailService.php';
        require_once __DIR__ . '/../models/Notification.php';
        $this->mailer = new MailService();
        $this->notif  = new Notification();
    }

    public function run()
    {
        $this->process24hReminders();
        $this->process6hReminders();
        $this->process30mReminders();
    }

    private function process24hReminders()
    {
        // 24 Hour Reminder:
        // - Appointment is in exactly 24 hours (with 1 hour buffer for cron window)
        // - Booked more than 30 hours ago (Cooldown Rule)
        // - Not already sent
        $sql = "SELECT a.*, u.full_name as customer_name, u.email as customer_email,
                       p.business_name, p.address as business_address, s.service_name
                FROM appointments a
                JOIN users u ON a.customer_id = u.id
                JOIN provider_profiles p ON a.provider_id = p.user_id
                JOIN services s ON a.service_id = s.id
                WHERE a.status = 'confirmed'
                  AND a.remind_24h_sent = 0
                  AND TIMESTAMP(a.appointment_date, a.start_time) <= DATE_ADD(NOW(), INTERVAL 24 HOUR)
                  AND TIMESTAMP(a.appointment_date, a.start_time) > DATE_ADD(NOW(), INTERVAL 23 HOUR)
                  AND a.created_at <= DATE_SUB(NOW(), INTERVAL 30 HOUR)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($appointments as $app) {
            $emailSent = $this->sendReminder('reminder_24h', $app);
            $this->sendBellNotification(
                $app['customer_id'],
                '📅 Appointment Tomorrow',
                'Reminder: Your appointment for ' . $app['service_name'] . ' with ' . $app['business_name'] . ' is tomorrow at ' . date('h:i A', strtotime($app['start_time'])) . '.',
                'info'
            );
            if ($emailSent) {
                $this->markSent($app['id'], 'remind_24h_sent');
            }
        }
    }

    private function process6hReminders()
    {
        // 6 Hour Reminder:
        // - Appointment is in 6 hours
        // - Booked more than 8 hours ago (Cooldown Rule)
        // - Not already sent
        $sql = "SELECT a.*, u.full_name as customer_name, u.email as customer_email,
                       p.business_name, p.address as business_address, s.service_name
                FROM appointments a
                JOIN users u ON a.customer_id = u.id
                JOIN provider_profiles p ON a.provider_id = p.user_id
                JOIN services s ON a.service_id = s.id
                WHERE a.status = 'confirmed'
                  AND a.remind_6h_sent = 0
                  AND TIMESTAMP(a.appointment_date, a.start_time) <= DATE_ADD(NOW(), INTERVAL 6 HOUR)
                  AND TIMESTAMP(a.appointment_date, a.start_time) > DATE_ADD(NOW(), INTERVAL 5 HOUR)
                  AND a.created_at <= DATE_SUB(NOW(), INTERVAL 8 HOUR)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($appointments as $app) {
            $emailSent = $this->sendReminder('reminder_6h', $app);
            $this->sendBellNotification(
                $app['customer_id'],
                '⏳ Appointment in 6 Hours',
                'Heads up! Your appointment for ' . $app['service_name'] . ' with ' . $app['business_name'] . ' starts at ' . date('h:i A', strtotime($app['start_time'])) . ' today.',
                'info'
            );
            if ($emailSent) {
                $this->markSent($app['id'], 'remind_6h_sent');
            }
        }
    }

    private function process30mReminders()
    {
        // 30 Minute Reminder:
        // - Appointment is in 30-45 minutes
        // - Not already sent
        // - NO COOLDOWN for 30m reminder (always useful)
        $sql = "SELECT a.*, u.full_name as customer_name, u.email as customer_email,
                       p.business_name, p.address as business_address, s.service_name
                FROM appointments a
                JOIN users u ON a.customer_id = u.id
                JOIN provider_profiles p ON a.provider_id = p.user_id
                JOIN services s ON a.service_id = s.id
                WHERE a.status = 'confirmed'
                  AND a.remind_30m_sent = 0
                  AND TIMESTAMP(a.appointment_date, a.start_time) <= DATE_ADD(NOW(), INTERVAL 45 MINUTE)
                  AND TIMESTAMP(a.appointment_date, a.start_time) >= NOW()";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($appointments as $app) {
            $emailSent = $this->sendReminder('reminder_30m', $app);
            $this->sendBellNotification(
                $app['customer_id'],
                '🕒 Starting in 30 Minutes!',
                'Final reminder: Your appointment for ' . $app['service_name'] . ' with ' . $app['business_name'] . ' starts very soon. Get ready!',
                'warning'
            );
            if ($emailSent) {
                $this->markSent($app['id'], 'remind_30m_sent');
            }
        }
    }

    private function sendReminder($type, $app)
    {
        $data = [
            'name'         => $app['customer_name'],
            'service_name' => $app['service_name'],
            'provider_name'=> $app['business_name'],
            'date'         => date('l, d M Y', strtotime($app['appointment_date'])),
            'time'         => date('h:i A', strtotime($app['start_time'])),
            'address'      => $app['business_address'],
            'dashboard_url'=> url('/customer/bookings'),
            'year'         => date('Y')
        ];

        return $this->mailer->sendTemplate($type, $app['customer_email'], $data);
    }

    private function sendBellNotification($customerId, $title, $message, $type = 'info')
    {
        // Use the existing Notification model to create in-app bell alerts
        $this->notif->create(
            $customerId,
            $title,
            $message,
            $type,
            url('/customer/bookings')
        );
    }

    private function markSent($id, $column)
    {
        $sql = "UPDATE appointments SET $column = 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
