<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Management - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .container {
            padding-bottom: 50px;
        }

        .page-header {
            border: none;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-header h2 {
            font-weight: 800;
            color: #1e1b4b;
            margin: 0;
            font-size: 28px;
            letter-spacing: -0.025em;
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
        }

        .stat-card .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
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

        /* Filter Bar */
        .filter-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            height: 46px;
            box-shadow: none;
            font-size: 14px;
            transition: all 0.2s;
            background: #fbfcfc;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            background: #fff;
        }

        .btn-filter {
            background: #4f46e5;
            color: white;
            border-radius: 10px;
            height: 46px;
            font-weight: 700;
            border: none;
            padding: 0 25px;
            transition: all 0.2s;
            display: inline-block;
            line-height: 46px;
            text-decoration: none;
            text-align: center;
        }

        .btn-filter:hover {
            background: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
            color: #fff;
            text-decoration: none;
        }

        /* Table Styling */
        .table-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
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
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Status Badges */
        .badge {
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: none;
        }

        .badge-active {
            background: #ecfdf5;
            color: #10b981;
        }

        .badge-inactive {
            background: #fff1f2;
            color: #f43f5e;
        }

        /* Service Image */
        .service-img {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            object-fit: cover;
            background: #f1f5f9;
            border: 2px solid #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .service-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .service-name {
            font-weight: 700;
            color: #1e1b4b;
            display: block;
            font-size: 15px;
            margin-bottom: 2px;
        }

        .service-provider {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        .btn-action {
            width: 36px;
            height: 36px;
            padding: 0;
            line-height: 36px;
            text-align: center;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: white;
            color: #64748b;
            transition: all 0.2s;
            display: inline-block;
            margin-right: 4px;
        }

        .btn-action:hover {
            background: #f8fafc;
            color: #4f46e5;
            border-color: #4f46e5;
            transform: scale(1.05);
        }

        .btn-action.btn-star.active {
            color: #f59e0b;
            border-color: #fedea1;
            background: #fffbeb;
        }

        .analytics-section {
            margin-top: 40px;
        }

        .analytics-card {
            height: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }

        .progress-compact {
            height: 8px;
            border-radius: 10px;
            background: #f1f5f9;
            margin-top: 6px;
            position: relative;
            overflow: hidden;
        }

        .progress-bar-indigo {
            background-color: #4f46e5;
            height: 100%;
        }

        /* Custom layout fixes */
        .text-right-btn {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <div>
                <h2>Service Management</h2>
            </div>
            <div class="text-right">
                <span class="text-muted" style="font-size: 14px; font-weight: 600;">Platform Catalog: <strong
                        style="color: #4f46e5;"><?= count($services) ?> Services</strong></span>
            </div>
        </div>

        <!-- Global Analytics Quick View -->
        <div class="row">
            <div class="col-md-4 stat-card">
                <div class="card bg-indigo">
                    <div class="stat-number">
                        <?= count($services) > 0 ? round(array_sum(array_column($services, 'total_bookings')) / count($services), 1) : 0 ?>
                    </div>
                    <p>Performance</p>
                </div>
            </div>
            <div class="col-md-4 stat-card">
                <div class="card bg-amber">
                    <div class="stat-number"><?= count(array_filter($services, function ($s) {
                        return $s['is_featured'];
                    })) ?></div>
                    <p>Featured</p>
                </div>
            </div>
            <div class="col-md-4 stat-card">
                <div class="card bg-emerald">
                    <div class="stat-number"><?= count($services) > 0 ? round((count(array_filter($services, function ($s) {
                        return $s['status'] == 'active'; })) / count($services)) * 100) : 0 ?>%</div>
                    <p>Service Health</p>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-card">
            <form action="<?= BASE_URL ?>/admin/services" method="GET" class="row">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search service..."
                        value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <select name="category_id" class="form-control" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($filters['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="provider_id" class="form-control" onchange="this.form.submit()">
                        <option value="">All Providers</option>
                        <?php foreach ($providers as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= ($filters['provider_id'] == $p['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['business_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn-filter btn-block">Search Catalog</button>
                </div>
            </form>
        </div>

        <!-- Services Table -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="table" style="margin: 0;">
                    <thead>
                        <tr>
                            <th>Service Details</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Performance</th>
                            <th>Status</th>
                            <th class="text-right">Manage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($services)): ?>
                            <?php foreach ($services as $service): ?>
                                <tr>
                                    <td>
                                        <div class="service-info">
                                            <img src="<?= $service['image_path'] ? BASE_URL . '/' . $service['image_path'] : 'https://placehold.co/400x400?text=' . urlencode($service['service_name']) ?>"
                                                class="service-img">
                                            <div>
                                                <span class="service-name">
                                                    <?= htmlspecialchars($service['service_name']) ?>
                                                    <?php if ($service['is_featured']): ?>
                                                        <i class="fa fa-star"
                                                            style="color: #f59e0b; font-size: 11px; margin-left: 2px;"></i>
                                                    <?php endif; ?>
                                                </span>
                                                <span class="service-provider">
                                                    <?= htmlspecialchars($service['provider_name']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span
                                            style="font-weight: 700; color: #475569; font-size: 12px;"><?= htmlspecialchars($service['category_name']) ?></span>
                                    </td>
                                    <td>
                                        <div style="font-weight: 800; color: #1e293b;">
                                            <?= getSetting('currency') ?>        <?= number_format($service['price'], 2) ?>
                                        </div>
                                        <div style="font-size: 12px; color: #64748b; font-weight: 600;">
                                            <?= $service['duration'] ?> Minutes
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <div
                                                style="background: #eef2ff; padding: 4px 10px; border-radius: 6px; font-weight: 800; color: #4f46e5;">
                                                <?= $service['total_bookings'] ?>
                                            </div>
                                            <div style="color: #f59e0b; font-weight: 700; font-size: 13px;">
                                                <i class="fa fa-star"></i>
                                                <?= $service['avg_rating'] ? round($service['avg_rating'], 1) : '0.0' ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span
                                            class="badge badge-<?= $service['status'] ?>"><?= ucfirst($service['status']) ?></span>
                                    </td>
                                    <td class="text-right">
                                        <div class="btn-group">
                                            <a href="<?= BASE_URL ?>/admin/toggleFeaturedService/<?= $service['id'] ?>"
                                                class="btn-action btn-star <?= $service['is_featured'] ? 'active' : '' ?>"
                                                title="Feature Service">
                                                <i class="fa fa-star"></i>
                                            </a>
                                            <?php if ($service['status'] == 'active'): ?>
                                                <a href="<?= BASE_URL ?>/admin/updateServiceStatus/<?= $service['id'] ?>/inactive"
                                                    class="btn-action" title="Deactivate">
                                                    <i class="fa fa-ban" style="color: #ef4444;"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="<?= BASE_URL ?>/admin/updateServiceStatus/<?= $service['id'] ?>/active"
                                                    class="btn-action" title="Activate">
                                                    <i class="fa fa-check" style="color: #10b981;"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center" style="padding: 60px !important;">
                                    <i class="fa fa-search"
                                        style="font-size: 40px; color: #cbd5e1; margin-bottom: 15px; display: block;"></i>
                                    <p style="color: #64748b; font-weight: 600;">No services found matching your criteria.
                                    </p>
                                    <a href="<?= BASE_URL ?>/admin/services" style="color: #4f46e5; font-weight: 700;">Clear
                                        all filters</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Detailed Analytics Section -->
        <div class="analytics-section">
            <div class="row">
                <div class="col-md-6">
                    <div class="analytics-card">
                        <div style="padding: 20px; border-bottom: 1px solid #f1f5f9; background: #fbfcfc;">
                            <h4 style="margin: 0; font-weight: 800; color: #1e293b; font-size: 16px;">
                                <i class="fa fa-trophy" style="color: #f59e0b; margin-right: 8px;"></i> Top Performing
                                Services
                            </h4>
                        </div>
                        <div style="padding: 20px;">
                            <?php
                            $maxBookings = !empty($analytics['most_booked']) ? max(array_column($analytics['most_booked'], 'booking_count')) : 1;
                            if ($maxBookings == 0)
                                $maxBookings = 1;
                            foreach ($analytics['most_booked'] as $item):
                                $percent = ($item['booking_count'] / $maxBookings) * 100;
                                ?>
                                <div style="margin-bottom: 20px;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                        <span
                                            style="font-weight: 700; color: #475569; font-size: 13px;"><?= htmlspecialchars($item['service_name']) ?></span>
                                        <span
                                            style="font-weight: 800; color: #3b7d7a; font-size: 13px;"><?= $item['booking_count'] ?>
                                            Bookings</span>
                                    </div>
                                    <div class="progress-compact">
                                        <div class="progress-bar-indigo" style="width: <?= $percent ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="analytics-card">
                        <div style="padding: 20px; border-bottom: 1px solid #f1f5f9; background: #fbfcfc;">
                            <h4 style="margin: 0; font-weight: 800; color: #1e293b; font-size: 16px;">
                                <i class="fa fa-tags" style="color: #3b7d7a; margin-right: 8px;"></i> Price Benchmarks
                                by Category
                            </h4>
                        </div>
                        <div class="table-responsive">
                            <table class="table" style="margin: 0;">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th class="text-right">Avg Retail Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($analytics['pricing_trends'] as $item): ?>
                                        <tr>
                                            <td style="font-weight: 700; color: #475569; font-size: 13px;">
                                                <?= htmlspecialchars($item['category_name']) ?>
                                            </td>
                                            <td class="text-right"><strong
                                                    style="color: #10b981; font-size: 15px; font-weight: 800;"><?= getSetting('currency') ?><?= number_format($item['avg_price']) ?></strong>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>

</html>