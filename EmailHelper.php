<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Use absolute path for robustness
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/helpers.php';

class EmailHelper
{
    public static function sendEmail($to, $subject, $message)
    {
        $mail = new PHPMailer(true);
        try {
            // Server settings (Use your SMTP details)
            // Server settings (Fetched from admin settings)
            $mail->isSMTP();
            $mail->Host = getSetting('smtp_host') ?: 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = getSetting('smtp_user');
            $mail->Password = getSetting('smtp_pass');
            $mail->SMTPSecure = (getSetting('smtp_encryption') === 'ssl') ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = getSetting('smtp_port') ?: 587;

            $mail->setFrom(getSetting('contact_email') ?: 'noreply@timebuddy.com', getSetting('site_name') ?: 'TimeBuddy');
            $mail->addAddress($to);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;

            $mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}