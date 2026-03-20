<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($customer['full_name']) ?> - Customer Profile | Admin</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #10b981;
            /* Premium Emerald for Customers */
            --primary-dark: #059669;
            --primary-light: #ecfdf5;
            --secondary: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --background: #f8fafc;
            --surface: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --gradient: linear-gradient(135deg, #10b981 0%, #064e3b 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background);
            color: var(--text-main);
            padding-bottom: 50px;
        }

        .container {
            margin-top: 30px;
            max-width: 1200px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 25px;
            transition: all 0.2s;
        }

        .back-link:hover {
            color: var(--primary-dark);
            transform: translateX(-5px);
        }

        /* Premium Sectioned Header (Like Provider) */
        .profile-header {
            background: var(--surface);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 30px;
            position: relative;
            overflow: hidden;
        }

        .profile-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 100%;
            background: linear-gradient(225deg, rgba(16, 185, 129, 0.05) 0%, rgba(16, 185, 129, 0) 100%);
            z-index: 0;
        }

        .avatar-circle {
            width: 100px;
            height: 100px;
            background: var(--gradient);
            color: white;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: 800;
            z-index: 1;
            overflow: hidden;
        }

        .avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .header-content {
            flex-grow: 1;
            z-index: 1;
        }

        .header-content h1 {
            margin: 0;
            font-weight: 800;
            font-size: 32px;
            letter-spacing: -0.025em;
            color: var(--text-main);
        }

        .header-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 15px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
        }

        .meta-item i {
            color: var(--primary);
        }

        /* Navigation Tabs */
        .nav-custom {
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 30px;
            display: flex;
            gap: 30px;
        }

        .nav-custom a {
            padding: 15px 5px;
            color: var(--text-muted);
            font-weight: 600;
            text-decoration: none;
            position: relative;
            transition: all 0.2s;
            cursor: pointer;
        }

        .nav-custom a:hover,
        .nav-custom a.active {
            color: var(--primary);
        }

        .nav-custom a.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary);
            border-radius: 3px 3px 0 0;
        }

        /* Card System */
        .card {
            background: var(--surface);
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .card-title {
            font-weight: 700;
            font-size: 16px;
            color: var(--text-main);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Stats Row */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--surface);
            padding: 24px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            border-left: 4px solid var(--primary);
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .stat-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--secondary);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-main);
        }

        .stat-footer {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 10px;
        }

        /* Detail Items */
        .info-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 40px;
        }

        .info-group {
            margin-bottom: 25px;
        }

        .info-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-main);
            line-height: 1.6;
        }

        /* Booking Timeline */
        .booking-item {
            background: var(--surface);
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s;
        }

        .booking-item:hover {
            border-color: var(--primary);
            transform: translateX(5px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .service-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .service-avatar {
            width: 48px;
            height: 48px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .service-details h4 {
            margin: 0;
            font-weight: 700;
            font-size: 16px;
            color: var(--text-main);
        }

        .prov-link {
            color: var(--secondary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            margin-top: 4px;
            display: inline-block;
        }

        .prov-link:hover {
            color: var(--primary);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 100px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .status-completed {
            background: #ecfdf5;
            color: #059669;
        }

        .status-cancelled {
            background: #fff1f2;
            color: #e11d48;
        }

        .status-confirmed {
            background: #eff6ff;
            color: #2563eb;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.4s easeOut forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Actions Bar */
        .header-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 1;
        }

        .btn-action {
            padding: 12px 24px;
            border-radius: 14px;
            font-weight: 700;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none !important;
        }

        @media (max-width: 991px) {

            .stat-grid,
            .info-grid {
                grid-template-columns: 1fr;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .booking-item {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <a href="<?= BASE_URL ?>/admin/users" class="back-link">
            <i class="fa fa-arrow-left"></i> Back to User
        </a>

        <!-- Perfected Header (Sections Style like Provider) -->
        <div class="profile-header">
            <div class="avatar-circle">
                <?php if (!empty($customer['avatar'])): ?>
                    <img src="<?= BASE_URL ?>/<?= htmlspecialchars($customer['avatar']) ?>" alt="Avatar">
                <?php else: ?>
                    <?= strtoupper(substr($customer['full_name'], 0, 1)) ?>
                <?php endif; ?>
            </div>
            <div class="header-content">
                <div style="display:flex; align-items:center; gap:15px; flex-wrap:wrap;">
                    <h1><?= htmlspecialchars($customer['full_name']) ?></h1>
                    <span class="label <?= $customer['status'] == 'active' ? 'label-success' : 'label-danger' ?>"
                        style="border-radius:100px; padding:6px 16px; font-weight:700; background: var(--primary-light); color: var(--primary-dark);">
                        <?= strtoupper($customer['status']) ?>
                    </span>
                </div>
                <div class="header-meta">
                    <div class="meta-item"><i class="fa fa-envelope"></i> <?= htmlspecialchars($customer['email']) ?>
                    </div>
                    <div class="meta-item"><i class="fa fa-phone"></i>
                        <?= htmlspecialchars($customer['phone'] ?: 'N/A') ?></div>
                    <div class="meta-item"><i class="fa fa-calendar-check"></i> Customer Since
                        <?= date('M Y', strtotime($customer['created_at'])) ?>
                    </div>
                </div>
            </div>
            <div class="header-actions">
                <a href="<?= BASE_URL ?>/admin/toggleUserStatus/<?= $customer['id'] ?>/<?= $customer['status'] ?>"
                    class="btn-action <?= $customer['status'] == 'active' ? 'btn-danger' : 'btn-success' ?>"
                    style="color: white; background: <?= $customer['status'] == 'active' ? 'var(--danger)' : 'var(--success)' ?>;">
                    <i class="fa <?= $customer['status'] == 'active' ? 'fa-user-slash' : 'fa-check-circle' ?>"></i>
                    <?= $customer['status'] == 'active' ? 'Suspend Account' : 'Reactivate User' ?>
                </a>
            </div>
        </div>

        <!-- Section Navigation Tabs -->
        <div class="nav-custom">
            <a onclick="showTab('info')" id="tab-info" class="<?= (!isset($_GET['page'])) ? 'active' : '' ?>">Info &
                Overview</a>
            <a onclick="showTab('bookings')" id="tab-bookings"
                class="<?= (isset($_GET['page'])) ? 'active' : '' ?>">Appointment History (<?= (string)$totalBookings ?>)</a>
        </div>

        <!-- DOssier SECTION -->
        <div id="section-info" class="tab-content <?= (!isset($_GET['page'])) ? 'active' : '' ?>">
            <div class="stat-grid">
                <div class="stat-card">
                    <div class="stat-label">Platform Contribution</div>
                    <div class="stat-value">
                        <?= getSetting('currency') ?: '₹' ?><?= number_format($stats['total_spent'] ?? 0, 2) ?>
                    </div>
                    <div class="stat-footer">From <?= $stats['total_bookings'] ?? 0 ?> Completed services</div>
                </div>
                <div class="stat-card" style="border-left-color: var(--warning);">
                    <div class="stat-label">Top Provider</div>
                    <div class="stat-value" style="font-size: 18px; margin-top: 5px;">
                        <?= $favProvider ? htmlspecialchars($favProvider['business_name']) : 'New Client' ?>
                    </div>
                    <div class="stat-footer">
                        <?= $favProvider ? $favProvider['count'] . ' interactions recorded' : 'Building history...' ?>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-title"><i class="fa fa-info-circle text-primary"></i> Personal Info & Communications
                </div>
                <div class="info-grid">
                    <div>
                        <div class="info-group">
                            <div class="info-label">Full Residential Address</div>
                            <div class="info-value">
                                <?= !empty($customer['address']) ? htmlspecialchars($customer['address']) : 'Residential address not filed.' ?><br>
                                <?= htmlspecialchars($customer['city'] ?? '') ?>
                                <?= htmlspecialchars($customer['pincode'] ?? '') ?>
                            </div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Identity</div>
                            <div class="info-value">
                                <span
                                    style="display:inline-block; padding: 6px 12px; background: var(--background); border-radius: 8px;">
                                    <i class="fa fa-venus-mars" style="color:var(--primary)"></i>
                                    <?= ucfirst($customer['gender'] ?: 'Not Specified') ?>
                                </span>
                                <span
                                    style="display:inline-block; padding: 6px 12px; background: var(--background); border-radius: 8px; margin-left:10px;">
                                    <i class="fa fa-calendar-alt" style="color:var(--primary)"></i>
                                    <?= $customer['age'] ?: '--' ?> Years Old
                                </span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="info-group">
                            <div class="info-label">Direct Communication</div>
                            <div class="info-value">
                                <div style="margin-bottom:12px; display:flex; align-items:center; gap:10px;">
                                    <div
                                        style="width:36px; height:36px; border-radius:10px; background:var(--primary-light); display:flex; align-items:center; justify-content:center; color:var(--primary);">
                                        <i class="fa fa-envelope"></i>
                                    </div>
                                    <?= htmlspecialchars($customer['email']) ?>
                                </div>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div
                                        style="width:36px; height:36px; border-radius:10px; background:var(--primary-light); display:flex; align-items:center; justify-content:center; color:var(--primary);">
                                        <i class="fa fa-phone"></i>
                                    </div>
                                    <?= htmlspecialchars($customer['phone'] ?: 'No phone number linked') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BOOKINGS SECTION -->
        <div id="section-bookings" class="tab-content <?= (isset($_GET['page'])) ? 'active' : '' ?>">
            <div class="card">
                <div class="card-title" style="margin-bottom:30px;"><i class="fa fa-history text-primary"></i>
                    Appointment History</div>

                <?php if (!empty($bookings)): ?>
                    <div id="booking-repository">
                        <?php foreach ($bookings as $b): ?>
                            <div class="booking-item">
                                <div class="service-info">
                                    <div class="service-avatar"><i class="fa fa-check-double"></i></div>
                                    <div class="service-details">
                                        <h4><?= htmlspecialchars($b['service_name']) ?></h4>
                                        <a href="<?= BASE_URL ?>/admin/providerProfile/<?= $b['prov_id'] ?>" class="prov-link">
                                            <i class="fa fa-shop"></i> <?= htmlspecialchars($b['provider_name']) ?>
                                        </a>
                                    </div>
                                </div>

                                <div style="display:flex; gap:40px; align-items:center;">
                                    <div style="text-align:right;">
                                        <div style="font-size:14px; font-weight:700; color:var(--text-main);">
                                            <?= date('D, M d Y', strtotime($b['appointment_date'])) ?>
                                        </div>
                                        <div style="font-size:12px; color:var(--text-muted); font-weight:500;">
                                            <?= date('h:i A', strtotime($b['start_time'])) ?>
                                        </div>
                                    </div>
                                    <span class="status-badge status-<?= $b['status'] ?>"><?= $b['status'] ?></span>
                                    <div
                                        style="font-size: 24px; font-weight: 800; min-width: 120px; text-align: right; letter-spacing: -0.05em;">
                                        <span
                                            style="font-size: 14px; color: var(--text-muted); font-weight: 600; vertical-align: middle;">₹</span><?= number_format($b['amount'], 2) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="pagination-container">
                            <ul class="pagination">
                                <?php if ($currentPage > 1): ?>
                                    <li><a href="?page=<?= $currentPage - 1 ?>">&laquo; Previous</a></li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="<?= $i == $currentPage ? 'active' : '' ?>">
                                        <a href="?page=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($currentPage < $totalPages): ?>
                                    <li><a href="?page=<?= $currentPage + 1 ?>">Next &raquo;</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div style="text-align: center; padding: 100px 20px;">
                        <i class="fa fa-calendar-xmark" style="font-size: 80px; color: #f1f5f9; margin-bottom: 25px;"></i>
                        <h3 style="font-weight: 800; color: var(--text-muted); margin-bottom: 10px;">Info Empty</h3>
                        <p style="color: var(--text-muted); font-size: 16px;">This customer hasn't generated any transaction
                            history yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabId) {
            document.querySelectorAll('.nav-custom a').forEach(a => a.classList.remove('active'));
            document.getElementById('tab-' + tabId).classList.add('active');

            document.querySelectorAll('.tab-content').forEach(div => div.classList.remove('active'));
            document.getElementById('section-' + tabId).classList.add('active');

            if (tabId === 'info') {
                window.history.pushState(null, null, window.location.pathname);
            }
        }
    </script>
</body>

</html>