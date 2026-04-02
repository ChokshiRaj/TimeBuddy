<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discover Services – <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <style>
        :root {
            --primary-color: #3b7d7a;
            --primary-hover: #2d615e;
            --primary-light: #eef5f4;
            --bg-color: #f8f9fa;
            --text-main: #202124;
            --text-secondary: #5f6368;
            --border-color: #dadce0;
            --card-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            --card-hover-shadow: 0 10px 25px rgba(59, 125, 122, 0.15);
        }

        /* Fix for misplaced cards in grid */
        .results-grid {
            display: flex;
            flex-wrap: wrap;
        }

        .results-grid::before,
        .results-grid::after {
            display: none !important;
        }

        .results-grid > [class*='col-'] {
            display: flex;
            flex-direction: column;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            padding-top: 80px;
        }

        .filter-top-bar {
            background: #fff;
            padding: 25px;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        .filter-row {
            display: flex;
            gap: 20px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .filter-item {
            flex: 1;
            min-width: 200px;
        }

        .filter-group {
            margin-bottom: 25px;
        }

        .filter-label {
            font-weight: 800;
            font-size: 14px;
            color: var(--text-main);
            margin-bottom: 12px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }



        .availability-badge {
            background: #dcfce7;
            color: #166534;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .availability-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            background: #22c55e;
            border-radius: 50%;
        }

        .distance-tag {
            font-size: 12px;
            color: var(--text-secondary);
            font-weight: 600;
        }

        .btn-search-main {
            background: var(--primary-color);
            color: #fff;
            padding: 12px 25px;
            border-radius: 10px;
            border: none;
            font-weight: 700;
            width: 100%;
        }

        .service-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            margin-bottom: 30px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            display: flex;
            flex-direction: column;
            width: 100%;
            height: calc(100% - 30px); /* Account for margin-bottom */
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--card-hover-shadow);
            border-color: var(--primary-color);
        }

        .card-image-wrapper {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .card-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .service-card:hover .card-image-wrapper img {
            transform: scale(1.1);
        }

        .category-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255, 255, 255, 0.95);
            color: var(--primary-color);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            z-index: 2;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .card-content {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .card-title {
            font-weight: 800;
            font-size: 18px;
            margin: 0 0 8px 0;
            color: var(--text-main);
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-rating-row {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 15px;
        }

        .card-rating-row i {
            color: #ffc107;
            font-size: 14px;
        }

        .card-rating-value {
            font-weight: 700;
            color: var(--text-main);
            font-size: 14px;
        }

        .card-reviews {
            color: var(--text-secondary);
            font-size: 13px;
        }

        .card-footer {
            border-top: 1px solid var(--border-color);
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .price-section {
            display: flex;
            flex-direction: column;
        }

        .price-label {
            font-size: 11px;
            color: var(--text-secondary);
            font-weight: 700;
            text-transform: uppercase;
        }

        .price-amount {
            font-size: 20px;
            font-weight: 800;
            color: var(--primary-color);
        }

        .filter-item input:focus, .filter-item select:focus {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px rgba(59, 125, 122, 0.1) !important;
            outline: none;
        }

        .btn-search-main:hover {
            transform: translateY(-2px);
            background: var(--primary-hover) !important;
        }

        /* ─────────────────────────────────────────
           RESPONSIVE REFINEMENTS
        ───────────────────────────────────────── */
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }
            .filter-top-bar {
                padding: 15px;
                border-radius: 12px;
                margin-bottom: 20px;
            }
            .filter-row {
                flex-direction: column;
                gap: 12px;
                align-items: stretch;
            }
            .filter-item {
                min-width: 100%;
            }
            .filter-label {
                font-size: 12px;
                margin-bottom: 6px;
            }
            .input-group-addon {
                padding: 6px 12px;
            }
            .btn-search-main {
                padding: 14px;
            }
            .filter-row[style*="margin-top: 20px"] {
                margin-top: 15px !important;
                padding-top: 0 !important;
                flex-direction: column !important;
                align-items: stretch !important;
            }
            .service-card {
                margin-bottom: 20px;
            }
            .card-image-wrapper {
                height: 160px;
            }
            .results-header {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 10px;
            }
            .results-header h2 {
                font-size: 20px;
            }
            /* Hide non-essential spacing on mobile */
            div[style*="flex-grow: 1"] {
                display: none;
            }
            div[style*="padding-top: 20px"], div[style*="padding-top: 25px"] {
                padding-top: 0 !important;
                width: 100%;
            }
            #filterForm .btn {
                width: 100%;
                margin-bottom: 10px;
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

        @media (max-width: 480px) {
            .container {
                padding-left: 10px;
                padding-right: 10px;
            }
            .card-content {
                padding: 15px;
            }
            .card-title {
                font-size: 16px;
            }
            .price-amount {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <div class="row">
            <!-- Top Filter Bar -->
            <div class="col-md-12">
                <div class="filter-top-bar">
                    <form id="filterForm" action="<?= BASE_URL ?>/booking/browse" method="GET">
                        <div class="filter-row">
                            <div class="filter-item" style="flex: 2; min-width: 250px;">
                                <label class="filter-label">Search Services or Business</label>
                                <div class="input-group" style="width: 100%;">
                                    <span class="input-group-addon" style="background: #fff; border-right: none; border-radius: 10px 0 0 10px;">
                                        <i class="fa fa-search" style="color: var(--primary-color);"></i>
                                    </span>
                                    <input type="text" name="q" class="form-control" placeholder="Try 'Haircut' or 'Zens Salon'..."
                                        style="border-left: none; border-radius: 0 10px 10px 0; height: 45px;"
                                        value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="filter-item">
                                <label class="filter-label">Category</label>
                                <select name="category" class="form-control" style="height: 45px; border-radius: 10px;" onchange="this.form.submit()">
                                    <option value="">All Categories</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= ($filters['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label class="filter-label">Service Mode</label>
                                <select name="mode" class="form-control" style="height: 45px; border-radius: 10px;" onchange="this.form.submit()">
                                    <option value="">Any Mode</option>
                                    <?php foreach ($modes as $m): ?>
                                        <option value="<?= $m['id'] ?>" <?= ($filters['service_mode_id'] == $m['id']) ? 'selected' : '' ?>><?= htmlspecialchars($m['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label class="filter-label">Min Rating</label>
                                <select name="rating" class="form-control" style="height: 45px; border-radius: 10px;" onchange="this.form.submit()">
                                    <option value="">Any Rating</option>
                                    <option value="4" <?= ($filters['min_rating'] == 4) ? 'selected' : '' ?>>4+ Stars</option>
                                    <option value="3" <?= ($filters['min_rating'] == 3) ? 'selected' : '' ?>>3+ Stars</option>
                                    <option value="2" <?= ($filters['min_rating'] == 2) ? 'selected' : '' ?>>2+ Stars</option>
                                </select>
                            </div>
                        </div>

                        <div class="filter-row" style="margin-top: 20px; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 20px;">
                            <div class="filter-item">
                                <label class="filter-label">Max Price</label>
                                <select name="max_price" class="form-control" style="height: 40px; border-radius: 8px;" onchange="this.form.submit()">
                                    <option value="">Any Price</option>
                                    <option value="500" <?= ($filters['max_price'] == 500) ? 'selected' : '' ?>>Under <?= getSetting('currency') ?: '₹' ?>500</option>
                                    <option value="1000" <?= ($filters['max_price'] == 1000) ? 'selected' : '' ?>>Under <?= getSetting('currency') ?: '₹' ?>1000</option>
                                    <option value="2000" <?= ($filters['max_price'] == 2000) ? 'selected' : '' ?>>Under <?= getSetting('currency') ?: '₹' ?>2000</option>
                                    <option value="5000" <?= ($filters['max_price'] == 5000) ? 'selected' : '' ?>>Under <?= getSetting('currency') ?: '₹' ?>5000</option>
                                    <option value="10000" <?= ($filters['max_price'] == 10000) ? 'selected' : '' ?>>Under <?= getSetting('currency') ?: '₹' ?>10000</option>
                                </select>
                            </div>

                            <div class="filter-item" style="display: flex; gap: 20px; align-items: center; padding-top: 25px;">
                                <label style="margin: 0; cursor: pointer; font-weight: 600; color: #475569; display: flex; align-items: center; gap: 8px;">
                                    <input type="checkbox" name="available_now" value="1"
                                        <?= $filters['available_now'] ? 'checked' : '' ?> onchange="this.form.submit()"
                                        style="width: 18px; height: 18px; margin: 0;">
                                    Available Today
                                </label>
                            </div>

                            <div style="flex-grow: 1;"></div>

                            <div style="display: flex; gap: 10px; padding-top: 20px;">
                                <a href="<?= BASE_URL ?>/booking/browse" class="btn" 
                                   style="background: #f1f5f9; color: #475569; font-weight: 700; border-radius: 10px; padding: 12px 20px;">
                                    <i class="fa fa-times-circle"></i> Clear Filters
                                </a>
                                <button type="submit" class="btn-search-main"
                                    style="width: auto; padding: 12px 40px; background: var(--primary-color); box-shadow: 0 4px 12px rgba(59, 125, 122, 0.25);">
                                    Apply Search
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-md-12">

                <div class="results-header"
                    style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h2 style="font-weight: 800; margin: 0;">Explore Results</h2>
                </div>

                <div class="row results-grid">
                    <?php if (empty($services)): ?>
                        <div class="col-xs-12 text-center"
                            style="padding: 100px 20px; background: #fff; border-radius: 24px; border: 1px dashed #cbd5e1; margin: 20px 0 60px;">
                            <div
                                style="background: #f1f5f9; width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
                                <i class="fa fa-search" style="font-size: 36px; color: #64748b; opacity: 0.8;"></i>
                            </div>
                            <h3 style="font-weight: 800; color: #0f172a; margin-bottom: 15px; font-size: 24px;">No services found</h3>
                            <p style="color: #64748b; font-size: 16px; max-width: 480px; margin: 0 auto 35px; line-height: 1.6;">
                                We couldn't find any services matching your current filters. Try adjusting your search terms or clearing your filters to see more results.
                            </p>
                            <a href="<?= BASE_URL ?>/booking/browse" class="btn"
                                style="background: var(--primary-color); color: #fff; font-weight: 700; border-radius: 12px; padding: 14px 35px; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(59, 125, 122, 0.2);">
                                <i class="fa fa-refresh" style="margin-right: 8px;"></i> Show all services
                            </a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($services as $service): ?>
                            <div class="col-md-3 col-sm-6">
                                <div class="service-card"
                                    onclick="location.href='<?= BASE_URL ?>/booking/service/<?= $service['id'] ?>'">
                                    <div class="card-image-wrapper">
                                        <span class="category-badge"><?= htmlspecialchars($service['category_name']) ?></span>
                                        <?php 
                                            $modeIcon = 'fa-building-o'; // Default Office
                                            if ($service['service_mode_id'] == 2 || strpos(strtolower($service['mode_name']), 'home') !== false) {
                                                $modeIcon = 'fa-home';
                                            } elseif ($service['service_mode_id'] == 3 || strtolower($service['mode_name']) == 'hybrid') {
                                                $modeIcon = 'fa-refresh';
                                            }
                                        ?>
                                        <span class="mode-badge"
                                            style="position: absolute; bottom: 15px; left: 15px; background: rgba(59, 125, 122, 0.9); color: white; padding: 4px 10px; border-radius: 6px; font-size: 10px; font-weight: 700;">
                                            <i class="fa <?= $modeIcon ?>"></i>
                                            <?= htmlspecialchars($service['mode_name']) ?>
                                        </span>
                                        <img src="<?= $service['image_path'] ? BASE_URL . '/' . $service['image_path'] : 'https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80' ?>"
                                            alt="<?= htmlspecialchars($service['service_name']) ?>">
                                    </div>
                                    <div class="card-content">
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                            <?php if (isset($service['is_available_today']) && $service['is_available_today']): ?>
                                                <div class="availability-badge">Available Today</div>
                                            <?php else: ?>
                                                <div class="availability-badge"
                                                    style="background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                                    <span
                                                        style="width: 6px; height: 6px; background: #ef4444; border-radius: 50%;"></span>
                                                    Office Closed
                                                </div>
                                            <?php endif; ?>
                                            <?php if (isset($service['distance'])): ?>
                                                <div class="distance-tag"><i class="fa fa-map-marker"></i>
                                                    <?= round($service['distance'], 1) ?> km</div>
                                            <?php endif; ?>
                                        </div>
                                        <h3 class="card-title"><?= htmlspecialchars($service['service_name']) ?></h3>
                                        <div style="margin-bottom: 15px; font-size: 13px; color: #64748b; font-weight: 600;">
                                            <i class="fa fa-building-o"></i> <?= htmlspecialchars($service['business_name']) ?>
                                        </div>
                                        <div class="card-rating-row">
                                            <i class="fa fa-star"></i>
                                            <span
                                                class="card-rating-value"><?= number_format($service['avg_rating'], 1) ?></span>
                                            <span class="card-reviews">(<?= $service['total_reviews'] ?>)</span>
                                        </div>
                                        <div class="card-footer">
                                            <div class="price-section">
                                                <span class="price-label">Price</span>
                                                <div class="price-amount">
                                                    <?= getSetting('currency') ?>        <?= number_format($service['price'], 2) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <?php
                    // Build query string for pagination links starting with existing filters
                    $queryParams = $_GET;
                    ?>
                    <div class="pagination-container">
                        <?php if ($currentPage > 1): ?>
                            <?php $queryParams['page'] = $currentPage - 1; ?>
                            <a href="?<?= http_build_query($queryParams) ?>" class="pg-btn wide">
                                <i class="fa fa-chevron-left" style="margin-right: 6px;"></i> Prev
                            </a>
                        <?php else: ?>
                            <span class="pg-btn wide disabled"><i class="fa fa-chevron-left" style="margin-right: 6px;"></i> Prev</span>
                        <?php endif; ?>

                        <?php
                        $start = max(1, $currentPage - 2);
                        $end = min($totalPages, $currentPage + 2);
                        for ($i = $start; $i <= $end; $i++): 
                            $queryParams['page'] = $i;
                        ?>
                            <a href="?<?= http_build_query($queryParams) ?>" class="pg-btn <?= ($i == $currentPage) ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <?php $queryParams['page'] = $currentPage + 1; ?>
                            <a href="?<?= http_build_query($queryParams) ?>" class="pg-btn wide">
                                Next <i class="fa fa-chevron-right" style="margin-left: 6px;"></i>
                            </a>
                        <?php else: ?>
                            <span class="pg-btn wide disabled">Next <i class="fa fa-chevron-right" style="margin-left: 6px;"></i></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'app/views/partials/footer.php'; ?>

    <script>
    </script>
</body>

</html>