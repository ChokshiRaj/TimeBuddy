<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Dashboard - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #3b7d7a;
            --bg-light: #f8fafc;
            --border-color: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --accent-orange: #f59e0b;
            --accent-red: #ef4444;
            --accent-blue: #3b82f6;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            line-height: 1.5;
        }

        /* Payment Status Badges */
        .payment-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .payment-completed {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .payment-pending {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .payment-failed {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .payment-refunded {
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .payment-refunded i {
            font-size: 10px;
        }

        /* Stat Cards */
        .stat-card {
            background: #ffffff;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-bottom: 24px;
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            border-color: var(--primary-color);
            background: #ffffff;
        }

        .stat-card p {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin: 0 0 8px 0;
        }

        .stat-card h3 {
            margin: 0;
            color: var(--text-main);
            font-weight: 800;
            font-size: 26px;
            letter-spacing: -0.02em;
        }

        .stat-card {
            background: #ffffff;
            padding: 24px;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            margin-bottom: 24px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            border-color: var(--primary-color);
        }

        .growth-indicator {
            font-size: 11px;
            font-weight: 700;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .growth-up {
            color: #10b981;
        }

        .growth-down {
            color: #ef4444;
        }

        .income-card {
            background: linear-gradient(135deg, #ffffff 0%, #f0fdfc 100%);
            border: 1px solid #ccfbf1;
        }

        .income-card h3 {
            color: var(--primary-color);
        }

        /* Dashboard Containers */
        .dashboard-container {
            background: #ffffff;
            padding: 32px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-bottom: 24px;
        }

        .section-title {
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 24px;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: var(--primary-color);
            font-size: 16px;
        }

        /* Tables */
        .table-responsive {
            border: none;
        }

        .table {
            margin-bottom: 0;
        }

        .table>thead>tr>th {
            border-bottom: 1px solid var(--border-color);
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.1em;
            padding: 16px;
            background: #fbfcfd;
        }

        .table>tbody>tr>td {
            padding: 20px 16px;
            vertical-align: middle;
            border-top: 1px solid var(--border-color);
            font-size: 14px;
            color: var(--text-main);
        }

        .table-hover>tbody>tr:hover {
            background-color: #f8fafc;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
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

        /* Buttons */
        .btn-premium {
            background: var(--primary-color);
            color: white;
            border-radius: 8px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.2s ease;
            border: 1px solid var(--primary-color);
            font-size: 14px;
        }

        .btn-premium:hover {
            background: #2d615e;
            color: white;
            border-color: #2d615e;
        }

        .btn-details {
            background: white;
            color: var(--primary-color);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-weight: 500;
            font-size: 13px;
            padding: 6px 14px;
        }

        .btn-details:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: #f0fdfc;
        }

        /* Welcome Section */
        .welcome-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 32px 0;
            flex-wrap: wrap;
            gap: 20px;
        }

        .welcome-text h2 {
            font-weight: 700;
            margin: 0;
            font-size: 28px;
            color: var(--text-main);
        }

        .welcome-text p {
            margin: 4px 0 0 0;
            font-size: 15px;
            color: var(--text-muted);
        }

        /* Charts */
        .chart-card {
            min-height: 480px;
        }

        .chart-wrapper {
            position: relative;
            height: 350px;
            padding-top: 20px;
        }

        @media (max-width: 768px) {
            .welcome-section {
                flex-direction: column;
                align-items: flex-start;
                padding: 24px 0;
            }

            .welcome-section>div {
                width: 100%;
            }

            .welcome-text h2 {
                font-size: 24px;
            }

            .dashboard-container {
                padding: 20px;
            }

            /* Responsive Table */
            .table-responsive {
                border: none;
                margin: 0 -15px;
            }

            .table thead {
                display: none;
            }

            .table tbody tr {
                display: block;
                padding: 15px;
                border: 1px solid var(--border-color);
                border-radius: 12px;
                margin-bottom: 15px;
                background: #fff;
            }

            .table tbody tr td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 0 !important;
                border: none;
                text-align: right;
                width: 100%;
                font-size: 13px;
            }

            .table tbody tr td:not(:last-child) {
                border-bottom: 1px solid #f1f5f9;
            }

            .table tbody tr td::before {
                content: attr(data-label);
                font-weight: 600;
                color: var(--text-muted);
                text-transform: uppercase;
                font-size: 10px;
                letter-spacing: 0.05em;
                text-align: left;
            }

            /* Assign labels to table cells */
            .table tbody tr td:nth-child(1)::before {
                content: "Customer";
            }

            .table tbody tr td:nth-child(2)::before {
                content: "Service";
            }

            .table tbody tr td:nth-child(3)::before {
                content: "Date & Time";
            }

            .table tbody tr td:nth-child(4)::before {
                content: "Status";
            }

            .table tbody tr td:nth-child(5)::before {
                content: "Action";
            }

            .btn-details {
                width: 100%;
                text-align: center;
                margin-top: 5px;
            }
        }

        @media (max-width: 480px) {
            .stat-card {
                padding: 20px;
            }

            .stat-card h3 {
                font-size: 26px;
            }
        }

        /* Premium Capacity Card Styles */
        .premium-capacity-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 24px;
            padding: 24px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
        }

        .premium-capacity-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            border-color: #e2e8f0;
        }

        .capacity-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .premium-capacity-card:hover .capacity-icon-box {
            transform: scale(1.1) rotate(5deg);
        }

        .capacity-stat-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .capacity-stat-value {
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
            line-height: 1;
        }

        .capacity-stat-label {
            font-size: 10px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .capacity-progress-container {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f8fafc;
        }

        .status-pill {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;

            .status-pill {
                font-size: 10px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                padding: 4px 10px;
                border-radius: 20px;
                display: inline-flex;
                align-items: center;
                gap: 5px;
            }

            /* Restored Premium Capacity Styles */
            .premium-capacity-card {
                background: #ffffff;
                border: 1px solid #f1f5f9;
                border-radius: 24px;
                padding: 24px;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
                height: 100%;
            }

            .premium-capacity-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
                border-color: #3b7d7a;
            }

            .capacity-stat-item {
                display: flex;
                flex-direction: column;
                gap: 4px;
                text-align: center;
                flex: 1;
            }

            .capacity-stat-value {
                font-size: 18px;
                font-weight: 800;
                color: #1e293b;
                line-height: 1;
            }

            .capacity-stat-label {
                font-size: 9px;
                font-weight: 700;
                color: #94a3b8;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .capacity-progress-container {
                margin-top: 24px;
                padding-top: 20px;
                border-top: 1px solid #f8fafc;
            }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <!-- Welcome Header -->
        <div class="row">
            <div class="col-md-12">
                <div class="welcome-section">
                    <div class="welcome-text">
                        <h2>Welcome back, <?= explode(' ', $_SESSION['full_name'])[0] ?>!</h2>
                    </div>
                    <div class="welcome-actions" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                        <a href="<?= BASE_URL ?>/provider/downloadReportLegacy/today_agenda" class="btn btn-premium" style="background: var(--accent-orange) !important; color: #000000ff !important; border: none !important;">
                            <i class="glyphicon glyphicon-time"></i> Today's Appointments
                        </a>

                        <div class="dropdown" style="position: relative; z-index: 1001;">
                            <button class="btn btn-premium dropdown-toggle" type="button" data-toggle="dropdown" style="background: #fff !important; color: var(--primary-color) !important; border: 1px solid #e2e8f0 !important;">
                                <i class="glyphicon glyphicon-download-alt"></i> Reports
                                <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-right" style="border-radius: 12px; padding: 8px; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px rgba(0,0,0,0.1); z-index: 1002; min-width: 200px;">
                                <li class="dropdown-header" style="font-weight: 700; color: #64748b; text-transform: uppercase; font-size: 11px;">Current Month Reports</li>
                                <li>
                                    <a href="<?= BASE_URL ?>/provider/downloadReport/earnings" style="padding: 10px 16px; border-radius: 8px;">
                                        <i class="glyphicon glyphicon-usd" style="margin-right: 8px; color: #10b981;"></i> Earnings & Revenue
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= BASE_URL ?>/provider/downloadReport/appointments" style="padding: 10px 16px; border-radius: 8px;">
                                        <i class="glyphicon glyphicon-calendar" style="margin-right: 8px; color: var(--primary-color);"></i> My Appointments
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= BASE_URL ?>/provider/downloadReport/refunds" style="padding: 10px 16px; border-radius: 8px;">
                                        <i class="glyphicon glyphicon-piggy-bank" style="margin-right: 8px; color: #ef4444;"></i> Refunds Processed
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= BASE_URL ?>/provider/downloadReport/performance" style="padding: 10px 16px; border-radius: 8px;">
                                        <i class="glyphicon glyphicon-stats" style="margin-right: 8px; color: #8b5cf6;"></i> Service Performance
                                    </a>
                                </li>
                                <li role="separator" class="divider" style="margin: 8px 0; border-top: 1px solid #e2e8f0;"></li>
                                <li class="dropdown-header" style="font-weight: 700; color: #64748b; text-transform: uppercase; font-size: 11px;">Catalog</li>
                                <li>
                                    <a href="<?= BASE_URL ?>/provider/downloadReportLegacy/services" style="padding: 10px 16px; border-radius: 8px;">
                                        <i class="glyphicon glyphicon-list" style="margin-right: 8px; color: var(--primary-color);"></i> My Services
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <a href="<?= BASE_URL ?>/provider/reviews" class="btn btn-premium" style="background: #fff !important; color: var(--primary-color) !important; border: 1px solid #e2e8f0 !important;">
                            <i class="glyphicon glyphicon-star"></i> Ratings & Feedback
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success/Error Alerts -->
        <div class="row" style="margin-top: 20px;">
            <div class="col-md-12">
                <?php if (isset($_GET['success']) && $_GET['success'] === 'refunded'): ?>
                    <div class="alert alert-success"
                        style="border-radius: 12px; border: none; background: #dcfce7; color: #166534;">
                        <i class="glyphicon glyphicon-ok-sign"></i> Refund processed successfully!
                    </div>
                <?php endif; ?>
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger"
                        style="border-radius: 12px; border: none; background: #fee2e2; color: #991b1b;">
                        <i class="glyphicon glyphicon-exclamation-sign"></i> Error: <?= htmlspecialchars($_GET['error']) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Unified Operational & Financial Stats -->
        <div class="row" style="margin-bottom: 24px;">
            <div class="col-md-3">
                <div class="stat-card">
                    <p>Pending Requests</p>
                    <h3 style="color: var(--accent-orange);"><?= $stats['pending'] ?? 0 ?></h3>
                    <div class="growth-indicator">
                        <i class="glyphicon glyphicon-flash"></i> Action Required
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <p>Today's Bookings</p>
                    <h3><?= $stats['today'] ?? 0 ?></h3>
                    <div class="growth-indicator">
                        <i class="glyphicon glyphicon-calendar"></i> Current Agenda
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <p>Total Upcoming</p>
                    <h3><?= $stats['upcoming'] ?? 0 ?></h3>
                    <div class="growth-indicator">
                        <i class="glyphicon glyphicon-time"></i> Future Slots
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <a href="<?= BASE_URL ?>/provider/analytics"
                    style="text-decoration: none; color: inherit; display: block; height: 100%;">
                    <div class="stat-card income-card"
                        style="cursor: pointer; border-left: 4px solid var(--primary-color);">
                        <p>Total Revenue</p>
                        <h3><?= getSetting('currency') ?> <?= number_format($stats['earnings'], 2) ?></h3>
                        <div class="growth-indicator" style="color: var(--primary-color);">
                            <i class="glyphicon glyphicon-stats"></i> View Full Analytics <i
                                class="glyphicon glyphicon-arrow-right" style="font-size: 10px; margin-left: 5px;"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Main Content & Charts -->
        <div class="row">
            <div class="col-md-12">
                <div class="dashboard-container">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
                        <h4 class="section-title" style="margin-bottom: 0;">
                            <i class="glyphicon glyphicon-calendar"></i> Today & Upcoming Appointments
                        </h4>

                        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                            <div class="search-box" style="position: relative;">
                                <i class="glyphicon glyphicon-search"
                                    style="position: absolute; left: 12px; top: 13px; color: #94a3b8;"></i>
                                <input type="text" id="appt-search" class="form-control"
                                    placeholder="Search customer..."
                                    style="padding-left: 35px; width: 200px; border-radius: 12px; height: 40px; border: 1px solid #e2e8f0;">
                            </div>

                            <select id="appt-range-filter" class="form-control"
                                style="width: 150px; border-radius: 12px; height: 40px; border: 1px solid #e2e8f0; font-weight: 600;">
                                <option value="today_upcoming">Today & Upcoming</option>
                                <option value="today">Today Only</option>
                                <option value="upcoming">Future Only</option>
                                <option value="past">Past Only</option>
                                <option value="all">All Time</option>
                            </select>

                            <select id="appt-service-filter" class="form-control"
                                style="width: 150px; border-radius: 12px; height: 40px; border: 1px solid #e2e8f0; font-weight: 600;">
                                <option value="all">All Services</option>
                                <?php foreach ($services as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['service_name']) ?></option>
                                <?php endforeach; ?>
                            </select>

                            <select id="appt-status-filter" class="form-control"
                                style="width: 130px; border-radius: 12px; height: 40px; border: 1px solid #e2e8f0; font-weight: 600;">
                                <option value="all">All Status</option>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive" id="appointment-table-container">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($upcoming)):
                                    foreach ($upcoming as $app): ?>
                                        <tr>
                                            <td data-label="Customer" style="font-weight: 600; color: #1a1a1a;">
                                                <?= $app['customer_name'] ?>
                                            </td>
                                            <td data-label="Service">
                                                <span class="text-muted"><?= $app['service_name'] ?></span>
                                            </td>
                                            <td data-label="Date & Time">
                                                <div style="font-weight: 500;">
                                                    <i class="glyphicon glyphicon-time"
                                                        style="color: #ccc; margin-right: 5px;"></i>
                                                    <?= formatDate($app['date']) ?> at <?= formatTime($app['time']) ?>
                                                </div>
                                            </td>
                                            <td data-label="Status">
                                                <span class="status-badge status-<?= strtolower($app['status']) ?>">
                                                    <?= ucfirst($app['status']) ?>
                                                </span>
                                            </td>
                                            <td data-label="Action" class="text-right">
                                                <a href="<?= BASE_URL ?>/provider/viewAppointment/<?= $app['id'] ?>"
                                                    class="btn btn-sm btn-details">View Details</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center" style="padding: 40px; color: #999;">
                                            <i class="glyphicon glyphicon-inbox"
                                                style="font-size: 30px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>
                                            No upcoming appointments found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Monthly Earnings Trend Chart -->
        <div class="row" style="margin-bottom: 30px;">
            <div class="col-md-12">
                <div class="dashboard-container"
                    style="background: #ffffff; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; padding: 35px;">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                        <h4 class="section-title" style="margin-bottom: 0;">
                            <i class="glyphicon glyphicon-stats"></i> Monthly Revenue Trend
                        </h4>
                        <div style="font-size: 13px; font-weight: 700; color: var(--text-muted);">
                            Last 6 Months (Completed Bookings)
                        </div>
                    </div>
                    <div style="height: 320px; position: relative;">
                        <canvas id="earningsTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Transactions (Revenue & Refunds) -->
        <div class="row" style="margin-bottom: 30px;">
            <div class="col-md-12">
                <div class="dashboard-container"
                    style="background: #ffffff; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; padding: 35px;">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                        <h4 class="section-title" style="margin-bottom: 0;">
                            <i class="glyphicon glyphicon-transfer"></i> Revenue & Transactions
                        </h4>
                        <a href="<?= BASE_URL ?>/provider/downloadReport/earnings" class="btn btn-sm btn-outline"
                            style="border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 15px; font-weight: 600; color: var(--text-main);">
                            <i class="glyphicon glyphicon-download-alt"></i> Export Ledger
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Transaction Date</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($payments)):
                                    foreach ($payments as $payment): ?>
                                        <tr>
                                            <td style="font-weight: 500;">
                                                <?= date('d M, Y', strtotime($payment['created_at'])) ?>
                                                <div style="font-size: 11px; color: #94a3b8;">
                                                    <?= date('h:i A', strtotime($payment['created_at'])) ?>
                                                </div>
                                            </td>
                                            <td style="font-weight: 600; color: #1e293b;">
                                                <?= $payment['customer_name'] ?>
                                            </td>
                                            <td style="color: #64748b;">
                                                <?= $payment['service_name'] ?>
                                            </td>
                                            <td>
                                                <span style="font-size: 12px; font-weight: 500; color: #64748b;">
                                                    <?= ucfirst($payment['payment_type']) ?>
                                                </span>
                                            </td>
                                            <td
                                                style="font-weight: 700; color: <?= ($payment['payment_status'] ?? $payment['status']) === 'refunded' ? '#ef4444' : '#1e293b' ?>;">
                                                <?php if (($payment['payment_status'] ?? $payment['status']) === 'refunded'): ?>
                                                    -<?= getSetting('currency') ?> <?= number_format($payment['refund_amount'], 2) ?>
                                                <?php else: ?>
                                                    <?= getSetting('currency') ?> <?= number_format($payment['amount'], 2) ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php 
                                                    $statusLabel = ($payment['payment_status'] ?? $payment['status']) ?: 'PENDING';
                                                    $statusClass = strtolower($statusLabel);
                                                ?>
                                                <span class="payment-status payment-<?= $statusClass ?>">
                                                    <?php if ($statusClass === 'refunded'): ?>
                                                        <i class="glyphicon glyphicon-repeat"></i>
                                                    <?php endif; ?>
                                                    <?= strtoupper($statusLabel) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div style="display: flex; gap: 5px;">
                                                    <a href="<?= BASE_URL ?>/provider/viewAppointment/<?= $payment['appointment_id'] ?>"
                                                        class="btn btn-xs"
                                                        style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; color: #64748b; font-weight: 600;">View</a>
                                                    
                                                    <?php if ($payment['status'] === 'completed'): ?>
                                                        <a href="<?= BASE_URL ?>/provider/refund/<?= $payment['id'] ?>" 
                                                           class="btn btn-xs btn-danger" 
                                                           style="border-radius: 6px; font-weight: 600;"
                                                           onclick="return confirm('Are you sure you want to refund this payment?')">Refund</a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center" style="padding: 50px; color: #94a3b8;">
                                            <i class="glyphicon glyphicon-piggy-bank"
                                                style="font-size: 40px; display: block; margin-bottom: 15px; opacity: 0.2;"></i>
                                            No financial transactions recorded yet.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination for Payments -->
                    <?php 
                    if (isset($payment_pagination) && $payment_pagination['total_pages'] > 1): 
                        $curr = $payment_pagination['current_page'];
                        $tot = $payment_pagination['total_pages'];
                        $recs = $payment_pagination['total_records'];
                    ?>
                        <div style="margin-top: 25px; display: flex; justify-content: space-between; align-items: center; padding-top: 20px; border-top: 1px solid #f1f5f9;">
                            <div style="font-size: 13px; color: #64748b; font-weight: 500;">
                                Showing page <strong><?= $curr ?></strong> of <strong><?= $tot ?></strong> (<?= $recs ?> total transactions)
                            </div>
                            <nav>
                                <ul class="pagination pagination-sm" style="margin: 0; display: flex; gap: 5px; list-style: none;">
                                    <?php if ($curr > 1): ?>
                                        <li><a href="?pay_page=<?= $curr - 1 ?>" style="border-radius: 8px; border: 1px solid #e2e8f0; color: #1e293b; font-weight: 600; padding: 6px 12px; display: block; text-decoration: none; transition: all 0.2s;">&laquo; Prev</a></li>
                                    <?php endif; ?>
                                    
                                    <?php 
                                    $start = max(1, $curr - 2);
                                    $end = min($tot, $start + 4);
                                    if ($end - $start < 4) $start = max(1, $end - 4);
                                    
                                    for ($i = $start; $i <= $end; $i++): 
                                        if ($i < 1) continue;
                                    ?>
                                        <li class="<?= $i === $curr ? 'active' : '' ?>">
                                            <a href="?pay_page=<?= $i ?>" style="border-radius: 8px; <?= $i === $curr ? 'background: var(--primary-color); color: white; border-color: var(--primary-color);' : 'border: 1px solid #e2e8f0; color: #1e293b; background: white;' ?> font-weight: 600; padding: 6px 12px; display: block; text-decoration: none; transition: all 0.2s;"><?= $i ?></a>
                                        </li>
                                    <?php endfor; ?>

                                    <?php if ($curr < $tot): ?>
                                        <li><a href="?pay_page=<?= $curr + 1 ?>" style="border-radius: 8px; border: 1px solid #e2e8f0; color: #1e293b; font-weight: 600; padding: 6px 12px; display: block; text-decoration: none; transition: all 0.2s;">Next &raquo;</a></li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Live Capacity Overview 
        <div class="row">
            <div class="col-md-12">
                <div class="dashboard-container"
                    style="background: #ffffff; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; margin-bottom: 40px; padding: 40px;">
                    <div
                        style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 35px; flex-wrap: wrap; gap: 20px;">
                        <div>
                            <div class="status-pill" style="background: #eef5f4; color: #3b7d7a; margin-bottom: 12px;">
                                <i class="glyphicon glyphicon-flash"></i> Live Performance
                            </div>
                            <h4
                                style="font-weight: 800; font-size: 28px; color: #1e293b; margin: 0; letter-spacing: -0.02em;">
                                Service Capacity <span style="font-weight: 400; color: #94a3b8;">Overview</span>
                            </h4>
                        </div>

                        <div
                            style="display: flex; align-items: center; gap: 15px; background: #f8fafc; padding: 10px 20px; border-radius: 20px; border: 1px solid #f1f5f9; flex-wrap: wrap;">
                            <div style="text-align: left;">
                                <div
                                    style="font-size: 9px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 2px;">
                                    Working Hours</div>
                                <div id="display-hours"
                                    style="font-size: 13px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                    <div
                                        style="width: 6px; height: 6px; background: <?= $capacity['is_available'] ? '#10b981' : '#ef4444' ?>; border-radius: 50%;">
                                    </div>
                                    <?= $capacity['working_hours'] ?>
                                </div>
                            </div>
                            <div style="width: 1px; height: 30px; background: #e2e8f0; display: none;"></div>

                            <select id="capacity-service-filter" class="form-control"
                                style="display: none; width: 200px; border-radius: 12px; height: 40px; font-weight: 700; border: 1px solid #e2e8f0; background: #fff; box-shadow: none;">
                                <option value="all">All Services</option>
                                <?php foreach ($services as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['service_name']) ?></option>
                                <?php endforeach; ?>
                            </select>

                            <input type="date" id="capacity-date-filter" class="form-control"
                                value="<?= date('Y-m-d') ?>"
                                style="width: 160px; border-radius: 12px; height: 40px; font-weight: 700; border: 1px solid #e2e8f0; background: #fff; box-shadow: none;">
                        </div>
                    </div>

                    <div id="capacity-container" class="row">
                        <?php foreach ($capacity['services'] as $svc):
                            $occupancy = $svc['occupancy'];
                            $barColor = $occupancy > 85 ? '#ef4444' : ($occupancy > 60 ? '#f59e0b' : '#10b981');
                            $bgColor = $occupancy > 85 ? '#fef2f2' : ($occupancy > 60 ? '#fff7ed' : '#f0fdf4');
                            $statusText = $occupancy >= 100 ? 'Fully Booked' : ($occupancy > 75 ? 'Peak Hour' : ($occupancy > 40 ? 'Busy' : 'Open Slots'));
                            ?>
                            <div class="col-md-4 col-sm-6" style="margin-bottom: 24px;">
                                <div class="premium-capacity-card"
                                    onclick="$('#capacity-service-filter').val('<?= $svc['id'] ?>').trigger('change')"
                                    style="cursor: pointer;">
                                    <div
                                        style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                                        <div>
                                            <div
                                                style="font-weight: 800; color: #1e293b; font-size: 17px; margin-bottom: 4px;">
                                                <?= htmlspecialchars($svc['name']) ?>
                                            </div>
                                            <div class="status-pill"
                                                style="background: <?= $bgColor ?>; color: <?= $barColor ?>; font-size: 9px; padding: 2px 8px;">
                                                <?= $statusText ?>
                                            </div>
                                        </div>
                                        <div
                                            style="font-size: 11px; font-weight: 800; color: #64748b; background: #f8fafc; border: 1px solid #f1f5f9; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <?= $svc['duration'] ?>m
                                        </div>
                                    </div>

                                    <div
                                        style="display: flex; justify-content: space-between; align-items: center; background: #fbfcfd; padding: 15px; border-radius: 16px; border: 1px solid #f1f5f9;">
                                        <div class="capacity-stat-item">
                                            <span class="capacity-stat-label">Total</span>
                                            <span class="capacity-stat-value"><?= $svc['total_slots'] ?></span>
                                        </div>
                                        <div style="width: 1px; height: 25px; background: #e2e8f0;"></div>
                                        <div class="capacity-stat-item">
                                            <span class="capacity-stat-label" style="color: #ef4444;">Booked</span>
                                            <span class="capacity-stat-value"
                                                style="color: #ef4444;"><?= $svc['booked'] ?></span>
                                        </div>
                                        <div style="width: 1px; height: 25px; background: #e2e8f0;"></div>
                                        <div class="capacity-stat-item">
                                            <span class="capacity-stat-label" style="color: #10b981;">Available</span>
                                            <span class="capacity-stat-value"
                                                style="color: #10b981;"><?= $svc['available'] ?></span>
                                        </div>
                                    </div>

                                    <div class="capacity-progress-container">
                                        <div
                                            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                            <span style="font-size: 12px; font-weight: 700; color: #64748b;">Daily
                                                Utilization</span>
                                            <span
                                                style="font-size: 13px; font-weight: 800; color: #1e293b;"><?= $occupancy ?>%</span>
                                        </div>
                                        <div
                                            style="height: 10px; background: #f1f5f9; border-radius: 10px; overflow: hidden; position: relative;">
                                            <div class="capacity-bar"
                                                style="height: 100%; width: <?= $occupancy ?>%; background: linear-gradient(90deg, <?= $barColor ?>, <?= $barColor ?>dd); border-radius: 10px; transition: width 1s cubic-bezier(0.34, 1.56, 0.64, 1);">
                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>-->

        <!-- Charts Grid -->
        <div class="row" style="margin-bottom: 60px;">
            <div class="col-md-7">
                <div class="dashboard-container chart-card">
                    <h4 class="section-title">
                        <i class="glyphicon glyphicon-stats"></i>Popular Services
                    </h4>
                    <div class="chart-wrapper" style="position: relative;">
                        <canvas id="topServicesChart"></canvas>
                        <?php if (empty($top_services)): ?>
                            <div
                                style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; width: 80%;">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png"
                                    style="width: 50px; opacity: 0.1; margin-bottom: 10px;">
                                <p style="font-size: 13px; color: #94a3b8; font-weight: 600;">Waiting for your first booking
                                    to analyze services...</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="dashboard-container chart-card">
                    <h4 class="section-title">
                        <i class="glyphicon glyphicon-tasks"></i>Bookings Distribution
                    </h4>
                    <div class="chart-wrapper" style="position: relative;">
                        <canvas id="statusDistributionChart"></canvas>
                        <?php if (empty($status_distribution)): ?>
                            <div
                                style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; width: 80%;">
                                <p style="font-size: 12px; color: #94a3b8; font-weight: 700;">CHART PREVIEW<br><span
                                        style="font-weight: 400; opacity: 0.8;">No data received yet.</span></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Global Defaults
            Chart.defaults.font.family = "'Inter', sans-serif";
            Chart.defaults.color = '#888';

            // Data for Top Services
            const topServices = <?= json_encode($top_services) ?>;
            const hasServiceData = topServices.length > 0;
            const serviceLabels = hasServiceData ? topServices.map(item => item.service_name) : [];
            const serviceData = hasServiceData ? topServices.map(item => item.count) : []; 


            const ctxTop = document.getElementById('topServicesChart').getContext('2d');

            // Create gradient
            const gradient = ctxTop.createLinearGradient(0, 0, 400, 0);
            gradient.addColorStop(0, '#3b7d7a');
            gradient.addColorStop(1, '#55a5a1');

            new Chart(ctxTop, {
                type: 'bar',
                data: {
                    labels: serviceLabels,
                    datasets: [{
                        label: 'Bookings',
                        data: serviceData,
                        backgroundColor: gradient,
                        borderRadius: 10,
                        barThickness: 32,
                        hoverBackgroundColor: '#2d615e'
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            padding: 15,
                            backgroundColor: '#1a1a1a',
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            cornerRadius: 10,
                            displayColors: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            suggestedMax: 5,
                            grid: { color: '#f8fafc', drawBorder: false },
                            ticks: {
                                stepSize: 1,
                                padding: 10,
                                font: { weight: '600' }
                            }
                        },
                        y: {
                            grid: { display: false, drawBorder: false },
                            ticks: {
                                font: { weight: '600', size: 13 },
                                color: '#333',
                                padding: 15
                            }
                        }
                    }
                }
            });

            // Data for Status Distribution
            const statusDistribution = <?= json_encode($status_distribution) ?>;
            const hasStatusData = statusDistribution.length > 0;
            const statusLabels = hasStatusData ? statusDistribution.map(item => item.status.charAt(0).toUpperCase() + item.status.slice(1)) : [];
            const statusData = hasStatusData ? statusDistribution.map(item => item.count) : [];
            const statusColors = hasStatusData ? statusDistribution.map(item => {
                switch (item.status) {
                    case 'pending': return '#ff8000';
                    case 'confirmed': return '#0051ff';
                    case 'completed': return '#15803d';
                    case 'cancelled': return '#ef4444';
                    case 'rescheduled': return '#8b5cf6';
                    default: return '#e2e8f0';
                }
            }) : ['#f1f5f9']; // Subtle gray for placeholder

            const ctxStatus = document.getElementById('statusDistributionChart').getContext('2d');
            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusData,
                        backgroundColor: statusColors,
                        borderWidth: 5,
                        borderColor: '#ffffff',
                        hoverOffset: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: 20
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 30,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: { size: 13, weight: '500' },
                                color: '#555'
                            }
                        },
                        tooltip: {
                            padding: 15,
                            backgroundColor: '#1a1a1a',
                            cornerRadius: 10,
                            displayColors: true
                        }
                    },
                    cutout: '72%'
                }
            });

            // --- Capacity Filter Logic ---
            function refreshCapacity() {
                const selectedDate = $('#capacity-date-filter').val();
                const selectedService = $('#capacity-service-filter').val();
                const container = $('#capacity-container');
                const hoursDisplay = $('#display-hours');

                container.css('opacity', '0.5');

                $.ajax({
                    url: '<?= BASE_URL ?>/provider/getCapacityData',
                    data: {
                        date: selectedDate,
                        service_id: selectedService
                    },
                    dataType: 'json',
                    success: function (data) {
                        hoursDisplay.html(`<div style="width: 6px; height: 6px; background: ${data.is_available ? '#10b981' : '#ef4444'}; border-radius: 50%;"></div> ${data.working_hours}`);

                        let html = '';
                        if (data.services.length === 0) {
                            html = '<div class="col-md-12 text-center" style="padding: 60px; color: #94a3b8;"><i class="glyphicon glyphicon-inbox" style="font-size: 40px; display: block; margin-bottom: 15px; opacity: 0.3;"></i><p style="font-weight: 600;">No services found.</p></div>';
                        } else if (data.services.length === 1) {
                            // SPLIT VIEW for single service
                            const svc = data.services[0];
                            const occupancy = svc.occupancy;
                            const barColor = occupancy > 85 ? '#ef4444' : (occupancy > 60 ? '#f59e0b' : '#10b981');
                            const bgColor = occupancy > 85 ? '#fef2f2' : (occupancy > 60 ? '#fff7ed' : '#f0fdf4');

                            html = `
                            <div class="col-md-4">
                                <div class="premium-capacity-card" style="height: auto;">
                                    <button class="btn btn-sm btn-default" onclick="$('#capacity-service-filter').val('all').trigger('change')" style="margin-bottom: 20px; border-radius: 8px; font-weight: 600; background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b;">
                                        <i class="glyphicon glyphicon-arrow-left"></i> Back to All
                                    </button>
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                                        <h4 style="font-weight: 800; margin: 0; padding-right: 15px; line-height: 1.3;">${svc.name}</h4>
                                        <div style="flex-shrink: 0; font-size: 11px; font-weight: 800; color: #64748b; background: #f8fafc; border: 1px solid #f1f5f9; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            ${svc.duration}m
                                        </div>
                                    </div>
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; background: #fbfcfd; padding: 20px; border-radius: 16px; border: 1px solid #f1f5f9; margin-bottom: 20px;">
                                        <div class="capacity-stat-item"><span class="capacity-stat-label">Daily Total</span><span class="capacity-stat-value">${svc.daily_total_slots}</span></div>
                                        <div class="capacity-stat-item"><span class="capacity-stat-label">Remaining</span><span class="capacity-stat-value">${svc.total_slots}</span></div>
                                        <div class="capacity-stat-item"><span class="capacity-stat-label" style="color: #ef4444;">Booked</span><span class="capacity-stat-value" style="color: #ef4444;">${svc.booked}</span></div>
                                        <div class="capacity-stat-item"><span class="capacity-stat-label" style="color: #10b981;">Available</span><span class="capacity-stat-value" style="color: #10b981;">${svc.available}</span></div>
                                    </div>
                                    <div class="capacity-progress-container" style="border: none; padding: 0;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Daily Utilization</span>
                                            <span style="font-size: 16px; font-weight: 800; color: #1e293b;">${occupancy}%</span>
                                        </div>
                                        <div style="height: 12px; background: #f1f5f9; border-radius: 10px; overflow: hidden;"><div style="height: 100%; width: ${occupancy}%; background: ${barColor};"></div></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="dashboard-container" style="background: #fbfcfd; border-radius: 20px; border: 1px solid #f1f5f9;">
                                    <div style="font-weight: 800; color: #1e293b; font-size: 16px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                                        <i class="glyphicon glyphicon-list-alt" style="color: #3b7d7a;"></i> Daily Slot Timeline
                                    </div>
                                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 10px;">
                                        ${svc.timeline.map(t => {
                                const isBooked = t.booking;
                                const isBreak = t.is_break;
                                let bg = '#fff';
                                let color = '#64748b';
                                let border = '1px solid #e2e8f0';
                                let label = `<span style="opacity: 0.6; font-size: 10px;">${t.start} - ${t.end}</span>`;

                                if (isBreak) {
                                    bg = '#fef3c7'; color = '#92400e'; border = '1px solid #fcd34d';
                                    label += '<br><span style="text-transform: uppercase; font-size: 9px; letter-spacing: 0.05em;">Break</span>';
                                } else if (isBooked) {
                                    bg = '#dcfce7'; color = '#166534'; border = '1px solid #86efac';
                                    label += `<br><span style="font-weight: 800; font-size: 13px; display: block; margin-top: 2px;">${isBooked.customer}</span>`;
                                } else {
                                    label += '<br><span style="color: #10b981; text-transform: uppercase; font-size: 9px; font-weight: 800; letter-spacing: 0.05em;">Available</span>';
                                }

                                return `
                                            <div style="background: ${bg}; color: ${color}; border: ${border}; padding: 12px; border-radius: 12px; font-size: 12px; font-weight: 600; text-align: center; min-height: 70px; display: flex; flex-direction: column; justify-content: center; transition: all 0.2s ease; cursor: default;">
                                                ${label}
                                            </div>`;
                            }).join('')}
                                    </div>
                                </div>
                            </div>`;
                        } else {
                            data.services.forEach(svc => {
                                const occupancy = svc.occupancy;
                                const barColor = occupancy > 85 ? '#ef4444' : (occupancy > 60 ? '#f59e0b' : '#10b981');
                                const bgColor = occupancy > 85 ? '#fef2f2' : (occupancy > 60 ? '#fff7ed' : '#f0fdf4');
                                const statusText = occupancy >= 100 ? 'Fully Booked' : (occupancy > 75 ? 'Peak Hour' : (occupancy > 40 ? 'Busy' : 'Open Slots'));

                                html += `
                                 <div class="col-md-4 col-sm-6" style="margin-bottom: 24px;">
                                     <div class="premium-capacity-card" onclick="$('#capacity-service-filter').val('${svc.id}').trigger('change')" style="cursor: pointer;">
                                         <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                                             <div>
                                                 <div style="font-weight: 800; color: #1e293b; font-size: 17px; margin-bottom: 4px;">${svc.name}</div>
                                                 <div class="status-pill" style="background: ${bgColor}; color: ${barColor}; font-size: 9px; padding: 2px 8px;">
                                                     ${statusText}
                                                 </div>
                                             </div>
                                             <div style="font-size: 11px; font-weight: 800; color: #64748b; background: #f8fafc; border: 1px solid #f1f5f9; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                 ${svc.duration}m
                                             </div>
                                         </div>
                                         
                                         <div style="display: flex; justify-content: space-between; align-items: center; background: #fbfcfd; padding: 15px; border-radius: 16px; border: 1px solid #f1f5f9;">
                                             <div class="capacity-stat-item">
                                                 <span class="capacity-stat-label">Total</span>
                                                 <span class="capacity-stat-value">${svc.total_slots}</span>
                                             </div>
                                             <div style="width: 1px; height: 25px; background: #e2e8f0;"></div>
                                             <div class="capacity-stat-item">
                                                 <span class="capacity-stat-label" style="color: #ef4444;">Booked</span>
                                                 <span class="capacity-stat-value" style="color: #ef4444;">${svc.booked}</span>
                                             </div>
                                             <div style="width: 1px; height: 25px; background: #e2e8f0;"></div>
                                             <div class="capacity-stat-item">
                                                 <span class="capacity-stat-label" style="color: #10b981;">Available</span>
                                                 <span class="capacity-stat-value" style="color: #10b981;">${svc.available}</span>
                                             </div>
                                         </div>
 
                                         <div class="capacity-progress-container">
                                             <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                                 <span style="font-size: 12px; font-weight: 700; color: #64748b;">Daily Utilization</span>
                                                 <span style="font-size: 13px; font-weight: 800; color: #1e293b;">${occupancy}%</span>
                                             </div>
                                             <div style="height: 10px; background: #f1f5f9; border-radius: 10px; overflow: hidden; position: relative;">
                                                 <div class="capacity-bar" style="height: 100%; width: ${occupancy}%; background: linear-gradient(90deg, ${barColor}, ${barColor}dd); border-radius: 10px; transition: width 1s cubic-bezier(0.34, 1.56, 0.64, 1);"></div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>`;
                            });
                        }
                        container.html(html);
                    },
                    complete: function () {
                        container.css('opacity', '1');
                    }
                });
            }

            function refreshAppointments() {
                const range = $('#appt-range-filter').val();
                const serviceId = $('#appt-service-filter').val();
                const status = $('#appt-status-filter').val();
                const search = $('#appt-search').val();
                const tbody = $('#appointment-table-container tbody');

                tbody.css('opacity', '0.5');

                $.ajax({
                    url: '<?= BASE_URL ?>/provider/getFilteredAppointments',
                    data: {
                        date_range: range,
                        service_id: serviceId,
                        status: status,
                        search: search
                    },
                    dataType: 'json',
                    success: function (data) {
                        let html = '';
                        if (data.length === 0) {
                            html = '<tr><td colspan="5" class="text-center" style="padding: 40px; color: #999;"><i class="glyphicon glyphicon-inbox" style="font-size: 30px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>No appointments found for this filter.</td></tr>';
                        } else {
                            data.forEach(app => {
                                html += `
                                <tr>
                                    <td data-label="Customer" style="font-weight: 600; color: #1a1a1a;">${app.customer_name}</td>
                                    <td data-label="Service"><span class="text-muted">${app.service_name}</span></td>
                                    <td data-label="Date & Time">
                                        <div style="font-weight: 500;">
                                            <i class="glyphicon glyphicon-time" style="color: #ccc; margin-right: 5px;"></i>
                                            ${app.formatted_date} at ${app.formatted_time}
                                        </div>
                                    </td>
                                    <td data-label="Status">${app.status_html}</td>
                                    <td data-label="Action" class="text-right">
                                        <a href="${app.view_url}" class="btn btn-sm btn-details">View Details</a>
                                    </td>
                                </tr>`;
                            });
                        }
                        tbody.html(html);
                    },
                    complete: function () {
                        tbody.css('opacity', '1');
                    }
                });
            }

            // Real-time search with debounce
            let searchTimer;
            $('#appt-search').on('keyup', function () {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(refreshAppointments, 400);
            });

            $('#appt-range-filter, #appt-service-filter, #appt-status-filter').on('change', refreshAppointments);

            $('#capacity-date-filter, #capacity-service-filter').on('change', refreshCapacity);

            // Initialize Earnings Trend Chart
            const trendData = <?= json_encode($monthly_trend) ?>;
            const ctx = document.getElementById('earningsTrendChart').getContext('2d');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: trendData.map(item => item.month_label),
                    datasets: [{
                        label: 'Earnings (<?= getSetting('currency') ?>)',
                        data: trendData.map(item => item.earnings),
                        borderColor: '#3b7d7a',
                        backgroundColor: 'rgba(59, 125, 122, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#3b7d7a',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: function (context) {
                                    return 'Revenue: <?= getSetting('currency') ?> ' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            suggestedMax: 1000,
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                font: { weight: '600' },
                                maxTicksLimit: 6,
                                callback: function (value) {
                                    return '<?= getSetting('currency') ?> ' + value;
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { weight: '600' } }
                        }
                    }
                }
            });
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>

</html>