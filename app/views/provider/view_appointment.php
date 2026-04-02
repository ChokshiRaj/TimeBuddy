<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Details - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3b7d7a;
            --primary-light: #eef5f4;
            --secondary: #64748b;
            --bg-body: #f8fafc;
            --card-border: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
        }

        .container {
            padding-top: 40px;
            padding-bottom: 60px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            color: var(--text-muted);
            text-decoration: none !important;
            font-weight: 600;
            margin-bottom: 25px;
            transition: all 0.2s;
            font-size: 14px;
        }

        .back-link:hover {
            color: var(--primary);
            transform: translateX(-3px);
        }

        /* Card Styles */
        .card-premium {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid var(--card-border);
            padding: 30px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
            margin-bottom: 24px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .section-header i {
            font-size: 18px;
            color: var(--primary);
        }

        .section-header h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: var(--text-main);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Status Pills */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        .status-pending {
            background: #fff7ed;
            color: #9a3412;
        }

        .status-confirmed {
            background: #eff6ff;
            color: #1e40af;
        }

        .status-completed {
            background: #f0fdf4;
            color: #166534;
        }

        .status-cancelled {
            background: #fef2f2;
            color: #991b1b;
        }

        .status-pending_payment {
            background: #faf5ff;
            color: #6b21a8;
        }

        /* Information Grid */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .detail-item label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            margin: 0;
        }

        .detail-item p {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-main);
            margin: 0;
        }

        /* Financial Breakdown */
        .finance-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
        }

        .finance-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .finance-row:last-child {
            border-bottom: none;
            padding-top: 15px;
            margin-top: 5px;
        }

        .finance-row span:first-child {
            color: var(--text-muted);
            font-weight: 500;
        }

        .finance-row span:last-child {
            font-weight: 700;
            color: var(--text-main);
        }

        /* Customer Sidebar */
        .customer-card {
            text-align: center;
        }

        .avatar-box {
            width: 90px;
            height: 90px;
            border-radius: 24px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: var(--primary);
            font-size: 36px;
            font-weight: 800;
            border: 2px solid #fff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .contact-btn {
            display: block;
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 10px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none !important;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-call {
            background: #fff;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-call:hover {
            background: var(--primary-light);
        }

        .btn-whatsapp {
            background: #25D366;
            color: #fff;
            border: none;
        }

        .btn-whatsapp:hover {
            background: #20bd5a;
            transform: translateY(-2px);
        }

        /* Manage Actions */
        .action-flex {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-manage {
            padding: 14px 24px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: none;
            transition: all 0.2s;
        }

        .btn-confirm {
            background: #10b981;
            color: #fff;
        }

        .btn-confirm:hover {
            background: #059669;
        }

        .btn-complete {
            background: var(--primary);
            color: #fff;
        }

        .btn-complete:hover {
            background: #2d615e;
        }

        .btn-cancel-trigger {
            background: #fff;
            color: #ef4444;
            border: 1px solid #fee2e2;
        }

        .btn-cancel-trigger:hover {
            background: #fef2f2;
        }

        @media (max-width: 768px) {
            .details-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <a href="<?= BASE_URL ?>/provider/dashboard" class="back-link">
            <i class="fa-solid fa-chevron-left"></i> Back to Dashboard
        </a>

        <div class="row">
            <!-- Main Details -->
            <div class="col-md-8">
                <div class="card-premium">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px;">
                        <div>
                            <span
                                style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; background: var(--primary-light); padding: 4px 10px; border-radius: 6px; display: inline-block; margin-bottom: 10px;">
                                Appointment Request
                            </span>
                            <h2 style="font-weight: 800; color: var(--text-main); margin: 0; letter-spacing: -0.02em;">
                                <?= htmlspecialchars($appointment['service_name']) ?>
                            </h2>
                            <p style="color: var(--text-muted); font-size: 14px; margin-top: 5px;">
                                <i class="fa-solid fa-hashtag"></i> Booking ID:
                                <strong>#<?= $appointment['id'] ?></strong>
                                <span style="margin: 0 10px; color: #e2e8f0;">|</span>
                                <i class="fa-regular fa-clock"></i> Booked on:
                                <?= date('M d, Y', strtotime($appointment['created_at'])) ?>
                            </p>
                        </div>
                        <div class="status-badge status-<?= $appointment['status'] ?>">
                            <i class="fa-solid fa-circle" style="font-size: 8px;"></i>
                            <?= str_replace('_', ' ', $appointment['status']) ?>
                        </div>
                    </div>

                    <div class="details-grid">
                        <div class="detail-item">
                            <label>Appointment Date</label>
                            <p><i class="fa-regular fa-calendar-check" style="color: #6366f1;"></i>
                                <?= date('l, F j, Y', strtotime($appointment['appointment_date'])) ?>
                            </p>
                        </div>
                        <div class="detail-item">
                            <label>Time Slot</label>
                            <p><i class="fa-regular fa-clock" style="color: #f59e0b;"></i>
                                <?= date('h:i A', strtotime($appointment['start_time'])) ?> -
                                <?= date('h:i A', strtotime($appointment['end_time'])) ?>
                                <span
                                    style="font-size: 12px; color: var(--text-muted); font-weight: 500;">(<?= $appointment['duration'] ?>
                                    min)</span>
                            </p>
                        </div>
                        <div class="detail-item">
                            <label>Service Mode</label>
                            <p>
                                <i class="fa-solid <?= ($appointment['selected_mode_id'] == 2) ? 'fa-house' : 'fa-building' ?>"
                                    style="color: var(--primary);"></i>
                                <?= htmlspecialchars($appointment['mode_name']) ?>
                            </p>
                        </div>
                        <div class="detail-item">
                            <label>Payment Status</label>
                            <p>
                                <?php
                                $payStatus = $appointment['payment_status'] ?? 'unpaid';
                                $payColor = '#f59e0b';
                                $payIcon = 'fa-solid fa-credit-card';
                                $payLabel = 'Unpaid';

                                if ($payStatus === 'paid') {
                                    $payColor = '#10b981';
                                    $payIcon = 'fa-check-circle';
                                    $payLabel = 'Fully Paid';
                                } elseif ($payStatus === 'partially_paid') {
                                    $payColor = '#3b82f6';
                                    $payIcon = 'fa-solid fa-circle-half-stroke';
                                    $payLabel = 'Advance Paid';
                                } elseif ($payStatus === 'refunded') {
                                    $payColor = '#ef4444';
                                    $payIcon = 'fa-solid fa-rotate-left';
                                    $payLabel = 'Refunded';
                                }
                                ?>
                                <i class="<?= $payIcon ?>" style="color: <?= $payColor ?>;"></i>
                                <span style="font-weight: 700; color: <?= $payColor ?>;"><?= $payLabel ?></span>
                            </p>
                            <?php if (!empty($appointment['payment_record']) && $appointment['payment_record']['status'] === 'completed'): ?>
                                <small style="color: var(--text-muted); font-size: 12px; margin-top: 4px; display:block;">
                                    <?= getSetting('currency') ?>
                                    <?= number_format($appointment['payment_record']['amount'], 2) ?> via Razorpay
                                </small>
                                <a href="<?= BASE_URL ?>/provider/refund/<?= $appointment['payment_record']['payment_id'] ?? '' ?>"
                                    style="font-size: 12px; color: #ef4444; font-weight: 700; margin-top: 6px; display:inline-block;"
                                    onclick="return confirm('Are you sure you want to refund this payment?')">
                                    <i class="fa-solid fa-rotate-left"></i> Refund this payment
                                </a>
                            <?php elseif ($payStatus === 'refunded'): ?>
                                <small style="color: #ef4444; font-size: 12px; margin-top: 4px; display:block;">
                                    <i class="fa fa-info-circle"></i> This payment has already been refunded.
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($appointment['selected_mode_id'] == 2 && !empty($appointment['service_address'])): ?>
                        <div
                            style="margin-top: 30px; padding: 25px; background: #f0fdfa; border-radius: 16px; border: 1px solid #ccfbf1;">
                            <label
                                style="font-size: 11px; font-weight: 800; color: #0d9488; text-transform: uppercase; display: block; margin-bottom: 8px;">
                                <i class="fa-solid fa-location-dot"></i> Service Address (Customer Location)
                            </label>
                            <p
                                style="margin: 0; color: var(--text-main); font-size: 15px; font-weight: 700; line-height: 1.5;">
                                <?= htmlspecialchars($appointment['service_address']) ?>
                            </p>
                            <div style="margin-top: 20px;">
                                <a href="https://www.google.com/maps/dir/?api=1&destination=<?= urlencode($appointment['service_address']) ?>"
                                    target="_blank" class="btn btn-sm"
                                    style="background: #0d9488; color: #fff; border-radius: 10px; font-weight: 700; padding: 8px 16px;">
                                    <i class="fa-solid fa-location-arrow"></i> Open in Google Maps
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($appointment['client_note'])): ?>
                        <div style="margin-top: 35px;">
                            <div class="section-header">
                                <i class="fa-regular fa-comment-dots"></i>
                                <h3>Customer Note</h3>
                            </div>
                            <div
                                style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; font-size: 14px; color: #475569; line-height: 1.6; font-style: italic;">
                                "<?= nl2br(htmlspecialchars($appointment['client_note'])) ?>"
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Manage Card -->
                <div class="card-premium">
                    <div class="section-header">
                        <i class="fa-solid fa-sliders"></i>
                        <h3>Manage Appointment</h3>
                    </div>

                    <?php if ($appointment['status'] === 'cancelled'): ?>
                        <div
                            style="margin-bottom: 25px; padding: 25px; background: #fff1f2; border-radius: 16px; border: 1px solid #fecaca; display: flex; gap: 20px; align-items: flex-start;">
                            <div
                                style="width: 48px; height: 48px; border-radius: 14px; background: #fee2e2; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fa-solid fa-ban" style="color: #ef4444; font-size: 20px;"></i>
                            </div>
                            <div>
                                <?php
                                $cancelledBy = $appointment['cancelled_by'] ?? null;
                                $reason = $appointment['cancellation_reason'] ?? '';
                                ?>
                                <h4 style="margin: 0 0 5px 0; color: #991b1b; font-weight: 800; font-size: 15px;">
                                    Cancelled by <?= ($cancelledBy === 'provider') ? 'You (Provider)' : 'Customer' ?>
                                </h4>
                                <p style="margin: 0; color: #7f1d1d; font-size: 14px; font-weight: 500; opacity: 0.8;">
                                    <?= !empty($reason) ? 'Reason: "' . htmlspecialchars($reason) . '"' : 'No specific reason provided.' ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Cancellation Form (Hidden by Default) -->
                    <div id="cancel-reason-container"
                        style="display: none; margin-bottom: 25px; padding: 25px; background: #fff1f2; border-radius: 16px; border: 1px solid #fecaca;">
                        <h4 style="margin: 0 0 15px 0; color: #991b1b; font-weight: 800; font-size: 14px;">CANCEL
                            APPOINTMENT
                        </h4>
                        <label style="font-size: 12px; color: #991b1b; font-weight: 700; margin-bottom: 10px;">Please
                            state the
                            reason for cancellation:</label>
                        <textarea id="cancellation-reason" class="form-control" rows="3"
                            placeholder="Type reason here..."
                            style="border-radius: 12px; border: 1px solid #fecaca; padding: 15px; margin-bottom: 20px;"></textarea>
                        <div style="display: flex; gap: 10px;">
                            <button class="btn btn-danger" onclick="confirmCancellation()"
                                style="padding: 12px 25px; border-radius: 12px; font-weight: 700; border: none; flex: 1;">Confirm
                                Cancellation</button>
                            <button class="btn btn-default"
                                onclick="$('#cancel-reason-container').hide(); $('#action-buttons').show();"
                                style="padding: 12px 25px; border-radius: 12px; font-weight: 700; border: 1px solid #e2e8f0; background: #fff;">Nevermind</button>
                        </div>
                    </div>

                    <div id="action-buttons" class="action-flex" style="flex-direction: column; align-items: flex-start;">
                        <div style="display: flex; gap: 12px; flex-wrap: wrap; width: 100%;">
                            <?php if ($appointment['status'] === 'pending'): ?>
                                <button class="btn-manage btn-confirm" onclick="updateStatus('confirmed')">
                                    <i class="fa-solid fa-circle-check"></i> Confirm Appointment
                                </button>
                            <?php endif; ?>

                            <?php if (in_array($appointment['status'], ['pending', 'confirmed'])): ?>
                                <?php 
                                    $appStart = strtotime($appointment['appointment_date'] . ' ' . $appointment['start_time']);
                                    $isTimeReady = (time() >= $appStart);
                                ?>
                                <button class="btn-manage btn-complete" 
                                        onclick="updateStatus('completed')"
                                        <?= !$isTimeReady ? 'disabled style="opacity: 0.6; cursor: not-allowed;"' : '' ?>
                                        title="<?= !$isTimeReady ? 'Available at ' . date('h:i A', $appStart) : 'Mark as Completed' ?>">
                                    <i class="fa-solid fa-flag-checkered"></i> Mark as Completed
                                </button>
                            <?php endif; ?>

                            <?php if (in_array($appointment['status'], ['pending', 'confirmed'])): ?>
                                <button class="btn-manage btn-cancel-trigger"
                                    onclick="$('#action-buttons').hide(); $('#cancel-reason-container').show();">
                                    <i class="fa-solid fa-circle-xmark"></i> Cancel Appointment
                                </button>
                            <?php endif; ?>

                            <?php if ($appointment['status'] === 'cancelled'): ?>
                                <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                                    <i class="fa fa-info-circle"></i> This appointment is no longer active.
                                </div>
                            <?php endif; ?>

                            <a href="<?= BASE_URL ?>/provider/clientProfile/<?= $appointment['customer_id'] ?>"
                                class="btn-manage"
                                style="background: #fff; color: var(--text-main); border: 1px solid var(--card-border); margin-left: auto;">
                                <i class="fa-regular fa-id-card"></i> Go to Client CRM
                            </a>
                        </div>

                        <?php if (in_array($appointment['status'], ['pending', 'confirmed']) && !$isTimeReady): ?>
                            <div style="margin-top: 15px; padding: 10px 15px; background: #fef9c3; border-radius: 10px; border: 1px solid #fde047; display: flex; align-items: center; gap: 10px;">
                                <i class="fa fa-lock" style="color: #854d0e;"></i>
                                <span style="font-size: 13px; color: #854d0e; font-weight: 600;">
                                    Completion will unlock at <strong><?= date('h:i A', $appStart) ?></strong> today.
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar Info -->
            <div class="col-md-4">
                <!-- Customer Profile -->
                <div class="card-premium customer-card">
                    <div class="section-header" style="justify-content: center; border: none; margin-bottom: 10px;">
                        <i class="fa-solid fa-user"></i>
                        <h3>Customer Profile</h3>
                    </div>

                    <div class="avatar-box" style="padding: 0; overflow: hidden;">
                        <?php if (!empty($appointment['customer_avatar'])): ?>
                            <img src="<?= BASE_URL . '/' . $appointment['customer_avatar'] ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <?= strtoupper(substr($appointment['customer_name'] ?? 'U', 0, 1)) ?>
                        <?php endif; ?>
                    </div>

                    <h4 style="font-weight: 800; color: var(--text-main); margin-bottom: 5px;">
                        <?= htmlspecialchars($appointment['customer_name']) ?>
                    </h4>
                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 25px;">
                        <?= htmlspecialchars($appointment['customer_email']) ?>
                    </p>

                    <div
                        style="background: #f8fafc; border-radius: 16px; padding: 20px; text-align: left; margin-bottom: 25px;">
                        <div style="margin-bottom: 15px;">
                            <label
                                style="display: block; font-size: 10px; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">Primary
                                Phone</label>
                            <span style="font-size: 15px; font-weight: 700; color: var(--text-main);">
                                <?= !empty($appointment['customer_phone']) ? htmlspecialchars($appointment['customer_phone']) : 'Not provided' ?>
                            </span>
                        </div>
                        <div>
                            <label
                                style="display: block; font-size: 10px; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">City
                                / Region</label>
                            <span style="font-size: 15px; font-weight: 700; color: var(--text-main);">
                                <?= !empty($appointment['customer_city']) ? htmlspecialchars($appointment['customer_city']) : 'Nadiad' ?>
                            </span>
                        </div>
                    </div>

                    <?php if (!empty($appointment['customer_phone'])): ?>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <a href="tel:<?= $appointment['customer_phone'] ?>" class="contact-btn btn-call">
                                <i class="fa-solid fa-phone"></i> Call Customer
                            </a>
                            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $appointment['customer_phone']) ?>"
                                target="_blank" class="contact-btn btn-whatsapp">
                                <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Financial Card -->
                <div class="card-premium">
                    <div class="section-header">
                        <i class="fa-solid fa-money-bill-wave"></i>
                        <h3>Financial Details</h3>
                    </div>

                    <div class="finance-card">
                        <div class="finance-row">
                            <span>Service Price</span>
                            <span><?= getSetting('currency') ?> <?= number_format($appointment['price'], 2) ?></span>
                        </div>
                        <div class="finance-row">
                            <span>Tax / Fee</span>
                            <span><?= getSetting('currency') ?> 0.00</span>
                        </div>
                        <div class="finance-row" style="border-bottom: 1px solid #e2e8f0; margin-bottom: 10px;">
                            <span style="font-weight: 800; color: var(--text-main);">Total Amount</span>
                            <span style="font-weight: 800; color: var(--text-main);"><?= getSetting('currency') ?>
                                <?= number_format($appointment['total_amount'] ?: $appointment['price'], 2) ?></span>
                        </div>

                        <?php if ($appointment['advance_paid'] > 0): ?>
                            <div class="finance-row" style="color: #059669;">
                                <span style="color: #059669; font-weight: 600;">Advance Paid</span>
                                <span style="color: #059669;">-
                                    <?= getSetting('currency') ?>
                                    <?= number_format($appointment['advance_paid'], 2) ?></span>
                            </div>
                            <div class="finance-row" style="padding-top: 15px; border-top: 2px solid #fff;">
                                <span style="font-weight: 800; color: #ef4444;">Due at Service</span>
                                <span
                                    style="font-weight: 800; color: #ef4444; font-size: 18px;"><?= getSetting('currency') ?>
                                    <?= number_format(($appointment['total_amount'] ?: $appointment['price']) - $appointment['advance_paid'], 2) ?></span>
                            </div>
                        <?php else: ?>
                            <div class="finance-row">
                                <span style="font-weight: 800; color: var(--primary);">Payable at Service</span>
                                <span
                                    style="font-weight: 800; color: var(--primary); font-size: 18px;"><?= getSetting('currency') ?>
                                    <?= number_format($appointment['total_amount'] ?: $appointment['price'], 2) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script>
        function confirmCancellation() {
            var reason = $('#cancellation-reason').val().trim();
            if (!reason) {
                alert('Please provide a reason for cancellation.');
                return;
            }
            updateStatus('cancelled', reason);
        }

        function updateStatus(newStatus, reason = null) {
            if (newStatus === 'completed') {
                var appStart = new Date('<?= $appointment['appointment_date'] . ' ' . $appointment['start_time'] ?>');
                if (new Date() < appStart) {
                    alert('This appointment hasn\'t started yet. You can only mark it as completed once it begins.');
                    return;
                }
            }

            var msg = 'Mark this appointment as ' + newStatus + '?';
            if (newStatus === 'cancelled') msg = 'Cancel this appointment?';

            if (confirm(msg)) {
                $.ajax({
                    url: '<?= BASE_URL ?>/provider/updateAppointmentStatus',
                    method: 'POST',
                    data: {
                        appointment_id: <?= $appointment['id'] ?>,
                        status: newStatus,
                        reason: reason,
                        csrf_token: '<?= $_SESSION['csrf_token'] ?>'
                    },
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            location.reload();
                        } else {
                            alert(response.error || 'Error updating status.');
                        }
                    },
                    error: function () {
                        alert('Server error. Please try again.');
                    }
                });
            }
        }
    </script>
</body>

</html>