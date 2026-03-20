<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Payments - Admin | <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }

        .container {
            padding-top: 10px;
            padding-bottom: 50px;
        }

        .page-header {
            border: none;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 0px;
        }

        .page-header h2 {
            font-weight: 800;
            color: #1e1b4b;
            margin: 0;
            font-size: 28px;
            letter-spacing: -0.025em;
        }

        .page-header p {
            color: #64748b;
            margin-top: 5px;
            font-size: 14px;
            font-weight: 500;
        }

        /* Stats Cards */
        .stat-card {
            margin-bottom: 24px;
        }

        .stat-card .card {
            text-align: left;
            position: relative;
            overflow: hidden;
            border: none;
            padding: 24px;
            min-height: 120px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            color: white;
        }

        .stat-card .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .stat-card .stat-number {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 4px;
            line-height: 1;
        }

        .stat-card p {
            font-size: 13px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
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

        .bg-danger {
            background-color: #ef4444 !important;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .filter-section label {
            font-size: 11px;
            font-weight: 800;
            color: #4f46e5;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            height: 46px;
            box-shadow: none;
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* Table Card */
        .card-table {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
        }

        .table th {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0 !important;
            color: #4f46e5;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.1em;
            padding: 18px 24px !important;
        }

        .table td {
            vertical-align: middle !important;
            padding: 18px 24px !important;
            border-bottom: 1px solid #f8fafc;
            color: #475569;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background-color: #fbfbfc;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: inline-block;
        }

        .badge-completed {
            background: #ecfdf5;
            color: #059669;
        }

        .badge-pending {
            background: #fffbeb;
            color: #d97706;
        }

        .badge-refunded {
            background: #fef2f2;
            color: #dc2626;
        }

        .badge-failed {
            background: #f8fafc;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .badge-created {
            background: #f0f9ff;
            color: #0369a1;
        }

        .badge-unknown {
            background: #fa7b7bff;
            color: #475569;
        }

        .btn-export {
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px 24px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-export:hover {
            background: #4338ca;
            color: white;
            transform: translateY(-1px);
        }

        .btn-filter {
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            height: 46px;
            width: 100%;
            transition: all 0.2s;
        }

        .btn-filter:hover {
            background: #4338ca;
        }

        .btn-reset {
            height: 46px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            transition: all 0.2s;
        }

        .btn-reset:hover {
            background: #f8fafc;
            color: #1e293b;
        }

        .clickable-link {
            color: #4f46e5;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.1s;
        }

        .clickable-link:hover {
            color: #4338ca;
            text-decoration: underline;
        }

        .appointment-id {
            font-family: monospace;
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <div>
                <h2>Payment Ledger</h2>
            </div>
            <div class="text-right">
                <a href="<?= BASE_URL ?>/admin/exportPayments?<?= http_build_query($_GET) ?>" class="btn-export">
                    <i class="fa fa-download"></i> Export CSV
                </a>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row">
            <div class="col-md-4 stat-card">
                <div class="card bg-emerald">
                    <div class="stat-number">
                        <?= getSetting('currency') ?: '₹' ?><?= number_format($stats['total_revenue'] ?? 0, 2) ?>
                    </div>
                    <p>Net Platform Revenue</p>
                </div>
            </div>
            <div class="col-md-4 stat-card">
                <div class="card bg-danger">
                    <div class="stat-number">
                        <?= getSetting('currency') ?: '₹' ?><?= number_format($stats['total_refunds'] ?? 0, 2) ?>
                    </div>
                    <p>Total Refunds Processed</p>
                </div>
            </div>
            <div class="col-md-4 stat-card">
                <div class="card bg-indigo">
                    <div class="stat-number"><?= number_format($stats['total_transactions'] ?? 0) ?></div>
                    <p>Total Transactions</p>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"
                style="border-radius: 12px; border: none; background: #ecfdf5; color: #059669; font-weight: 600;">
                <i class="fa fa-check-circle"></i> Action completed successfully!
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger"
                style="border-radius: 12px; border: none; background: #fef2f2; color: #dc2626; font-weight: 600;">
                <i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars(urldecode($_GET['error'])) ?>
            </div>
        <?php endif; ?>

        <!-- Search & Filter -->
        <div class="filter-section">
            <form method="GET" action="<?= BASE_URL ?>/admin/payments" class="row">
                <div class="col-md-4">
                    <label>Quick Search</label>
                    <div class="input-group" style="width: 100%;">
                        <input type="text" name="search" class="form-control"
                            placeholder="Booking ID, Name, or Tx ID..."
                            value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control"
                        value="<?= htmlspecialchars($filters['from_date'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control"
                        value="<?= htmlspecialchars($filters['to_date'] ?? '') ?>">
                </div>
                <div class="col-md-2" style="display: flex; align-items: flex-end; gap: 8px;">
                    <button type="submit" class="btn-filter">Filter</button>
                    <a href="<?= BASE_URL ?>/admin/payments" class="btn-reset" title="Clear Filters">
                        <i class="fa fa-rotate-left"></i>
                    </a>
                </div>
            </form>
        </div>

        <!-- Transaction Table -->
        <div class="card-table">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date & ID</th>
                            <th>Customer</th>
                            <th>Provider & Service</th>
                            <th>Amount Details</th>
                            <th>Status/Docs</th>
                            <th style="width: 15%">Tx ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($payments)): ?>
                            <?php foreach ($payments as $pay): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: #1e293b;">
                                            <?= date('d M, Y', strtotime($pay['created_at'])) ?>
                                        </div>
                                        <div class="appointment-id">#<?= $pay['appointment_id'] ?></div>
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/admin/customerProfile/<?= $pay['customer_id'] ?>"
                                            class="clickable-link">
                                            <?= htmlspecialchars($pay['customer_name']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <div style="font-weight: 700; color: #334155;">
                                            <a href="<?= BASE_URL ?>/admin/providerProfile/<?= $pay['provider_id'] ?>"
                                                style="color: inherit; text-decoration: none;">
                                                <?= htmlspecialchars($pay['provider_name']) ?>
                                            </a>
                                        </div>
                                        <small
                                            style="color: #64748b; font-weight: 500;"><?= htmlspecialchars($pay['service_name']) ?></small>
                                    </td>
                                    <td>
                                        <div style="font-weight: 800; color: #1e1b4b;">
                                            <?= getSetting('currency') ?: '₹' ?>         <?= number_format($pay['amount'], 2) ?>
                                        </div>
                                        <?php if ($pay['status'] === 'refunded' && ($pay['refund_amount'] ?? 0) > 0): ?>
                                            <div style="font-size: 11px; color: #ef4444; font-weight: 700;">
                                                <i class="fa fa-reply"></i> Refunded:
                                                <?= getSetting('currency') ?: '₹' ?>             <?= number_format($pay['refund_amount'], 2) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $st = strtolower(trim($pay['status'] ?? ''));
                                        if (!$st)
                                            $st = 'Cancelled';
                                        $label = strtoupper($st);
                                        ?>
                                        <span class="badge-status badge-<?= $st ?>">
                                            <?= $label ?>
                                        </span>
                                        <?php if (($st === 'completed' || $st === 'refunded') && !empty($pay['appointment_id'])): ?>
                                            <a href="<?= BASE_URL ?>/admin/downloadInvoice/<?= $pay['appointment_id'] ?>"
                                                style="margin-left: 10px; color: #94a3b8; font-size: 16px;"
                                                title="<?= $st === 'refunded' ? 'Download Refund Receipt' : 'Download Invoice' ?>">
                                                <i class="fa fa-file-pdf"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-family: monospace; font-size: 12px; color: #64748b;">
                                        <?= $pay['transaction_id'] ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center"
                                    style="padding: 100px !important; color: #94a3b8; font-weight: 600;">
                                    <i class="fa fa-search-minus"
                                        style="font-size: 40px; display: block; margin-bottom: 10px; opacity: 0.5;"></i>
                                    No transactions found matching your criteria.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>

</html>