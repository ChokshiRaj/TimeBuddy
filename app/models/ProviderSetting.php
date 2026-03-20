<?php

class ProviderSetting extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get settings for a specific provider.
     * Initializes default settings if not found.
     */
    public function getByProvider($providerId)
    {
        $stmt = $this->db->prepare("SELECT * FROM provider_settings WHERE provider_id = :provider_id");
        $stmt->execute(['provider_id' => $providerId]);
        $settings = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$settings) {
            // Initialize defaults
            $this->db->prepare("INSERT IGNORE INTO provider_settings (provider_id) VALUES (:provider_id)")
                ->execute(['provider_id' => $providerId]);

            $stmt->execute(['provider_id' => $providerId]);
            $settings = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        return $settings;
    }

    /**
     * Update provider settings.
     */
    public function update($providerId, $data)
    {
        $sql = "UPDATE provider_settings 
                SET auto_confirm = :auto_confirm,
                    min_lead_time = :min_lead_time,
                    booking_window = :booking_window,
                    cancellation_policy = :cancellation_policy,
                    advance_payment_option_id = :advance_payment_option_id,
                    refund_policy = :refund_policy,
                    terms_conditions = :terms_conditions,
                    privacy_policy = :privacy_policy,
                    razorpay_key_id = :razorpay_key_id,
                    razorpay_key_secret = :razorpay_key_secret,
                    razorpay_webhook_secret = :razorpay_webhook_secret,
                    updated_at = CURRENT_TIMESTAMP 
                WHERE provider_id = :provider_id";

        return $this->db->prepare($sql)->execute([
            ':auto_confirm' => isset($data['auto_confirm']) ? 1 : 0,
            ':min_lead_time' => (int) ($data['min_lead_time'] ?? 0),
            ':booking_window' => (int) ($data['booking_window'] ?? 30),
            ':cancellation_policy' => (int) ($data['cancellation_policy'] ?? 24),
            ':advance_payment_option_id' => !empty($data['advance_payment_option_id']) ? $data['advance_payment_option_id'] : null,
            ':refund_policy' => $data['refund_policy'] ?? 'standard',
            ':terms_conditions' => $data['terms_conditions'] ?? null,
            ':privacy_policy' => $data['privacy_policy'] ?? null,
            ':razorpay_key_id' => !empty($data['razorpay_key_id']) ? $data['razorpay_key_id'] : null,
            ':razorpay_key_secret' => !empty($data['razorpay_key_secret']) ? $data['razorpay_key_secret'] : null,
            ':razorpay_webhook_secret' => !empty($data['razorpay_webhook_secret']) ? $data['razorpay_webhook_secret'] : null,
            ':provider_id' => $providerId
        ]);
    }
}
