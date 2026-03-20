<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews & Ratings -
        <?= getSetting('site_name') ?: 'TimeBuddy' ?>
    </title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {}

        .container {
            padding-top: 0;
            padding-bottom: 50px;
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
            color: #0f172a;
            margin: 0;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }

        .card h3 {
            font-weight: 700;
            font-size: 18px;
            color: #0f172a;
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f1f5f9;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }

        .stat-card.gold {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        .stat-card.blue {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .stat-card.green {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }

        /* Rating Stars */
        .stars {
            color: #fbbf24;
            font-size: 18px;
        }

        .stars-small {
            color: #fbbf24;
            font-size: 14px;
        }

        /* Rating Breakdown */
        .rating-bar {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .rating-bar-label {
            width: 60px;
            font-size: 14px;
            color: #64748b;
        }

        .rating-bar-fill {
            flex: 1;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            margin: 0 10px;
        }

        .rating-bar-progress {
            height: 100%;
            background: #fbbf24;
            transition: width 0.3s;
        }

        .rating-bar-count {
            width: 40px;
            text-align: right;
            font-size: 14px;
            color: #64748b;
        }

        /* Review Item */
        .review-item {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 16px;
            border: 1px solid #e2e8f0;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 12px;
        }

        .review-customer {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .review-date {
            font-size: 12px;
            color: #64748b;
        }

        .review-text {
            color: #475569;
            line-height: 1.6;
            margin-bottom: 12px;
        }



        .badge-featured {
            background: #fbbf24;
            color: #78350f;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .btn {
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }

        .btn-warning {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background-color: #d97706;
            border-color: #d97706;
            color: white;
        }

        .alert {
            border-radius: 8px;
            border: none;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <i class="fa fa-check-circle"></i>
                <?php

                if ($_GET['success'] == 'featured_updated')
                    echo 'Featured status updated!';
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <i class="fa fa-exclamation-circle"></i> Failed to process request. Please try again.
            </div>
        <?php endif; ?>

        <div class="page-header">
            <h2><i class="fa fa-star"></i> Reviews & Ratings</h2>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card gold">
                <div class="stat-value">
                    <?= number_format($stats['average_rating'] ?? 0, 1) ?>
                    <i class="fa fa-star" style="font-size: 24px;"></i>
                </div>
                <div class="stat-label">Average Rating</div>
            </div>
            <div class="stat-card blue">
                <div class="stat-value">
                    <?= $stats['total_reviews'] ?? 0 ?>
                </div>
                <div class="stat-label">Total Reviews</div>
            </div>
            <div class="stat-card green">
                <div class="stat-value">
                    <?= count($featured) ?>
                </div>
                <div class="stat-label">Featured Testimonials</div>
            </div>
        </div>

        <div class="row">
            <!-- Rating Breakdown -->
            <div class="col-md-4">
                <div class="card">
                    <h3><i class="fa fa-chart-bar"></i> Rating Breakdown</h3>
                    <?php
                    $total = $stats['total_reviews'] ?? 1;
                    for ($i = 5; $i >= 1; $i--):
                        $count = $stats[$i == 5 ? 'five_star' : ($i == 4 ? 'four_star' : ($i == 3 ? 'three_star' : ($i == 2 ? 'two_star' : 'one_star')))] ?? 0;
                        $percentage = $total > 0 ? ($count / $total) * 100 : 0;
                        ?>
                        <div class="rating-bar">
                            <div class="rating-bar-label">
                                <?= $i ?> <i class="fa fa-star stars-small"></i>
                            </div>
                            <div class="rating-bar-fill">
                                <div class="rating-bar-progress" style="width: <?= $percentage ?>%;"></div>
                            </div>
                            <div class="rating-bar-count">
                                <?= $count ?>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>

                <!-- Featured Testimonials -->
                <div class="card">
                    <h3><i class="fa fa-trophy"></i> Featured Testimonials</h3>
                    <?php if (!empty($featured)): ?>
                        <?php foreach ($featured as $review): ?>
                            <div style="margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                                <div class="stars-small">
                                    <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                        <i class="fa fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <p style="font-size: 13px; color: #475569; margin: 8px 0;">
                                    "
                                    <?= htmlspecialchars(substr($review['review_text'], 0, 100)) ?>
                                    <?= strlen($review['review_text']) > 100 ? '...' : '' ?>"
                                </p>
                                <div style="font-size: 12px; color: #64748b;">
                                    -
                                    <?= htmlspecialchars($review['customer_name']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted" style="text-align: center; padding: 20px;">No featured reviews yet</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- All Reviews -->
            <div class="col-md-8">
                <div class="card">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid #f1f5f9;">
                        <h3 style="margin: 0; border: none; padding: 0;"><i class="fa fa-comments"></i> All Reviews</h3>
                        <form action="<?= BASE_URL ?>/provider/reviews" method="GET" class="form-inline">
                            <div class="form-group">
                                <select name="service_id" class="form-control input-sm" onchange="this.form.submit()">
                                    <option value="all">All Services</option>
                                    <?php if (!empty($services)): ?>
                                        <?php foreach ($services as $svc): ?>
                                            <option value="<?= $svc['id'] ?>" <?= (isset($service_id) && $service_id == $svc['id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($svc['service_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </form>
                    </div>

                    <?php if (!empty($reviews)): ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="review-item">
                                <div class="review-header">
                                    <div>
                                        <div class="review-customer">
                                            <?= htmlspecialchars($review['customer_name']) ?>
                                            <?php if ($review['is_featured']): ?>
                                                <span class="badge-featured"><i class="fa fa-star"></i> Featured</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="stars-small">
                                            <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                                <i class="fa fa-star"></i>
                                            <?php endfor; ?>
                                            <?php for ($i = $review['rating']; $i < 5; $i++): ?>
                                                <i class="far fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <div class="review-date">
                                            <?= date('M d, Y', strtotime($review['created_at'])) ?> •
                                            <?= htmlspecialchars($review['service_name']) ?>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="<?= BASE_URL ?>/provider/toggleFeaturedReview/<?= $review['id'] ?>"
                                            class="btn btn-warning btn-sm"
                                            title="<?= $review['is_featured'] ? 'Remove from featured' : 'Add to featured' ?>">
                                            <i class="fa fa-star"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="review-text">
                                    <?= nl2br(htmlspecialchars($review['review_text'])) ?>
                                </div>


                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fa fa-star"></i>
                            <h4>No Reviews Yet</h4>
                            <p>You haven't received any reviews yet. Complete appointments to start receiving feedback!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>


</body>

</html>