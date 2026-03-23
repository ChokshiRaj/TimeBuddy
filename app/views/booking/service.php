<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($service['service_name']) ?> | <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary-color: #3b7d7a;
            --primary-hover: #2d615e;
            --primary-light: #eef5f4;
            --text-main: #1a1a1a;
            --text-secondary: #64748b;
            --bg-body: #f8fafc;
            --border-color: #e2e8f0;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding-top: 80px;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            overflow-x: hidden;
        }

        /* Breadcrumbs */
        .breadcrumb-container {
            padding: 20px 0;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .breadcrumb-container a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb-container span {
            margin: 0 8px;
            color: #cbd5e1;
        }

        /* Hero Image Carousel */
        .hero-carousel {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            height: 550px;
        }

        .carousel-inner img {
            width: 100%;
            height: 550px;
            object-fit: contain;
            background-color: #ffffff;
        }

        .carousel-control {
            width: 50px;
            height: 50px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.9) !important;
            border-radius: 50%;
            border: 1px solid var(--border-color);
            color: var(--text-main) !important;
            text-shadow: none;
            opacity: 0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 20px;
            z-index: 10;
        }

        .hero-carousel:hover .carousel-control {
            opacity: 1;
        }

        .carousel-indicators {
            bottom: 20px;
        }

        .carousel-indicators li {
            width: 30px;
            height: 4px;
            border-radius: 2px;
            border: none;
            background-color: rgba(255, 255, 255, 0.5);
            transition: all 0.3s ease;
        }

        .carousel-indicators .active {
            width: 45px;
            background-color: white;
            height: 4px;
        }

        /* Main Content Grid */
        .content-grid {
            margin-bottom: 60px;
        }

        /* Left Column */
        .service-title {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 12px;
            color: #0f172a;
            letter-spacing: -1px;
        }

        .rating-summary {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
            font-size: 15px;
            font-weight: 600;
        }

        .rating-summary i {
            color: #f59e0b;
        }

        .rating-summary span {
            color: var(--text-secondary);
        }

        .service-info-text {
            font-size: 16px;
            line-height: 1.8;
            color: #475569;
            margin-bottom: 40px;
        }

        /* Detail Tags/Cards */
        .section-header {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1e293b;
        }

        .details-row {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }

        .detail-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 20px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
            min-width: 150px;
            transition: transform 0.2s ease;
        }

        .detail-icon {
            display: none !important;
        }

        .detail-info label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 800;
            color: var(--text-secondary);
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .detail-info span {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        /* Provider Section */
        .provider-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 40px;
            position: relative;
        }

        .provider-flex {
            display: flex;
            gap: 25px;
            align-items: flex-start;
        }

        .provider-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary-light);
        }

        .provider-meta {
            flex-grow: 1;
        }

        .provider-name-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .provider-name {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
        }

        .provider-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #f59e0b;
            font-weight: 700;
            font-size: 14px;
        }

        .card-mini-price {
            font-size: 18px;
            font-weight: 800;
            color: var(--primary-color);
        }

        /* Mobile Specific & Sticky Bar */

        .mobile-sticky-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            padding: 15px 20px;
            display: none;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.1);
            z-index: 9999;
            border-top: 1px solid var(--border-color);
        }

        .sticky-price-wrap {
            display: flex;
            flex-direction: column;
        }

        .sticky-price-label {
            font-size: 10px;
            font-weight: 800;
            color: var(--text-secondary);
            text-transform: uppercase;
        }

        .sticky-price-val {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
        }

        .btn-sticky-book {
            background: var(--primary-color);
            color: #fff !important;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 14px;
            text-decoration: none !important;
        }

        @media (max-width: 768px) {
            .mobile-booking-card {
                display: block;
                margin-bottom: 40px;
            }

            .mobile-sticky-bar {
                display: flex;
            }
        }

        .mobile-booking-card {
            display: none;
        }

        .provider-creds {
            font-size: 13px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .provider-bio {
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
            margin-bottom: 20px;
        }

        .btn-view-profile {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 14px;
            color: var(--primary-color);
            text-decoration: none !important;
        }

        .online-status {
            width: 10px;
            height: 10px;
            background: #22c55e;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }

        /* Sidebar Booking Card */
        .booking-sidebar {
            position: sticky;
            top: 100px;
        }

        .booking-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
            margin-bottom: 25px;
        }

        .fee-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .fee-value {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 25px;
        }

        .feature-list {
            margin-bottom: 30px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 14px;
            font-weight: 500;
            color: #475569;
        }

        .feature-item i {
            font-size: 14px;
            width: 20px;
            text-align: center;
        }

        .btn-booking-main {
            width: 100%;
            height: 56px;
            background: var(--primary-color);
            color: #fff !important;
            border-radius: 12px;
            font-weight: 800;
            font-size: 16px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            text-decoration: none !important;
        }

        .btn-booking-main:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 125, 122, 0.25);
        }

        .booking-footer-note {
            font-size: 12px;
            text-align: center;
            color: var(--text-secondary);
            line-height: 1.5;
        }

        /* Location Card */
        .location-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 25px;
        }

        .map-wrapper {
            width: 100%;
            height: 160px;
            border-radius: 12px;
            margin-bottom: 15px;
            background: #f1f5f9;
            overflow: hidden;
        }

        .location-address {
            font-size: 13px;
            line-height: 1.5;
            color: #475569;
            font-weight: 500;
        }


        /* Mobile Adjustments */
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
                padding-bottom: 90px;
                overflow-x: hidden;
            }

            .hero-carousel {
                margin: 0 -15px 30px;
                border-radius: 0;
            }

            .hero-carousel,
            .carousel-inner,
            .carousel-inner .item {
                height: 300px !important;
            }

            .carousel-inner img {
                height: 300px !important;
                object-fit: contain !important;
                background-color: #ffffff;
            }

            .service-title {
                font-size: 28px;
            }

            .provider-flex {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .provider-name-row {
                flex-direction: column;
                gap: 10px;
            }

            .booking-sidebar {
                display: none;
            }

            .review-container {
                padding: 20px !important;
            }

            .service-card-mini {
                flex: 0 0 280px;
            }
        }

        /* Premium Related Services Carousel */
        .upsell-section {
            margin-top: 80px;
            margin-bottom: 80px;
        }

        .carousel-track-container {
            position: relative;
            margin: 0 -15px;
        }

        .carousel-track {
            display: flex;
            gap: 25px;
            overflow-x: auto;
            padding: 20px 15px 40px;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .carousel-track::-webkit-scrollbar {
            display: none;
        }

        .service-card-mini {
            flex: 0 0 320px;
            background: #fff;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            display: flex;
            flex-direction: column;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .service-card-mini:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border-color: var(--primary-color);
        }

        .card-mini-img-wrapper {
            position: relative;
            height: 190px;
            overflow: hidden;
        }

        .card-mini-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .service-card-mini:hover .card-mini-img {
            transform: scale(1.1);
        }

        .card-mini-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--primary-color);
            color: #fff;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 10px rgba(59, 125, 122, 0.3);
        }

        .card-mini-content {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .card-mini-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-mini-provider {
            font-size: 13px;
            color: var(--text-secondary);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 15px;
        }

        .card-mini-meta {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid #f1f5f9;
        }

        .card-mini-price {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
        }

        .card-mini-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            font-weight: 700;
            font-size: 14px;
            color: #f59e0b;
        }

        .btn-mini-book {
            margin-top: 15px;
            width: 100%;
            background: var(--primary-color);
            color: #fff !important;
            text-align: center;
            padding: 10px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none !important;
            display: block;
            transition: all 0.2s ease;
        }

        .btn-mini-book:hover {
            background: var(--primary-hover);
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <!-- Breadcrumbs -->
        <div class="breadcrumb-container">
            <a href="<?= BASE_URL ?>">Home</a>
            <span>/</span>
            <a href="<?= BASE_URL ?>/booking/browse"><?= htmlspecialchars($service['category_name']) ?></a>
            <span>/</span>
            <?= htmlspecialchars($service['service_name']) ?>
        </div>

        <!-- Hero Carousel -->
        <div id="serviceCarousel" class="carousel slide hero-carousel" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#serviceCarousel" data-slide-to="0" class="active"></li>
                <?php if (isset($service['image_path_2']) && $service['image_path_2']): ?>
                    <li data-target="#serviceCarousel" data-slide-to="1"></li>
                <?php endif; ?>
                <?php if (isset($service['image_path_3']) && $service['image_path_3']): ?>
                    <li data-target="#serviceCarousel" data-slide-to="2"></li>
                <?php endif; ?>
            </ol>

            <div class="carousel-inner">
                <div class="item active">
                    <img src="<?= $service['image_path'] ? BASE_URL . '/' . $service['image_path'] : 'https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200' ?>"
                        alt="Service Image 1">
                </div>
                <?php if (isset($service['image_path_2']) && $service['image_path_2']): ?>
                    <div class="item">
                        <img src="<?= BASE_URL . '/' . $service['image_path_2'] ?>" alt="Service Image 2">
                    </div>
                <?php endif; ?>
                <?php if (isset($service['image_path_3']) && $service['image_path_3']): ?>
                    <div class="item">
                        <img src="<?= BASE_URL . '/' . $service['image_path_3'] ?>" alt="Service Image 3">
                    </div>
                <?php endif; ?>
            </div>

            <?php if ((isset($service['image_path_2']) && $service['image_path_2']) || (isset($service['image_path_3']) && $service['image_path_3'])): ?>
                <a class="left carousel-control" href="#serviceCarousel" data-slide="prev">
                    <span style="font-size: 24px; font-weight: 300;">&lsaquo;</span>
                </a>
                <a class="right carousel-control" href="#serviceCarousel" data-slide="next">
                    <span style="font-size: 24px; font-weight: 300;">&rsaquo;</span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Content Grid -->
        <div class="row content-grid">
            <!-- Left Column -->
            <div class="col-md-7 col-sm-12 col-xs-12">
                <h1 class="service-title">
                    <?= htmlspecialchars($service['service_name']) ?>
                </h1>

                <div class="rating-summary" style="color: #f59e0b; font-weight: 700;">
                    <?= number_format($service['service_avg_rating'] ?? 0, 1) ?> Rating
                    <span style="color: var(--text-secondary); font-weight: 500; margin-left: 5px;">
                        (<?= $service['service_total_reviews'] ?? 0 ?> reviews)
                    </span>
                </div>

                <div class="service-info-text">
                    <?= nl2br(htmlspecialchars($service['description'])) ?>
                </div>


                <h3 class="section-header">Service Details</h3>
                <div class="details-row">
                    <div class="detail-card">
                        <div class="detail-info">
                            <label>Duration</label>
                            <span><?= $service['duration'] ?> Minutes</span>
                        </div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-info">
                            <label>Price</label>
                            <span><?= getSetting('currency') ?><?= number_format($service['price'], 2) ?></span>
                        </div>
                    </div>
                    <?php if (!empty($service['mode_name'])): ?>
                        <?php 
                            $modeNameLower = strtolower(trim($service['mode_name'] ?? ''));
                            $isHybrid = ($service['service_mode_id'] == 3 || $modeNameLower == 'hybrid');
                            $isHome = ($service['service_mode_id'] == 2 || strpos($modeNameLower, 'home') !== false);
                        ?>
                        <div class="detail-card">
                            <div class="detail-info">
                                <label>Delivery Method</label>
                                <span style="color: var(--primary-color); font-weight: 700;">
                                    <?php if ($isHybrid): ?>
                                        <i class="fa-solid fa-arrows-rotate" style="font-size: 12px; margin-right: 4px;"></i> Flexible: Home or Office
                                    <?php elseif ($isHome): ?>
                                        <i class="fa-solid fa-house" style="font-size: 12px; margin-right: 4px;"></i> Home Service Only
                                    <?php else: ?>
                                        <i class="fa-solid fa-building" style="font-size: 12px; margin-right: 4px;"></i> Office Visit Only
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>


                <div class="mobile-booking-card">
                    <div class="booking-card">
                        <div class="fee-label">Price</div>
                        <div class="fee-value"><?= getSetting('currency') ?><?= number_format($service['price'], 2) ?>
                        </div>

                        <div class="feature-list">
                            <div class="feature-item">
                                <?= ($service['auto_confirm'] ?? 1) ? 'Instant confirmation' : 'Provider reviews booking' ?>
                            </div>
                            <div class="feature-item">
                                Secure online payment
                            </div>
                            <div class="feature-item">
                                Free cancellation up to 24h
                            </div>
                        </div>

                        <a href="<?= BASE_URL ?>/booking/schedule/<?= $service['id'] ?>" class="btn-booking-main">
                            Book Appointment
                        </a>

                    </div>
                </div>

                <h3 class="section-header">About the Provider</h3>
                <div class="provider-card">
                    <div class="provider-flex">
                        <img src="<?= $service['provider_avatar'] ? BASE_URL . '/' . $service['provider_avatar'] : 'https://ui-avatars.com/api/?name=' . urlencode($service['provider_name']) . '&size=200&background=3b7d7a&color=fff' ?>"
                            class="provider-avatar" alt="<?= htmlspecialchars($service['provider_name']) ?>">

                        <div class="provider-meta">
                            <div class="provider-name-row">
                                <div class="provider-name"><?= htmlspecialchars($service['provider_name']) ?></div>
                                <div class="provider-rating" style="color: #f59e0b;">
                                    <?= number_format($stats['avg_rating'] ?? 0, 1) ?> Rating
                                </div>
                            </div>
                            <div class="provider-creds">
                                Licensed <?= htmlspecialchars($service['category_name']) ?> Specialist •
                                <?= $service['years_experience'] ?? 0 ?> Years Exp.
                            </div>
                            <div class="provider-bio">
                                <?= htmlspecialchars($service['service_description'] ?? 'Highly professional service provided with care and expertise.') ?>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <a href="<?= BASE_URL ?>/booking/provider/<?= $service['provider_id'] ?>?from_service=<?= $service['id'] ?>"
                                    class="btn-view-profile">
                                    View Profile
                                </a>
                                <?php if (isset($service['is_available_today']) && $service['is_available_today']): ?>
                                    <div
                                        style="display: flex; align-items: center; font-size: 13px; font-weight: 600; color: #22c55e;">
                                        <span class="online-status"></span> Available Today
                                    </div>
                                <?php else: ?>
                                    <div
                                        style="display: flex; align-items: center; font-size: 13px; font-weight: 600; color: #ef4444;">
                                        <span class="online-status" style="background: #ef4444;"></span> Office Closed Today
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column / Sidebar -->
            <div class="col-md-4 col-md-offset-1 col-sm-12 col-xs-12">
                <div class="booking-sidebar">
                    <div class="booking-card">
                        <div class="fee-label">Price</div>
                        <div class="fee-value"><?= getSetting('currency') ?><?= number_format($service['price'], 2) ?>
                        </div>

                        <div class="feature-list">
                            <div class="feature-item">
                                Secure online payment
                            </div>
                            <?php if (!empty($service['mode_name'])): ?>
                                <div class="feature-item">
                                    <span><strong>Delivery:</strong> <?= htmlspecialchars($service['mode_name']) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="feature-item">
                                <?= ($service['auto_confirm'] ?? 1) ? 'Instant confirmation' : 'Provider reviews booking' ?>
                            </div>
                        </div>

                        <a href="<?= BASE_URL ?>/booking/schedule/<?= $service['id'] ?>" class="btn-booking-main">
                            Book Appointment
                        </a>

                    </div>

                    <h3 class="section-header">Location</h3>
                    <div class="location-card">
                        <div class="map-wrapper" id="service-map" style="height: 200px;">
                            <?php if (!$service['latitude'] || !$service['longitude']): ?>
                                <div
                                    style="width: 100%; height: 100%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 12px; text-align: center; padding: 20px;">
                                    Location not pinpointed on map.
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="location-address">
                            <strong><?= htmlspecialchars($service['business_name']) ?></strong><br>
                            <?= htmlspecialchars($service['business_address'] ?? 'Clinic/Office Location') ?>
                            <?php if ($service['latitude'] && $service['longitude']): ?>
                                <div style="margin-top: 12px;">
                                    <a href="https://www.google.com/maps/dir/?api=1&destination=<?= $service['latitude'] ?>,<?= $service['longitude'] ?>"
                                        target="_blank" class="btn btn-default btn-sm"
                                        style="border-radius: 8px; font-weight: 700; color: var(--primary-color); border-color: var(--primary-color);">
                                        Get Directions
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Related Services -->
        <?php if (!empty($related) || !empty($same_provider_services)): ?>
            <div class="upsell-section">
                <h3 class="section-header">More Services You Might Like</h3>
                <div class="carousel-track-container">
                    <div class="carousel-track">
                        <?php
                        $all_related = array_merge($same_provider_services, $related ?? []);
                        $unique_related = [];
                        foreach ($all_related as $item) {
                            if (!isset($unique_related[$item['id']]) && $item['id'] != $service['id']) {
                                $unique_related[$item['id']] = $item;
                            }
                        }
                        foreach ($unique_related as $rel):
                            ?>
                            <div class="service-card-mini"
                                onclick="location.href='<?= BASE_URL ?>/booking/service/<?= $rel['id'] ?>'">
                                <div class="card-mini-img-wrapper">
                                    <span class="card-mini-badge"><?= htmlspecialchars($rel['category_name']) ?></span>
                                    <img src="<?= $rel['image_path'] ? BASE_URL . '/' . $rel['image_path'] : 'https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80' ?>"
                                        class="card-mini-img" alt="<?= htmlspecialchars($rel['service_name']) ?>">
                                </div>
                                <div class="card-mini-content">
                                    <div class="card-mini-title"><?= htmlspecialchars($rel['service_name']) ?></div>
                                    <div class="card-mini-provider">
                                        <?= htmlspecialchars($rel['business_name']) ?>
                                    </div>
                                    <div class="card-mini-meta"
                                        style="display: flex; justify-content: space-between; align-items: baseline;">
                                        <div class="card-mini-rating" style="color: #f59e0b; font-size: 13px;">
                                            Rating: <?= number_format($rel['avg_rating'] ?? 0, 1) ?>
                                        </div>
                                        <div class="card-mini-price" style="font-weight: 800;">
                                            <?= getSetting('currency') ?>        <?= number_format($rel['price'], 2) ?>
                                        </div>
                                    </div>
                                    <a href="<?= BASE_URL ?>/booking/service/<?= $rel['id'] ?>" class="btn-mini-book">
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Reviews -->
        <h3 class="section-header" style="margin-top: 60px;">Customer Reviews</h3>
        <div class="review-container"
            style="background: #fff; border: 1px solid var(--border-color); border-radius: 20px; padding: 40px; margin-bottom: 80px;">
            <?php if (empty($reviews)): ?>
                <div style="text-align: center; padding: 40px 0;">
                    <p style="color: var(--text-secondary); font-weight: 600;">No reviews yet for this service.</p>
                </div>
            <?php else: ?>
                <?php foreach (array_slice($reviews, 0, 5) as $review): ?>
                    <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 30px; margin-bottom: 30px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div
                                    style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary-light); color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                                    <?= strtoupper(substr($review['customer_name'] ?? 'U', 0, 1)) ?>
                                </div>
                                <div>
                                    <div
                                        style="font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                        <?= htmlspecialchars($review['customer_name'] ?? 'User') ?>
                                    </div>
                                    <div style="font-size: 12px; color: var(--text-secondary);">
                                        <?= date('M d, Y', strtotime($review['created_at'])) ?>
                                    </div>
                                    <div style="font-weight: 700; color: #f59e0b; font-size: 13px; margin-top: 4px;">
                                        Rating: <?= number_format($review['rating'] ?? 0, 1) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p style="font-size: 15px; line-height: 1.6; color: #475569; margin: 0;">
                            <?= htmlspecialchars($review['review_text'] ?? $review['comment'] ?? 'Highly satisfied with the professional service.') ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'app/views/partials/footer.php'; ?>

    <!-- Mobile Sticky Bottom Bar -->
    <div class="mobile-sticky-bar">
        <div class="sticky-price-wrap">
            <span class="sticky-price-label">Price</span>
            <span
                class="sticky-price-val"><?= getSetting('currency') ?><?= number_format($service['price'], 2) ?></span>
        </div>
        <a href="<?= BASE_URL ?>/booking/schedule/<?= $service['id'] ?>" class="btn-sticky-book">Book Now</a>
    </div>

    <script
        src="https://maps.googleapis.com/maps/api/js?key=<?= getSetting('google_maps_api_key') ?>&callback=initServiceMap"
        async defer></script>
    <script>
        function initServiceMap() {
            // Init Map if coordinates exist
            const lat = <?= $service['latitude'] ?: 'null' ?>;
            const lng = <?= $service['longitude'] ?: 'null' ?>;

            if (lat && lng) {
                const mapOptions = {
                    center: { lat: lat, lng: lng },
                    zoom: 15,
                    disableDefaultUI: true,
                    gestureHandling: 'none',
                    zoomControl: false
                };

                const map = new google.maps.Map(document.getElementById('service-map'), mapOptions);

                new google.maps.Marker({
                    position: { lat: lat, lng: lng },
                    map: map
                });
            }
        }
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>

</html>