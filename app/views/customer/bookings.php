<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <style>
        body {
            background-color: #f6f9fc;
            font-family: 'Inter', sans-serif;
            color: #1e293b;
            padding-top: 80px;
        }

        /* ── Page Header ──────────────────────────────────────────────── */
        .header-box {
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-box h2 {
            font-weight: 800;
            margin: 0;
            font-size: 26px;
        }

        /* ── Refund Policy Banner ─────────────────────────────────────── */
        .policy-banner {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border: 1px solid #6ee7b7;
            border-left: 4px solid #10b981;
            border-radius: 14px;
            padding: 18px 22px;
            margin-bottom: 24px;
        }

        .policy-banner h5 {
            font-weight: 800;
            font-size: 14px;
            color: #065f46;
            margin: 0 0 12px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .policy-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 10px;
        }

        .policy-item {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 10px;
            padding: 12px 14px;
            border: 1px solid #a7f3d0;
        }

        .policy-item .policy-icon {
            font-size: 20px;
            margin-bottom: 6px;
            display: block;
        }

        .policy-item strong {
            display: block;
            font-size: 12px;
            color: #065f46;
            font-weight: 700;
            margin-bottom: 2px;
        }

        /* ── Booking Row ──────────────────────────────────────────────── */
        .booking-row {
            background: #fff;
            border-radius: 20px;
            padding: 24px;
            border: 1.5px solid #e2e8f0;
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .booking-row:hover {
            border-color: #3b7d7a;
            box-shadow: 0 12px 30px rgba(59, 125, 122, 0.1);
            transform: translateY(-2px);
        }

        .booking-top {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 20px;
        }

        .service-info {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            flex: 1;
        }

        .service-icon {
            width: 64px;
            height: 64px;
            min-width: 64px;
            background: #f0fdfc;
            color: #3b7d7a;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            transition: all 0.3s;
        }

        .details h4 {
            margin: 0 0 6px;
            font-weight: 800;
            color: #0f172a;
            font-size: 18px;
        }

        .details p {
            margin: 0 0 4px;
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .details p i {
            width: 16px;
            opacity: 0.7;
        }

        /* ── Bottom Section (Time + Actions) ────────────────────────── */
        .booking-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            flex-wrap: wrap;
            gap: 15px;
        }

        .time-group {
            display: flex;
            flex-direction: column;
        }

        .time-main {
            font-weight: 800;
            font-size: 17px;
            color: #0f172a;
            letter-spacing: -0.01em;
        }

        .date-sub {
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
        }

        .status-and-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            transition: all 0.2s;
            cursor: pointer;
            font-size: 14px;
        }

        .action-btn:hover {
            border-color: #3b7d7a;
            color: #3b7d7a;
            background: #f0fdfc;
        }

        .action-btn.danger:hover {
            border-color: #ef4444;
            color: #ef4444;
            background: #fef2f2;
        }

        .action-btn.info {
            background: #3b82f6;
            color: #fff;
            border: none;
        }

        .action-btn.info:hover {
            background: #2563eb;
            transform: scale(1.05);
        }

        /* ── Badges ───────────────────────────────────────────────────── */
        .status-badge {
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-pending {
            background: #fff7ed;
            color: #9a3412;
        }

        .status-confirmed {
            background: #ecfdf5;
            color: #065f46;
        }

        .status-completed {
            background: #f0f9ff;
            color: #075985;
        }

        .status-cancelled {
            background: #fef2f2;
            color: #991b1b;
        }

        .status-pending_payment {
            background: #faf5ff;
            color: #6b21a8;
        }

        .pay-badge {
            margin-top: 8px;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.3px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .pay-paid {
            background: #ecfdf5;
            color: #065f46;
        }

        .pay-partially_paid {
            background: #fffbeb;
            color: #92400e;
        }

        .pay-unpaid {
            background: #f1f5f9;
            color: #64748b;
        }

        .pay-refunded {
            background: #faf5ff;
            color: #6b21a8;
        }

        .pay-forfeited {
            background: #fff1f2;
            color: #991b1b;
        }

        /* ── Buttons ──────────────────────────────────────────────────── */
        .btn-new {
            background: #3b7d7a;
            color: #fff;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(59, 125, 122, 0.2);
            transition: all 0.3s;
            text-decoration: none !important;
            font-size: 14px;
        }

        .btn-new:hover {
            background: #2d6361;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(59, 125, 122, 0.3);
            color: #fff;
        }

        .empty-view {
            text-align: center;
            padding: 60px 40px;
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
        }

        /* ── Cancel Modal ─────────────────────────────────────────────── */
        .refund-preview-box {
            border-radius: 12px;
            padding: 16px;
            margin: 14px 0 0;
            border: 1px solid;
            text-align: center;
        }

        .refund-preview-box.full {
            background: #ecfdf5;
            border-color: #6ee7b7;
            color: #065f46;
        }

        .refund-preview-box.partial {
            background: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }

        .refund-preview-box.none {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .refund-preview-box.loading {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #64748b;
        }

        /* ── Refund Info Card ─────────────────────────────────────────── */
        .refund-info-card {
            background: #fdf4ff;
            border: 1px solid #f5d0fe;
            border-left: 4px solid #a21caf;
            border-radius: 12px;
            padding: 16px;
            margin-top: 16px;
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .refund-info-card .refund-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .refund-info-card h5 {
            margin: 0;
            font-weight: 800;
            color: #701a75;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .refund-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .refund-item label {
            display: block;
            font-size: 10px;
            color: #a21caf;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .refund-item span {
            font-weight: 700;
            font-size: 13px;
            color: #4a044e;
        }

        .refund-preview-box .refund-amount {
            font-size: 24px;
            font-weight: 800;
            display: block;
            margin-bottom: 4px;
        }

        .refund-preview-box .refund-label {
            font-size: 12px;
            font-weight: 600;
        }

        /* ── Policy reminder in cancel modal ─────────────────────────── */
        .cancel-policy-mini {
            background: #f8fafc;
            border-radius: 10px;
            padding: 12px;
            margin-top: 12px;
            font-size: 11.5px;
            color: #64748b;
            line-height: 1.7;
        }

        .cancel-policy-mini strong {
            display: block;
            font-size: 12px;
            color: #334155;
            margin-bottom: 4px;
        }

        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }

            .header-box {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .btn-new {
                width: 100%;
                text-align: center;
                padding: 14px;
            }

            .booking-row {
                padding: 16px;
                border-radius: 16px;
            }

            .booking-top {
                gap: 15px;
                margin-bottom: 15px;
            }

            .service-icon {
                width: 50px;
                height: 50px;
                min-width: 50px;
                font-size: 20px;
            }

            .details h4 {
                font-size: 16px;
            }

            .booking-bottom {
                flex-direction: column;
                align-items: stretch;
                padding-top: 15px;
            }

            .time-group {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 10px;
            }

            .status-and-actions {
                justify-content: space-between;
                width: 100%;
            }

            .actions {
                gap: 6px;
            }

            .action-btn {
                width: 34px;
                height: 34px;
                font-size: 13px;
            }

            .policy-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ── Pagination Styles ────────────────────────────────────────── */
        .pagination-container {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 8px;
            padding-bottom: 40px;
        }

        .pg-btn {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #fff;
            border: 1.5px solid #e2e8f0;
            color: #475569;
            font-weight: 700;
            text-decoration: none !important;
            transition: all 0.2s;
            font-size: 14px;
        }

        .pg-btn:hover {
            border-color: #3b7d7a;
            color: #3b7d7a;
            background: #f0fdfc;
        }

        .pg-btn.active {
            background: #3b7d7a;
            color: #fff;
            border-color: #3b7d7a;
        }

        .pg-btn.disabled {
            opacity: 0.5;
            pointer-events: none;
            background: #f8fafc;
        }

        .pg-btn.wide {
            width: auto;
            padding: 0 16px;
        }

        /* ── Filter Chips ─────────────────────────────────────────────── */
        .filter-container {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
            overflow-x: auto;
            padding-bottom: 4px;
            scrollbar-width: none;
        }

        .filter-container::-webkit-scrollbar {
            display: none;
        }

        .filter-chip {
            padding: 8px 20px;
            border-radius: 100px;
            background: #fff;
            border: 1.5px solid #e2e8f0;
            color: #64748b;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
            text-decoration: none !important;
        }

        .filter-chip:hover {
            border-color: #3b7d7a;
            color: #3b7d7a;
            background: #f0fdfc;
        }

        .filter-chip.active {
            background: #3b7d7a;
            color: #fff;
            border-color: #3b7d7a;
            box-shadow: 0 4px 12px rgba(59, 125, 122, 0.2);
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container" style="margin-top: 20px;">
        <div class="header-box">
            <div>
                <h2>My Bookings</h2>
                <p style="color: #64748b; margin: 4px 0 0; font-size: 14px;">Track and manage all your appointments.</p>
            </div>
            <a href="<?= BASE_URL ?>/booking/browse" class="btn-new">
                <i class="fas fa-plus"></i> New Appointment
            </a>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible" style="border-radius: 12px;">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible" style="border-radius: 12px;">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <!-- Filter Chips -->
                <div class="filter-container">
                    <a href="?filter=all" class="filter-chip <?= ($activeFilter === 'all') ? 'active' : '' ?>">All Bookings</a>
                    <a href="?filter=today" class="filter-chip <?= ($activeFilter === 'today') ? 'active' : '' ?>">Today</a>
                    <a href="?filter=upcoming" class="filter-chip <?= ($activeFilter === 'upcoming') ? 'active' : '' ?>">Upcoming</a>
                    <a href="?filter=completed" class="filter-chip <?= ($activeFilter === 'completed') ? 'active' : '' ?>">Completed</a>
                </div>

                <?php if (empty($bookings)): ?>
                    <div class="empty-view">
                        <i class="fas fa-calendar-times" style="font-size: 50px; color: #cbd5e1; margin-bottom: 20px;"></i>
                        <h3>No bookings yet</h3>
                        <p style="color: #64748b;">You haven't booked anything yet. Explore our services to get started.</p>
                        <a href="<?= BASE_URL ?>/booking/browse" class="btn-new"
                            style="display: inline-block; margin-top: 15px;">Browse Services</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <div class="booking-row">
                            <div class="booking-top">
                                <div class="service-info">
                                    <div class="service-icon">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <div class="details">
                                        <h4><?= htmlspecialchars($b['service_name']) ?></h4>
                                        <p><i class="fas fa-building"></i> <?= htmlspecialchars($b['business_name']) ?></p>
                                        <p><i class="fas fa-user-tie"></i> <?= htmlspecialchars($b['provider_name']) ?></p>

                                        <?php if (($b['advance_paid'] ?? 0) > 0 && $b['payment_status'] !== 'refunded'): ?>
                                            <span class="pay-badge pay-<?= $b['payment_status'] ?>">
                                                <?php if ($b['payment_status'] === 'paid'): ?>
                                                    <i class="fas fa-check-circle"></i> Fully Paid
                                                <?php elseif ($b['payment_status'] === 'partially_paid'): ?>
                                                    <i class="fas fa-hourglass-half"></i> Deposit Paid
                                                <?php endif; ?>
                                            </span>
                                        <?php elseif ($b['payment_status'] === 'unpaid'): ?>
                                            <span class="pay-badge pay-unpaid">
                                                <i class="fas fa-clock"></i> Unpaid
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="booking-bottom">
                                <div class="time-group">
                                    <span class="time-main"><?= date('g:i A', strtotime($b['start_time'])) ?></span>
                                    <span class="date-sub"><?= date('M j, Y', strtotime($b['appointment_date'])) ?></span>
                                </div>

                                <div class="status-and-actions">
                                    <span class="status-badge status-<?= $b['status'] ?>">
                                        <?php
                                        $statusIcons = [
                                            'pending' => '⏳',
                                            'confirmed' => '✅',
                                            'completed' => '🎉',
                                            'cancelled' => '✖',
                                            'pending_payment' => '💳',
                                        ];
                                        echo ($statusIcons[$b['status']] ?? '') . ' ' . ucfirst(str_replace('_', ' ', $b['status']));
                                        ?>
                                    </span>

                                    <div class="actions">
                                        <button onclick="viewDetails(<?= $b['id'] ?>)" class="action-btn" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <?php if ($b['payment_status'] === 'paid' || $b['advance_paid'] > 0): ?>
                                            <a href="<?= BASE_URL ?>/customer/downloadInvoice/<?= $b['id'] ?>" class="action-btn"
                                                title="Download Invoice" target="_blank">
                                                <i class="fas fa-file-invoice" style="color: #4f46e5;"></i>
                                            </a>
                                        <?php endif; ?>

                                        <?php if (in_array($b['status'], ['pending', 'confirmed'])): ?>
                                            <?php if (($b['reschedule_count'] ?? 0) < 1): ?>
                                                <a href="<?= BASE_URL ?>/booking/schedule/<?= $b['service_id'] ?>?reschedule=<?= $b['id'] ?>"
                                                    class="action-btn info" title="Reschedule">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </a>
                                            <?php endif; ?>

                                            <button
                                                onclick="confirmCancel(<?= $b['id'] ?>, '<?= htmlspecialchars($b['service_name']) ?>', <?= (float) ($b['advance_paid'] ?? 0) ?>)"
                                                class="action-btn danger" title="Cancel">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        <?php endif; ?>

                                        <?php if ($b['status'] === 'completed' && empty($b['review'])): ?>
                                            <button
                                                onclick="writeReview(<?= $b['id'] ?>, <?= $b['provider_id'] ?>, <?= $b['service_id'] ?>, '<?= htmlspecialchars($b['service_name']) ?>')"
                                                class="action-btn" title="Rate & Review"
                                                style="background:#fbbf24; color:#fff; border:none;">
                                                <i class="fas fa-star"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination-container">
                            <?php if ($currentPage > 1): ?>
                                <a href="?page=<?= $currentPage - 1 ?>&filter=<?= $activeFilter ?>" class="pg-btn wide">
                                    <i class="fas fa-chevron-left" style="margin-right: 6px;"></i> Prev
                                </a>
                            <?php else: ?>
                                <span class="pg-btn wide disabled"><i class="fas fa-chevron-left" style="margin-right: 6px;"></i> Prev</span>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $currentPage - 2);
                            $end = min($totalPages, $currentPage + 2);
                            for ($i = $start; $i <= $end; $i++): ?>
                                <a href="?page=<?= $i ?>&filter=<?= $activeFilter ?>" class="pg-btn <?= ($i == $currentPage) ? 'active' : '' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($currentPage < $totalPages): ?>
                                <a href="?page=<?= $currentPage + 1 ?>&filter=<?= $activeFilter ?>" class="pg-btn wide">
                                    Next <i class="fas fa-chevron-right" style="margin-left: 6px;"></i>
                                </a>
                            <?php else: ?>
                                <span class="pg-btn wide disabled">Next <i class="fas fa-chevron-right" style="margin-left: 6px;"></i></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ─── VIEW DETAILS MODAL ──────────────────────────────────────────── -->
    <div class="modal fade" id="detailsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content"
                style="border-radius: 4px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
                <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 22px 25px;">
                    <button type="button" class="close" data-dismiss="modal"
                        style="opacity: 0.5; font-size: 24px;">&times;</button>
                    <h4 class="modal-title" style="font-weight: 800; color: #1e293b; margin: 0;">Appointment Details
                    </h4>
                </div>
                <div class="modal-body" id="detailsBody" style="padding: 25px;">
                    <div class="text-center"><i class="fas fa-spinner fa-spin"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ─── CANCEL MODAL ────────────────────────────────────────────────── -->
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content"
                style="border-radius: 4px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
                <form action="<?= BASE_URL ?>/customer/cancelAppointment" method="POST">
                    <?= csrfTokenInput() ?>
                    <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 22px 25px;">
                        <button type="button" class="close" data-dismiss="modal"
                            style="opacity: 0.5; font-size: 24px;">&times;</button>
                        <h4 class="modal-title" style="font-weight: 800; color: #1e293b; margin: 0;">
                            <i class="fas fa-times-circle" style="color: #ef4444;"></i> Cancel Appointment?
                        </h4>
                    </div>
                    <div class="modal-body" style="padding: 25px;">
                        <input type="hidden" name="appointment_id" id="cancel_id">

                        <!-- Service name display -->
                        <p style="font-weight: 700; color: #1e293b; margin: 0 0 14px; font-size: 15px;">
                            <i class="fas fa-calendar-check" style="color: #3b7d7a;"></i>
                            <span id="cancel_service_name"></span>
                        </p>

                        <!-- Live refund preview -->
                        <div id="refund_preview_box" class="refund-preview-box loading">
                            <i class="fas fa-spinner fa-spin"></i> Calculating refund...
                        </div>

                        <!-- Policy reminder -->
                        <div class="cancel-policy-mini">
                            <strong><i class="fas fa-info-circle"></i> Refund Policy</strong>
                            ✅ Cancel 24h+ in advance → <strong style="color:#065f46;">100% refund</strong><br>
                            ⚡ Cancel 12–24h before → <strong style="color:#92400e;">50% refund</strong><br>
                            ❌ Cancel within 12h → <strong style="color:#991b1b;">No refund</strong><br>
                            🏢 If provider cancels → <strong style="color:#1d4ed8;">100% refund to you</strong>
                        </div>

                        <div style="margin-top: 16px;">
                            <label
                                style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                                Reason for cancellation <span style="color:#ef4444;">*</span>
                            </label>
                            <textarea name="reason" class="form-control" rows="2"
                                placeholder="e.g. Change of plans, schedule conflict..." required
                                style="border-radius: 10px; resize: none; font-size: 13px;"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer"
                        style="border-top: 1px solid #f1f5f9; padding: 16px 25px; display: flex; justify-content: flex-end; gap: 10px;">
                        <button type="button" class="btn btn-default" data-dismiss="modal"
                            style="border-radius: 10px; font-weight: 600;">Keep Booking</button>
                        <button type="submit" class="btn btn-danger"
                            style="border-radius: 10px; padding: 10px 24px; font-weight: 700;">
                            <i class="fas fa-times"></i> Confirm Cancellation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ─── REVIEW MODAL ────────────────────────────────────────────────── -->
    <div class="modal fade" id="reviewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 4px; border: none;">
                <form action="<?= BASE_URL ?>/customer/addReview" method="POST">
                    <?= csrfTokenInput() ?>
                    <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 22px 25px;">
                        <button type="button" class="close" data-dismiss="modal"
                            style="opacity: 0.5; font-size: 24px;">&times;</button>
                        <h4 class="modal-title" style="font-weight: 800; color: #1e293b; margin: 0;">Rate & Review
                            Service</h4>
                    </div>
                    <div class="modal-body" style="padding: 25px;">
                        <input type="hidden" name="appointment_id" id="rev_app_id">
                        <input type="hidden" name="provider_id" id="rev_prov_id">
                        <input type="hidden" name="service_id" id="rev_serv_id">

                        <div class="form-group text-center">
                            <label style="display: block; margin-bottom: 15px; font-weight: 700;">How was your
                                experience with
                                <span id="rev_service_name" style="color: #3b7d7a;"></span>?</label>
                            <div class="star-rating" style="font-size: 32px; color: #fbbf24; cursor: pointer;">
                                <i class="far fa-star star" data-rating="1"></i>
                                <i class="far fa-star star" data-rating="2"></i>
                                <i class="far fa-star star" data-rating="3"></i>
                                <i class="far fa-star star" data-rating="4"></i>
                                <i class="far fa-star star" data-rating="5"></i>
                            </div>
                            <input type="hidden" name="rating" id="selected_rating" value="5" required>
                        </div>

                        <div class="form-group">
                            <label style="font-weight: 700;">Your Feedback</label>
                            <textarea name="review_text" class="form-control" rows="4"
                                placeholder="Share your experience..." required style="border-radius: 10px;"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer"
                        style="border-top: none; padding: 20px; display: flex; justify-content: flex-end; gap: 10px;">
                        <button type="button" class="btn btn-default" data-dismiss="modal"
                            style="border-radius: 10px; font-weight: 600;">Cancel</button>
                        <button type="submit" class="btn btn-success"
                            style="background: #3b7d7a; border: none; border-radius: 10px; padding: 10px 30px; font-weight: 700;">
                            Submit Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ─── VIEW MY REVIEW MODAL ────────────────────────────────────────── -->
    <div class="modal fade" id="viewReviewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 4px; border: none;">
                <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 22px 25px;">
                    <button type="button" class="close" data-dismiss="modal"
                        style="opacity: 0.5; font-size: 24px;">&times;</button>
                    <h4 class="modal-title" style="font-weight: 800; color: #1e293b; margin: 0;">
                        <i class="fas fa-check-circle" style="color: #10b981;"></i> Your Review
                    </h4>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <p style="color: #64748b; font-size: 13px; margin-bottom: 20px;">You reviewed
                        <strong id="vr_service_name" style="color: #3b7d7a;"></strong>
                    </p>
                    <div class="text-center" style="margin-bottom: 20px;">
                        <div id="vr_stars" style="font-size: 32px; color: #fbbf24;"></div>
                        <div id="vr_rating_text" style="font-size: 13px; color: #94a3b8; margin-top: 5px;"></div>
                    </div>
                    <div
                        style="background: #f8fafc; border-radius: 12px; padding: 20px; border-left: 4px solid #3b7d7a;">
                        <p id="vr_review_text"
                            style="margin: 0; font-size: 14px; font-style: italic; line-height: 1.7;"></p>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: none; padding: 20px;">
                    <button type="button" class="btn btn-default" data-dismiss="modal"
                        style="border-radius: 10px; font-weight: 600;">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ── View Details ──────────────────────────────────────────────────
        function viewDetails(id) {
            $('#detailsBody').html('<div class="text-center" style="padding:20px;"><i class="fas fa-spinner fa-spin fa-2x" style="color:#3b7d7a;"></i></div>');
            $('#detailsModal').modal('show');

            $.get('<?= BASE_URL ?>/customer/appointmentDetails/' + id, function (data) {
                if (data.error) {
                    $('#detailsBody').html('<div class="alert alert-danger">' + data.error + '</div>');
                    return;
                }

                // Payment badge - only show if NOT cancelled
                let payBadge = '';
                if (data.status !== 'cancelled' && data.advance_paid > 0) {
                    const payLabels = {
                        'paid': '<span class="pay-badge pay-paid"><i class="fas fa-check-circle"></i> Fully Paid</span>',
                        'partially_paid': '<span class="pay-badge pay-partially_paid"><i class="fas fa-hourglass-half"></i> Deposit Paid (₹' + parseFloat(data.advance_paid).toFixed(2) + ')</span>',
                        'refunded': '<span class="pay-badge pay-refunded"><i class="fas fa-undo"></i> Refunded</span>',
                    };
                    payBadge = payLabels[data.payment_status] || '';
                }

                let html = `
                    <div style="display:flex; align-items:center; gap:15px; margin-bottom:20px;">
                        <div style="width:70px;height:70px;border-radius:12px;overflow:hidden;background:#f8fafc;flex-shrink:0;">
                            <img src="<?= BASE_URL ?>/${data.image_path || 'assets/img/service-placeholder.jpg'}" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        <div>
                            <h4 style="margin:0;font-weight:800;">${data.service_name}</h4>
                            <p style="margin:5px 0 0;color:#64748b;font-size:13px;"><i class="fas fa-building"></i> ${data.business_name}</p>
                            ${payBadge ? '<div style="margin-top:6px;">' + payBadge + '</div>' : ''}
                        </div>
                    </div>

                    <div style="background:#f8fafc;border-radius:12px;padding:18px;">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                            <div>
                                <label style="font-size:11px;color:#94a3b8;text-transform:uppercase;font-weight:700;display:block;">Date</label>
                                <span style="font-weight:700;">${data.appointment_date}</span>
                            </div>
                            <div>
                                <label style="font-size:11px;color:#94a3b8;text-transform:uppercase;font-weight:700;display:block;">Time</label>
                                <span style="font-weight:700;">${data.start_time} – ${data.end_time}</span>
                            </div>
                            <div>
                                <label style="font-size:11px;color:#94a3b8;text-transform:uppercase;font-weight:700;display:block;">Status</label>
                                <span class="status-badge status-${data.status}">${data.status.replace('_', ' ')}</span>
                            </div>
                            <div>
                                <label style="font-size:11px;color:#94a3b8;text-transform:uppercase;font-weight:700;display:block;">Duration</label>
                                <span style="font-weight:700;">${data.duration} mins</span>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top:16px;">
                        <label style="font-size:11px;color:#94a3b8;text-transform:uppercase;font-weight:700;display:block;margin-bottom:6px;">Location</label>
                        <p style="font-size:13px;line-height:1.5;"><i class="fas fa-map-marker-alt" style="color:#ef4444;"></i> ${data.business_address}</p>
                    </div>

                    ${data.client_note ? `
                    <div style="margin-top:14px;padding-top:14px;border-top:1px solid #f1f5f9;">
                        <label style="font-size:11px;color:#94a3b8;text-transform:uppercase;font-weight:700;display:block;margin-bottom:6px;">My Notes</label>
                        <p style="font-size:13px;font-style:italic;color:#475569;">"${data.client_note}"</p>
                    </div>` : ''}

                    ${data.status === 'cancelled' ? (() => {
                        const by = data.cancelled_by;
                        let bg, border, icon, label, txtColor;
                        if (by === 'customer') {
                            bg = '#fffbeb'; border = '#fde68a'; icon = '🙍'; label = 'You cancelled'; txtColor = '#92400e';
                        } else if (by === 'provider') {
                            bg = '#fff1f2'; border = '#fecaca'; icon = '🏢'; label = 'Provider cancelled — full refund issued'; txtColor = '#991b1b';
                        } else {
                            bg = '#f8fafc'; border = '#e2e8f0'; icon = '✖'; label = 'Appointment Cancelled'; txtColor = '#64748b';
                        }
                        return `<div style="margin-top:14px;padding:14px 16px;background:${bg};border-radius:10px;border-left:4px solid ${border};">
                            <span style="font-size:12px;color:${txtColor};font-weight:800;">${icon} ${label}</span>
                            <p style="font-size:13px;color:#64748b;margin:6px 0 0;"><strong>Reason:</strong> ${data.cancellation_reason || 'No reason provided'}</p>
                        </div>`;
                    })() : ''}

                    ${(data.payment_status === 'refunded' || data.payment_status === 'forfeited') ? (() => {
                        const refundAmount = parseFloat(data.refund_amount || 0);
                        if (refundAmount > 0) {
                            return `<div class="refund-info-card">
                                <div class="refund-header">
                                    <h5><i class="fas fa-undo"></i> Refund Information</h5>
                                    <span class="status-badge" style="background:#f5d0fe; color:#701a75; border:none; padding:4px 8px;">Completed</span>
                                </div>
                                <div class="refund-grid">
                                    <div class="refund-item">
                                        <label>Refund Amount</label>
                                        <span><?= getSetting('currency') ?: '₹' ?>${refundAmount.toFixed(2)}</span>
                                    </div>
                                    <div class="refund-item">
                                        <label>Policy Applied</label>
                                        <span style="text-transform:capitalize;">${data.refund_policy_applied} Refund</span>
                                    </div>
                                    <div class="refund-item">
                                        <label>Refund ID</label>
                                        <code style="font-size:11px; color:#c026d3; background:none; padding:0;">${data.refund_id || 'N/A'}</code>
                                    </div>
                                    <div class="refund-item">
                                        <label>Processed On</label>
                                        <span>${data.appointment_date}</span>
                                    </div>
                                </div>
                                <div style="margin-top:12px; padding-top:12px; border-top:1px dashed #f5d0fe; display:flex; justify-content:space-between; align-items:center;">
                                    <span style="font-size:11px; color:#701a75;"><i class="fas fa-info-circle"></i> Funds usually reflect in 5-7 days</span>
                                    <a href="<?= BASE_URL ?>/customer/downloadInvoice/${data.id}" class="btn btn-xs" style="background:#701a75; color:#fff; font-weight:700; border-radius:6px;">
                                        <i class="fas fa-file-download"></i> Receipt
                                    </a>
                                </div>
                            </div>`;
                        } else {
                            return `<div style="margin-top:14px; padding:15px; background:#fff1f2; border:1px solid #fecaca; border-radius:12px;">
                                <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                                    <div style="width:30px;height:30px;background:#ef4444;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <h5 style="margin:0;color:#991b1b;font-weight:700;">Non-Refundable Cancellation</h5>
                                </div>
                                <p style="font-size:12px;color:#7f1d1d;margin:0;line-height:1.4;">
                                    As per the <strong>${data.refund_policy_applied || 'Standard'}</strong> cancellation policy, no refund was issued because the cancellation occurred less than 12 hours before the appointment.
                                </p>
                                <div style="margin-top:10px; display:flex; justify-content:flex-end;">
                                    <a href="<?= BASE_URL ?>/customer/downloadInvoice/${data.id}" class="btn btn-xs btn-danger" style="font-weight:700;">
                                        <i class="fas fa-file-invoice"></i> Download Notice
                                    </a>
                                </div>
                            </div>`;
                            
                        }
                    })() : ''}
                `;
                $('#detailsBody').html(html);
            }, 'json');
        }

        // ── Cancel confirmation with live refund preview ───────────────────
        function confirmCancel(id, serviceName, advancePaid) {
            $('#cancel_id').val(id);
            $('#cancel_service_name').text(serviceName);

            // Reset preview box
            const $box = $('#refund_preview_box');
            $box.removeClass('full partial none').addClass('loading');
            $box.html('<i class="fas fa-spinner fa-spin"></i> Calculating your refund...');

            $('#cancelModal').modal('show');

            // Reset submit button state
            $('#cancelModal button[type="submit"]').prop('disabled', false).removeClass('opacity-50');

            // Only fetch preview if there's an advance payment
            if (advancePaid > 0) {
                $.get('<?= BASE_URL ?>/payment/getRefundPreview', { appointment_id: id }, function (data) {
                    $box.removeClass('loading');
                    if (data.error) {
                        $box.addClass('none').html('<span class="refund-label">Could not load refund info</span>');
                        return;
                    }

                    // Handle blocking
                    const $submitBtn = $('#cancelModal button[type="submit"]');
                    if (data.can_cancel === false) {
                        $box.addClass('none');
                        $box.html(`<span class="refund-amount">❌ Cancellation Blocked</span><span class="refund-label">${data.block_reason}</span>`);
                        $submitBtn.prop('disabled', true).addClass('opacity-50');
                        return;
                    }

                    const policy = data.policy_applied;
                    $box.addClass(policy);

                    let icon = policy === 'full' ? '✅' : (policy === 'partial' ? '⚡' : '❌');
                    let currencySymbol = data.currency || '₹';
                    let refundText = policy === 'none'
                        ? 'No Refund'
                        : currencySymbol + parseFloat(data.refund_amount).toFixed(2) + ' Refund';

                    $box.html(`
                        <span class="refund-amount">${icon} ${refundText}</span>
                        <span class="refund-label">${data.tier_label}</span>
                        <p style="font-size:11px;margin:6px 0 0;opacity:0.8;">Deposit paid: ${currencySymbol}${parseFloat(data.paid_amount).toFixed(2)}</p>
                    `);
                }, 'json').fail(function() {
                    $box.removeClass('loading').addClass('none');
                    $box.html('<span class="refund-label">Error calculating refund. Please try again.</span>');
                });
            } else {
                $box.removeClass('loading').addClass('full');
                $box.html('<span class="refund-amount">No deposit collected</span><span class="refund-label">No advance payment for this booking</span>');
            }
        }

        // ── Write Review ──────────────────────────────────────────────────
        function writeReview(appId, provId, servId, servName) {
            $('#rev_app_id').val(appId);
            $('#rev_prov_id').val(provId);
            $('#rev_serv_id').val(servId);
            $('#rev_service_name').text(servName);
            updateStars(5);
            $('#reviewModal').modal('show');
        }

        // ── View My Review ────────────────────────────────────────────────
        function viewMyReview(appId, serviceName, rating, reviewText) {
            document.getElementById('vr_service_name').textContent = serviceName;
            let starsHtml = '';
            for (let i = 1; i <= 5; i++) {
                starsHtml += i <= rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
            }
            document.getElementById('vr_stars').innerHTML = starsHtml;
            document.getElementById('vr_rating_text').textContent = rating + ' out of 5 stars';
            document.getElementById('vr_review_text').textContent = reviewText;
            $('#viewReviewModal').modal('show');
        }

        $(document).ready(function () {
            $('.star').on('click', function () {
                updateStars($(this).data('rating'));
            });
        });

        function updateStars(rating) {
            $('#selected_rating').val(rating);
            $('.star').each(function () {
                $(this).toggleClass('fas', $(this).data('rating') <= rating)
                    .toggleClass('far', $(this).data('rating') > rating);
            });
        }
    </script>

    <?php include 'app/views/partials/footer.php'; ?>
</body>

</html>