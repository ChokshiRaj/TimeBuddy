<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($profile['full_name']) ?> | <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary-color: #3b7d7a;
            --primary-hover: #2d615e;
            --primary-light: #eef5f4;
            --text-main: #0f172a;
            --text-secondary: #64748b;
            --bg-body: #f1f5f9;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --radius-lg: 20px;
            --radius-md: 12px;
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 10px 30px rgba(0, 0, 0, 0.04);
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            padding-top: 80px;
        }

        .container {
            max-width: 1050px;
        }

        /* Breadcrumbs */
        .breadcrumb-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 25px;
            margin-top: 20px;
        }

        .breadcrumb-wrap a {
            color: var(--text-main);
            text-decoration: none;
        }

        .breadcrumb-wrap i {
            font-size: 10px;
            color: #cbd5e1;
        }

        /* Main Profile Header */
        .header-card {
            background: #fff;
            border-radius: var(--radius-lg);
            padding: 35px;
            border: 1px solid var(--border-color);
            margin-bottom: 30px;
            box-shadow: var(--shadow-sm);
        }

        .header-top-flex {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }

        .header-avatar-box {
            position: relative;
            flex-shrink: 0;
        }

        .avatar-img {
            width: 130px;
            height: 130px;
            border-radius: var(--radius-md);
            object-fit: cover;
            background: #f8fafc;
        }



        .header-info-main {
            flex-grow: 1;
        }

        .header-info-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .p-name {
            font-size: 28px;
            font-weight: 800;
            margin: 0 0 4px 0;
            letter-spacing: -0.02em;
        }

        .p-subtitle {
            font-size: 16px;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .p-loc {
            font-size: 14px;
            color: var(--text-secondary);
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.5;
        }

        .p-loc i {
            margin-top: 3px;
            color: var(--primary-color);
        }

        .header-btns {
            display: flex;
            gap: 10px;
        }

        .btn-whatsapp {
            background: #25D366;
            color: #fff !important;
            padding: 10px 24px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none !important;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-whatsapp:hover {
            background: #21bd5c;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
        }

        .btn-book {
            background: var(--primary-light);
            color: var(--primary-color) !important;
            padding: 10px 24px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none !important;
        }

        /* Stats Row */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .stat-box {
            background: #f8fafc;
            padding: 18px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
            text-align: center;
        }

        .stat-val {
            display: block;
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .stat-lab {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        /* Grid Content */
        .card-panel {
            background: #fff;
            border-radius: var(--radius-lg);
            padding: 25px;
            border: 1px solid var(--border-color);
            margin-bottom: 25px;
            box-shadow: var(--shadow-sm);
        }

        .panel-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .panel-title i {
            color: var(--primary-color);
            font-size: 14px;
        }

        .about-text {
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
            margin-bottom: 20px;
        }

        .tag-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tag-item {
            background: var(--primary-light);
            color: var(--primary-color);
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        /* Specialties */
        .spec-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .spec-item {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #f1f5f9;
        }

        .spec-icon {
            width: 32px;
            height: 32px;
            background: #fff;
            color: var(--primary-color);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            box-shadow: var(--shadow-sm);
        }

        .spec-name {
            font-size: 13px;
            font-weight: 700;
        }

        .spec-sub {
            font-size: 11px;
            color: var(--text-secondary);
            display: block;
        }

        /* Services */
        .service-row-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .s-card {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 20px;
            position: relative;
            background: #fff;
            transition: all 0.3s ease;
        }

        .s-card:hover {
            border-color: var(--primary-color);
            background: #fafcfc;
        }

        .s-icon-top {
            width: 36px;
            height: 36px;
            background: var(--primary-light);
            color: var(--primary-color);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .s-price-top {
            position: absolute;
            top: 20px;
            right: 20px;
            font-weight: 800;
            color: var(--primary-color);
            font-size: 15px;
        }

        .s-name-main {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .s-desc-short {
            font-size: 12px;
            color: var(--text-secondary);
            line-height: 1.5;
            margin-bottom: 15px;
            height: 36px;
            overflow: hidden;
        }

        .btn-s-book {
            width: 100%;
            background: #f1f5f9;
            color: var(--text-main);
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            font-weight: 700;
            font-size: 13px;
            display: block;
            text-decoration: none !important;
        }

        .btn-s-book:hover {
            background: var(--primary-light);
            color: var(--primary-color);
        }

        /* Sidebar Styles */
        .avail-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            padding: 10px 0;
            border-bottom: 1px solid #f8fafc;
        }

        .avail-day {
            font-weight: 600;
            color: var(--text-secondary);
        }

        .avail-time {
            font-weight: 700;
        }

        .avail-time.closed {
            color: #ef4444;
        }

        .next-avail-card {
            background: #f8fafc;
            padding: 15px;
            border-radius: 12px;
            margin: 20px 0;
        }

        .nav-btn-large {
            width: 100%;
            background: var(--primary-color);
            color: #fff !important;
            padding: 14px;
            border-radius: 12px;
            font-weight: 800;
            text-align: center;
            display: block;
            text-decoration: none !important;
            box-shadow: 0 4px 14px rgba(59, 125, 122, 0.3);
        }

        .map-section {
            height: 150px;
            background: #e2e8f0;
            border-radius: var(--radius-md);
            overflow: hidden;
            margin-bottom: 15px;
        }

        /* Reviews */
        .rev-item {
            padding: 20px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .rev-item:last-child {
            border: none;
        }

        .rev-user-top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .rev-name {
            font-weight: 700;
            font-size: 14px;
        }

        .rev-stars {
            color: #f59e0b;
            font-size: 11px;
            margin-top: 3px;
        }

        .rev-text {
            font-size: 14px;
            color: #475569;
            line-height: 1.6;
        }

        /* Rating Dashboard */
        .rating-dashboard {
            display: flex;
            gap: 40px;
            background: #f8fafc;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            align-items: center;
        }

        .rating-score-box {
            text-align: center;
            padding-right: 40px;
            border-right: 1px solid #e2e8f0;
        }

        .score-big {
            font-size: 48px;
            font-weight: 800;
            color: #1e293b;
            line-height: 1;
            display: block;
        }

        .score-stars {
            color: #f59e0b;
            font-size: 16px;
            margin: 10px 0;
        }

        .score-count {
            font-size: 12px;
            color: var(--text-secondary);
            font-weight: 700;
        }

        .rating-bars {
            flex-grow: 1;
        }

        .bar-row {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 8px;
        }

        .bar-label {
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            width: 50px;
        }

        .bar-bg {
            flex-grow: 1;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background: #f59e0b;
            border-radius: 4px;
        }

        .bar-perc {
            font-size: 12px;
            font-weight: 700;
            color: #94a3b8;
            width: 40px;
            text-align: right;
        }

        @media (max-width: 768px) {
            .rating-dashboard {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            .rating-score-box {
                padding-right: 0;
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
                padding-bottom: 20px;
                width: 100%;
            }

            .rating-bars {
                width: 100%;
            }
        }

        .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }

        .modal-header {
            background: #fff;
            padding: 25px;
            border-bottom: 1px solid #f1f5f9;
        }

        .modal-title {
            font-weight: 800;
            font-size: 18px;
        }

        .modal-body {
            padding: 20px;
            background: #f8fafc;
        }

        .modal-service-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            padding: 18px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 10px;
            text-decoration: none !important;
            color: inherit !important;
            transition: all 0.2s;
        }

        .modal-service-link:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .m-s-title {
            font-weight: 700;
            font-size: 15px;
            display: block;
        }

        .m-s-price {
            font-weight: 800;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .header-top-flex {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 20px;
            }

            .header-info-top {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .header-btns {
                justify-content: center;
                margin-top: 25px;
                width: 100%;
            }

            .btn-whatsapp,
            .btn-book {
                flex: 1;
                text-align: center;
                padding: 12px 10px;
                justify-content: center;
            }

            .p-loc {
                justify-content: center;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .stat-box {
                padding: 15px 10px;
            }

            .stat-val {
                font-size: 16px;
            }

            .spec-grid,
            .service-row-grid {
                grid-template-columns: 1fr;
            }

            .p-name {
                font-size: 24px;
            }
        }
        .social-icon {
            width: 34px;
            height: 34px;
            background: #f1f5f9;
            color: #64748b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: all 0.3s ease;
            text-decoration: none !important;
        }

        .social-icon:hover {
            background: var(--primary-color);
            color: #fff;
            transform: translateY(-3px);
        }

        .legal-rendered-content {
            font-size: 14px;
            line-height: 1.7;
            color: #475569;
        }

        .legal-rendered-content b,
        .legal-rendered-content strong {
            color: #0f172a;
            font-weight: 800;
        }

        .legal-rendered-content p {
            margin-bottom: 12px;
        }

        .policy-tab-btn {
            background: none;
            border: none;
            padding: 10px 0;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-secondary);
            position: relative;
            cursor: pointer;
            transition: all 0.2s;
        }

        .policy-tab-btn:hover {
            color: var(--primary-color);
        }

        .policy-tab-btn.active {
            color: var(--primary-color);
            background: none !important;
        }

        .policy-tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--primary-color);
        }

        .policy-content {
            display: none;
        }

        .policy-content.active {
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
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <!-- Breadcrumbs -->
        <div class="breadcrumb-wrap">
            <a href="<?= BASE_URL ?>">TimeBuddy</a>
            <i class="fa-solid fa-chevron-right"></i>
            <a href="<?= BASE_URL ?>/booking/browse?category_id=<?= $profile['category_id'] ?>">
                <?= htmlspecialchars($profile['category_name'] ?? 'Professional') ?>
            </a>
            
            <?php if (isset($contextService) && $contextService): ?>
                <i class="fa-solid fa-chevron-right"></i>
                <a href="<?= BASE_URL ?>/booking/service/<?= $contextService['id'] ?>">
                    <?= htmlspecialchars($contextService['service_name']) ?>
                </a>
            <?php endif; ?>

            <i class="fa-solid fa-chevron-right"></i>
            <span><?= htmlspecialchars($profile['full_name']) ?></span>
        </div>

        <!-- Header Profile Card -->
        <div class="header-card">
            <div class="header-top-flex">
                <div class="header-avatar-box">
                    <img src="<?= $profile['avatar'] ? BASE_URL . '/' . $profile['avatar'] : 'https://ui-avatars.com/api/?name=' . urlencode($profile['full_name']) . '&size=200&background=3b7d7a&color=fff' ?>"
                        class="avatar-img" alt="Avatar">

                </div>

                <div class="header-info-main">
                    <div class="header-info-top">
                        <div>
                            <h1 class="p-name"><?= htmlspecialchars($profile['full_name']) ?></h1>
                            <div class="p-subtitle">
                                <?= htmlspecialchars($profile['business_name'] ?: ($profile['category_name'] . ' Specialist')) ?>
                            </div>
                            <div class="p-loc">
                                <i class="fa-solid fa-location-dot"></i>
                                <?= htmlspecialchars($profile['address'] ?: 'Premium Location & Online') ?>
                            </div>
                            <div class="p-social" style="margin-top: 15px; display: flex; gap: 12px; flex-wrap: wrap;">
                                <?php if (!empty($profile['instagram_link'])): ?>
                                    <a href="<?= htmlspecialchars($profile['instagram_link']) ?>" target="_blank" class="social-icon" title="Instagram">
                                        <i class="fa-brands fa-instagram"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($profile['facebook_link'])): ?>
                                    <a href="<?= htmlspecialchars($profile['facebook_link']) ?>" target="_blank" class="social-icon" title="Facebook">
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($profile['twitter_link'])): ?>
                                    <a href="<?= htmlspecialchars($profile['twitter_link']) ?>" target="_blank" class="social-icon" title="Twitter">
                                        <i class="fa-brands fa-x-twitter"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($profile['website_link'])): ?>
                                    <a href="<?= htmlspecialchars($profile['website_link']) ?>" target="_blank" class="social-icon" title="Website">
                                        <i class="fa-solid fa-globe"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="header-btns">
                            <?php
                            $whatsapp_number = preg_replace('/[^0-9]/', '', $profile['phone_number']);
                            if (!empty($whatsapp_number)):
                                ?>
                                <a href="https://wa.me/<?= $whatsapp_number ?>?text=Hello%20<?= urlencode($profile['full_name']) ?>,%20I'm%20interested%20in%20your%20services%20on%20TimeBuddy."
                                    target="_blank" class="btn-whatsapp">
                                    <i class="fa-brands fa-whatsapp" style="font-size: 18px;"></i> WhatsApp
                                </a>
                            <?php else: ?>
                                <a href="mailto:<?= $profile['email'] ?>" class="btn-whatsapp"
                                    style="background: var(--primary-color);">
                                    <i class="fa-solid fa-envelope"></i> Message
                                </a>
                            <?php endif; ?>
                            <a href="#" data-toggle="modal" data-target="#quickBookModal" class="btn-book">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-box">
                    <span class="stat-val"><?= $profile['years_experience'] ?: 0 ?> Years</span>
                    <span class="stat-lab">Experience</span>
                </div>
                <div class="stat-box">
                    <span class="stat-val"><?= number_format($stats['avg_rating'] ?? 0, 1) ?> <i class="fa-solid fa-star"
                            style="color:#f59e0b; font-size: 13px;"></i></span>
                    <span class="stat-lab">Rating</span>
                </div>
                <div class="stat-box">
                    <span class="stat-val"><?= (string)$customer_count ?></span>
                    <span class="stat-lab">Customers</span>
                </div>
                <div class="stat-box">
                    <span class="stat-val"><?= (string)$total_bookings ?></span>
                    <span class="stat-lab">Bookings</span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <!-- About Block -->
                <div class="card-panel">
                    <div class="panel-title"><i class="fa-solid fa-circle-user"></i> About Me</div>
                    <div class="about-text">
                        <?= nl2br(htmlspecialchars($profile['service_description'] ?: 'Dedicated to providing top-quality professional services with a focus on client satisfaction and excellence.')) ?>
                    </div>
                    <div class="tag-row">
                        <span class="tag-item">Certified Professional</span>
                        <span class="tag-item">Verified</span>
                        <span class="tag-item">Licensed</span>
                    </div>
                </div>

                <!-- Policies & Terms -->
                <?php if (!empty($profile['terms_conditions']) || !empty($profile['privacy_policy'])): ?>
                    <div class="card-panel">
                        <div class="panel-title"><i class="fa-solid fa-file-contract"></i> Provider Policies & Terms</div>
                        <div class="policy-tabs" style="display: flex; gap: 15px; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9;">
                            <?php if (!empty($profile['terms_conditions'])): ?>
                                <button onclick="switchPolicy('terms')" id="btn-policy-terms" class="policy-tab-btn active">Terms of Service</button>
                            <?php endif; ?>
                            <?php if (!empty($profile['privacy_policy'])): ?>
                                <button onclick="switchPolicy('privacy')" id="btn-policy-privacy" class="policy-tab-btn <?= empty($profile['terms_conditions']) ? 'active' : '' ?>">Privacy Policy</button>
                            <?php endif; ?>
                        </div>

                        <div class="policy-display-area" style="max-height: 400px; overflow-y: auto; background: #fafcfc; border-radius: 12px; padding: 25px; border: 1px solid #f1f5f9;">
                            <?php if (!empty($profile['terms_conditions'])): ?>
                                <div id="policy-content-terms" class="policy-content active">
                                    <div class="legal-rendered-content">
                                        <?= htmlspecialchars_decode($profile['terms_conditions']) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($profile['privacy_policy'])): ?>
                                <div id="policy-content-privacy" class="policy-content <?= empty($profile['terms_conditions']) ? 'active' : '' ?>">
                                    <div class="legal-rendered-content">
                                        <?= htmlspecialchars_decode($profile['privacy_policy']) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>


                <!-- Services Offered -->
                <div id="services">
                    <div class="panel-title" style="margin: 30px 0 15px 5px;"><i class="fa-solid fa-bag-shopping"></i>
                        Services
                        Offered</div>
                    <?php if (empty($services)): ?>
                        <div class="card-panel text-center">
                            <p class="text-muted">No specific services listed yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="service-row-grid">
                            <?php foreach ($services as $service): ?>
                                <div class="s-card">
                                    <div class="s-icon-top"><i
                                            class="fa-solid <?= ($profile['category_id'] == 1 ? 'fa-medkit' : 'fa-wand-sparkles') ?>"></i>
                                    </div>
                                    <div class="s-price-top">
                                        <?= getSetting('currency') ?>         <?= number_format($service['price'], 2) ?>
                                    </div>
                                    <h4 class="s-name-main"><?= htmlspecialchars($service['service_name']) ?></h4>
                                    <p class="s-desc-short"><?= htmlspecialchars(substr($service['description'], 0, 80)) ?>...
                                    </p>
                                    <a href="<?= BASE_URL ?>/booking/service/<?= $service['id'] ?>" class="btn-s-book">Book
                                        Service</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Comprehensive Reviews Section -->
                <div id="reviews" style="margin-top: 50px;">
                    <div class="panel-title" style="margin-left: 5px;"><i class="fa-solid fa-comments"></i> Client Reviews
                    </div>

                    <div class="card-panel">
                        <div class="rating-dashboard">
                            <div class="rating-score-box">
                                <span class="score-big">
                                    <?= number_format($stats['average_rating'] ?? 0, 1) ?>
                                </span>
                                <div class="score-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i
                                            class="<?= ($i <= floor($stats['average_rating'] ?? 0)) ? 'fa-solid fa-star' : 'fa-regular fa-star' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="score-count">
                                    <?= $stats['total_reviews'] ?? 0 ?> Verified Reviews
                                </span>
                            </div>
                            <div class="rating-bars">
                                <?php
                                $total_reviews = $stats['total_reviews'] ?: 1;
                                $star_counts = [
                                    5 => $stats['five_star'] ?? 0,
                                    4 => $stats['four_star'] ?? 0,
                                    3 => $stats['three_star'] ?? 0,
                                    2 => $stats['two_star'] ?? 0,
                                    1 => $stats['one_star'] ?? 0
                                ];
                                foreach ($star_counts as $stars => $count):
                                    $perc = ($count / $total_reviews) * 100;
                                    ?>
                                    <div class="bar-row">
                                        <span class="bar-label">
                                            <?= $stars ?> Stars
                                        </span>
                                        <div class="bar-bg">
                                            <div class="bar-fill" style="width: <?= $perc ?>%;"></div>
                                        </div>
                                        <span class="bar-perc">
                                            <?= round($perc) ?>%
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="review-list">
                            <?php if (empty($reviews)): ?>
                                <div style="text-align: center; padding: 40px 0;">
                                    <i class="fa-regular fa-comment-dots"
                                        style="font-size: 40px; color: #e2e8f0; margin-bottom: 15px;"></i>
                                    <p style="color: #94a3b8; font-weight: 600;">No reviews yet. Be the first to book!</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($reviews as $rev): ?>
                                    <div class="rev-item">
                                        <div class="rev-user-top">
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                <div
                                                    style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary-light); color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                                                    <?= strtoupper(substr($rev['customer_name'] ?? 'U', 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <span class="rev-name" style="color: #0f172a; font-weight: 700;">
                                                        <?= htmlspecialchars($rev['customer_name']) ?>
                                                    </span>
                                                    <div style="font-size: 11px; color: #94a3b8; font-weight: 600;">
                                                        <?= date('M d, Y', strtotime($rev['created_at'])) ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="rev-stars" style="color: #f59e0b;">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="<?= ($i <= $rev['rating']) ? 'fa-solid fa-star' : 'fa-regular fa-star' ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <div class="rev-text"
                                            style="color: #475569; font-size: 14px; line-height: 1.6; margin-top: 10px;">
                                            <?= nl2br(htmlspecialchars($rev['review_text'])) ?>
                                        </div>
                                        <?php if (isset($rev['service_name'])): ?>
                                            <div
                                                style="margin-top: 12px; padding: 4px 10px; background: #f8fafc; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; font-size: 11px; color: #64748b; font-weight: 700;">
                                                <i class="fa-solid fa-circle-check" style="color: #22c55e;"></i> Verified:
                                                <?= htmlspecialchars($rev['service_name']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="card-panel">
                    <div class="panel-title"><i class="fa-regular fa-clock"></i> Availability</div>
                    <?php
                    $days_of_week = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                    foreach ($days_of_week as $day):
                        $day_sched = $schedule[$day] ?? null;
                        $is_available = $day_sched && $day_sched['is_available'];
                        ?>
                        <div class="avail-row" <?= $day === 'sunday' ? 'style="border:0;"' : '' ?>>
                            <span class="avail-day"><?= ucfirst($day) ?></span>
                            <span class="avail-time <?= !$is_available ? 'closed' : '' ?>">
                                <?= $is_available ? date('h:i A', strtotime($day_sched['start_time'])) . ' - ' . date('h:i A', strtotime($day_sched['end_time'])) : 'Closed' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>

                    <div class="next-avail-card">
                        <div
                            style="font-size: 11px; font-weight: 800; color: var(--primary-color); text-transform: uppercase; margin-bottom: 4px;">
                            Next Available</div>
                        <div style="font-weight: 700; font-size: 15px;">
                            <?php
                            $today = strtolower(date('l'));
                            $today_data = $schedule[$today] ?? null;
                            if ($today_data && $today_data['is_available'] && date('H:i:s') < $today_data['end_time']) {
                                echo "Today, " . (date('H:i:s') < $today_data['start_time'] ? date('h:i A', strtotime($today_data['start_time'])) : "Available Now");
                            } else {
                                echo "Tomorrow, " . ($schedule[strtolower(date('l', strtotime('+1 day')))]['start_time'] ?? '09:00 AM');
                            }
                            ?>
                        </div>
                    </div>

                    <button type="button" class="nav-btn-large" data-toggle="modal" data-target="#quickBookModal"
                        style="border:none;">Quick Book</button>
                </div>

                <div class="card-panel" style="padding: 0; overflow: hidden;">
                    <div class="map-section" id="provider-map" style="height: 200px;">
                        <?php if (!$profile['latitude'] || !$profile['longitude']): ?>
                            <div
                                style="width: 100%; height: 100%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 12px; text-align: center; padding: 20px;">
                                Map location not provided.
                            </div>
                        <?php endif; ?>
                    </div>
                    <div style="padding: 20px;">
                        <div style="font-weight: 800; font-size: 15px; margin-bottom: 5px;">
                            <?= htmlspecialchars($profile['business_name'] ?: 'Headquarters') ?>
                        </div>
                        <div style="font-size: 13px; color: var(--text-secondary); line-height: 1.5;">
                            <?= htmlspecialchars($profile['address'] ?: 'Global Business Center, Suite 400') ?>
                        </div>
                        <?php if ($profile['latitude'] && $profile['longitude']): ?>
                            <div style="margin-top: 15px;">
                                <a href="https://www.google.com/maps/dir/?api=1&destination=<?= $profile['latitude'] ?>,<?= $profile['longitude'] ?>"
                                    target="_blank" class="btn btn-block btn-default"
                                    style="border-radius: 10px; font-weight: 700; color: var(--primary-color); border-color: var(--primary-color); padding: 10px;">
                                    <i class="fa-solid fa-location-arrow"></i> Get Directions
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div> <!-- closes card-panel 894 -->
            </div> <!-- closes col-md-4 856 -->
        </div> <!-- closes row 703 -->
    </div> <!-- closes container 642 -->

    <!-- Quick Book Modal -->
    <div class="modal fade" id="quickBookModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Quick Book with <?= htmlspecialchars($profile['full_name']) ?></h4>
                </div>
                <div class="modal-body">
                    <p class="text-muted" style="margin-bottom: 20px;">Choose a service to proceed to scheduling:</p>
                    <?php if (empty($services)): ?>
                        <p class="text-center py-4">No services available.</p>
                    <?php else: ?>
                        <?php foreach ($services as $s): ?>
                            <a href="<?= BASE_URL ?>/booking/schedule/<?= $s['id'] ?>" class="modal-service-link">
                                <div>
                                    <span class="m-s-title"><?= htmlspecialchars($s['service_name']) ?></span>
                                    <span style="font-size: 12px; color: #64748b;"><?= $s['duration'] ?> mins</span>
                                </div>
                                <div style="text-align: right;">
                                    <span
                                        class="m-s-price"><?= getSetting('currency') ?><?= number_format($s['price'], 2) ?></span>
                                    <i class="fa-solid fa-chevron-right" style="margin-left: 10px; color: #cbd5e1;"></i>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include 'app/views/partials/footer.php'; ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script
        src="https://maps.googleapis.com/maps/api/js?key=<?= getSetting('google_maps_api_key') ?>&callback=initProviderMap"
        async defer></script>
    <script>
        function switchPolicy(tab) {
            $('.policy-tab-btn').removeClass('active');
            $('.policy-content').removeClass('active');

            $('#btn-policy-' + tab).addClass('active');
            $('#policy-content-' + tab).addClass('active');
        }

        function initProviderMap() {
            // Init Map if coordinates exist
            const lat = <?= $profile['latitude'] ?: 'null' ?>;
            const lng = <?= $profile['longitude'] ?: 'null' ?>;

            if (lat && lng) {
                const map = new google.maps.Map(document.getElementById('provider-map'), {
                    center: { lat: lat, lng: lng },
                    zoom: 15,
                    mapTypeControl: false,
                    streetViewControl: false
                });

                new google.maps.Marker({
                    position: { lat: lat, lng: lng },
                    map: map
                });
            }
        }
    </script>
</body>

</html>