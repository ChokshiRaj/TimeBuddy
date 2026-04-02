<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= htmlspecialchars($provider['business_name']) ?> - Provider Profile | Admin
    </title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --secondary: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --background: #f8fafc;
            --surface: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background);
            color: var(--text-main);
            padding-bottom: 50px;
        }

        .profile-container {
            margin-top: 30px;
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

        /* Profile Header Card */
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
            background: linear-gradient(225deg, rgba(79, 70, 229, 0.05) 0%, rgba(79, 70, 229, 0) 100%);
            z-index: 0;
        }

        .avatar-circle {
            width: 100px;
            height: 100px;
            background: var(--primary);
            color: white;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: 800;
            z-index: 1;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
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

        .header-content p {
            margin: 5px 0 0;
            color: var(--text-muted);
            font-size: 16px;
            font-weight: 500;
        }

        .badge-status {
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-active {
            background: #ecfdf5;
            color: #059669;
        }

        .badge-suspended {
            background: #fff1f2;
            color: #e11d48;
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
            width: 16px;
        }

        .header-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 1;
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
            transition: color 0.2s;
            cursor: pointer;
        }

        .nav-custom a:hover {
            color: var(--primary);
        }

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

        /* Hide Scrollbar */
        .nav-custom::-webkit-scrollbar {
            display: none;
        }

        .nav-custom {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Main Layout */
        .main-content {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .side-panel {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .card {
            background: var(--surface);
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .card-title {
            font-weight: 700;
            font-size: 16px;
            color: var(--text-main);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-item {
            margin-bottom: 15px;
        }

        .info-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 5px;
            display: block;
        }

        /* Review Styles */
        .review-card {
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
        }
        .review-card:last-child { border-bottom: none; }
        .star-rating { color: #f59e0b; font-size: 12px; }
        .review-date { font-size: 11px; color: var(--text-muted); float: right; }
        .review-text { font-size: 13px; color: #475569; margin-top: 8px; line-height: 1.5; }
        
        /* Schedule Styles */
        .schedule-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 8px;
            background: #f8fafc;
        }
        .schedule-day { font-weight: 700; text-transform: capitalize; color: var(--text-main); }
        .schedule-time { font-weight: 600; color: var(--primary); font-size: 13px; }
        .day-off { color: var(--danger); font-size: 12px; font-weight: 700; }

        /* Performance Bar */
        .perf-bar {
            height: 10px;
            background: #e2e8f0;
            border-radius: 5px;
            overflow: hidden;
            margin: 10px 0;
        }
        .perf-fill { height: 100%; border-radius: 5px; }
            text-transform: uppercase;
            letter-spacing: 0.1em;
            display: block;
            margin-bottom: 4px;
        }

        .info-value {
            font-weight: 600;
            font-size: 14px;
            color: var(--text-main);
            word-break: break-all;
        }

        /* Social Links */
        .social-links {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .social-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #f1f5f9;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .social-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        /* Tabs Content */
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Services Styling */
        .service-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .service-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s;
        }

        .service-card:hover {
            transform: scale(1.01);
            border-color: var(--primary);
            cursor: pointer;
            text-decoration: none;
        }

        .service-name {
            font-weight: 700;
            font-size: 16px;
            color: var(--text-main);
        }

        .service-meta {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .service-price {
            font-weight: 800;
            font-size: 18px;
            color: var(--success);
        }

        /* Description/Policy Styling */
        .content-well {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 25px;
            font-size: 15px;
            line-height: 1.6;
            color: #475569;
            white-space: pre-line;
        }

        .document-view {
            max-height: 500px;
            overflow-y: auto;
            background: #fcfcfc;
            border: 1px solid #e2e8f0;
            padding: 30px;
            border-radius: 16px;
            border-top: 5px solid var(--primary);
        }

        .legal-rendered-content {
            font-family: 'Inter', sans-serif;
            color: #444;
            line-height: 1.7;
            font-size: 14px;
        }

        /* Hide MS Word junk */
        .legal-rendered-content [style*="mso-"], 
        .legal-rendered-content o\:p,
        .legal-rendered-content .MsoNormal {
            font-family: inherit !important;
            margin: inherit !important;
        }

        .legal-rendered-content h1, 
        .legal-rendered-content h2, 
        .legal-rendered-content h3 {
            color: var(--text-main);
            font-weight: 700;
            margin-top: 25px;
            margin-bottom: 12px;
        }

        .legal-rendered-content b, 
        .legal-rendered-content strong {
            font-weight: 800;
            color: var(--text-main);
        }

        .legal-rendered-content p { margin-bottom: 15px; }

        .legal-rendered-content ul, 
        .legal-rendered-content ol {
            padding-left: 20px;
            margin-bottom: 20px;
        }

        .legal-rendered-content li { margin-bottom: 8px; }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 40px;
            margin-bottom: 15px;
            opacity: 0.3;
        }

        /* Settings Grid */
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .setting-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
        }

        .setting-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
        }

        .setting-value {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-main);
        }

        .btn-custom {
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: none;
            text-decoration: none;
        }

        .btn-suspend {
            background: #fff1f2;
            color: #e11d48;
        }

        .btn-suspend:hover {
            background: #e11d48;
            color: white;
            box-shadow: 0 4px 12px rgba(225, 29, 72, 0.2);
        }

        .btn-reactivate {
            background: #ecfdf5;
            color: #059669;
        }

        .btn-reactivate:hover {
            background: #059669;
            color: white;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.2);
        }

        /* Responsiveness */
        @media (max-width: 991px) {
            .main-content {
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
                padding: 30px 20px;
            }

            .avatar-circle {
                margin: 0 auto;
            }

            .header-actions {
                width: 100%;
                margin-top: 20px;
            }

            .btn-custom {
                width: 100%;
                justify-content: center;
            }

            .nav-custom {
                overflow-x: auto;
                white-space: nowrap;
                padding-bottom: 5px;
                gap: 20px;
                -webkit-overflow-scrolling: touch;
            }

            .nav-custom::-webkit-scrollbar {
                height: 4px;
            }

            .nav-custom::-webkit-scrollbar-thumb {
                background: #e2e8f0;
                border-radius: 4px;
            }

            .header-content h1 {
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }

            .service-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .service-price {
                align-self: flex-end;
            }

            .profile-header {
                padding: 24px 15px;
            }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container profile-container">
        <a href="<?= BASE_URL ?>/admin/providers" class="back-link">
            <i class="fa fa-arrow-left"></i> Back to Providers
        </a>

        <div class="profile-header">
            <div class="avatar-circle">
                <?php if (!empty($provider['avatar'])): ?>
                    <img src="<?= BASE_URL ?>/<?= htmlspecialchars($provider['avatar']) ?>" alt="Avatar">
                <?php else: ?>
                    <?= substr($provider['business_name'], 0, 1) ?>
                <?php endif; ?>
            </div>
            <div class="header-content">
                <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                    <h1><?= htmlspecialchars($provider['business_name']) ?></h1>
                    <span
                        class="badge-status <?= $provider['status'] == 'active' ? 'badge-active' : 'badge-suspended' ?>">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: currentColor;"></span>
                        <?= ucfirst($provider['status']) ?>
                    </span>
                    <span class="label label-primary"
                        style="background:#e0e7ff; color:#4338ca; border:none; padding:6px 12px; border-radius:100px; font-weight:700; font-size:11px; text-transform:uppercase;">
                        <?= htmlspecialchars($provider['category_name'] ?? 'Unassigned') ?>
                    </span>
                </div>

                <div class="header-meta">
                    <div class="meta-item">
                        <i class="fa fa-user-circle"></i>
                        Managed by <?= htmlspecialchars($provider['full_name']) ?> <span style="margin: 0 8px; opacity: 0.3;">•</span> Joined <?= date('M Y', strtotime($provider['created_at'])) ?>
                    </div>
                    <div class="meta-item">
                        <i class="fa fa-envelope"></i>
                        <?= htmlspecialchars($provider['email']) ?>
                    </div>
                    <?php if (!empty($provider['phone_number'])): ?>
                        <div class="meta-item">
                            <i class="fa fa-phone"></i>
                            <?= htmlspecialchars($provider['phone_number']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="social-links" style="margin-top: 15px;">
                    <?php if (!empty($provider['website_link'])): ?>
                        <a href="<?= $provider['website_link'] ?>" target="_blank" class="social-btn"><i
                                class="fa fa-globe"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($provider['instagram_link'])): ?>
                        <a href="<?= $provider['instagram_link'] ?>" target="_blank" class="social-btn"><i
                                class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($provider['facebook_link'])): ?>
                        <a href="<?= $provider['facebook_link'] ?>" target="_blank" class="social-btn"><i
                                class="fab fa-facebook"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($provider['twitter_link'])): ?>
                        <a href="<?= $provider['twitter_link'] ?>" target="_blank" class="social-btn"><i
                                class="fab fa-twitter"></i></a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="header-actions">
                <?php if ($provider['status'] == 'active'): ?>
                    <a href="<?= BASE_URL ?>/admin/suspendProvider/<?= $provider['id'] ?>" class="btn-custom btn-suspend">
                        <i class="fa fa-ban"></i> Suspend Access
                    </a>
                <?php elseif ($provider['status'] == 'suspended'): ?>
                    <a href="<?= BASE_URL ?>/admin/reactivateProvider/<?= $provider['id'] ?>"
                        class="btn-custom btn-reactivate">
                        <i class="fa fa-check-circle"></i> Reactivate Account
                    </a>
                <?php elseif ($provider['status'] == 'pending'): ?>
                    <a href="<?= BASE_URL ?>/admin/approveProvider/<?= $provider['id'] ?>" class="btn-custom btn-reactivate" style="margin-bottom: 10px;">
                        <i class="fa fa-check-circle"></i> Approve Application
                    </a>
                    <button type="button" class="btn-custom btn-suspend open-reject-modal" 
                            data-id="<?= $provider['id'] ?>" 
                            data-name="<?= htmlspecialchars($provider['business_name']) ?>">
                        <i class="fa fa-times-circle"></i> Reject Application
                    </button>
                <?php elseif ($provider['status'] == 'rejected'): ?>
                    <div class="alert alert-danger" style="padding: 10px; border-radius: 12px; font-size: 12px; font-weight: 600; margin-bottom: 10px;">
                        <i class="fa fa-info-circle"></i> Account Rejected
                    </div>
                    <a href="<?= BASE_URL ?>/admin/approveProvider/<?= $provider['id'] ?>" class="btn-custom btn-reactivate">
                        <i class="fa fa-check-circle"></i> Override & Approve
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="nav-custom">
            <a onclick="showTab('overview')" id="tab-overview" class="active">Overview</a>
            <a onclick="showTab('services')" id="tab-services">Services (<?= count($services) ?>)</a>
            <a onclick="showTab('schedule')" id="tab-schedule">Operating Hours</a>
            <a onclick="showTab('reviews')" id="tab-reviews">Reviews (<?= $reviewStats['total_reviews'] ?? 0 ?>)</a>
            <a onclick="showTab('settings')" id="tab-settings">Business Settings</a>
            <a onclick="showTab('payments')" id="tab-payments">Payments & Analytics</a>
            <a onclick="showTab('terms')" id="tab-terms">Terms & Conditions</a>
            <a onclick="showTab('privacy')" id="tab-privacy">Privacy Policy</a>
        </div>

        <div class="main-content">
            <div class="main-panel">
                <!-- Overview Tab -->
                <div id="content-overview" class="tab-content active">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="card">
                                <div class="card-title"><i class="fa fa-info-circle" style="color: var(--primary);"></i>
                                    Business Bio & Description</div>
                                <div class="content-well">
                                    <?= !empty($provider['service_description']) ? nl2br(htmlspecialchars($provider['service_description'])) : 'No detailed description provided by the business owner.' ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="card">
                                <div class="card-title"><i class="fa fa-map-location-dot" style="color: var(--primary);"></i> Registration & Location Details</div>
                                
                                <div class="info-item" style="margin-bottom: 25px;">
                                    <span class="info-label">Full Service Address</span>
                                    <div class="info-value" style="color: #475569; font-weight: 500; line-height: 1.5;">
                                        <?= !empty($provider['address']) ? htmlspecialchars($provider['address']) : '<span class="text-danger">Address Not Provided</span>' ?>
                                    </div>
                                </div>

                                <div class="settings-grid" style="grid-template-columns: 1fr 1fr;">
                                    <div class="info-item">
                                        <span class="info-label">Experience</span>
                                        <div class="info-value"><?= !empty($provider['years_experience']) ? $provider['years_experience'] . ' Years' : 'Not Specified' ?></div>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Member Since</span>
                                        <div class="info-value"><?= date('M d, Y', strtotime($provider['created_at'])) ?></div>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Latitude</span>
                                        <div class="info-value" style="font-family: monospace; font-size: 13px;"><?= $provider['latitude'] ?: 'N/A' ?></div>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Longitude</span>
                                        <div class="info-value" style="font-family: monospace; font-size: 13px;"><?= $provider['longitude'] ?: 'N/A' ?></div>
                                    </div>
                                </div>

                                <?php if (!empty($provider['latitude']) && !empty($provider['longitude'])): ?>
                                    <div style="margin-top: 20px;">
                                        <a href="https://www.google.com/maps?q=<?= $provider['latitude'] ?>,<?= $provider['longitude'] ?>" target="_blank" class="btn btn-default btn-xs" style="width: 100%; padding: 8px; border-radius: 8px; color: #4338ca; border: 1px solid #e0e7ff;">
                                            <i class="fa fa-external-link"></i> View on Google Maps
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="card" style="margin-top: 25px;">
                                <div class="card-title"><i class="fa fa-chart-pie" style="color: var(--primary);"></i> Appointment Performance</div>
                                <?php 
                                    $successRate = ($perfStats['total'] > 0) ? round(($perfStats['completed'] / $perfStats['total']) * 100) : 0;
                                    $cancelRate = ($perfStats['total'] > 0) ? round(($perfStats['cancelled'] / $perfStats['total']) * 100) : 0;
                                ?>
                                <div class="info-item">
                                    <div style="display:flex; justify-content:space-between; align-items:flex-end;">
                                        <span class="info-label">Completion Rate</span>
                                        <span style="font-weight:800; color:var(--success); font-size:14px;"><?= $successRate ?>%</span>
                                    </div>
                                    <div class="perf-bar"><div class="perf-fill" style="width:<?= $successRate ?>%; background:var(--success);"></div></div>
                                </div>
                                <div class="info-item">
                                    <div style="display:flex; justify-content:space-between; align-items:flex-end;">
                                        <span class="info-label">Cancellation Rate</span>
                                        <span style="font-weight:800; color:var(--danger); font-size:14px;"><?= $cancelRate ?>%</span>
                                    </div>
                                    <div class="perf-bar"><div class="perf-fill" style="width:<?= $cancelRate ?>%; background:var(--danger);"></div></div>
                                </div>
                                <hr>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    <div class="well well-sm text-center" style="margin-bottom:0;">
                                        <div style="font-size:10px; font-weight:700; color:var(--text-muted);">ACTIVE</div>
                                        <div style="font-size:18px; font-weight:800;"><?= $perfStats['active'] ?></div>
                                    </div>
                                    <div class="well well-sm text-center" style="margin-bottom:0;">
                                        <div style="font-size:10px; font-weight:700; color:var(--text-muted);">TOTAL</div>
                                        <div style="font-size:18px; font-weight:800;"><?= $perfStats['total'] ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Services Tab -->
                <div id="content-services" class="tab-content">
                    <div class="service-list">
                        <?php if (!empty($services)): ?>
                            <?php foreach ($services as $service): ?>
                                <a href="<?= BASE_URL ?>/booking/service/<?= $service['id'] ?>" class="service-card" style="text-decoration: none; display: flex;">
                                    <div>
                                        <div class="service-name">
                                            <?= htmlspecialchars($service['service_name']) ?>
                                        </div>
                                        <div class="service-meta">
                                            <span><i class="fa fa-clock"></i>
                                                <?= $service['duration'] ?> mins
                                            </span>
                                            <span style="margin-left: 15px;"><i class="fa fa-tag"></i>
                                                <?= htmlspecialchars($service['category_name']) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="service-price">
                                        <?= getSetting('currency') ?: '₹' ?>
                                        <?= number_format($service['price'], 2) ?>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fa fa-box-open"></i>
                                <p>No services cataloged yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Settings Tab -->
                <div id="content-settings" class="tab-content">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="card">
                                <div class="card-title"><i class="fa fa-sliders"></i> Operational Configuration</div>
                                <div class="settings-grid">
                                    <div class="setting-box">
                                        <span class="setting-label">Auto-Confirm</span>
                                        <div class="setting-value">
                                            <?= $settings['auto_confirm'] ? 'Enabled' : 'Disabled' ?>
                                        </div>
                                    </div>
                                    <div class="setting-box">
                                        <span class="setting-label">Min. Lead Time</span>
                                        <div class="setting-value">
                                            <?= $settings['min_lead_time'] ?> Hours
                                        </div>
                                    </div>
                                    <div class="setting-box">
                                        <span class="setting-label">Booking Window</span>
                                        <div class="setting-value">
                                            <?= $settings['booking_window'] ?> Days
                                        </div>
                                    </div>
                                </div>

                                <div style="margin-top: 25px;">
                                    <label class="setting-label">Default Cancellation Policy Text</label>
                                    <div class="content-well" style="font-size: 13px;">
                                        <?= $settings['cancellation_policy_text'] ?? 'Standard cancellation rules apply.' ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="card">
                                <div class="card-title"><i class="fa fa-credit-card"></i> Payment Settings</div>
                                <div class="setting-box" style="margin-bottom: 15px;">
                                    <span class="setting-label">Advance Payment Option ID</span>
                                    <div class="setting-value">
                                        <?= !empty($settings['advance_payment_option_id']) ? $settings['advance_payment_option_id'] : 'None (Full Payment / Pay at Service)' ?>
                                    </div>
                                </div>
                                <div class="setting-box" style="margin-bottom: 15px;">
                                    <span class="setting-label">Refund Policy Mode</span>
                                    <div class="setting-value">
                                        <span class="label label-info" style="font-size: 12px;"><?= strtoupper($settings['refund_policy'] ?? 'standard') ?></span>
                                    </div>
                                </div>
                                <hr>
                                <div class="card-title" style="margin-bottom: 10px; font-size: 14px;"><i class="fa fa-key"></i> Payment Gateway Keys (Razorpay)</div>
                                <div class="info-item">
                                    <span class="info-label">Key ID</span>
                                    <div class="well well-sm" style="font-family: monospace; font-size: 11px;"><?= $settings['razorpay_key_id'] ?: 'Not Configured' ?></div>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Key Secret</span>
                                    <div class="well well-sm" style="font-family: monospace; font-size: 11px;"><?= $settings['razorpay_key_secret'] ? '••••••••••••••••' : 'Not Configured' ?></div>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Webhook Secret</span>
                                    <div class="well well-sm" style="font-family: monospace; font-size: 11px;"><?= $settings['razorpay_webhook_secret'] ? '••••••••••••••••' : 'Not Configured' ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Terms Tab -->
                <div id="content-terms" class="tab-content">
                    <div class="card">
                        <div class="card-title">
                            <i class="fa fa-file-contract" style="color: var(--primary);"></i> 
                            Provider Specific Terms & Conditions
                        </div>
                        <div class="document-view">
                            <?php if (!empty($settings['terms_conditions'])): ?>
                                <div class="legal-rendered-content">
                                    <?= htmlspecialchars_decode($settings['terms_conditions']) ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fa fa-info-circle"></i>
                                    <p>This provider has not specified custom terms. The platform global terms apply by default.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Privacy Tab -->
                <div id="content-privacy" class="tab-content">
                    <div class="card">
                        <div class="card-title">
                            <i class="fa fa-user-shield" style="color: var(--primary);"></i> 
                            Custom Privacy Policy
                        </div>
                        <div class="document-view">
                            <?php if (!empty($settings['privacy_policy'])): ?>
                                <div class="legal-rendered-content">
                                    <?= htmlspecialchars_decode($settings['privacy_policy']) ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fa fa-info-circle"></i>
                                    <p>No custom privacy policy specified by this provider.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Payments Tab -->
                <div id="content-payments" class="tab-content">
                    <div class="financial-summary-row" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
                        <div class="card" style="border-left: 5px solid var(--success); margin-bottom: 0;">
                            <div class="info-label">Total Revenue</div>
                            <div class="info-value" style="font-size: 24px; color: var(--success);">
                                <?= getSetting('currency') ?: '₹' ?><?= number_format($paymentStats['total_revenue'] ?? 0, 2) ?>
                            </div>
                        </div>
                        <div class="card" style="border-left: 5px solid var(--danger); margin-bottom: 0;">
                            <div class="info-label">Total Refunds</div>
                            <div class="info-value" style="font-size: 24px; color: var(--danger);">
                                <?= getSetting('currency') ?: '₹' ?><?= number_format($paymentStats['total_refunds'] ?? 0, 2) ?>
                            </div>
                        </div>
                        <div class="card" style="border-left: 5px solid var(--primary); margin-bottom: 0;">
                            <div class="info-label">Net Balance</div>
                            <div class="info-value" style="font-size: 24px;">
                                <?= getSetting('currency') ?: '₹' ?><?= number_format(($paymentStats['total_revenue'] ?? 0) - ($paymentStats['total_refunds'] ?? 0), 2) ?>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-title" style="margin-bottom: 10px;"><i class="fa fa-history"></i> Recent Transactions</div>
                        <div class="table-responsive">
                            <table class="table" style="font-size: 13px; margin-top: 15px;">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Customer</th>
                                        <th>Service</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Transaction ID</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recentPayments)): ?>
                                        <?php foreach ($recentPayments as $pay): ?>
                                            <tr>
                                                <td style="white-space: nowrap;">
                                                    <?= isset($pay['created_at']) ? date('M d, Y', strtotime($pay['created_at'])) : 'N/A' ?>
                                                </td>
                                                <td><?= htmlspecialchars($pay['customer_name']) ?></td>
                                                <td><?= htmlspecialchars($pay['service_name']) ?></td>
                                                <td><b><?= getSetting('currency') ?: '₹' ?><?= number_format($pay['amount'], 2) ?></b></td>
                                                <td>
                                                    <?php 
                                                        $labelClass = 'warning';
                                                        if($pay['status'] == 'completed') $labelClass = 'success';
                                                        elseif($pay['status'] == 'refunded') $labelClass = 'danger';
                                                    ?>
                                                    <span class="label label-<?= $labelClass ?>" style="padding: 4px 8px; border-radius: 4px;">
                                                        <?= strtoupper($pay['status']) ?>
                                                    </span>
                                                    <?php if($pay['status'] === 'completed'): ?>
                                                        <a href="<?= BASE_URL ?>/admin/downloadInvoice/<?= $pay['appointment_id'] ?>" 
                                                           style="margin-left: 5px; color: #64748b;" title="Download Invoice">
                                                            <i class="fa fa-file-pdf"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if($pay['status'] === 'completed'): ?>
                                                        <a href="<?= BASE_URL ?>/admin/refund/<?= $pay['id'] ?>" 
                                                           class="btn btn-xs btn-danger" 
                                                           onclick="return confirm('Refund this payment?')"
                                                           style="padding: 2px 6px; font-size: 10px;">
                                                            <i class="fa fa-undo"></i> Refund
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted" style="font-size: 11px; font-family: monospace;"><?= $pay['transaction_id'] ?></span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-center" style="padding: 30px; color: var(--text-muted);">No payment records found for this provider.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Schedule Tab -->
                <div id="content-schedule" class="tab-content">
                    <div class="card">
                        <div class="card-title"><i class="fa fa-clock"></i> Weekly Operating Hours</div>
                        <div style="max-width: 600px;">
                            <?php 
                            $daysList = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                            foreach($daysList as $day): 
                                $dayInfo = $schedule[$day] ?? null;
                            ?>
                                <div class="schedule-row">
                                    <span class="schedule-day"><?= $day ?></span>
                                    <?php if($dayInfo && $dayInfo['is_available']): ?>
                                        <span class="schedule-time">
                                            <?= date('h:i A', strtotime($dayInfo['start_time'])) ?> - <?= date('h:i A', strtotime($dayInfo['end_time'])) ?>
                                            <?php if(!empty($dayInfo['break_start'])): ?>
                                                <small style="margin-left:10px; color:#94a3b8; font-weight:400;">(Break: <?= date('h:i A', strtotime($dayInfo['break_start'])) ?>)</small>
                                            <?php endif; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="day-off">Closed / Day Off</span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Reviews Tab -->
                <div id="content-reviews" class="tab-content">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card text-center">
                                <div style="font-size: 48px; font-weight: 800; color: var(--text-main); line-height: 1;">
                                    <?= number_format($reviewStats['avg_rating'] ?? 0, 1) ?>
                                </div>
                                <div class="star-rating" style="font-size: 18px; margin: 10px 0;">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <i class="fa<?= ($i <= round($reviewStats['avg_rating'] ?? 0)) ? 's' : 'r' ?> fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <div style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">
                                    Based on <?= $reviewStats['total_reviews'] ?? 0 ?> Reviews
                                </div>
                                <hr>
                                <?php foreach([5,4,3,2,1] as $starLevel): 
                                    $starKey = ['one','two','three','four','five'][$starLevel-1] . '_star';
                                    $sCount = $reviewStats[$starKey] ?? 0;
                                    $sPerc = ($reviewStats['total_reviews'] > 0) ? ($sCount / $reviewStats['total_reviews']) * 100 : 0;
                                ?>
                                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:5px;">
                                        <span style="font-size:11px; font-weight:700; width:45px;"><?= $starLevel ?> Stars</span>
                                        <div style="flex-grow:1; height:6px; background:#f1f5f9; border-radius:3px;">
                                            <div style="height:100%; width:<?= $sPerc ?>%; background:var(--primary); border-radius:3px;"></div>
                                        </div>
                                        <span style="font-size:11px; color:var(--text-muted); width:20px;"><?= $sCount ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card" style="padding: 0;">
                                <div class="card-title" style="padding: 24px 24px 0 24px;"><i class="fa fa-comments"></i> Recent Feedback</div>
                                <?php if(!empty($reviews)): ?>
                                    <?php foreach($reviews as $rev): ?>
                                        <div class="review-card">
                                            <div class="review-date"><?= date('M d, Y', strtotime($rev['created_at'])) ?></div>
                                            <div style="font-weight: 700; color: var(--text-main);"><?= htmlspecialchars($rev['customer_name']) ?></div>
                                            <div style="font-size: 11px; color: var(--primary); font-weight: 700;">
                                                Service: <?= htmlspecialchars($rev['service_name']) ?>
                                            </div>
                                            <div class="star-rating">
                                                <?php for($i=1; $i<=5; $i++): ?>
                                                    <i class="fa<?= ($i <= $rev['rating']) ? 's' : 'r' ?> fa-star"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <div class="review-text"><?= nl2br(htmlspecialchars($rev['review_text'])) ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div style="padding: 40px; text-align: center; color: var(--text-muted);">
                                        <i class="fa fa-comment-slash" style="font-size: 30px; margin-bottom: 10px; display: block;"></i>
                                        No reviews have been posted for this provider yet.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
                <form action="" id="rejectForm" method="POST">
                    <div class="modal-header" style="background: var(--danger); color: white; border: none; padding: 20px;">
                        <button type="button" class="close" data-dismiss="modal" style="color:white; opacity: 1;">&times;</button>
                        <h4 class="modal-title" style="font-weight: 800; letter-spacing: -0.01em;"><i class="fa fa-exclamation-triangle"></i> Reject Application</h4>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <p style="font-size: 15px; color: var(--text-main);">You are rejecting <strong><span id="reject-provider-name"></span></strong>'s application.</p>
                        <div class="form-group">
                            <label style="font-weight: 700; color: var(--text-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; display: block;">Feedback for Provider:</label>
                            <textarea name="reason" class="form-control" rows="5" required 
                                style="border-radius: 12px; resize: none;" 
                                placeholder="State clearly why the application is being rejected (e.g., 'Business name is invalid', 'Address is incorrect'). This will be sent to the provider via email."></textarea>
                        </div>
                        <p class="text-muted" style="font-size: 12px; margin-bottom: 0;">
                            <i class="fa fa-info-circle"></i> The provider will be able to log in, fix these issues, and resubmit their application.
                        </p>
                    </div>
                    <div class="modal-footer" style="padding: 20px; border-top: 1px solid #f1f5f9; background: #fff8f8;">
                        <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 10px; font-weight: 700;">Cancel</button>
                        <button type="submit" class="btn btn-danger" style="background: var(--danger); border: none; border-radius: 10px; font-weight: 700; padding: 10px 20px;">Confirm Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script>
        function showTab(tabName) {
            // Update nav
            $('.nav-custom a').removeClass('active');
            $('#tab-' + tabName).addClass('active');

            // Update content
            $('.tab-content').removeClass('active');
            $('#content-' + tabName).addClass('active');
        }

        $(document).ready(function() {
            $('.open-reject-modal').on('click', function() {
                var id = $(this).data('id');
                var name = $(this).data('name');
                $('#reject-provider-name').text(name);
                $('#rejectForm').attr('action', '<?= BASE_URL ?>/admin/rejectProvider/' + id);
                $('#rejectModal').modal('show');
            });
        });
    </script>
</body>

</html>