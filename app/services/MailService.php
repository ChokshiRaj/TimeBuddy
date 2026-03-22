<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService
{
    private $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);

        // Fetch values from settings table using getSetting helper
        $host = getSetting('smtp_host') ?: 'smtp.gmail.com';
        $port = getSetting('smtp_port') ?: 587;
        $user = getSetting('smtp_user');
        $pass = getSetting('smtp_pass');
        $enc = getSetting('smtp_encryption') ?: 'tls';
        $fromName = getSetting('smtp_from_name') ?: (getSetting('site_name') ?: 'TimeBuddy');
        $fromEmail = getSetting('contact_email') ?: 'noreply@timebuddy.com';

        // SMTP Configuration
        $this->mail->isSMTP();
        $this->mail->Host = $host;
        $this->mail->SMTPAuth = true;
        $this->mail->Username = $user;
        $this->mail->Password = $pass;
        $this->mail->SMTPSecure = ($enc === 'ssl') ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port = $port;
        $this->mail->setFrom($fromEmail, $fromName);
    }

    public function sendTemplate($type, $toEmail, $data, $attachment = null)
    {
        try {
            // Mapping triggers to templates and subjects3
            $templates = [
                'booking_received' => ['file' => 'booking_received.html', 'subject' => 'Appointment Request Received'],
                'booking_confirmed' => ['file' => 'appointment_confirmed.html', 'subject' => 'Appointment Confirmed!'],
                'booking_cancelled' => ['file' => 'appointment_cancelled.html', 'subject' => 'Appointment Cancelled'],
                'booking_rescheduled' => ['file' => 'appointment_rescheduled.html', 'subject' => 'Appointment Rescheduled'],
                'provider_pending' => ['file' => 'registration_received.html', 'subject' => 'Registration Received - Pending Approval'],
                'provider_approved' => ['file' => 'provider_approved.html', 'subject' => 'Account Approved - Welcome to TimeBuddy'],
                'customer_welcome' => ['file' => 'customer_welcome.html', 'subject' => 'Welcome to TimeBuddy!'],
                'account_status' => ['file' => 'account_status_notification.html', 'subject' => 'Important Account Update'],
                'account_reactivated' => ['file' => 'account_reactivated.html', 'subject' => 'Welcome Back! Your Account is Reactivated'],
                'custom_mail' => ['file' => 'custom_admin_mail.html', 'subject' => $data['subject'] ?? 'Message from TimeBuddy Admin'],
                'password_reset' => ['file' => 'password_reset_request.html', 'subject' => 'Reset Your TimeBuddy Password'],
                'password_changed' => ['file' => 'password_updated_notice.html', 'subject' => 'Security Alert: Your password has been changed'],
                'provider_rejected' => ['file' => 'provider_rejected.html', 'subject' => 'Update regarding your provider application'],
                'reminder_24h' => ['file' => 'reminder_24h.html', 'subject' => 'Tomorrow is the Day! 📅 (Reminder)'],
                'reminder_6h' => ['file' => 'reminder_6h.html', 'subject' => '6 Hours to Go! ⏳ (Reminder)'],
                'reminder_30m' => ['file' => 'reminder_30m.html', 'subject' => 'Starting in 30 Minutes! 🕒 (Final Reminder)']
            ];

            if (!isset($templates[$type]))
                return false;

            $templateData = $templates[$type];
            $path = 'mail_templates/' . $templateData['file'];
            if (!file_exists($path))
                return false;

            $html = file_get_contents($path);

            // Automatically replace {{variable}} with data
            foreach ($data as $key => $value) {
                $html = str_replace("{{" . $key . "}}", $value, $html);
            }

            $this->mail->clearAddresses();
            $this->mail->clearAttachments();
            $this->mail->addAddress($toEmail);
            $this->mail->isHTML(true);
            $this->mail->Subject = $templateData['subject'];
            $this->mail->Body = $html;

            if ($attachment && isset($attachment['data']) && isset($attachment['filename'])) {
                $this->mail->addStringAttachment($attachment['data'], $attachment['filename']);
            }

            return $this->mail->send();
        } catch (Exception $e) {
            return false;
        }
    }
}