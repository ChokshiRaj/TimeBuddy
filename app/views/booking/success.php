<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed! | <?= getSetting('site_name') ?></title>

    <!-- External Dependencies -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <style>
        :root {
            --primary-teal: #3b7d7a;
            --primary-hover: #2d615e;
            --primary-light: #eef5f4;
            --bg-body: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success-green: #10b981;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-dark);
            font-family: 'Outfit', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            line-height: normal;
        }

        .success-wrapper {
            max-width: 650px;
            margin: 50px auto;
            width: 100%;
            padding: 40px 20px;
            animation: fadeIn 0.8s ease-out;
            display: block !important;
            clear: both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .confirmation-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .success-icon-circle {
            width: 80px;
            height: 80px;
            background: var(--primary-light);
            color: var(--primary-teal);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: 0 auto 25px;
            box-shadow: 0 10px 20px rgba(59, 125, 122, 0.1);
            animation: bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .confirmation-header h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 12px;
            color: var(--text-dark);
            letter-spacing: -0.025em;
        }

        .confirmation-header p {
            font-size: 16px;
            color: var(--text-muted);
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* PREMIUM PAYMENT SECTION */
        .payment-highlight {
            background: linear-gradient(135deg, #fff 0%, #fefce8 100%);
            border: 2px solid #fef08a;
            border-radius: 24px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 10px 30px rgba(234, 88, 12, 0.05);
            text-align: left;
            position: relative;
            overflow: hidden;
        }

        .payment-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px dashed rgba(234, 88, 12, 0.2);
        }

        .payment-amount-box .label-text {
            font-size: 11px;
            font-weight: 800;
            color: #9a3412;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            display: block;
            margin-bottom: 5px;
        }

        .payment-amount-box .value-text {
            font-size: 24px;
            font-weight: 800;
            color: #ea580c;
        }

        .btn-pay-premium {
            background: #ea580c;
            color: white !important;
            padding: 16px 30px;
            border-radius: 14px;
            font-weight: 800;
            font-size: 16px;
            border: none;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 25px rgba(234, 88, 12, 0.25);
        }

        .btn-pay-premium:hover {
            background: #c2410c;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(234, 88, 12, 0.35);
        }

        /* WHAT NEXT SECTION */
        .next-steps {
            background: #fff;
            border-radius: 24px;
            border: 1px solid var(--border-color);
            padding: 30px;
            margin-top: 30px;
            text-align: left;
        }

        .next-steps h3 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 25px;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .step-item {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            position: relative;
        }

        .step-item:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 15px;
            top: 35px;
            bottom: -5px;
            width: 2px;
            background: #f1f5f9;
        }

        .step-num {
            width: 32px;
            height: 32px;
            background: var(--primary-light);
            color: var(--primary-teal);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
            z-index: 1;
        }

        .step-info h4 {
            font-size: 14px;
            font-weight: 700;
            margin: 0 0 5px 0;
            color: var(--text-dark);
        }

        .step-info p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
            line-height: 1.5;
        }

        /* APPOINTMENT CARD */
        .appointment-card {
            background: #fff !important;
            border-radius: 24px !important;
            border: 1px solid var(--border-color) !important;
            padding: 30px !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03) !important;
            margin-top: 30px !important;
            text-align: left !important;
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        .card-title {
            font-size: 18px !important;
            font-weight: 800 !important;
            margin-bottom: 25px !important;
            color: var(--text-dark) !important;
            display: block !important;
        }

        .card-flex {
            display: flex !important;
            flex-direction: row !important;
            gap: 30px !important;
            align-items: flex-start !important;
            justify-content: flex-start !important;
        }

        .card-info {
            flex: 1 !important;
            min-width: 0 !important;
        }

        .card-image-box {
            width: 160px !important;
            height: 160px !important;
            border-radius: 20px !important;
            overflow: hidden !important;
            flex-shrink: 0 !important;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
            display: block !important;
        }

        .card-image-box img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
        }

        .info-item {
            display: flex !important;
            gap: 15px !important;
            margin-bottom: 20px !important;
            align-items: flex-start !important;
            text-align: left !important;
        }

        .info-item:last-child {
            margin-bottom: 0 !important;
        }

        .info-item i {
            width: 40px !important;
            height: 40px !important;
            background: #f1f5f9 !important;
            color: var(--primary-teal) !important;
            border-radius: 12px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 18px !important;
            flex-shrink: 0 !important;
            border: none !important;
        }

        .info-content .info-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
            line-height: 1;
        }

        .info-content .info-value {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-dark);
            display: block;
            line-height: 1.4;
        }

        .provider-avatar-small {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 5px;
        }

        .btn-action {
            padding: 16px;
            border-radius: 14px;
            font-weight: 800;
            font-size: 15px;
            text-align: center;
            text-decoration: none !important;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.2s;
            border: none;
        }

        .btn-filled {
            background: var(--primary-teal);
            color: #fff !important;
            box-shadow: 0 8px 20px rgba(59, 125, 122, 0.15);
        }

        .btn-outline {
            background: #fff;
            border: 1px solid var(--border-color);
            color: var(--text-dark) !important;
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }

        .btn-filled:hover {
            background: var(--primary-hover);
        }

        .btn-outline:hover {
            background: #f8fafc;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }

        .return-home {
            text-align: center;
            margin: 30px 0 40px;
        }

        .return-home a {
            color: var(--text-dark);
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .bottom-utils {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 40px;
        }

        .util-item {
            text-align: center;
            cursor: pointer;
        }

        .util-icon {
            width: 45px;
            height: 45px;
            background: var(--primary-light);
            color: var(--primary-teal);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin: 0 auto 8px;
            transition: all 0.2s;
        }

        .util-item span {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
        }

        .util-item:hover .util-icon {
            background: var(--primary-teal);
            color: #fff;
        }

        .map-section {
            border-radius: 24px;
            overflow: hidden;
            height: 200px;
            border: 1px solid var(--border-color);
            background: #eee;
        }

        .map-section iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        @media (max-width: 768px) {
            .card-flex {
                flex-direction: column-reverse;
            }

            .card-image-box {
                width: 100%;
                height: 200px;
            }

            .action-buttons {
                grid-template-columns: 1fr;
            }

            .success-wrapper {
                padding: 20px;
                margin: 20px auto;
            }
        }

        /* PRINT STYLES */
        @media print {
            body {
                background: #fff !important;
            }

            .success-wrapper {
                max-width: 100%;
                padding: 0;
            }

            .action-buttons,
            .return-home,
            .bottom-utils {
                display: none !important;
            }

            .appointment-card {
                border: 1px solid #eee !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>

<body>

    <?php
    $google_start = date('Ymd\THis', strtotime($date . ' ' . $time));
    $google_end = date('Ymd\THis', strtotime($date . ' ' . $end_time));
    $google_url = "https://www.google.com/calendar/render?action=TEMPLATE" .
        "&text=" . urlencode("Confirmed: " . $service['service_name']) .
        "&dates=" . $google_start . "/" . $google_end .
        "&details=" . urlencode("Professional appointment via TimeBuddy. Provider: " . $service['provider_name']) .
        "&location=" . urlencode($service['business_address'] ?? 'Online');
    ?>

    <div class="success-wrapper">
        <div class="confirmation-header">
            <?php if ($service['status'] === 'pending_payment'): ?>
                <div class="success-icon-circle"
                    style="background: #fff7ed; color: #ea580c; box-shadow: 0 10px 20px rgba(234, 88, 12, 0.1);">
                    <i class="fa fa-receipt"></i>
                </div>
                <h1>Order Placed!</h1>
                <p>Your appointment request is registered. Please complete the advance payment to confirm your booking.</p>

                <div class="payment-highlight">
                    <div class="payment-summary">
                        <div class="payment-amount-box text-left">
                            <span class="label-text">Pay Amount (Advance)</span>
                            <div class="value-text"><?= getSetting('currency') ?>
                                <?= number_format($service['advance_paid'], 2) ?></div>
                        </div>
                        <div class="payment-amount-box text-right">
                            <span class="label-text">Total Service Price</span>
                            <div class="value-text" style="color: var(--text-muted); font-size: 18px;">
                                <?= getSetting('currency') ?>     <?= number_format($service['total_amount'], 2) ?>
                            </div>
                        </div>
                    </div>

                    <button id="payNowBtn" class="btn-pay-premium">
                        <i class="fa fa-shield-halved"></i> Complete Secure Payment
                    </button>
                    <div id="paymentStatusMsg"
                        style="margin-top: 12px; font-size: 12px; font-weight: 700; text-align: center;"></div>

                    <div style="margin-top: 15px; display: flex; align-items: center; justify-content: center; gap: 20px;">
                        <img src="https://razorpay.com/assets/razorpay-glyph.svg" height="20" alt="Razorpay">
                        <div
                            style="font-size: 11px; color: #9a3412; font-weight: 700; display: flex; align-items: center; gap: 5px;">
                            <i class="fa fa-lock"></i> SSL SECURE CHECKOUT
                        </div>
                    </div>
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] === 'paid'): ?>
                <div class="success-icon-circle" style="background: #ecfdf5; color: #10b981;">
                    <i class="fa fa-circle-check"></i>
                </div>
                <h1>Payment Successful!</h1>
                <p>Your advance payment of <?= getSetting('currency') ?>     <?= number_format($service['advance_paid'], 2) ?>
                    was received. Your appointment is now secured.</p>
            <?php else: ?>
                <div class="success-icon-circle">
                    <i
                        class="fa fa-<?= (isset($is_reschedule) && $is_reschedule) ? 'calendar-check' : 'circle-check' ?>"></i>
                </div>
                <h1><?= (isset($is_reschedule) && $is_reschedule) ? 'Appointment Rescheduled!' : 'Booking Request Sent!' ?>
                </h1>
                <p><?= (isset($is_reschedule) && $is_reschedule) ? 'Your appointment has been successfully updated. We have notified the provider.' : 'Your appointment request has been successfully sent. The provider will review and confirm it shortly!' ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="appointment-card">
            <span class="card-title">Booking Summary</span>
            <div class="card-flex">
                <div class="card-info">
                    <div class="info-item">
                        <i class="fa fa-calendar-days"></i>
                        <div class="info-content">
                            <span class="info-label">Date & Time</span>
                            <span class="info-value"><?= date('l, M d, Y', strtotime($date)) ?></span>
                            <span class="info-value"
                                style="font-weight: 500; font-size: 13px; color: var(--text-muted);">
                                <?= date('h:i A', strtotime($time)) ?> - <?= date('h:i A', strtotime($end_time)) ?>
                            </span>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fa fa-briefcase"></i>
                        <div class="info-content">
                            <span class="info-label">Service Particulars</span>
                            <span class="info-value"><?= htmlspecialchars($service['service_name']) ?></span>
                            <span class="info-value"
                                style="font-weight: 500; font-size: 13px; color: var(--text-muted);">
                                <?= $service['duration'] ?> Minutes Duration
                            </span>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fa fa-user-tie"></i>
                        <div class="info-content">
                            <span class="info-label">Service Provider</span>
                            <span class="info-value" style="display: flex; align-items: center; gap: 8px;">
                                <?php if ($service['provider_avatar']): ?>
                                    <img src="<?= BASE_URL . '/' . $service['provider_avatar'] ?>"
                                        class="provider-avatar-small">
                                <?php else: ?>
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($service['provider_name']) ?>&background=random"
                                        class="provider-avatar-small">
                                <?php endif; ?>
                                <?= htmlspecialchars($service['provider_name']) ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-image-box">
                    <img src="<?= $service['image_path'] ? BASE_URL . '/' . $service['image_path'] : 'https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800' ?>"
                        alt="Service">
                </div>
            </div>
        </div>

        <!-- NEW: WHAT HAPPENS NEXT 
        <div class="next-steps">
            <h3><i class="fa fa-wand-magic-sparkles"></i> What Happens Next?</h3>
            <div class="step-item">
                <div class="step-num">1</div>
                <div class="step-info">
                    <h4>Provider Notification</h4>
                    <p>The service provider has been notified via email and in-app alert about your booking.</p>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">2</div>
                <div class="step-info">
                    <h4>Review & Approval</h4>
                    <p>If not auto-confirmed, the provider will review your schedule and confirm it within a few hours.
                    </p>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">3</div>
                <div class="step-info">
                    <h4>Final Confirmation</h4>
                    <p>You'll receive a final confirmation notification. You can manage your booking anytime from your
                        dashboard.</p>
                </div>
            </div>
        </div>-->

        <div class="action-buttons" style="margin-top: 30px;">
            <a href="<?= url('/customer/downloadInvoice/' . $service['id']) ?>"
                class="btn-action btn-filled" download>
                <i class="fa fa-file-invoice"></i> Download Official Receipt
            </a>
            <a href="<?= url('/booking/syncToGoogleCalendar/' . $service['id']) ?>" class="btn-action btn-outline">
                <i class="fa fa-calendar-check"></i> Sync to Google Calendar
            </a>
        </div>

        <div class="return-home">
            <a href="<?= BASE_URL ?>/booking/browse"><i class="fa fa-house-chimney"></i> Browse More Services</a>
        </div>

        <div class="bottom-utils">
            <a href="<?= BASE_URL ?>/booking/receipt/<?= $service['id'] ?>" target="_blank"
                style="text-decoration: none; color: inherit;">
                <div class="util-item">
                    <div class="util-icon"><i class="fa fa-print"></i></div>
                    <span>Print Receipt</span>
                </div>
            </a>
            <div class="util-item" onclick="handleShare()">
                <div class="util-icon"><i class="fa fa-share-nodes"></i></div>
                <span>Share Link</span>
            </div>
            <div class="util-item"
                onclick="window.open('https://www.google.com/maps/dir/?api=1&destination=<?= urlencode($service['business_address']) ?>')">
                <div class="util-icon"><i class="fa fa-location-arrow"></i></div>
                <span>Get Directions</span>
            </div>
        </div>

        <div class="map-section">
            <?php if ($service['business_address']): ?>
                <iframe
                    src="https://www.google.com/maps?q=<?= urlencode($service['business_address']) ?>&output=embed"></iframe>
            <?php else: ?>
                <div
                    style="display: flex; align-items: center; justify-content: center; height: 100%; color: var(--text-muted);">
                    <i class="fa fa-map-location-dot" style="margin-right: 10px;"></i> Location not available
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="share-toast" class="share-toast">
        <i class="fa fa-circle-check"></i>
        <span id="toast-message">Copied to clipboard!</span>
    </div>

    <style>
        .share-toast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: #1e293b;
            color: #fff;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 9999;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            opacity: 0;
        }

        .share-toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        .share-toast i {
            color: var(--success-green);
        }
    </style>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script>
        async function handleShare() {
            const shareData = {
                title: 'My Appointment Confirmed! - TimeBuddy',
                text: 'Just booked <?= htmlspecialchars($service["service_name"]) ?> at <?= htmlspecialchars($service["business_name"]) ?> via TimeBuddy!',
                url: window.location.href
            };

            if (navigator.share) {
                try {
                    await navigator.share(shareData);
                } catch (err) {
                    copyToClipboard(window.location.href);
                }
            } else {
                copyToClipboard(window.location.href);
            }
        }

        function copyToClipboard(text) {
            const el = document.createElement('textarea');
            el.value = text;
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);
            showToast('Booking link copied to clipboard!');
        }

        function showToast(message) {
            const toast = document.getElementById('share-toast');
            const toastMsg = document.getElementById('toast-message');
            toastMsg.innerText = message;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Razorpay Payment Logic
        $(document).ready(function () {
            $('#payNowBtn').on('click', function () {
                const btn = $(this);
                const statusMsg = $('#paymentStatusMsg');

                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
                statusMsg.text('Contacting server...').css('color', '#64748b');

                // 1. Ask server to create an order
                $.ajax({
                    url: '<?= url("/payment/createOrder") ?>',
                    method: 'POST',
                    data: { appointment_id: '<?= $service["id"] ?>' },
                    dataType: 'json',
                    success: function (response) {
                        if (response.error) {
                            statusMsg.text('Error: ' + response.error).css('color', '#dc2626');
                            btn.prop('disabled', false).html('<i class="fa fa-shield"></i> Proceed to Secure Payment');
                            return;
                        }

                        // 2. Open Razorpay Checkout
                        const options = {
                            "key": response.key_id,
                            "amount": response.amount,
                            "currency": "INR",
                            "name": response.name,
                            "description": response.description,
                            "order_id": response.order_id,
                            "callback_url": response.callback_url,
                            "prefill": {
                                "name": response.prefill_name,
                                "email": response.prefill_email
                            },
                            "theme": {
                                "color": "#3b7d7a"
                            },
                            "modal": {
                                "ondismiss": function () {
                                    btn.prop('disabled', false).html('<i class="fa fa-shield-halved"></i> Complete Secure Payment');
                                    statusMsg.text('Payment cancelled. Please try again to secure your slot.').css('color', '#dc2626');
                                }
                            }
                        };
                        const rzp = new Razorpay(options);
                        rzp.open();
                    },
                    error: function (err) {
                        statusMsg.text('Network error. Check your connection.').css('color', '#dc2626');
                        btn.prop('disabled', false).html('<i class="fa fa-shield"></i> Proceed to Secure Payment');
                    }
                });
            });
        });
    </script>
</body>

</html>