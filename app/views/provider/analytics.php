<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics — <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --primary: #3b7d7a;
            --primary-dark: #2a5e5b;
            --primary-light: #e0f2f1;
            --accent: #f59e0b;
            --accent-light: #fef3c7;
            --success: #10b981;
            --success-light: #d1fae5;
            --danger: #ef4444;
            --danger-light: #fef2f2;
            --info: #3b82f6;
            --info-light: #eff6ff;
            --purple: #8b5cf6;
            --purple-light: #ede9fe;
            --bg: #f0f4f8;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.07), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.07), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 24px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            background: var(--bg);
            font-family: 'Inter', sans-serif;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            margin: 0;
        }

        /* ── PAGE WRAPPER ── */
        .analytics-page {
            padding: 32px 0 60px;
        }

        /* ── PAGE HEADER ── */
        .page-header-bar {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 36px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-header-bar h1 {
            font-size: 30px;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.03em;
            color: var(--text);
        }

        .page-header-bar .subtitle {
            font-size: 14px;
            color: var(--muted);
            margin: 6px 0 0;
        }

        .breadcrumb-inline {
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .breadcrumb-inline a {
            color: var(--primary);
            text-decoration: none;
        }

        .breadcrumb-inline span {
            margin: 0 6px;
        }

        /* ── CARD ── */
        .card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .card-body {
            padding: 28px;
        }

        .card-header-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title .icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        /* ── KPI CARDS ── */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        @media (max-width: 1100px) {
            .kpi-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        .kpi-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
        }

        .kpi-card.green::before {
            background: var(--success);
        }

        .kpi-card.teal::before {
            background: var(--primary);
        }

        .kpi-card.amber::before {
            background: var(--accent);
        }

        .kpi-card.red::before {
            background: var(--danger);
        }

        .kpi-card.blue::before {
            background: var(--info);
        }

        .kpi-card.purple::before {
            background: var(--purple);
        }

        .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 16px;
            transition: transform 0.3s ease;
        }

        .kpi-card:hover .kpi-icon {
            transform: scale(1.1);
        }

        .kpi-card.green .kpi-icon {
            background: var(--success-light);
            color: var(--success);
        }

        .kpi-card.teal .kpi-icon {
            background: var(--primary-light);
            color: var(--primary);
        }

        .kpi-card.amber .kpi-icon {
            background: var(--accent-light);
            color: var(--accent);
        }

        .kpi-card.red .kpi-icon {
            background: var(--danger-light);
            color: var(--danger);
        }

        .kpi-card.blue .kpi-icon {
            background: var(--info-light);
            color: var(--info);
        }

        .kpi-card.purple .kpi-icon {
            background: var(--purple-light);
            color: var(--purple);
        }

        .kpi-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .kpi-value {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1;
            color: var(--text);
        }

        .kpi-sub {
            font-size: 12px;
            font-weight: 500;
            color: var(--muted);
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .badge-up {
            background: var(--success-light);
            color: var(--success);
            padding: 2px 8px;
            border-radius: 100px;
            font-weight: 700;
            font-size: 11px;
        }

        .badge-down {
            background: var(--danger-light);
            color: var(--danger);
            padding: 2px 8px;
            border-radius: 100px;
            font-weight: 700;
            font-size: 11px;
        }

        .badge-flat {
            background: #f1f5f9;
            color: var(--muted);
            padding: 2px 8px;
            border-radius: 100px;
            font-weight: 700;
            font-size: 11px;
        }

        /* ── ROW LAYOUTS ── */
        .grid-2-1 {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        .grid-1-1 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        @media (max-width: 992px) {

            .grid-2-1,
            .grid-1-1,
            .grid-3 {
                grid-template-columns: 1fr;
            }
        }

        /* ── CHART CANVAS WRAPPERS ── */
        .chart-wrap {
            position: relative;
        }

        .chart-wrap canvas {
            display: block;
        }

        /* ── STAT RING ── */
        .ring-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .ring-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            text-align: center;
        }

        .ring-val {
            font-size: 36px;
            font-weight: 900;
            letter-spacing: -0.04em;
            color: var(--text);
        }

        .ring-sub {
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            margin-top: -4px;
        }

        /* ── STAT ROW INSIDE CARD ── */
        .stat-row {
            display: flex;
            gap: 20px;
            border-top: 1px solid var(--border);
            padding-top: 20px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .stat-row-item {
            flex: 1;
            min-width: 80px;
        }

        .stat-row-item .val {
            font-size: 22px;
            font-weight: 800;
        }

        .stat-row-item .lbl {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--muted);
            margin-top: 2px;
        }

        /* ── TABLES ── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--muted);
            padding: 0 0 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }

        .data-table td {
            padding: 14px 0;
            border-bottom: 1px solid #f8fafc;
            font-size: 13px;
            vertical-align: middle;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table .name-col {
            font-weight: 600;
            color: var(--text);
        }

        .data-table .mono {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            color: var(--muted);
            margin-top: 2px;
        }

        /* ── PROGRESS BAR ── */
        .prog-bar {
            height: 6px;
            background: #f1f5f9;
            border-radius: 100px;
            overflow: hidden;
        }

        .prog-fill {
            height: 100%;
            border-radius: 100px;
            transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ── STATUS PILLS ── */
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .pill-completed {
            background: var(--success-light);
            color: #065f46;
        }

        .pill-pending {
            background: var(--accent-light);
            color: #92400e;
        }

        .pill-confirmed {
            background: var(--info-light);
            color: #1e40af;
        }

        .pill-cancelled {
            background: var(--danger-light);
            color: #991b1b;
        }

        .pill-refunded {
            background: var(--purple-light);
            color: #5b21b6;
        }

        .pill-pending_payment {
            background: #fdf4ff;
            color: #86198f;
        }

        /* ── RATING STARS ── */
        .stars {
            color: var(--accent);
            font-size: 14px;
            letter-spacing: 1px;
        }

        /* ── TOP CLIENT ROW ── */
        .client-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f8fafc;
        }

        .client-row:last-child {
            border-bottom: none;
        }

        .client-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .client-info {
            flex: 1;
            min-width: 0;
        }

        .client-name {
            font-weight: 600;
            font-size: 13px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .client-visits {
            font-size: 11px;
            color: var(--muted);
        }

        .client-amount {
            font-weight: 700;
            font-size: 14px;
            color: var(--text);
            white-space: nowrap;
        }

        /* ── LEGEND DOT ── */
        .legend-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
        }

        /* ── SECTION DIVIDER ── */
        .section-label {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            margin-bottom: 16px;
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 36px;
            opacity: 0.3;
            margin-bottom: 10px;
            display: block;
        }

        .empty-state p {
            margin: 0;
            font-size: 14px;
            font-weight: 500;
        }

        /* ── TRANSACTION TABLE ── */
        .tx-table {
            width: 100%;
            border-collapse: collapse;
        }

        .tx-table thead th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--muted);
            padding: 10px 14px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }

        .tx-table thead th:first-child {
            border-radius: 8px 0 0 8px;
        }

        .tx-table thead th:last-child {
            border-radius: 0 8px 8px 0;
            text-align: right;
        }

        .tx-table tbody td {
            padding: 14px 14px;
            border-bottom: 1px solid #f8fafc;
            font-size: 13px;
            vertical-align: middle;
        }

        .tx-table tbody tr:last-child td {
            border-bottom: none;
        }

        .tx-table tbody tr:hover td {
            background: #fafbfc;
        }

        .tx-table td.amount-col {
            font-weight: 700;
            text-align: right;
        }

        .tx-table td.ref {
            font-family: monospace;
            font-size: 11px;
            color: var(--muted);
        }

        /* ── HEATMAP HOURS ── */
        .hour-bars {
            display: flex;
            gap: 3px;
            align-items: flex-end;
            height: 60px;
        }

        .hour-bar {
            flex: 1;
            border-radius: 3px 3px 0 0;
            background: var(--primary);
            min-height: 4px;
            transition: opacity 0.2s;
            cursor: default;
        }

        .hour-bar:hover {
            opacity: 0.7;
        }

        .hour-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 4px;
        }

        .hour-labels span {
            font-size: 10px;
            color: var(--muted);
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .kpi-grid {
                grid-template-columns: 1fr 1fr;
            }

            .card-body {
                padding: 18px;
            }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container analytics-page">

        <!-- Page Header -->
        <div class="page-header-bar">
            <div>
                <div class="breadcrumb-inline">
                    <a href="<?= BASE_URL ?>/provider/dashboard">Dashboard</a>
                    <span>›</span> Analytics
                </div>
                <h1>Business Analytics</h1>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                <!-- Download Dropdown -->
                <div style="position:relative;" id="reportDropdownWrap">
                    <button onclick="document.getElementById('reportMenu').classList.toggle('open');"
                        style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;background:var(--surface);border:1px solid var(--border);border-radius:10px;font-weight:600;font-size:13px;color:var(--text);cursor:pointer;box-shadow:var(--shadow-sm);">
                        <i class="fa fa-download" style="color:var(--primary);"></i>
                        Download Reports <i class="fa fa-chevron-down" style="font-size:10px;margin-left:2px;"></i>
                    </button>
                    <div id="reportMenu"
                        style="display:none;position:absolute;right:0;top:calc(100% + 8px);background:#fff;border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow-lg);min-width:230px;z-index:999;overflow:hidden;">
                        <div
                            style="padding:8px 14px;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);border-bottom:1px solid var(--border);">
                            <?= date('F Y') ?> Reports</div>
                        <a href="<?= BASE_URL ?>/provider/downloadReport/earnings"
                            style="display:flex;align-items:center;gap:12px;padding:12px 16px;text-decoration:none;color:var(--text);font-size:13px;font-weight:600;transition:background 0.15s;"
                            onmouseover="this.style.background='#f8fafc'"
                            onmouseout="this.style.background='transparent'">
                            <span
                                style="width:30px;height:30px;background:var(--success-light);border-radius:8px;display:flex;align-items:center;justify-content:center;"><i
                                    class="fa fa-wallet" style="color:var(--success);font-size:12px;"></i></span>
                            <div>
                                <div>Earnings Report</div>
                                <div style="font-size:10px;font-weight:500;color:var(--muted);">Revenue, refunds & net
                                    income</div>
                            </div>
                        </a>
                        <a href="<?= BASE_URL ?>/provider/downloadReport/appointments"
                            style="display:flex;align-items:center;gap:12px;padding:12px 16px;text-decoration:none;color:var(--text);font-size:13px;font-weight:600;transition:background 0.15s;"
                            onmouseover="this.style.background='#f8fafc'"
                            onmouseout="this.style.background='transparent'">
                            <span
                                style="width:30px;height:30px;background:var(--info-light);border-radius:8px;display:flex;align-items:center;justify-content:center;"><i
                                    class="fa fa-calendar-check" style="color:var(--info);font-size:12px;"></i></span>
                            <div>
                                <div>Appointments Report</div>
                                <div style="font-size:10px;font-weight:500;color:var(--muted);">All bookings with status
                                </div>
                            </div>
                        </a>
                        <a href="<?= BASE_URL ?>/provider/downloadReport/refunds"
                            style="display:flex;align-items:center;gap:12px;padding:12px 16px;text-decoration:none;color:var(--text);font-size:13px;font-weight:600;transition:background 0.15s;"
                            onmouseover="this.style.background='#f8fafc'"
                            onmouseout="this.style.background='transparent'">
                            <span
                                style="width:30px;height:30px;background:var(--danger-light);border-radius:8px;display:flex;align-items:center;justify-content:center;"><i
                                    class="fa fa-rotate-left" style="color:var(--danger);font-size:12px;"></i></span>
                            <div>
                                <div>Refunds Report</div>
                                <div style="font-size:10px;font-weight:500;color:var(--muted);">Refund transactions &
                                    policies</div>
                            </div>
                        </a>
                        <a href="<?= BASE_URL ?>/provider/downloadReport/performance"
                            style="display:flex;align-items:center;gap:12px;padding:12px 16px;text-decoration:none;color:var(--text);font-size:13px;font-weight:600;transition:background 0.15s;border-top:1px solid var(--border);"
                            onmouseover="this.style.background='#f8fafc'"
                            onmouseout="this.style.background='transparent'">
                            <span
                                style="width:30px;height:30px;background:var(--purple-light);border-radius:8px;display:flex;align-items:center;justify-content:center;"><i
                                    class="fa fa-chart-bar" style="color:var(--purple);font-size:12px;"></i></span>
                            <div>
                                <div>Service Performance</div>
                                <div style="font-size:10px;font-weight:500;color:var(--muted);">Per-service revenue &
                                    rates</div>
                            </div>
                        </a>

                        <div
                            style="padding:8px 14px;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
                            Other Reports</div>

                        <a href="<?= BASE_URL ?>/provider/downloadReportLegacy/today_agenda"
                            style="display:flex;align-items:center;gap:12px;padding:12px 16px;text-decoration:none;color:var(--text);font-size:13px;font-weight:600;transition:background 0.15s;"
                            onmouseover="this.style.background='#f8fafc'"
                            onmouseout="this.style.background='transparent'">
                            <span
                                style="width:30px;height:30px;background:#fef3c7;border-radius:8px;display:flex;align-items:center;justify-content:center;"><i
                                    class="fa fa-clock" style="color:#d97706;font-size:12px;"></i></span>
                            <div>
                                <div>Today's Agenda</div>
                                <div style="font-size:10px;font-weight:500;color:var(--muted);">Daily appointment list
                                </div>
                            </div>
                        </a>
                        <a href="<?= BASE_URL ?>/provider/downloadReportLegacy/services"
                            style="display:flex;align-items:center;gap:12px;padding:12px 16px;text-decoration:none;color:var(--text);font-size:13px;font-weight:600;transition:background 0.15s;"
                            onmouseover="this.style.background='#f8fafc'"
                            onmouseout="this.style.background='transparent'">
                            <span
                                style="width:30px;height:30px;background:#f1f5f9;border-radius:8px;display:flex;align-items:center;justify-content:center;"><i
                                    class="fa fa-list" style="color:#475569;font-size:12px;"></i></span>
                            <div>
                                <div>Services Catalog</div>
                                <div style="font-size:10px;font-weight:500;color:var(--muted);">Your full list of
                                    services</div>
                            </div>
                        </a>
                    </div>
                </div>
                <a href="<?= BASE_URL ?>/provider/dashboard"
                    style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;background:var(--primary);border:1px solid var(--primary);border-radius:10px;font-weight:600;font-size:13px;color:white;text-decoration:none;">
                    <i class="fa fa-arrow-left"></i> Dashboard
                </a>
            </div>
            <script>
                // Close dropdown when clicking outside
                document.addEventListener('click', function (e) {
                    const wrap = document.getElementById('reportDropdownWrap');
                    if (wrap && !wrap.contains(e.target)) {
                        const menu = document.getElementById('reportMenu');
                        if (menu) menu.classList.remove('open');
                    }
                });
                document.getElementById('reportMenu').addEventListener('transitionend', function () { });
                document.querySelectorAll('#reportMenu').forEach(el => {
                    el.style.setProperty('display', 'none');
                });
                // Toggle using class
                const style = document.createElement('style');
                style.textContent = '#reportMenu.open { display: block !important; }';
                document.head.appendChild(style);
            </script>
        </div>

        <!-- ═══════════════════════════════════════════════
         SECTION 1 — TOP KPI STRIP
    ═══════════════════════════════════════════════ -->
        <?php
        $currency = getSetting('currency') ?: '₹';
        $netEarnings = (float) ($stats['earnings'] ?? 0);
        $thisMonth = (float) ($stats['earnings_month'] ?? 0);
        $lastMonth = (float) ($stats['earnings_last_month'] ?? 0);
        $pipeline = (float) ($stats['pending_revenue'] ?? 0);
        $growth = (float) ($stats['growth'] ?? 0);
        $avgBooking = $total_completed > 0 ? ($netEarnings / $total_completed) : 0;
        ?>
        <div class="kpi-grid">
            <!-- Net Earnings -->
            <div class="kpi-card green">
                <div class="kpi-icon"><i class="fa fa-wallet"></i></div>
                <div class="kpi-label">Total Net Earnings</div>
                <div class="kpi-value"><?= $currency . number_format($netEarnings, 2) ?></div>
                <div class="kpi-sub">
                    <?php if ($growth > 0): ?>
                        <span class="badge-up">↑ <?= number_format($growth, 1) ?>%</span> vs last month
                    <?php elseif ($growth < 0): ?>
                        <span class="badge-down">↓ <?= number_format(abs($growth), 1) ?>%</span> vs last month
                    <?php else: ?>
                        <span class="badge-flat">—</span> no change
                    <?php endif; ?>
                </div>
            </div>

            <!-- This Month -->
            <div class="kpi-card teal">
                <div class="kpi-icon"><i class="fa fa-calendar-check"></i></div>
                <div class="kpi-label">This Month</div>
                <div class="kpi-value"><?= $currency . number_format($thisMonth, 2) ?></div>
                <div class="kpi-sub">
                    <span style="color:var(--muted);">Last month:</span> <?= $currency . number_format($lastMonth, 2) ?>
                </div>
            </div>

            <!-- Total Bookings -->
            <div class="kpi-card purple">
                <div class="kpi-icon"><i class="fa fa-calendar-days"></i></div>
                <div class="kpi-label">Total Bookings</div>
                <div class="kpi-value"><?= (string)$total_bookings ?></div>
                <div class="kpi-sub">
                    <span class="badge-up"><?= (string)$total_completed ?> completed</span>
                    <span class="badge-down"><?= (string)$total_cancelled ?> cancelled</span>
                </div>
            </div>

            <!-- Total Refunds -->
            <div class="kpi-card red">
                <div class="kpi-icon"><i class="fa fa-rotate-left"></i></div>
                <div class="kpi-label">Total Refunded</div>
                <div class="kpi-value"><?= $currency . number_format($total_refunded, 2) ?></div>
                <div class="kpi-sub">
                    <?php $cRate = $total_bookings > 0 ? round(($total_cancelled / $total_bookings) * 100, 1) : 0; ?>
                    <?= (string)$cancellation_rate ?>% cancellation rate
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════
         SECTION 2 — REVENUE TREND + STATUS PIE
    ═══════════════════════════════════════════════ -->
        <div class="grid-2-1">
            <!-- Revenue & Bookings Line Chart -->
            <div class="card">
                <div class="card-body">
                    <div class="card-header-area">
                        <h3 class="card-title">
                            <span class="icon" style="background:var(--primary-light);color:var(--primary);">
                                <i class="fa fa-chart-area"></i>
                            </span>
                            Revenue & Booking Trend
                        </h3>
                        <div
                            style="display:flex;gap:16px;font-size:12px;font-weight:600;color:var(--muted);align-items:center;">
                            <span><span class="legend-dot" style="background:#3b7d7a;"></span>Revenue</span>
                            <span><span class="legend-dot" style="background:#f59e0b;"></span>Bookings</span>
                        </div>
                    </div>
                    <?php if (!empty($monthly_analysis)): ?>
                        <div class="chart-wrap" style="height:300px;">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fa fa-chart-area"></i>
                            <p>No data yet. Complete your first bookings to see trends.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Booking Status Distribution -->
            <div class="card">
                <div class="card-body">
                    <div class="card-header-area">
                        <h3 class="card-title">
                            <span class="icon" style="background:var(--info-light);color:var(--info);">
                                <i class="fa fa-chart-pie"></i>
                            </span>
                            Booking Outcomes
                        </h3>
                    </div>
                    <?php
                    $statusCompleted = $status_dist['completed'] ?? 0;
                    $statusCancelled = $status_dist['cancelled'] ?? 0;
                    $statusPending = ($status_dist['pending'] ?? 0) + ($status_dist['confirmed'] ?? 0);
                    $statusOther = $total_bookings - $statusCompleted - $statusCancelled - $statusPending;
                    ?>
                    <?php if ($total_bookings > 0): ?>
                        <div class="chart-wrap" style="height:200px;">
                            <canvas id="statusPieChart"></canvas>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:20px;">
                            <div style="text-align:center;padding:10px;background:#f8fafc;border-radius:10px;">
                                <div style="font-size:20px;font-weight:800;color:var(--success);"><?= $statusCompleted ?>
                                </div>
                                <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;">
                                    Completed</div>
                            </div>
                            <div style="text-align:center;padding:10px;background:#f8fafc;border-radius:10px;">
                                <div style="font-size:20px;font-weight:800;color:var(--danger);"><?= $statusCancelled ?>
                                </div>
                                <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;">
                                    Cancelled</div>
                            </div>
                            <div style="text-align:center;padding:10px;background:#f8fafc;border-radius:10px;">
                                <div style="font-size:20px;font-weight:800;color:var(--info);"><?= $statusPending ?></div>
                                <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;">
                                    Pending</div>
                            </div>
                            <div style="text-align:center;padding:10px;background:#f8fafc;border-radius:10px;">
                                <div style="font-size:20px;font-weight:800;color:var(--muted);"><?= max(0, $statusOther) ?>
                                </div>
                                <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;">
                                    Other</div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="empty-state"><i class="fa fa-chart-pie"></i>
                            <p>No bookings yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════
         SECTION 3 — SERVICE PERFORMANCE + TOP CLIENTS
    ═══════════════════════════════════════════════ -->
        <div class="grid-2-1">
            <!-- Service Performance -->
            <div class="card">
                <div class="card-body">
                    <div class="card-header-area">
                        <h3 class="card-title">
                            <span class="icon" style="background:var(--primary-light);color:var(--primary);">
                                <i class="fa fa-list-check"></i>
                            </span>
                            Service Performance
                        </h3>
                        <span style="font-size:12px;font-weight:600;color:var(--muted);">
                            <?= count($service_stats) ?> services
                        </span>
                    </div>
                    <?php if (!empty($service_stats)): ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Service</th>
                                    <th>Bookings</th>
                                    <th>Success Rate</th>
                                    <th style="text-align:right;">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $maxRevenue = max(array_column($service_stats, 'total_revenue') ?: [1]);
                                foreach ($service_stats as $svc):
                                    $rate = $svc['total_bookings'] > 0 ? round(($svc['completed_bookings'] / $svc['total_bookings']) * 100) : 0;
                                    $revPct = $maxRevenue > 0 ? round(($svc['total_revenue'] / $maxRevenue) * 100) : 0;
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="name-col"><?= htmlspecialchars($svc['service_name']) ?></div>
                                            <div style="font-size:11px;color:var(--muted);margin-top:2px;">
                                                Avg <?= $currency . number_format($svc['avg_price'] ?? 0, 2) ?>
                                            </div>
                                        </td>
                                        <td style="font-weight:700;"><?= (int) $svc['total_bookings'] ?></td>
                                        <td style="min-width:120px;">
                                            <div style="display:flex;align-items:center;gap:8px;">
                                                <div class="prog-bar" style="flex:1;">
                                                    <div class="prog-fill"
                                                        style="width:<?= $rate ?>%;background:<?= $rate >= 70 ? 'var(--success)' : ($rate >= 40 ? 'var(--accent)' : 'var(--danger)') ?>;">
                                                    </div>
                                                </div>
                                                <span
                                                    style="font-size:12px;font-weight:700;color:<?= $rate >= 70 ? 'var(--success)' : ($rate >= 40 ? 'var(--accent)' : 'var(--danger)') ?>;"><?= $rate ?>%</span>
                                            </div>
                                        </td>
                                        <td style="text-align:right;font-weight:700;color:var(--primary);">
                                            <?= $currency . number_format($svc['total_revenue'] ?? 0, 2) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state"><i class="fa fa-list-check"></i>
                            <p>No service data yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Top Clients + Revenue Distribution -->
            <div style="display:flex;flex-direction:column;gap:24px;">

                <!-- Top Clients -->
                <div class="card">
                    <div class="card-body">
                        <div class="card-header-area" style="margin-bottom:16px;">
                            <h3 class="card-title">
                                <span class="icon" style="background:var(--purple-light);color:var(--purple);">
                                    <i class="fa fa-users"></i>
                                </span>
                                Top Clients
                            </h3>
                        </div>
                        <?php if (!empty($top_clients)): ?>
                            <?php foreach ($top_clients as $idx => $client): ?>
                                <div class="client-row">
                                    <div class="client-avatar"><?= strtoupper(substr($client['full_name'], 0, 1)) ?></div>
                                    <div class="client-info">
                                        <div class="client-name"><?= htmlspecialchars($client['full_name']) ?></div>
                                        <div class="client-visits"><?= $client['visit_count'] ?>
                                            visit<?= $client['visit_count'] != 1 ? 's' : '' ?></div>
                                    </div>
                                    <div class="client-amount"><?= $currency . number_format($client['total_spent'], 2) ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state" style="padding:20px;">
                                <i class="fa fa-users"></i>
                                <p>No client data yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Revenue by Service (Doughnut) -->
                <?php if (!empty($service_stats)): ?>
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title" style="margin-bottom:20px;">
                                <span class="icon" style="background:var(--accent-light);color:var(--accent);">
                                    <i class="fa fa-chart-donut"></i>
                                </span>
                                Revenue Split
                            </h3>
                            <div class="chart-wrap" style="height:200px;">
                                <canvas id="revenueSplitChart"></canvas>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════
         SECTION 4 — DAY OF WEEK + PEAK HOURS
    ═══════════════════════════════════════════════ -->
        <div class="grid-1-1">
            <!-- Day of Week Bar Chart -->
            <div class="card">
                <div class="card-body">
                    <div class="card-header-area">
                        <h3 class="card-title">
                            <span class="icon" style="background:var(--info-light);color:var(--info);">
                                <i class="fa fa-calendar-week"></i>
                            </span>
                            Busiest Days of the Week
                        </h3>
                    </div>
                    <div class="chart-wrap" style="height:220px;">
                        <canvas id="dowChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Peak Hours Heatmap-style Bar Chart -->
            <div class="card">
                <div class="card-body">
                    <div class="card-header-area">
                        <h3 class="card-title">
                            <span class="icon" style="background:var(--primary-light);color:var(--primary);">
                                <i class="fa fa-clock"></i>
                            </span>
                            Booking Activity by Hour
                        </h3>
                    </div>
                    <div class="chart-wrap" style="height:220px;">
                        <canvas id="peakChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════
         SECTION 5 — TRANSACTION LEDGER
    ═══════════════════════════════════════════════ -->
        <div class="card">
            <div class="card-body">
                <div class="card-header-area">
                    <h3 class="card-title">
                        <span class="icon" style="background:var(--success-light);color:var(--success);">
                            <i class="fa fa-receipt"></i>
                        </span>
                        Transaction Ledger
                    </h3>
                    <a href="<?= BASE_URL ?>/provider/downloadReport/earnings"
                        style="font-size:12px;font-weight:700;color:var(--primary);text-decoration:none;display:inline-flex;align-items:center;gap:5px;">
                        <i class="fa fa-download"></i> Download Earnings PDF
                    </a>
                </div>

                <?php if (!empty($recent_payments)): ?>
                    <div style="overflow-x:auto;">
                        <table class="tx-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Client</th>
                                    <th>Service</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th style="text-align:right;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_payments as $p):
                                    $pStatus = ($p['payment_status'] ?? $p['status']) ?: 'pending';
                                    $isRefund = $pStatus === 'refunded';
                                    $displayAmt = $isRefund
                                        ? ('-' . $currency . number_format($p['refund_amount'], 2))
                                        : ($currency . number_format($p['amount'], 2));
                                    $amtColor = $isRefund ? 'var(--danger)' : 'var(--text)';
                                    ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight:600;"><?= date('M d, Y', strtotime($p['created_at'])) ?>
                                            </div>
                                            <div class="ref"><?= date('h:i A', strtotime($p['created_at'])) ?></div>
                                        </td>
                                        <td style="font-weight:600;"><?= htmlspecialchars($p['customer_name']) ?></td>
                                        <td style="color:var(--muted);"><?= htmlspecialchars($p['service_name']) ?></td>
                                        <td>
                                            <span class="pill pill-<?= strtolower($p['payment_type'] ?? 'advance') ?>">
                                                <?= ucfirst($p['payment_type'] ?? 'Advance') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="pill pill-<?= $pStatus ?>">
                                                <?= strtoupper($pStatus) ?>
                                            </span>
                                        </td>
                                        <td class="amount-col" style="color:<?= $amtColor ?>;">
                                            <?= $displayAmt ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa fa-receipt"></i>
                        <p>No transactions recorded yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div><!-- /.container -->

    <!-- ════════════════════════════════════════
     JAVASCRIPT — ALL CHARTS
════════════════════════════════════════ -->
    <script>
        // ── PHP data → JS ───────────────────────────────────────────────
        const monthlyData = <?= json_encode(array_values($monthly_analysis)) ?>;
        const serviceData = <?= json_encode(array_values($service_stats)) ?>;
        const peakHours = <?= json_encode($peak_hours) ?>;
        const dowData = <?= json_encode(array_values($days_of_week)) ?>;
        const dowLabels = <?= json_encode(array_keys($days_of_week)) ?>;
        const statusData = {
            completed: <?= (int) ($status_dist['completed'] ?? 0) ?>,
            pending: <?= (int) (($status_dist['pending'] ?? 0) + ($status_dist['confirmed'] ?? 0)) ?>,
            cancelled: <?= (int) ($status_dist['cancelled'] ?? 0) ?>,
            other: <?= max(0, $total_bookings - ($status_dist['completed'] ?? 0) - ($status_dist['cancelled'] ?? 0) - ($status_dist['pending'] ?? 0) - ($status_dist['confirmed'] ?? 0)) ?>,
        };

        // ── Chart Defaults ───────────────────────────────────────────────
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#64748b';

        // ── Helpers ──────────────────────────────────────────────────────
        function makeGradient(ctx, color1, color2) {
            const g = ctx.createLinearGradient(0, 0, 0, 300);
            g.addColorStop(0, color1);
            g.addColorStop(1, color2);
            return g;
        }

        // ─────────────────────────────────────────
        // 1. REVENUE & BOOKING LINE CHART
        // ─────────────────────────────────────────
        if (monthlyData.length) {
            const rCtx = document.getElementById('revenueChart').getContext('2d');
            const revGrad = makeGradient(rCtx, 'rgba(59,125,122,0.35)', 'rgba(59,125,122,0)');

            new Chart(rCtx, {
                type: 'line',
                data: {
                    labels: monthlyData.map(m => m.month_label),
                    datasets: [
                        {
                            label: 'Revenue',
                            data: monthlyData.map(m => parseFloat(m.revenue) || 0),
                            borderColor: '#3b7d7a',
                            backgroundColor: revGrad,
                            borderWidth: 3,
                            fill: true,
                            tension: 0.45,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#3b7d7a',
                            pointBorderWidth: 2.5,
                            pointRadius: 5,
                            pointHoverRadius: 8,
                            yAxisID: 'y',
                        },
                        {
                            label: 'Bookings',
                            data: monthlyData.map(m => parseInt(m.volume) || 0),
                            borderColor: '#f59e0b',
                            backgroundColor: 'transparent',
                            borderWidth: 2.5,
                            borderDash: [6, 4],
                            fill: false,
                            tension: 0.45,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#f59e0b',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 7,
                            yAxisID: 'y1',
                        }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 14,
                            titleFont: { size: 13, weight: '700' },
                            bodyFont: { size: 12 },
                            cornerRadius: 12,
                            callbacks: {
                                label: ctx => {
                                    if (ctx.datasetIndex === 0) return ' Revenue: <?= $currency ?>' + ctx.parsed.y.toLocaleString('en-IN', { minimumFractionDigits: 2 });
                                    return ' Bookings: ' + ctx.parsed.y;
                                }
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, position: 'left', grid: { color: '#f1f5f9' }, ticks: { callback: v => '<?= $currency ?>' + v } },
                        y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { color: '#f59e0b', font: { weight: '700' } } },
                        x: { grid: { display: false }, ticks: { font: { weight: '600' } } }
                    }
                }
            });
        }

        // ─────────────────────────────────────────
        // 2. STATUS PIE CHART
        // ─────────────────────────────────────────
        (function () {
            const el = document.getElementById('statusPieChart');
            if (!el) return;
            new Chart(el.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Completed', 'Active/Pending', 'Cancelled', 'Other'],
                    datasets: [{
                        data: [statusData.completed, statusData.pending, statusData.cancelled, statusData.other],
                        backgroundColor: ['#10b981', '#3b82f6', '#ef4444', '#cbd5e1'],
                        borderWidth: 3,
                        borderColor: '#fff',
                        hoverOffset: 12,
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a', padding: 12, cornerRadius: 10,
                            callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.raw }
                        }
                    }
                }
            });
        })();

        // ─────────────────────────────────────────
        // 3. REVENUE SPLIT DOUGHNUT
        // ─────────────────────────────────────────
        (function () {
            const el = document.getElementById('revenueSplitChart');
            if (!el || !serviceData.length) return;
            const colors = ['#3b7d7a', '#f59e0b', '#3b82f6', '#10b981', '#ef4444', '#8b5cf6', '#06b6d4'];
            new Chart(el.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: serviceData.map(s => s.service_name),
                    datasets: [{
                        data: serviceData.map(s => parseFloat(s.total_revenue) || 0),
                        backgroundColor: colors,
                        borderWidth: 3, borderColor: '#fff',
                        hoverOffset: 10,
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true, font: { size: 11, weight: '600' }, boxWidth: 8 } },
                        tooltip: {
                            backgroundColor: '#0f172a', padding: 12, cornerRadius: 10,
                            callbacks: { label: ctx => ' ' + ctx.label + ': <?= $currency ?>' + parseFloat(ctx.raw).toFixed(2) }
                        }
                    }
                }
            });
        })();

        // ─────────────────────────────────────────
        // 4. DAY OF WEEK BAR CHART
        // ─────────────────────────────────────────
        (function () {
            const el = document.getElementById('dowChart');
            if (!el) return;
            new Chart(el.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: dowLabels.map(d => d.substring(0, 3)),
                    datasets: [{
                        label: 'Completed Bookings',
                        data: dowData,
                        backgroundColor: ctx => {
                            const max = Math.max(...dowData);
                            return dowData[ctx.dataIndex] === max ? '#3b7d7a' : 'rgba(59,125,122,0.25)';
                        },
                        borderRadius: 8,
                        barThickness: 30,
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { backgroundColor: '#0f172a', cornerRadius: 10, padding: 10 }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0, font: { weight: '600' } } },
                        x: { grid: { display: false }, ticks: { font: { weight: '700' } } }
                    }
                }
            });
        })();

        // ─────────────────────────────────────────
        // 5. PEAK HOURS CHART
        // ─────────────────────────────────────────
        (function () {
            const el = document.getElementById('peakChart');
            if (!el) return;
            const labels = Array.from({ length: 24 }, (_, i) => {
                const h = i % 12 || 12;
                return h + (i < 12 ? 'am' : 'pm');
            });
            const maxVal = Math.max(...peakHours, 1);
            new Chart(el.getContext('2d'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Bookings',
                        data: peakHours,
                        backgroundColor: peakHours.map(v => {
                            const intensity = v / maxVal;
                            return `rgba(59, 125, 122, ${Math.max(0.12, intensity)})`;
                        }),
                        borderRadius: 5,
                        barThickness: 14,
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a', cornerRadius: 10, padding: 10,
                            callbacks: { title: ctx => ctx[0].label + ':00', label: ctx => ' ' + ctx.raw + ' bookings' }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, display: false },
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { size: 9, weight: '600' },
                                maxTicksLimit: 12,
                                callback: (_, i) => labels[i]
                            }
                        }
                    }
                }
            });
        })();
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>

</html>