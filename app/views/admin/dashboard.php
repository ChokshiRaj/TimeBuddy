<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= getSetting('site_name') ?: 'TimeBuddy' ?> - Admin Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        .main-content {
            padding: 30px 15px 50px;
        }

        .page-header {
            margin-bottom: 30px;
            padding-bottom: 0;
            border: none;
        }

        .page-header h2 {
            font-weight: 800;
            font-size: 28px;
            letter-spacing: -0.025em;
            color: #1e1b4b;
            margin: 0 0 5px 0;
        }

        .page-header p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px 0 rgba(0, 0, 0, 0.03);
            margin-bottom: 24px;
            transition: all 0.2s ease;
        }

        .card:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .card h3,
        .card h4 {
            font-weight: 800;
            font-size: 18px;
            color: #1e1b4b;
            margin-top: -24px;
            margin-left: -24px;
            margin-right: -24px;
            margin-bottom: 0;
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 12px;
            background-color: #ffffff;
            border-radius: 16px 16px 0 0;
            letter-spacing: -0.01em;
        }

        .card h3 i,
        .card h4 i {
            color: #4f46e5;
            font-size: 18px;
        }

        .stat-card {
            margin-bottom: 24px;
        }

        .stat-card .card {
            text-align: left;
            position: relative;
            overflow: hidden;
            border: none;
            padding: 20px;
            min-height: 100px;
        }

        .stat-card .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 4px;
            line-height: 1;
        }

        .stat-card p {
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .bg-indigo {
            background-color: #4f46e5 !important;
        }

        .bg-emerald {
            background-color: #10b981 !important;
        }

        .bg-amber {
            background-color: #f59e0b !important;
        }

        .bg-sky {
            background-color: #0ea5e9 !important;
        }

        .table-responsive {
            border: none;
            margin: 0 -24px -24px -24px;
            border-radius: 0 0 16px 16px;
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8fafc;
            color: #4f46e5;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 16px;
            border: none;
            border-bottom: 1px solid #e2e8f0;
        }

        .table tbody td {
            padding: 16px;
            vertical-align: middle;
            border-top: 1px solid #f1f5f9;
            color: #475569;
            font-size: 14px;
        }

        .table-hover tbody tr:hover {
            background-color: #f8fafc;
            transition: background-color 0.2s ease;
        }

        .clickable-name {
            color: #4f46e5;
            font-weight: 600;
            cursor: pointer;
            transition: color 0.2s;
            text-decoration: none;
        }

        .clickable-name:hover {
            color: #4338ca;
            text-decoration: none;
        }

        .label {
            border-radius: 6px;
            font-weight: 600;
            padding: 4px 8px;
            font-size: 11px;
            display: inline-block;
        }

        .label-info {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .label-success {
            background-color: #dcfce7;
            color: #15803d;
        }

        .label-danger {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .btn {
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-success {
            background-color: #10b981;
            color: #ffffff;
        }

        .btn-success:hover {
            background-color: #059669;
            color: #ffffff;
        }

        .btn-danger {
            background-color: #ef4444;
            color: #ffffff;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            color: #ffffff;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 6px;
        }

        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .list-group-item {
            border: none;
            padding: 12px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f1f5f9;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        .list-group-item span:first-child {
            font-weight: 500;
            color: #334155;
        }

        .badge {
            background: #eef2ff !important;
            color: #4f46e5 !important;
            font-weight: 700;
            font-size: 12px;
            padding: 6px 10px;
            border-radius: 20px;
        }

        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .modal-header {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            color: white;
            border-bottom: none;
            padding: 20px 24px;
            border-radius: 16px 16px 0 0;
        }

        .modal-title {
            font-weight: 700;
            color: #ffffff;
            font-size: 18px;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            border-top: 1px solid #f1f5f9;
            padding: 16px 24px;
        }

        .detail-label {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
        }

        .well {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: none;
            padding: 16px;
        }

        /* Pending Approvals Table Specific Styles */
        .card h3+.table-responsive {
            margin-top: 0;
        }

        .table thead th:first-child,
        .table tbody td:first-child {
            width: 35%;
        }

        .table thead th:nth-child(2),
        .table tbody td:nth-child(2) {
            width: 40%;
        }

        .table thead th:last-child,
        .table tbody td:last-child {
            width: 25%;
            text-align: right;
        }

        .table tbody td .clickable-name {
            font-size: 15px;
            display: inline-block;
            margin-bottom: 6px;
        }

        .table tbody td small.text-muted {
            color: #64748b;
            font-size: 12px;
            display: block;
            margin-top: 4px;
        }

        .table tbody td small.text-muted i {
            margin-right: 4px;
            font-size: 11px;
        }

        .table tbody td>span {
            display: inline-block;
            margin-bottom: 6px;
        }

        .table tbody td .label {
            margin: 6px 0;
            display: inline-block;
        }

        .table thead th {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 14px 16px;
            white-space: nowrap;
        }

        .table thead th i {
            margin-right: 8px;
            color: #64748b;
            font-size: 13px;
            vertical-align: middle;
        }

        /* Action buttons container */
        .table tbody td>div {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        /* Empty state styling */
        .table tbody td[colspan] {
            text-align: center;
            padding: 60px 20px !important;
        }

        .table tbody td[colspan] i {
            font-size: 48px;
            display: block;
            margin-bottom: 16px;
            opacity: 0.2;
            color: #94a3b8;
        }

        .table tbody td[colspan] {
            color: #94a3b8;
            font-size: 14px;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .stat-card {
                margin-bottom: 16px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px 15px 40px;
            }

            .page-header h2 {
                font-size: 24px;
            }

            .card {
                padding: 16px;
            }

            .table-responsive {
                margin: -16px;
            }

            .table thead th,
            .table tbody td {
                padding: 12px 8px;
                font-size: 13px;
            }

            .stat-card .stat-number {
                font-size: 28px;
            }

            .stat-card p {
                font-size: 12px;
            }

            /* Mobile table adjustments */
            .table tbody td:first-child,
            .table tbody td:nth-child(2),
            .table tbody td:last-child {
                width: auto;
            }

            .table tbody td:last-child {
                text-align: left;
            }

            .table tbody td>div {
                justify-content: flex-start;
            }

            .table tbody td .clickable-name {
                font-size: 14px;
            }

            .table tbody td small.text-muted {
                font-size: 11px;
            }
        }

        @media (max-width: 576px) {
            .btn-sm {
                padding: 4px 8px;
                font-size: 11px;
            }

            .label {
                font-size: 10px;
                padding: 3px 6px;
            }
        }

        .status-badge {
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            text-decoration: none !important;
            color: #64748b;
            /* Neutral color for "System:" */
            background: none !important;
            border: none !important;
            padding: 0 !important;
        }

        .status-badge:hover {
            color: #1e1b4b;
            transform: none;
            box-shadow: none;
        }

        .status-badge i {
            font-size: 14px;
        }

        .text-maintenance {
            color: #e11d48;
        }

        .text-live {
            color: #16a34a;
        }

        .mode-live {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #dbeafe;
        }

        .mode-test {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fef3c7;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 35px;
            padding: 10px 0;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>
    <div class="container main-content">
        <div class="row">
            <div class="col-xs-12">
                <div class="header-flex">
                    <div class="page-header" style="margin-bottom: 0px;">
                        <h2>Welcome, Admin</h2>
                        <p class="text-muted">Here's what's happening with your platform today.</p>
                    </div>
                    <div style="display: flex; gap: 15px; align-items: center;">
                        <!-- Report Downloads -->
                        <div class="dropdown">
                            <button class="btn btn-premium dropdown-toggle" type="button" data-toggle="dropdown"
                                style="background: #1e1b4b; color: white;">
                                <i class="glyphicon glyphicon-download-alt"></i> Download PDF Reports
                                <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-right"
                                style="border-radius: 12px; padding: 8px; border: none; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
                                <li class="dropdown-header"
                                    style="font-weight: 700; color: #64748b; text-transform: uppercase; font-size: 11px;">
                                    Current Month Reports</li>
                                <li><a href="<?= BASE_URL ?>/admin/downloadReport/revenue"
                                        style="padding: 10px 16px; border-radius: 8px;"><i
                                            class="glyphicon glyphicon-usd"
                                            style="margin-right: 8px; color: #10b981;"></i> Platform Revenue (PDF)</a>
                                </li>
                                <li><a href="<?= BASE_URL ?>/admin/downloadReport/performance"
                                        style="padding: 10px 16px; border-radius: 8px;"><i
                                            class="glyphicon glyphicon-stats"
                                            style="margin-right: 8px; color: #8b5cf6;"></i> Provider Performance
                                        (PDF)</a>
                                </li>
                                <li><a href="<?= BASE_URL ?>/admin/downloadReport/refunds"
                                        style="padding: 10px 16px; border-radius: 8px;"><i
                                            class="glyphicon glyphicon-piggy-bank"
                                            style="margin-right: 8px; color: #ef4444;"></i> Refunds & Disputes (PDF)</a>
                                </li>

                                <li role="separator" class="divider"
                                    style="margin: 8px 0; border-top: 1px solid #e2e8f0;"></li>
                                <li class="dropdown-header"
                                    style="font-weight: 700; color: #64748b; text-transform: uppercase; font-size: 11px;">
                                    Legacy Data Exports</li>
                                <li><a href="<?= BASE_URL ?>/admin/downloadReportLegacy/overview"
                                        style="padding: 10px 16px; border-radius: 8px;"><i
                                            class="glyphicon glyphicon-dashboard"
                                            style="margin-right: 8px; color: #4f46e5;"></i> Platform Overview (PDF)</a>
                                </li>
                                <li><a href="<?= BASE_URL ?>/admin/downloadReportLegacy/users"
                                        style="padding: 10px 16px; border-radius: 8px;"><i
                                            class="glyphicon glyphicon-user"
                                            style="margin-right: 8px; color: #4f46e5;"></i> Customers Report (PDF)</a>
                                </li>
                                <li><a href="<?= BASE_URL ?>/admin/downloadReportLegacy/providers"
                                        style="padding: 10px 16px; border-radius: 8px;"><i
                                            class="glyphicon glyphicon-briefcase"
                                            style="margin-right: 8px; color: #4f46e5;"></i> Providers Report (PDF)</a>
                                </li>
                                <li><a href="<?= BASE_URL ?>/admin/downloadReportLegacy/services"
                                        style="padding: 10px 16px; border-radius: 8px;"><i
                                            class="glyphicon glyphicon-th-list"
                                            style="margin-right: 8px; color: #4f46e5;"></i> Services Catalog (PDF)</a>
                                </li>

                                <li><a href="<?= BASE_URL ?>/admin/downloadReportLegacy/bookings"
                                        style="padding: 10px 16px; border-radius: 8px;"><i
                                            class="glyphicon glyphicon-calendar"
                                            style="margin-right: 8px; color: #4f46e5;"></i> Appointments Log (PDF)</a>
                                </li>
                            </ul>
                        </div>

                        <!-- System Status -->
                        <a href="/TimeBuddy/admin/settings" class="status-badge">
                            <i
                                class="glyphicon <?= (getSetting('maintenance_mode') === 'on') ? 'glyphicon-wrench text-maintenance' : 'glyphicon-ok-circle text-live' ?>"></i>
                            System: <span
                                class="<?= (getSetting('maintenance_mode') === 'on') ? 'text-maintenance' : 'text-live' ?>"
                                style="margin-left: 4px;">
                                <?= (getSetting('maintenance_mode') === 'on') ? 'Maintenance' : 'Live' ?>
                            </span>
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-3 stat-card">
                        <div class="card bg-amber">
                            <div class="stat-number"><?= $stats['pending_providers'] ?></div>
                            <p>Pending Applications</p>
                        </div>
                    </div>
                    <div class="col-sm-3 stat-card">
                        <div class="card bg-emerald">
                            <div class="stat-number"><?= $stats['active_providers'] ?></div>
                            <p>Active Providers</p>
                        </div>
                    </div>
                    <div class="col-sm-3 stat-card">
                        <div class="card bg-indigo">
                            <div class="stat-number"><?= $stats['total_customers'] ?></div>
                            <p>Total Customers</p>
                        </div>
                    </div>
                    <div class="col-sm-3 stat-card">
                        <div class="card bg-sky">
                            <div class="stat-number"><?= $analytics['total_bookings'] ?></div>
                            <p>Total Bookings</p>
                        </div>
                    </div>
                </div>

                <!-- Financial Stats Row Removed -->


                <div class="card">
                    <h3><i class="glyphicon glyphicon-time"></i> Pending Provider Approvals</h3>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><i class="glyphicon glyphicon-briefcase"></i> Business Info</th>
                                    <th><i class="glyphicon glyphicon-user"></i> Owner/Contact</th>
                                    <th class="text-right"><i class="glyphicon glyphicon-cog"></i> Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($pendingProviders)): ?>
                                    <?php foreach ($pendingProviders as $p): ?>
                                        <tr>
                                            <td>
                                                <a class="clickable-name view-details"
                                                    data-info='<?= htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8') ?>'>
                                                    <?= htmlspecialchars($p['business_name']) ?>
                                                </a><br>
                                                <small class="text-muted"><i class="glyphicon glyphicon-map-marker"></i>
                                                    <?= htmlspecialchars($p['address']) ?></small>
                                            </td>
                                            <td>
                                                <span
                                                    style="font-weight:600; color:#334155;"><?= htmlspecialchars($p['full_name']) ?></span><br>
                                                <span class="label label-info"><?= htmlspecialchars($p['email']) ?></span><br>
                                                <small class="text-muted"><i class="glyphicon glyphicon-phone"></i>
                                                    <?= htmlspecialchars($p['phone_number']) ?></small>
                                            </td>
                                            <td>
                                                <div style="display: flex; gap: 8px;">
                                                    <form action="<?= BASE_URL ?>/admin/approveProvider" method="POST" style="display:inline;">
                                                        <?= csrfTokenInput() ?>
                                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                                        <button type="submit" class="btn btn-success btn-sm"><i class="glyphicon glyphicon-ok"></i> Approve</button>
                                                    </form>
                                                    <button type="button" class="btn btn-danger btn-sm open-reject-modal"
                                                        data-id="<?= $p['id'] ?>"
                                                        data-name="<?= htmlspecialchars($p['business_name']) ?>">
                                                        <i class="glyphicon glyphicon-remove"></i> Reject
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted" style="padding:40px;">
                                            <i class="glyphicon glyphicon-inbox"
                                                style="font-size: 24px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>
                                            No pending applications at the moment.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <h4><i class="glyphicon glyphicon-stats"></i> Bookings by Category</h4>
                    <div class="chart-container">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <h4><i class="glyphicon glyphicon-tasks"></i> Top 5 Services Performance</h4>
                    <div class="chart-container">
                        <canvas id="serviceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <h4><i class="glyphicon glyphicon-star"></i> Most Booked Services</h4>
                    <ul class="list-group" style="margin-bottom:0;">
                        <?php foreach ($analytics['top_services'] as $service): ?>
                            <li class="list-group-item">
                                <span style="font-weight:500;"><?= htmlspecialchars($service['service_name']) ?></span>
                                <span class="badge"><?= $service['booking_count'] ?> Bookings</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" style="color:white;">&times;</button>
                    <h4 class="modal-title"><i class="glyphicon glyphicon-info-sign"></i> Application Details</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <p class="detail-label">Business Name</p>
                            <h4 id="view-business" style="margin-top:0; color:#1e1b4b; font-weight:700;"></h4>
                        </div>
                        <div class="col-sm-6">
                            <p class="detail-label">Service Category</p>
                            <span id="view-category" class="label label-info"></span>
                        </div>
                    </div>
                    <hr style="margin: 15px 0;">
                    <div class="row">
                        <div class="col-sm-6">
                            <p class="detail-label">Owner Name</p>
                            <p id="view-owner" style="font-weight:600; color:#475569;"></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="detail-label">Phone Number</p>
                            <p id="view-phone" style="font-weight:600; color:#475569;"></p>
                        </div>
                    </div>
                    <div class="form-group">
                        <p class="detail-label">Email Address</p>
                        <p id="view-email" style="font-weight:600; color:#475569;"></p>
                    </div>
                    <div class="form-group">
                        <p class="detail-label">Business Address</p>
                        <p id="view-address" class="well well-sm"></p>
                    </div>
                    <div class="form-group">
                        <p class="detail-label">Service Description</p>
                        <p id="view-desc" style="color:#64748b; line-height:1.6;"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= BASE_URL ?>/admin/rejectProvider" id="rejectForm" method="POST">
                    <?= csrfTokenInput() ?>
                    <input type="hidden" name="id" id="reject-provider-id">
                    <div class="modal-header" style="background: #ef4444; color: white;">
                        <button type="button" class="close" data-dismiss="modal" style="color:white;">&times;</button>
                        <h4 class="modal-title"><i class="glyphicon glyphicon-alert"></i> Reject Application</h4>
                    </div>
                    <div class="modal-body">
                        <p>You are about to reject <strong><span id="reject-provider-name"></span></strong>'s
                            application.</p>
                        <div class="form-group">
                            <label class="control-label">Rejection Reason (This will be sent to the provider):</label>
                            <textarea name="reason" class="form-control" rows="5" required
                                placeholder="e.g., ID document is blurry, please provide a clearer image..."></textarea>
                        </div>
                        <p class="text-muted small">The provider will be notified and allowed to resubmit their
                            application after fixing these issues.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Confirm Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            // Modal Detail Handler
            $('.view-details').on('click', function () {
                var data = $(this).attr('data-info');
                try {
                    if (typeof data === 'string') {
                        data = JSON.parse(data);
                    }
                    $('#view-business').text(data.business_name || 'N/A');
                    $('#view-owner').text(data.full_name || 'N/A');
                    $('#view-email').text(data.email || 'N/A');
                    $('#view-phone').text(data.phone_number || 'N/A');
                    $('#view-exp').text((data.years_experience || '0') + ' Years');
                    $('#view-joined').text(data.created_at ? new Date(data.created_at).toLocaleDateString() : 'N/A');
                    $('#view-category').text(data.category_name || 'Not Selected').show();
                    $('#view-address').text(data.address || 'N/A');
                    $('#view-desc').text(data.service_description || 'N/A');
                    $('#btn-view-profile-dash').attr('href', '<?= BASE_URL ?>/admin/providerProfile/' + data.id);
                    
                    // Social Links
                    var socials = [];
                    if(data.website_link) socials.push('<a href="'+data.website_link+'" target="_blank" title="Website"><i class="glyphicon glyphicon-globe"></i></a>');
                    if(data.instagram_link) socials.push('<a href="'+data.instagram_link+'" target="_blank" title="Instagram" style="color:#E1306C;"><i class="fa fa-instagram"></i></a>');
                    if(data.facebook_link) socials.push('<a href="'+data.facebook_link+'" target="_blank" title="Facebook" style="color:#4267B2;"><i class="fa fa-facebook"></i></a>');
                    if(data.twitter_link) socials.push('<a href="'+data.twitter_link+'" target="_blank" title="Twitter" style="color:#1DA1F2;"><i class="fa fa-twitter"></i></a>');
                    
                    if(socials.length > 0) {
                        $('#view-socials').html(socials.join(' '));
                        $('#social-links-container').show();
                    } else {
                        $('#social-links-container').hide();
                    }

                    $('#detailsModal').modal('show');
                } catch (e) {
                    console.error("Error parsing provider details:", e);
                }
            });

            // Reject Modal Handler
            $('.open-reject-modal').on('click', function () {
                var id = $(this).data('id');
                var name = $(this).data('name');
                $('#reject-provider-name').text(name);
                $('#reject-provider-id').val(id);
                $('#rejectModal').modal('show');
            });

            // --- CHART.JS CONFIGURATION ---
            Chart.defaults.font.family = "'Inter', sans-serif";

            // 1. Category Pie Chart
            const catData = <?= json_encode($analytics['category_stats']) ?>;
            new Chart(document.getElementById('categoryChart'), {
                type: 'pie',
                data: {
                    labels: catData.map(row => row.name),
                    datasets: [{
                        data: catData.map(row => row.count),
                        backgroundColor: ['#6695e7', '#f1c78d', '#adf8ad', '#8ec0ec', '#e76666']
                    }]
                },
                options: { maintainAspectRatio: false }
            });

            // 2. Top Services Bar Chart
            const svcData = <?= json_encode($analytics['top_services']) ?>;
            new Chart(document.getElementById('serviceChart'), {
                type: 'bar',
                data: {
                    labels: svcData.map(row => row.service_name),
                    datasets: [{
                        label: 'Bookings',
                        data: svcData.map(row => row.booking_count),
                        backgroundColor: '#6695e7'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } }
                }
            });
        });
    </script>
</body>

</html>