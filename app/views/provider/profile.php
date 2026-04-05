<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Profile - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <style>
        :root {
            --primary-teal: #3b7d7a;
            --primary-teal-dark: #2d615e;
            --primary-gradient: linear-gradient(135deg, #3b7d7a 0%, #2d615e 100%);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --border-round: 12px;
            --card-round: 16px;
        }

        body {
            background-color: #f8fafc;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #1e293b;
        }

        .profile-container {
            background: #ffffff;
            border-radius: var(--card-round);
            box-shadow: var(--shadow-sm);
            border: 1px solid #e2e8f0;
            margin-bottom: 24px;
            overflow: hidden;
        }

        .card-header-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 32px;
            border-bottom: 1px solid #f1f5f9;
        }

        .header-identity {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-avatar-container {
            position: relative;
            width: 80px;
            height: 80px;
        }

        .header-avatar {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            object-fit: cover;
            border: 3px solid #f1f5f9;
            background: #eef5f4;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-teal);
        }

        .header-avatar i {
            font-size: 32px;
        }

        .avatar-edit-btn {
            position: absolute;
            bottom: -5px;
            right: -5px;
            background: var(--primary-teal);
            color: #fff;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid #fff;
            font-size: 12px;
            transition: all 0.2s;
        }

        .avatar-edit-btn:hover {
            transform: scale(1.1);
            background: var(--primary-teal-dark);
        }

        .header-text h2 {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .header-text p {
            font-size: 14px;
            color: #64748b;
            margin: 4px 0 0;
        }

        .card-body-padding {
            padding: 32px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
            color: var(--primary-teal);
            font-weight: 700;
            font-size: 16px;
        }

        .section-header i {
            color: var(--primary-teal);
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 10px 14px;
            height: 44px;
            font-size: 14px;
            background-color: #ffffff;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary-teal);
            box-shadow: 0 0 0 3px rgba(59, 125, 122, 0.1);
            outline: none;
        }

        .form-control[readonly] {
            background-color: #f8fafc;
            color: #64748b;
        }

        .btn-teal {
            background: var(--primary-teal);
            color: #fff !important;
            border: none;
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s;
            text-decoration: none !important;
        }

        .btn-teal:hover {
            background: var(--primary-teal-dark);
            transform: translateY(-1px);
        }

        .sidebar-card {
            background: #fff;
            border-radius: var(--card-round);
            border: 1px solid #e2e8f0;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
        }

        .sidebar-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .sidebar-icon {
            width: 32px;
            height: 32px;
            background: #f1f5f9;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-teal);
            font-size: 14px;
        }

        .sidebar-info h5 {
            font-size: 13px;
            font-weight: 700;
            margin: 0;
            color: #1e293b;
        }

        .sidebar-info p {
            font-size: 12px;
            color: #64748b;
            margin: 2px 0 0;
        }

        .quick-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0;
            color: #1e293b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.2s;
        }

        .quick-link:last-child {
            border-bottom: none;
        }

        .quick-link:hover {
            color: var(--primary-teal);
            padding-left: 5px;
        }

        .support-card {
            background: #f1f5f9;
            border: none;
        }

        .support-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 1.5px solid var(--primary-teal);
            color: var(--primary-teal);
            border-radius: 8px;
            text-align: center;
            font-weight: 700;
            font-size: 13px;
            margin-top: 20px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .support-btn:hover {
            background: var(--primary-teal);
            color: #fff;
        }

        .map-wrapper {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            margin-top: 20px;
        }

        .help-text {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .alert-premium {
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success-premium {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #d1fae5;
        }

        .alert-error-premium {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fee2e2;
        }

        .error-text {
            color: #ef4444;
            font-size: 12px;
            margin-top: 4px;
            display: none;
        }

        .has-error .form-control {
            border-color: #ef4444 !important;
            background-color: #fffafb !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
        }

        .address-search-wrapper {
            position: relative;
            margin-bottom: 5px;
        }

        .address-search-wrapper .search-icon {
            position: absolute;
            left: 14px;
            top: 14px;
            color: #94a3b8;
            z-index: 10;
        }

        .premium-search {
            padding-left: 40px !important;
            height: 46px !important;
            border-radius: 10px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02) !important;
            background: #ffffff !important;
            color: #1e293b !important;
        }

        .premium-search:focus {
            border-color: var(--primary-teal) !important;
            box-shadow: 0 0 0 4px rgba(59, 125, 122, 0.1) !important;
        }

        @media (max-width: 768px) {
            .card-header-flex {
                flex-direction: column;
                gap: 20px;
                text-align: center;
                padding: 24px;
            }

            .header-identity {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>
    <?php include 'app/views/partials/onboarding_hud.php'; ?>

    <div class="container" style="margin-top: 10px; margin-bottom: 60px;">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert-premium alert-success-premium">
                <i class="fa-solid fa-circle-check"></i>
                <span><strong>Great!</strong> Your professional profile has been updated successfully.</span>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert-premium alert-error-premium">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><strong>Wait!</strong> We couldn't save your changes. Please check the details and try again.</span>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/provider/updateProfile" method="POST" enctype="multipart/form-data">
            <div class="row">
                <!-- Main Profile Content -->
                <div class="col-md-8">
                    <!-- Business Identity Card -->
                    <div class="profile-container">
                        <div class="card-header-flex">
                            <div class="header-identity">
                                <div class="header-avatar-container">
                                    <?php if (!empty($profile['avatar'])): ?>
                                        <img src="<?= BASE_URL . '/' . $profile['avatar'] ?>" alt="Profile"
                                            class="header-avatar" id="avatar-preview">
                                    <?php else: ?>
                                        <div class="header-avatar" id="avatar-placeholder">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                    <?php endif; ?>
                                    <label for="avatar-input" class="avatar-edit-btn">
                                        <i class="fa-solid fa-camera"></i>
                                    </label>
                                    <input type="file" name="avatar" id="avatar-input" style="display: none;"
                                        accept="image/*" onchange="previewImage(this)">
                                </div>
                                <div class="header-text">
                                    <h2>Business Identity</h2>
                                    <p>Update your professional profile and brand information</p>
                                </div>
                            </div>
                            <button type="submit" class="btn-teal">Save Changes</button>
                        </div>

                        <div class="card-body-padding">
                            <div class="row">
                                <div class="col-md-6 mb-4" style="margin-bottom: 20px;">
                                    <div class="form-group">
                                        <label class="form-label">Professional Full Name</label>
                                        <input type="text" name="full_name" id="full_name" class="form-control"
                                            value="<?= htmlspecialchars($profile['full_name']) ?>" required>
                                        <span class="error-text" id="full_name_error">Minimum 3 characters required</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4" style="margin-bottom: 20px;">
                                    <div class="form-group">
                                        <label class="form-label">Business/Brand Name</label>
                                        <input type="text" name="business_name" id="business_name" class="form-control"
                                            value="<?= htmlspecialchars($profile['business_name']) ?>" required>
                                        <span class="error-text" id="business_name_error">Minimum 3 characters
                                            required</span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4" style="margin-bottom: 20px;">
                                    <div class="form-group">
                                        <label class="form-label">Contact Phone</label>
                                        <input type="tel" name="phone_number" id="phone_number" class="form-control"
                                            value="<?= htmlspecialchars($profile['phone_number']) ?>"
                                            placeholder="10 Digit Number" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                        <span class="error-text" id="phone_error">Valid 10-digit phone number is required</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4" style="margin-bottom: 20px;">
                                    <label class="form-label">Experience (Years)</label>
                                    <input type="number" name="years_experience" class="form-control"
                                        value="<?= htmlspecialchars($profile['years_experience'] ?? 0) ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6" style="margin-bottom: 20px;">
                                    <label class="form-label">Login Email (Read-only)</label>
                                    <input type="email" class="form-control"
                                        value="<?= htmlspecialchars($profile['email']) ?>" readonly>
                                </div>
                                <div class="col-md-6" style="margin-bottom: 20px;">
                                    <label class="form-label">Main Business Category</label>
                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($profile['category_name']) ?>" readonly>
                                    <p class="help-text">Locked for verification security</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Management Card -->
                    <div class="profile-container">
                        <div class="card-body-padding">
                            <div class="section-header">
                                <i class="fa-solid fa-location-dot"></i>
                                <span>Location Management</span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Full Business Address</label>
                                <div class="address-search-wrapper">
                                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                                    <input type="text" name="address" id="addressInput" class="form-control premium-search"
                                        placeholder="Enter your business address..."
                                        value="<?= htmlspecialchars($profile['address']) ?>" required>
                                </div>
                                <span class="error-text" id="address_error">Business address is required</span>
                            </div>

                            <div class=" row mt-4" style="margin-top: 20px;">
                                <div class="col-md-6">
                                    <label class="form-label">Latitude</label>
                                    <input type="text" name="latitude" id="lat" class="form-control"
                                        value="<?= htmlspecialchars($profile['latitude'] ?? '') ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Longitude</label>
                                    <input type="text" name="longitude" id="lng" class="form-control"
                                        value="<?= htmlspecialchars($profile['longitude'] ?? '') ?>" readonly>
                                </div>
                            </div>

                            <div class="map-wrapper">
                                <div id="map" style="height: 400px; width: 100%;"></div>
                            </div>

                            <div class="text-center" style="margin-top: 15px;">
                                <button type="button" class="btn btn-default btn-sm" onclick="detectLocation(event)"
                                    style="border-radius: 8px; font-weight: 600;">
                                    <i class="fa-solid fa-location-crosshairs"></i> Use GPS to Auto-Detect
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Service Description Card -->
                    <div class="profile-container">
                        <div class="card-body-padding">
                            <div class="section-header">
                                <i class="fa-solid fa-file-lines"></i>
                                <span>Professional Service Description</span>
                            </div>
                            <textarea name="service_description" class="form-control" style="height: auto;" rows="6"
                                placeholder="Describe your expertise, brand story, and what makes your service unique..."><?= htmlspecialchars($profile['service_description']) ?></textarea>
                        </div>
                    </div>

                    <!-- Social Media Card -->
                    <div class="profile-container">
                        <div class="card-body-padding">
                            <div class="section-header">
                                <i class="fa-solid fa-share-nodes"></i>
                                <span>Social Media & Links</span>
                            </div>

                            <div class="row">
                                <div class="col-md-6" style="margin-bottom: 20px;">
                                    <div class="form-group">
                                        <label class="form-label">Business Website</label>
                                        <div style="position: relative;">
                                            <i class="fa-solid fa-globe"
                                                style="position: absolute; left: 12px; top: 14px; color: #94a3b8;"></i>
                                            <input type="url" name="website_link" id="website_link" class="form-control"
                                                style="padding-left: 36px;"
                                                value="<?= htmlspecialchars($profile['website_link'] ?? '') ?>"
                                                placeholder="https://yourwebsite.com">
                                        </div>
                                        <span class="error-text" id="website_error">Invalid URL</span>
                                    </div>
                                </div>
                                <div class="col-md-6" style="margin-bottom: 20px;">
                                    <div class="form-group">
                                        <label class="form-label">Instagram</label>
                                        <div style="position: relative;">
                                            <i class="fa-brands fa-instagram"
                                                style="position: absolute; left: 12px; top: 14px; color: #94a3b8;"></i>
                                            <input type="url" name="instagram_link" id="instagram_link" class="form-control"
                                                style="padding-left: 36px;"
                                                value="<?= htmlspecialchars($profile['instagram_link'] ?? '') ?>"
                                                placeholder="https://instagram.com/handle">
                                        </div>
                                        <span class="error-text" id="instagram_error">Invalid URL</span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6" style="margin-bottom: 20px;">
                                    <div class="form-group">
                                        <label class="form-label">Facebook</label>
                                        <div style="position: relative;">
                                            <i class="fa-brands fa-facebook"
                                                style="position: absolute; left: 12px; top: 14px; color: #94a3b8;"></i>
                                            <input type="url" name="facebook_link" id="facebook_link" class="form-control"
                                                style="padding-left: 36px;"
                                                value="<?= htmlspecialchars($profile['facebook_link'] ?? '') ?>"
                                                placeholder="https://facebook.com/page">
                                        </div>
                                        <span class="error-text" id="facebook_error">Invalid URL</span>
                                    </div>
                                </div>
                                <div class="col-md-6" style="margin-bottom: 20px;">
                                    <div class="form-group">
                                        <label class="form-label">Twitter (X)</label>
                                        <div style="position: relative;">
                                            <i class="fa-brands fa-x-twitter"
                                                style="position: absolute; left: 12px; top: 14px; color: #94a3b8;"></i>
                                            <input type="url" name="twitter_link" id="twitter_link" class="form-control"
                                                style="padding-left: 36px;"
                                                value="<?= htmlspecialchars($profile['twitter_link'] ?? '') ?>"
                                                placeholder="https://twitter.com/handle">
                                        </div>
                                        <span class="error-text" id="twitter_error">Invalid URL</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Content -->
                <div class="sidebar-column col-md-4">
                    <!-- Verification Status -->
                    <div class="sidebar-card">
                        <div class="sidebar-title">
                            <span>Verification Status</span>
                            <div class="status-dot"></div>
                        </div>

                        <div class="sidebar-item">
                            <div class="sidebar-icon"><i class="fa-solid fa-user-shield"></i></div>
                            <div class="sidebar-info">
                                <h5>Service Provider</h5>
                                <p>Verified Professional Identity</p>
                            </div>
                        </div>

                        <div class="sidebar-item">
                            <div class="sidebar-icon"><i class="fa-solid fa-eye"></i></div>
                            <div class="sidebar-info">
                                <h5>Publicly Visible</h5>
                                <p>Listed on TimeBuddy Marketplace</p>
                            </div>
                        </div>

                        <div class="sidebar-item">
                            <div class="sidebar-icon"><i class="fa-solid fa-calendar-check"></i></div>
                            <div class="sidebar-info">
                                <h5>Member Since</h5>
                                <p><?= date('F d, Y', strtotime($profile['created_at'] ?? 'now')) ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Short Link Card -->
                    <div class="sidebar-card" style="background: #f8fafc; border: 1.5px dashed var(--primary-teal);">
                        <div class="sidebar-title">
                            <span>Share Your Profile</span>
                            <i class="fa-solid fa-share-nodes" style="color: var(--primary-teal);"></i>
                        </div>
                        <p style="font-size: 12px; color: #64748b; margin-bottom: 15px; line-height: 1.6;">
                            Use this professional short link for your social media bios and marketing materials.
                        </p>
                        <div class="input-group">
                            <input type="text" id="shortLink" class="form-control" 
                                value="<?= url('/' . ($profile['slug'] ?? '')) ?>" readonly 
                                style="background: #fff; height: 38px; font-size: 13px; font-weight: 600; border-color: #cbd5e1;">
                            <span class="input-group-btn">
                                <button class="btn btn-teal" type="button" onclick="copyShortLink()" style="height: 38px; padding: 0 15px; border-radius: 0 8px 8px 0;">
                                    <i class="fa-solid fa-copy"></i>
                                </button>
                            </span>
                        </div>
                        <div id="copySuccess" style="display: none; color: #10b981; font-size: 11px; margin-top: 8px; font-weight: 600;">
                            <i class="fa-solid fa-check"></i> Link copied to clipboard!
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div style="margin-bottom: 24px;">
                        <a href="<?= BASE_URL ?>/provider/settings" class="btn-teal"
                            style="display: block; width: 100%; text-align: center; padding: 14px; font-size: 15px;">
                            <i class="fa-solid fa-gear" style="margin-right: 8px;"></i> Settings
                        </a>
                    </div>

                    <!-- Support Card -->
                    <div class="sidebar-card support-card">
                        <div class="sidebar-title">Support Card</div>
                        <p style="font-size: 12px; color: #64748b; margin-bottom: 15px; line-height: 1.5;">
                            Have questions or need technical assistance? Our support team is available to help you
                            manage your business.
                        </p>
                        <a href="<?= BASE_URL ?>/support" class="support-btn" style="margin-top: 0; padding: 12px;">
                            <i class="fa-solid fa-headset" style="margin-right: 8px;"></i> Support
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <?php include 'app/views/partials/footer.php'; ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script
        src="https://maps.googleapis.com/maps/api/js?key=<?= getSetting('google_maps_api_key') ?>&libraries=places,marker&v=weekly&loading=async&callback=initMap"
        async defer></script>

    <script>
        // Google Map Initializer
        let map, marker;
        const initLat = <?= $profile['latitude'] ?: 20.5937 ?>;
        const initLng = <?= $profile['longitude'] ?: 78.9629 ?>;

        async function initMap() {
            const { Map } = await google.maps.importLibrary("maps");
            const { AdvancedMarkerElement } = await google.maps.importLibrary("marker");
            const { Autocomplete } = await google.maps.importLibrary("places");

            // Initialize Map
            map = new Map(document.getElementById("map"), {
                center: { lat: initLat, lng: initLng },
                zoom: <?= (!empty($profile['latitude'])) ? 15 : 5 ?>,
                mapId: "DEMO_MAP_ID",
                mapTypeControl: false,
                streetViewControl: false
            });

            // Initialize Marker
            marker = new AdvancedMarkerElement({
                position: { lat: initLat, lng: initLng },
                map: map,
                gmpDraggable: true
            });

            // Handle Search
            const input = document.getElementById("addressInput");
            if (input) {
                const autocomplete = new Autocomplete(input);
                autocomplete.bindTo("bounds", map);

                autocomplete.addListener("place_changed", () => {
                    const place = autocomplete.getPlace();
                    if (!place.geometry || !place.geometry.location) return;

                    const location = place.geometry.location;
                    map.setCenter(location);
                    map.setZoom(17);
                    updateLocationFields(location.lat(), location.lng());
                });
            }

            // Map Listeners
            map.addListener('click', (e) => updateLocationFields(e.latLng.lat(), e.latLng.lng()));
            marker.addListener('dragend', () => {
                const pos = marker.position;
                const lat = typeof pos.lat === 'function' ? pos.lat() : pos.lat;
                const lng = typeof pos.lng === 'function' ? pos.lng() : pos.lng;
                updateLocationFields(lat, lng);
            });
        }

        function updateLocationFields(lat, lng) {
            lat = parseFloat(lat);
            lng = parseFloat(lng);
            marker.position = { lat: lat, lng: lng };
            if (!isNaN(lat) && !isNaN(lng)) {
                document.getElementById('lat').value = lat.toFixed(8);
                document.getElementById('lng').value = lng.toFixed(8);
            }
        }

        $(document).ready(function () {
            $('form').on('submit', function (e) {
                let isValid = true;

                // Reset Errors
                $('.form-group').removeClass('has-error');
                $('.error-text').hide();

                // Full Name validation
                const fullNameInput = $('#full_name');
                const fullName = fullNameInput.val().trim();
                if (fullName.length < 3) {
                    isValid = false;
                    fullNameInput.closest('.form-group').addClass('has-error');
                    $('#full_name_error').show();
                }

                // Business Name validation
                const bizInput = $('#business_name');
                const businessName = bizInput.val().trim();
                if (businessName.length < 3) {
                    isValid = false;
                    bizInput.closest('.form-group').addClass('has-error');
                    $('#business_name_error').show();
                }

                // Phone validation
                const phoneInput = $('#phone_number');
                if (!phoneInput.val() || phoneInput.val().length < 10) {
                    isValid = false;
                    phoneInput.closest('.form-group').addClass('has-error');
                    $('#phone_error').show();
                }

                // Address validation
                const addrInput = $('#addressInput');
                if (!addrInput.val() || addrInput.val().trim() === "") {
                    isValid = false;
                    addrInput.closest('.form-group').addClass('has-error');
                    $('#address_error').show();
                }

                // URL validation for social media links (if provided)
                const urlRegex = /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,10})([\/\w\.-]*)*(\?\S*)?(#\S*)?$/i;

                const instagramInput = $('#instagram_link');
                const instagram = instagramInput.val().trim();
                if (instagram && !urlRegex.test(instagram)) {
                    isValid = false;
                    instagramInput.closest('.form-group').addClass('has-error');
                    $('#instagram_error').show();
                }

                const fbInput = $('#facebook_link');
                const facebook = fbInput.val().trim();
                if (facebook && !urlRegex.test(facebook)) {
                    isValid = false;
                    fbInput.closest('.form-group').addClass('has-error');
                    $('#facebook_error').show();
                }

                const twInput = $('#twitter_link');
                const twitter = twInput.val().trim();
                if (twitter && !urlRegex.test(twitter)) {
                    isValid = false;
                    twInput.closest('.form-group').addClass('has-error');
                    $('#twitter_error').show();
                }

                const wsInput = $('#website_link');
                const website = wsInput.val().trim();
                if (website && !urlRegex.test(website)) {
                    isValid = false;
                    wsInput.closest('.form-group').addClass('has-error');
                    $('#website_error').show();
                }

                if (!isValid) {
                    e.preventDefault();
                    // Scroll to first error
                    $('html, body').animate({
                        scrollTop: $('.has-error').first().offset().top - 120
                    }, 500);
                    return false;
                }
            });

            // Auto-clear
            $('.form-control').on('input change', function () {
                $(this).closest('.form-group').removeClass('has-error');
                $(this).closest('.form-group').find('.error-text').fadeOut();
            });
        });

        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const preview = document.getElementById('avatar-preview');
                    const placeholder = document.getElementById('avatar-placeholder');

                    if (preview) {
                        preview.src = e.target.result;
                    } else if (placeholder) {
                        // Create image element
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'header-avatar';
                        img.id = 'avatar-preview';

                        // Replace placeholder with new image
                        placeholder.parentNode.replaceChild(img, placeholder);
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function copyShortLink() {
            const copyText = document.getElementById("shortLink");
            copyText.select();
            copyText.setSelectionRange(0, 99999); // For mobile devices
            navigator.clipboard.writeText(copyText.value);
            
            const successMsg = document.getElementById("copySuccess");
            successMsg.style.display = "block";
            setTimeout(() => {
                successMsg.style.display = "none";
            }, 3000);
        }

        function detectLocation(event) {
            if (navigator.geolocation) {
                const btn = event.currentTarget;
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Locating...';
                btn.disabled = true;

                navigator.geolocation.getCurrentPosition(function (position) {
                    const pos = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    updateLocationFields(pos.lat, pos.lng);
                    map.setCenter(pos);
                    map.setZoom(17);

                    // Reverse Geocode to update address field
                    const geocoder = new google.maps.Geocoder();
                    geocoder.geocode({ location: pos }, (results, status) => {
                        if (status === "OK" && results[0]) {
                            document.getElementById("addressInput").value = results[0].formatted_address;
                        }
                    });

                    btn.innerHTML = '<i class="fa-solid fa-check"></i> Found!';
                    setTimeout(() => {
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                    }, 2000);
                }, function () {
                    btn.innerHTML = '<i class="fa-solid fa-xmark"></i> Permission Denied';
                    setTimeout(() => {
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                    }, 2000);
                });
            }
        }
    </script>
</body>

</html>