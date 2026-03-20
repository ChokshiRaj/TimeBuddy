<div id="services-results-header" class="results-header"
    style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="font-weight: 800; margin: 0; font-size: 24px;">
        <i class="fa fa-th-large text-primary" style="margin-right: 10px; opacity: 0.5;"></i>
        <?= count($services) ?> Services Found
    </h2>
    <div class="sort-box">
        <select name="sort" class="form-control" style="border-radius: 10px; font-weight: 600;"
            onchange="applyFilters()">
            <option value="rating" <?= ($filters['sort'] ?? 'rating') == 'rating' ? 'selected' : '' ?>>Sort by: Top Rated
            </option>
            <option value="price_low" <?= ($filters['sort'] ?? '') == 'price_low' ? 'selected' : '' ?>>Sort by: Price (Low)
            </option>
            <option value="price_high" <?= ($filters['sort'] ?? '') == 'price_high' ? 'selected' : '' ?>>Sort by: Price
                (High)</option>
            <?php if (!empty($filters['lat'])): ?>
                <option value="distance" <?= ($filters['sort'] ?? '') == 'distance' ? 'selected' : '' ?>>Sort by: Distance
                </option>
            <?php endif; ?>
        </select>
    </div>
</div>

<div class="row">
    <?php if (empty($services)): ?>
        <div class="col-xs-12 text-center" style="padding: 100px 0;">
            <div
                style="background: #fff; border-radius: 30px; padding: 50px; border: 1px dashed #cbd5e1; max-width: 500px; margin: 0 auto;">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/no-search-result-found-6020163-5000494.png"
                    style="width: 250px; margin-bottom: 20px;">
                <h3 style="font-weight: 800; color: #1e293b;">Oops! No matches found.</h3>
                <p style="color: #64748b; font-size: 16px;">Try adjusting your filters or search keywords to find what
                    you're looking for.</p>
                <button type="button" class="btn btn-primary"
                    style="margin-top: 20px; border-radius: 12px; font-weight: 700; padding: 12px 30px;"
                    onclick="clearFilters()">Clear All Filters</button>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($services as $service): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 animate-up">
                <div class="service-card" onclick="location.href='<?= BASE_URL ?>/booking/service/<?= $service['id'] ?>'">
                    <div class="card-image-wrapper">
                        <span class="category-badge"><?= htmlspecialchars($service['category_name']) ?></span>
                        <?php if (!empty($service['mode_name'])): ?>
                            <span class="mode-badge"
                                style="position: absolute; bottom: 15px; left: 15px; background: rgba(0,0,0,0.6); backdrop-filter: blur(5px); color: white; padding: 5px 12px; border-radius: 8px; font-size: 11px; font-weight: 700; z-index: 2; border: 1px solid rgba(255,255,255,0.2);">
                                <i class="fa <?= ($service['service_mode_id'] == 2) ? 'fa-video-camera' : 'fa-map-marker' ?>"
                                    style="margin-right: 5px;"></i>
                                <?= htmlspecialchars($service['mode_name']) ?>
                            </span>
                        <?php endif; ?>
                        <img src="<?= $service['image_path'] ? BASE_URL . '/' . $service['image_path'] : 'https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80' ?>"
                            alt="<?= htmlspecialchars($service['service_name']) ?>">
                    </div>
                    <div class="card-content">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                            <?php if (isset($service['is_available_today']) && $service['is_available_today']): ?>
                                <div class="availability-badge"
                                    style="display: inline-flex; align-items: center; gap: 5px; background: #ecfdf5; color: #059669; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">
                                    <span style="width: 6px; height: 6px; background: #10b981; border-radius: 50%;"></span>
                                    Available Today
                                </div>
                            <?php else: ?>
                                <div class="availability-badge"
                                    style="background: #fff1f2; color: #e11d48; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                    <span style="width: 6px; height: 6px; background: #f43f5e; border-radius: 50%;"></span>
                                    Next Available Tomorrow
                                </div>
                            <?php endif; ?>

                            <?php if (isset($service['distance']) && !is_null($service['distance'])): ?>
                                <div class="distance-tag"
                                    style="background: #f1f5f9; padding: 4px 10px; border-radius: 20px; font-weight: 700; font-size: 11px; color: #475569;">
                                    <i class="fa fa-location-arrow"></i> <?= round($service['distance'], 1) ?> km
                                </div>
                            <?php endif; ?>
                        </div>

                        <h3 class="card-title" title="<?= htmlspecialchars($service['service_name']) ?>">
                            <?= htmlspecialchars($service['service_name']) ?>
                        </h3>

                        <div style="margin-bottom: 12px; font-size: 13px; color: #64748b; font-weight: 600;">
                            <i class="fa fa-building-o" style="color: #3b7d7a;"></i>
                            <?= htmlspecialchars($service['business_name']) ?>
                        </div>

                        <div class="card-rating-row"
                            style="background: #fff9db; padding: 6px 12px; border-radius: 10px; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa fa-star" style="color: #fab005;"></i>
                            <span class="card-rating-value"
                                style="font-weight: 800; color: #1e293b;"><?= number_format($service['avg_rating'], 1) ?></span>
                            <span class="card-reviews"
                                style="font-size: 12px; color: #94a3b8; font-weight: 600;">(<?= $service['total_reviews'] ?>
                                reviews)</span>
                        </div>

                        <div class="card-footer" style="margin-top: 15px; border-top: 1px solid #f1f5f9; padding-top: 12px;">
                            <div class="price-section">
                                <span class="price-label"
                                    style="font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase;">From
                                    Just</span>
                                <div class="price-amount" style="font-size: 20px; font-weight: 900; color: #3b7d7a;">
                                    <?= getSetting('currency') ?>         <?= number_format($service['price'], 0) ?>
                                </div>
                            </div>
                            <div class="view-btn">
                                <i class="fa fa-arrow-right"
                                    style="background: #3b7d7a; color: white; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 14px; transition: transform 0.2s;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>