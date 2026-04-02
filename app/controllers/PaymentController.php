<?php

class PaymentController extends Controller
{
    protected $db;
    protected $keyId;
    protected $keySecret;
    protected $webhookSecret;
    protected $mode;

    public function __construct()
    {
        parent::__construct();

        // Credentials will be loaded dynamically based on the provider
        $this->keyId = null;
        $this->keySecret = null;
        $this->mode = 'on'; // Default mode
    }

    /**
     * Load credentials for a specific provider linked to an appointment.
     */
    private function loadProviderCredentials($appointmentId)
    {
        $stmt = $this->db->prepare("
            SELECT ps.razorpay_key_id, ps.razorpay_key_secret, ps.razorpay_webhook_secret 
            FROM provider_settings ps
            JOIN appointments a ON ps.provider_id = a.provider_id
            WHERE a.id = ?
        ");
        $stmt->execute([$appointmentId]);
        $creds = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$creds || empty($creds['razorpay_key_id']) || empty($creds['razorpay_key_secret'])) {
            return false;
        }

        $this->keyId = $creds['razorpay_key_id'];
        $this->keySecret = $creds['razorpay_key_secret'];
        $this->webhookSecret = $creds['razorpay_webhook_secret'] ?? null;
        return true;
    }

    /**
     * Load credentials based on Razorpay Order ID (used for verify/webhook)
     */
    private function loadProviderCredentialsByOrder($orderId)
    {
        if (!$orderId) return false;
        
        $stmt = $this->db->prepare("
            SELECT ps.razorpay_key_id, ps.razorpay_key_secret, ps.razorpay_webhook_secret
            FROM provider_settings ps
            JOIN appointments a ON ps.provider_id = a.provider_id
            JOIN payments p ON a.id = p.appointment_id
            WHERE p.transaction_id = ?
        ");
        $stmt->execute([$orderId]);
        $creds = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$creds || empty($creds['razorpay_key_id']) || empty($creds['razorpay_key_secret'])) {
            return false;
        }

        $this->keyId = $creds['razorpay_key_id'];
        $this->keySecret = $creds['razorpay_key_secret'];
        $this->webhookSecret = $creds['razorpay_webhook_secret'] ?? null;
        return true;
    }

    /**
     * Load credentials based on Provider ID
     */
    private function loadProviderCredentialsByProviderId($providerId)
    {
        $stmt = $this->db->prepare("
            SELECT razorpay_key_id, razorpay_key_secret, razorpay_webhook_secret 
            FROM provider_settings 
            WHERE provider_id = ?
        ");
        $stmt->execute([$providerId]);
        $creds = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$creds || empty($creds['razorpay_key_id']) || empty($creds['razorpay_key_secret'])) {
            return false;
        }

        $this->keyId = $creds['razorpay_key_id'];
        $this->keySecret = $creds['razorpay_key_secret'];
        $this->webhookSecret = $creds['razorpay_webhook_secret'] ?? null;
        return true;
    }

    // ─────────────────────────────────────────────────────────────────────
    // STEP 1: Create Razorpay Order
    // ─────────────────────────────────────────────────────────────────────
    public function createOrder()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        if (!$this->validateCsrfToken()) {
            echo json_encode(['error' => 'Security validation failed.']);
            return;
        }

        $appointmentId = $_POST['appointment_id'] ?? null;
        if (!$appointmentId) {
            echo json_encode(['error' => 'Missing Appointment ID']);
            return;
        }

        $stmt = $this->db->prepare("
            SELECT a.id, a.advance_paid, a.total_amount, a.remaining_amount, s.service_name
            FROM appointments a
            JOIN services s ON a.service_id = s.id
            WHERE a.id = ?
        ");
        $stmt->execute([$appointmentId]);
        $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$appointment || $appointment['advance_paid'] <= 0) {
            echo json_encode(['error' => 'Invalid Appointment or No Advance Required']);
            return;
        }

        if (!$this->loadProviderCredentials($appointmentId)) {
            echo json_encode(['error' => 'This provider has not configured their payment gateway yet. Payment cannot be processed.']);
            return;
        }

        $amount = round($appointment['advance_paid'] * 100); // paise
        $receipt = 'TB_' . $appointment['id'] . '_' . time();

        $data = [
            'amount' => $amount,
            'currency' => 'INR',
            'receipt' => $receipt,
            'notes' => [
                'appointment_id' => (string) $appointment['id'],
                'service_name' => $appointment['service_name'],
            ]
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => "https://api.razorpay.com/v1/orders",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_USERPWD => $this->keyId . ':' . $this->keySecret,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        ]);

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo json_encode(['error' => curl_error($ch)]);
            return;
        }

        $order = json_decode($result, true);

        if (isset($order['id'])) {
            $this->db->prepare("
                UPDATE payments
                SET transaction_id = ?, status = 'pending'
                WHERE appointment_id = ? AND payment_type = 'advance'
            ")->execute([$order['id'], $appointmentId]);

            echo json_encode([
                'order_id' => $order['id'],
                'amount' => $amount,
                'key_id' => $this->keyId,
                'name' => getSetting('site_name') ?: 'TimeBuddy',
                'description' => 'Deposit for ' . $appointment['service_name'],
                'prefill_name' => $_SESSION['full_name'] ?? '',
                'prefill_email' => $_SESSION['email'] ?? '',
                'callback_url' => url('/payment/verify'),
            ]);
        } else {
            error_log('Razorpay Order Creation Failed: ' . $result);
            echo json_encode(['error' => 'Could not create payment order. Please try again.']);
        }
    }

    // ─────────────────────────────────────────────────────────────────────
    // STEP 2: Verify Payment Signature (CRITICAL — always server-side)
    // ─────────────────────────────────────────────────────────────────────
    public function verify()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Direct access denied.");
        }

        $razorpayPaymentId = $_POST['razorpay_payment_id'] ?? null;
        $razorpayOrderId = $_POST['razorpay_order_id'] ?? null;
        $razorpaySignature = $_POST['razorpay_signature'] ?? null;

        if (!$razorpayPaymentId || !$razorpayOrderId || !$razorpaySignature) {
            header('Location: ' . url('/customer/bookings?error=payment_failed'));
            exit;
        }

        if (!$this->loadProviderCredentialsByOrder($razorpayOrderId)) {
            error_log("Payment verification failed: Keys not found for Order ID $razorpayOrderId");
            header('Location: ' . url('/customer/bookings?error=gateway_config_error'));
            exit;
        }

        $generated_signature = hash_hmac(
            'sha256',
            $razorpayOrderId . '|' . $razorpayPaymentId,
            $this->keySecret
        );

        if (hash_equals($generated_signature, $razorpaySignature)) {
            if ($this->processPaymentSuccess($razorpayOrderId, $razorpayPaymentId)) {
                $stmt = $this->db->prepare("SELECT appointment_id FROM payments WHERE transaction_id = ?");
                $stmt->execute([$razorpayOrderId]);
                $appId = $stmt->fetchColumn();
                header('Location: ' . url('/booking/success/' . $appId . '?status=paid'));
            } else {
                header('Location: ' . url('/customer/bookings?error=process_error'));
            }
        } else {
            error_log("Razorpay Signature Mismatch: orderId=$razorpayOrderId paymentId=$razorpayPaymentId");
            header('Location: ' . url('/customer/bookings?error=invalid_signature'));
        }
        exit;
    }

    // ─────────────────────────────────────────────────────────────────────
    // STEP 3: Razorpay Webhook Handler
    // Events: payment.captured, order.paid, refund.processed
    // ─────────────────────────────────────────────────────────────────────
    public function razorpayWebhook()
    {
        // Webhooks with per-provider keys are tricky because we don't know the provider until we parse the payload
        // For simplicity in this implementation, we will use the site-wide webhook secret if it exists, 
        // OR we can fetch it based on the order_id in the payload.
        
        $payload = file_get_contents('php://input');
        $data = json_decode($payload, true);
        
        $orderId = $data['payload']['payment']['entity']['order_id'] ?? 
                   $data['payload']['order']['entity']['id'] ?? 
                   $data['payload']['refund']['entity']['payment_id'] ?? null; // For refunds, we might need to look up by payment_id

        if (!$this->loadProviderCredentialsByOrder($orderId)) {
             // Fallback: If it's a refund event, the order_id might not be top-level.
             // We'd need more complex logic here for absolute robustness.
        }

        $webhookSecret = $this->webhookSecret ?: getSetting('razorpay_webhook_secret');
        $signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

        if (!$payload || !$signature) {
            http_response_code(400);
            echo 'Bad Request';
            return;
        }

        // SECURITY: If no webhook secret is configured, reject the request.
        // Accepting unverified webhooks would allow anyone to fake payment events.
        if (!$webhookSecret) {
            http_response_code(500);
            error_log('Razorpay webhook rejected: no webhook secret configured.');
            echo 'Webhook secret not configured.';
            return;
        }

        $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);
        if (!hash_equals($expectedSignature, $signature)) {
            http_response_code(403);
            echo 'Invalid Signature';
            return;
        }

        $data = json_decode($payload, true);
        $event = $data['event'] ?? '';

        if ($event === 'payment.captured' || $event === 'order.paid') {
            $orderId = $data['payload']['payment']['entity']['order_id']
                ?? ($data['payload']['order']['entity']['id'] ?? null);
            $paymentId = $data['payload']['payment']['entity']['id'] ?? null;

            if ($orderId) {
                $this->processPaymentSuccess($orderId, $paymentId);
            }
        } elseif ($event === 'refund.processed') {
            $refundId = $data['payload']['refund']['entity']['id'] ?? null;
            $refundAmount = ($data['payload']['refund']['entity']['amount'] ?? 0) / 100;
            $paymentId = $data['payload']['refund']['entity']['payment_id'] ?? null;

            if ($refundId && $paymentId) {
                $this->processRefundWebhook($paymentId, $refundId, $refundAmount);
            }
        }

        http_response_code(200);
        echo 'OK';
    }

    // ─────────────────────────────────────────────────────────────────────
    // CORE: Process successful payment
    // ─────────────────────────────────────────────────────────────────────
    private function processPaymentSuccess($orderId, $paymentId)
    {
        $stmtCheck = $this->db->prepare("SELECT id, status, appointment_id FROM payments WHERE transaction_id = ?");
        $stmtCheck->execute([$orderId]);
        $payment = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        if (!$payment)
            return false;
        if ($payment['status'] === 'completed')
            return true; // idempotency guard

        $this->db->beginTransaction();
        try {
            $this->db->prepare("
                UPDATE payments SET status = 'completed', gateway_payment_id = ? WHERE transaction_id = ?
            ")->execute([$paymentId, $orderId]);

            $appId = $payment['appointment_id'];

            $stmtAppInfo = $this->db->prepare("
                SELECT a.*, s.service_name, s.duration,
                       cust.full_name  as customer_name,  cust.email  as customer_email,
                       prov.full_name  as provider_name,  prov.email  as provider_email,
                       prov.id         as provider_user_id,
                       p.business_name, p.address as business_address, 
                       ps.auto_confirm, sm.name as mode_name
                FROM appointments a
                JOIN services s         ON a.service_id   = s.id
                JOIN users cust         ON a.customer_id  = cust.id
                JOIN users prov         ON a.provider_id  = prov.id
                JOIN provider_profiles p ON prov.id       = p.user_id
                LEFT JOIN provider_settings ps ON prov.id  = ps.provider_id
                LEFT JOIN service_modes     sm ON a.selected_mode_id = sm.id
                WHERE a.id = ?
            ");
            $stmtAppInfo->execute([$appId]);
            $info = $stmtAppInfo->fetch(PDO::FETCH_ASSOC);

            if ($info) {
                $newStatus = (bool) ($info['auto_confirm'] ?? true) ? 'confirmed' : 'pending';
                $paymentStatus = ($info['remaining_amount'] <= 0) ? 'paid' : 'partially_paid';
                $apptDateLabel = date('d M, Y', strtotime($info['appointment_date']));
                $apptTimeLabel = date('h:i A', strtotime($info['start_time']));

                $this->db->prepare("
                    UPDATE appointments SET status = ?, payment_status = ? WHERE id = ?
                ")->execute([$newStatus, $paymentStatus, $appId]);

                $notif = new Notification();

                // Customer notification — fires ONLY after payment is done
                $custMsg = $newStatus === 'confirmed'
                    ? "✅ Your booking for {$info['service_name']} on {$apptDateLabel} at {$apptTimeLabel} is confirmed! Your deposit was received."
                    : "💳 Deposit received for {$info['service_name']} on {$apptDateLabel} at {$apptTimeLabel}. Awaiting provider confirmation.";

                $notif->create(
                    $info['customer_id'],
                    $newStatus === 'confirmed' ? 'Booking Confirmed! ✅' : 'Deposit Received 💳',
                    $custMsg,
                    'success',
                    '/customer/bookings'
                );

                // Provider notification — fires ONLY after payment is done
                $provMsg = "💰 {$info['customer_name']} paid the deposit for {$info['service_name']} on {$apptDateLabel} at {$apptTimeLabel}.";
                $notif->create(
                    $info['provider_user_id'],
                    'New Paid Booking! 💰',
                    $provMsg,
                    'booking',
                    '/provider/viewAppointment/' . $appId
                );

                try {
                    $mail = new MailService();
                    require_once 'app/services/InvoiceService.php';
                    $invoiceService = new InvoiceService();
                    $attachment = [
                        'data' => $invoiceService->generateInvoice($appId, false),
                        'filename' => "Invoice_TB_{$appId}.pdf",
                    ];
                    $emailData = [
                        'name' => $info['customer_name'],
                        'customer_name' => $info['customer_name'],
                        'provider_name' => $info['provider_name'],
                        'service_name' => $info['service_name'],
                        'service_mode' => $info['mode_name'],
                        'address' => ($info['selected_mode_id'] == 2) ? $info['service_address'] : $info['business_address'],
                        'date' => date('d M, Y', strtotime($info['appointment_date'])),
                        'time' => date('h:i A', strtotime($info['start_time'])),
                        'site_name' => getSetting('site_name') ?: 'TimeBuddy',
                        'dashboard_url' => url('/customer/bookings'),
                        'year' => date('Y'),
                        'login_url' => url('/auth/login')
                    ];
                    $mail->sendTemplate('booking_confirmed', $info['customer_email'], $emailData, $attachment);
                    $emailData['name'] = $info['provider_name'];
                    $mail->sendTemplate('booking_received', $info['provider_email'], $emailData);
                } catch (\Throwable $e) {
                    error_log('Payment email error: ' . $e->getMessage());
                }
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log('Payment Process Error: ' . $e->getMessage());
            return false;
        }
    }

    // ─────────────────────────────────────────────────────────────────────
    // CORE REFUND: Time-based refund policy
    //
    //  CUSTOMER CANCELS:
    //   > 24h before appointment  → 100% refund
    //   12–24h before             → 50% refund
    //   < 2h before               → No refund (deposit kept)
    //
    //  PROVIDER CANCELS:
    //   Always 100% refund to customer
    //
    //  CUSTOMER NO-SHOW:
    //   No refund (handled by not calling this method)
    //
    // $cancelledByProvider = true forces 100% refund regardless of timing
    // ─────────────────────────────────────────────────────────────────────
    /**
     * CORE REFUND: Time-based refund policy
     * @return array
     */
    public function refundByPaymentId($paymentId, $overrideAmount = null, $cancelledByProvider = false)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT id, appointment_id, gateway_payment_id, amount
                FROM payments
                WHERE id = ? AND status = 'completed'
            ");
            $stmt->execute([$paymentId]);
            $payment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$payment || !$payment['gateway_payment_id']) {
                error_log("Refund Error: No completed payment found for ID $paymentId");
                return ['success' => false, 'message' => 'Payment not found or already refunded.'];
            }

            $appointmentId = $payment['appointment_id'];
            $paidAmount = (float) $payment['amount'];

            if (!$this->loadProviderCredentials($appointmentId)) {
                return ['success' => false, 'message' => 'Provider payment credentials missing. Cannot process refund.'];
            }

            // ── Determine refund amount ──────────────────────────────────
            if ($overrideAmount !== null) {
                $refundAmount = min((float) $overrideAmount, $paidAmount);
                $policyApplied = 'full';
            } elseif ($cancelledByProvider) {
                // Provider cancelled → always full refund to customer
                $refundAmount = $paidAmount;
                $policyApplied = 'full';
            } else {
                $stmtApp = $this->db->prepare("
                    SELECT appointment_date, start_time, provider_id, created_at FROM appointments WHERE id = ?
                ");
                $stmtApp->execute([$appointmentId]);
                $apptData = $stmtApp->fetch(PDO::FETCH_ASSOC);

                $stmtPolicy = $this->db->prepare("
                    SELECT refund_policy FROM provider_settings WHERE provider_id = ?
                ");
                $stmtPolicy->execute([$apptData['provider_id']]);
                $providerPolicy = $stmtPolicy->fetchColumn() ?: 'standard';

                // --- 30 MINUTE GRACE PERIOD ---
                $bookingTime = strtotime($apptData['created_at']);
                $minutesSinceBooking = (time() - $bookingTime) / 60;
                
                if ($minutesSinceBooking <= 30) {
                    // Within 30 minutes of booking → Full refund regardless of policy
                    $refundAmount = $paidAmount;
                    $policyApplied = 'grace_period';
                } elseif ($providerPolicy === 'flexible') {
                    $refundAmount = $paidAmount;
                    $policyApplied = 'full';
                } elseif ($providerPolicy === 'strict') {
                    $refundAmount = 0;
                    $policyApplied = 'none';
                } else {
                    // Standard time-based tiers
                    $apptTimestamp = strtotime($apptData['appointment_date'] . ' ' . $apptData['start_time']);
                    $hoursRemaining = ($apptTimestamp - time()) / 3600;

                    if ($hoursRemaining > 24) {
                        // More than 24h notice → Full refund
                        $refundAmount = $paidAmount;
                        $policyApplied = 'full';
                    } elseif ($hoursRemaining > 12) {
                        // 12–24h notice → 50% refund
                        $refundAmount = $paidAmount * 0.50;
                        $policyApplied = 'partial';
                    } else {
                        // Less than 12h / within 2h → No refund
                        $refundAmount = 0;
                        $policyApplied = 'none';
                    }
                }
            }

            // ── No refund case — flag as forfeited ──────────────────────
            if ($refundAmount <= 0) {
                // If it's $0 refund, we mark it as forfeited so 'REFUNDED' badge doesn't show
                $this->db->prepare("
                    UPDATE payments
                    SET status = 'forfeited', refund_amount = 0, refund_policy_applied = 'none'
                    WHERE id = ?
                ")->execute([$payment['id']]);

                $this->db->prepare("
                    UPDATE appointments 
                    SET payment_status = 'forfeited'
                    WHERE id = ?
                ")->execute([$appointmentId]);

                return [
                    'success' => true,
                    'refund_amount' => 0,
                    'policy_applied' => 'none',
                    'message' => 'Appointment marked as forfeited (non-refundable) per policy.',
                ];
            }

            // ── Call Razorpay Refund API ─────────────────────────────────
            $refundData = [
                'amount' => (int) round($refundAmount * 100),
                'notes' => [
                    'appointment_id' => (string) $appointmentId,
                    'policy' => $policyApplied,
                ]
            ];

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => "https://api.razorpay.com/v1/payments/" . $payment['gateway_payment_id'] . "/refund",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($refundData),
                CURLOPT_USERPWD => $this->keyId . ':' . $this->keySecret,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            ]);

            $result = curl_exec($ch);
            if (curl_errno($ch)) {
                error_log('Refund CURL Error: ' . curl_error($ch));
                return ['success' => false, 'message' => 'Network error during refund.'];
            }

            $refundResponse = json_decode($result, true);

            if (isset($refundResponse['id'])) {
                $this->db->prepare("
                    UPDATE payments
                    SET status = 'refunded', refund_id = ?, refund_amount = ?, refund_policy_applied = ?
                    WHERE id = ?
                ")->execute([$refundResponse['id'], $refundAmount, $policyApplied, $payment['id']]);

                $this->db->prepare("
                    UPDATE appointments 
                    SET payment_status = 'refunded'
                    WHERE id = ?
                ")->execute([$appointmentId]);

                $currency = getSetting('currency') ?: '₹';
                return [
                    'success' => true,
                    'refund_id' => $refundResponse['id'],
                    'refund_amount' => $refundAmount,
                    'policy_applied' => $policyApplied,
                    'message' => "Refund of {$currency}" . number_format($refundAmount, 2) . " processed ({$policyApplied} refund).",
                ];
            } else {
                $errorDesc = $refundResponse['error']['description'] ?? 'Unknown error';
                error_log('Razorpay Refund API Error: ' . $errorDesc . ' | Response: ' . $result);
                return ['success' => false, 'message' => 'Razorpay refund failed: ' . $errorDesc];
            }
        } catch (\Exception $e) {
            error_log('General Refund Exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Server error during refund.'];
        }
    }

    // ─────────────────────────────────────────────────────────────────────
    // WEBHOOK: refund.processed event
    // ─────────────────────────────────────────────────────────────────────
    private function processRefundWebhook($gatewayPaymentId, $refundId, $refundAmount)
    {
        $stmt = $this->db->prepare("
            SELECT id, appointment_id, status FROM payments WHERE gateway_payment_id = ?
        ");
        $stmt->execute([$gatewayPaymentId]);
        $payment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$payment)
            return;

        // Idempotency guard: skip if already processed
        if ($payment['status'] === 'refunded') {
            error_log("Webhook: Refund {$refundId} already recorded for payment {$payment['id']} — skipping.");
            return;
        }

        $this->db->prepare("
            UPDATE payments SET status = 'refunded', refund_id = ?, refund_amount = ? WHERE id = ?
        ")->execute([$refundId, $refundAmount, $payment['id']]);

        $this->db->prepare("
            UPDATE appointments SET payment_status = 'refunded' WHERE id = ?
        ")->execute([$payment['appointment_id']]);

        error_log("Webhook: Refund {$refundId} of {$refundAmount} confirmed for appointment {$payment['appointment_id']}");
    }

    // ─────────────────────────────────────────────────────────────────────
    // PUBLIC: Utility to calculate refund preview (used by frontend)
    // Returns what refund a customer would get if they cancelled NOW
    // ─────────────────────────────────────────────────────────────────────
    public function getRefundPreview()
    {
        header('Content-Type: application/json');
        $appointmentId = $_GET['appointment_id'] ?? null;
        if (!$appointmentId) {
            echo json_encode(['error' => 'Missing appointment_id']);
            return;
        }

        // Get appointment + payment info
        $stmt = $this->db->prepare("
            SELECT a.appointment_date, a.start_time, a.provider_id,
                   p.amount as advance_paid, ps.refund_policy, ps.cancellation_policy
            FROM appointments a
            LEFT JOIN payments p ON p.appointment_id = a.id AND p.status = 'completed' AND p.payment_type = 'advance'
            LEFT JOIN provider_settings ps ON ps.provider_id = a.provider_id
            WHERE a.id = ?
        ");
        $stmt->execute([$appointmentId]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            echo json_encode(['error' => 'Appointment not found']);
            return;
        }

        $paidAmount = (float) ($data['advance_paid'] ?? 0);
        $providerPolicy = $data['refund_policy'] ?? 'standard';
        $currency = getSetting('currency') ?: '₹';

        if ($paidAmount <= 0) {
            echo json_encode([
                'paid_amount' => 0,
                'refund_amount' => 0,
                'policy_applied' => 'none',
                'tier_label' => 'No deposit paid',
                'message' => 'No advance payment was collected for this booking.',
            ]);
            return;
        }

        if ($providerPolicy === 'flexible') {
            $refundAmount = $paidAmount;
            $tierLabel = 'Full Refund';
            $policyApplied = 'full';
        } elseif ($providerPolicy === 'strict') {
            $refundAmount = 0;
            $tierLabel = 'No Refund';
            $policyApplied = 'none';
        } else {
            $apptTimestamp = strtotime($data['appointment_date'] . ' ' . $data['start_time']);
            $hoursRemaining = ($apptTimestamp - time()) / 3600;

            if ($hoursRemaining > 24) {
                $refundAmount = $paidAmount;
                $tierLabel = '100% Refund (cancelled 24h+ in advance)';
                $policyApplied = 'full';
            } elseif ($hoursRemaining > 12) {
                $refundAmount = $paidAmount * 0.50;
                $tierLabel = '50% Refund (cancelled 12–24h before)';
                $policyApplied = 'partial';
            } else {
                $refundAmount = 0;
                $tierLabel = 'No Refund (cancelled within 12h)';
                $policyApplied = 'none';
            }
        }

        $canCancel = true;
        $blockReason = '';

        // Calculate hours remaining regardless of policy (fix: $apptTimestamp only set in 'standard' else branch)
        $apptTimestampForCancel = strtotime($data['appointment_date'] . ' ' . $data['start_time']);
        $hoursRemainingForCancel = ($apptTimestampForCancel - time()) / 3600;

        if ($hoursRemainingForCancel < 24 && $providerPolicy === 'strict') {
            $canCancel = false;
            $blockReason = "This provider requires at least 24 hours notice.";
        }

        echo json_encode([
            'paid_amount' => $paidAmount,
            'refund_amount' => round($refundAmount, 2),
            'policy_applied' => $policyApplied,
            'tier_label' => $tierLabel,
            'currency' => $currency,
            'can_cancel' => $canCancel,
            'block_reason' => $blockReason,
            'message' => $canCancel ? "If you cancel now: " . $tierLabel : $blockReason,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────
    // LEGACY BRIDGE: Used by CustomerController
    // $cancelledByProvider flag ensures 100% refund when provider cancels
    // ─────────────────────────────────────────────────────────────────────
    public function refundAdvance($appointmentId, $cancelledByProvider = false)
    {
        $stmt = $this->db->prepare("
            SELECT id FROM payments
            WHERE appointment_id = ? AND status = 'completed' AND payment_type = 'advance'
            ORDER BY created_at DESC LIMIT 1
        ");
        $stmt->execute([$appointmentId]);
        $payId = $stmt->fetchColumn();

        if ($payId) {
            return $this->refundByPaymentId($payId, null, $cancelledByProvider);
        }

        return ['success' => false, 'message' => 'No completed advance payment found.'];
    }
}
