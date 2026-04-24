<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book <?= htmlspecialchars($service['service_name']) ?> | <?= getSetting('site_name') ?></title>

    <!-- External Base Dependencies -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Razorpay Payment Integration -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <!-- Add this to help with AJAX calls -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

    <style>
        :root {
            --primary-blue: #3b7d7a;
            --primary-hover: #2d615e;
            --bg-light: #f8fafc;
            --border-color: #e2e8f0;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --success: #10b981;
        }

        body {
            background-color: #f3f4f6;
            font-family: 'Outfit', sans-serif;
            color: var(--text-dark);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .wizard-page-wrapper {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .wizard-header {
            padding: 20px 30px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 20px;
            color: var(--text-dark);
        }

        .brand-logo .logo-box {
            width: 32px;
            height: 32px;
            background: var(--primary-blue);
            color: #fff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .close-wizard {
            color: var(--text-muted);
            font-size: 18px;
            cursor: pointer;
            transition: color 0.2s;
        }

        .close-wizard:hover {
            color: var(--text-dark);
        }

        /* PROGRESS AREA */
        .progress-section {
            padding: 25px 35px 15px;
        }

        .step-info-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 15px;
        }

        .step-label-main {
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 800;
            color: var(--primary-blue);
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            display: block;
        }

        .step-title-main {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0;
        }

        .progress-perc {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
        }

        .progress-bar-container {
            height: 6px;
            background: #f1f5f9;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .progress-bar-fill {
            height: 100%;
            background: var(--primary-blue);
            width: 33%;
            transition: width 0.4s ease;
        }

        .wizard-breadcrumbs {
            display: flex;
            gap: 15px;
            font-size: 14px;
            font-weight: 600;
            color: #cbd5e1;
        }

        .breadcrumb-item.active {
            color: var(--primary-blue);
        }

        .breadcrumb-item i {
            font-size: 10px;
            margin: 0 5px;
        }

        /* CONTENT AREA */
        .wizard-content {
            padding: 40px;
            min-height: 500px;
        }

        .step-container {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .step-container.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* STEP 1: DATE & SLOTS GRID */
        .date-slots-flex {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        /* Calendar Overrides */
        #inlinePicker {
            width: 100%;
        }

        .flatpickr-calendar {
            box-shadow: none !important;
            border: none !important;
            width: 100% !important;
            background: transparent !important;
        }

        .flatpickr-day.selected {
            background: var(--primary-blue) !important;
            border-color: var(--primary-blue) !important;
        }

        .flatpickr-day:hover {
            background: #f1f5f9 !important;
        }

        .flatpickr-weekday {
            color: var(--text-muted) !important;
            font-weight: 700 !important;
            font-size: 12px !important;
        }

        .flatpickr-day {
            color: var(--text-dark);
            font-weight: 500;
        }

        .flatpickr-month {
            height: 40px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .flatpickr-current-month {
            padding: 0 !important;
            font-weight: 700 !important;
            display: flex !important;
            align-items: center !important;
            gap: 5px !important;
            position: static !important;
            width: auto !important;
        }

        .flatpickr-monthDropdown-months {
            font-weight: 800 !important;
        }

        .cur-year {
            font-weight: 400 !important;
            color: var(--text-muted) !important;
        }

        .slots-panel {
            background: #f8fafc;
            border-radius: 16px;
            padding: 25px;
            display: flex;
            flex-direction: column;
        }

        .slots-panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .panel-title {
            font-weight: 800;
            font-size: 16px;
        }

        .selected-date-badge {
            background: #fff;
            color: var(--primary-blue);
            font-size: 11px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid var(--border-color);
        }

        .slots-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: 400px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .time-slot {
            background: #fff;
            border: 1px solid var(--border-color);
            padding: 15px 20px;
            border-radius: 12px;
            font-weight: 700;
            color: var(--text-dark);
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .time-slot:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }

        .time-slot.active {
            background: #fff;
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
        }

        .time-slot.active::after {
            content: '\f058';
            font-family: FontAwesome;
            font-size: 16px;
        }

        /* STEP 2: CLIENT DETAILS */
        .client-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 30px;
        }

        .form-section-title {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .form-section-sub {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 25px;
        }

        .input-group-custom {
            margin-bottom: 20px;
        }

        .input-group-custom label {
            display: block;
            font-size: 13px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .wizard-input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s;
        }

        .wizard-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.05);
        }

        .feature-boxes {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .feature-box {
            padding: 20px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid var(--border-color);
        }

        .feature-box.blue {
            background: #eef5f4;
            border-color: #dbeae9;
        }

        .feature-box i {
            font-size: 20px;
            margin-bottom: 12px;
            display: block;
            color: var(--text-dark);
        }

        .feature-box h4 {
            font-size: 14px;
            font-weight: 800;
            margin: 0 0 6px 0;
        }

        .feature-box p {
            font-size: 12px;
            color: var(--text-muted);
            margin: 0;
            line-height: 1.5;
        }

        /* STEP 3: REVIEW */
        .review-card {
            border: 1px solid var(--border-color);
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            margin-bottom: 30px;
        }

        .review-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            object-position: center;
        }

        .review-body {
            padding: 30px;
        }

        .selected-service-tag {
            color: var(--primary-blue);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            display: block;
        }

        .service-name-confirm {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .confirm-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-item-confirm {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: var(--bg-light);
            border-radius: 12px;
        }

        .detail-item-confirm i {
            width: 40px;
            height: 40px;
            background: #fff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-blue);
        }

        .detail-item-confirm .d-label {
            display: block;
            font-size: 10px;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .detail-item-confirm .d-val {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .client-info-confirm {
            padding: 25px;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            position: relative;
        }

        .edit-info-link {
            position: absolute;
            top: 25px;
            right: 25px;
            font-weight: 700;
            color: var(--primary-blue);
            cursor: pointer;
        }

        .client-info-confirm h3 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .client-val-row {
            margin-bottom: 12px;
            font-size: 14px;
        }

        .client-val-row label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .client-val-row span {
            font-weight: 600;
            color: var(--text-dark);
        }

        /* FOOTER BUTTONS */
        .wizard-footer {
            padding: 20px 40px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-wizard {
            padding: 15px 35px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 15px;
            border: none;
            transition: all 0.2s;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-back-wizard {
            background: none;
            color: var(--text-muted);
            padding-left: 0;
        }

        .btn-back-wizard:hover {
            color: var(--text-dark);
        }

        .btn-next-wizard {
            background: var(--primary-blue);
            color: #fff;
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.2);
        }

        .btn-next-wizard:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        .btn-next-wizard:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* LEGAL FOOTER */
        .legal-note-footer {
            margin-top: 20px;
            text-align: center;
            font-size: 11px;
            color: var(--text-muted);
            padding: 0 40px;
            line-height: 1.6;
        }

        .legal-note-footer a {
            color: var(--text-dark);
            font-weight: 700;
            text-decoration: underline;
        }

        /* Error States */
        #stepError {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            display: none;
        }

        .has-error .wizard-input {
            border-color: #ef4444 !important;
            background-color: #fffafb !important;
        }

        .error-msg {
            color: #ef4444;
            font-size: 11px;
            font-weight: 600;
            margin-top: 4px;
            display: none;
        }

        @media (max-width: 768px) {
            .wizard-page-wrapper {
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
                box-shadow: none;
            }

            .progress-section {
                padding: 20px;
            }

            .step-info-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }

            .progress-perc {
                font-size: 11px;
                order: -1;
            }

            .step-title-main {
                font-size: 18px;
            }

            .wizard-breadcrumbs {
                flex-wrap: wrap;
                gap: 8px;
                font-size: 12px;
            }

            .date-slots-flex {
                display: block;
                /* Stack calendar and slots */
            }

            .calendar-panel {
                margin-bottom: 30px;
            }

            .flatpickr-calendar {
                max-width: 65%;
                margin: 0 auto;
            }

            .slots-panel {
                border-left: none;
                padding-left: 0;
                border-top: 1px solid var(--border-color);
                padding-top: 25px;
            }

            .feature-boxes {
                grid-template-columns: 1fr;
            }

            .confirm-details-grid {
                grid-template-columns: 1fr;
            }

            .wizard-content {
                padding: 20px;
            }

            .wizard-footer {
                padding: 20px;
                flex-direction: column-reverse;
                gap: 12px;
            }

            .btn-wizard {
                width: 100%;

                .policy-modal-body {
                    padding: 14px 16px;
                }

                .policy-tier {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    font-size: 13px;
                    color: #334155;
                    margin-bottom: 7px;
                    line-height: 1.4;
                }

                .tier-dot {
                    width: 8px;
                    height: 8px;
                    border-radius: 50%;
                    flex-shrink: 0;
                }

                /* Small mobile tweaks */
                @media (max-width: 480px) {
                    .step-title-main {
                        font-size: 16px;
                    }

                    .wizard-header {
                        padding: 15px 20px;
                    }

                    .brand-logo {
                        font-size: 18px;
                    }
                }
    </style>
</head>

<body>

    <?php include 'app/views/partials/header.php'; ?>

    <div class="wizard-page-wrapper">
        <!-- HEADER -->
        <header class="wizard-header">
            <div class="brand-logo">
                <div class="logo-box">T</div>
                <span>TimeBuddy</span>
                <?php if (!empty($reschedule_id)): ?>
                    <span class="reschedule-badge"
                        style="font-size: 10px; background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 100px; margin-left: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa fa-calendar-check-o"></i> Rescheduling Appointment
                    </span>
                <?php endif; ?>
            </div>
            <div class="close-wizard" onclick="location.href='<?= BASE_URL ?>/booking/service/<?= $service['id'] ?>'">
                Close
            </div>
        </header>

        <!-- PROGRESS SECTION -->
        <div class="progress-section">
            <div class="step-info-row">
                <div>
                    <span class="step-label-main" id="stepCounterLabel">STEP 1 OF 3</span>
                    <h2 class="step-title-main" id="stepTitleLabel">Select Date and Time</h2>
                </div>
                <div class="progress-perc" id="progressPercLabel">33% Complete</div>
            </div>
            <div class="progress-bar-container">
                <div class="progress-bar-fill" id="progressBarFill"></div>
            </div>
            <div class="wizard-breadcrumbs">
                <span class="breadcrumb-item active" id="bread-1">Select Time</span>
                <span class="breadcrumb-item" id="bread-2">Your Details</span>
                <span class="breadcrumb-item" id="bread-3">Confirm</span>
            </div>
        </div>

        <!-- FORM & CONTENT -->
        <form action="<?= BASE_URL ?>/booking/confirm" method="POST" id="bookingWizard">
            <?= csrfTokenInput() ?>
            <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
            <input type="hidden" name="reschedule_id" value="<?= $reschedule_id ?? '' ?>">
            <input type="hidden" name="date" id="inputDate">
            <input type="hidden" name="time" id="inputTime">

            <div class="wizard-content">
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger"
                        style="border-radius: 12px; margin-bottom: 30px; border: 1px solid #fee2e2; background: #fef2f2; color: #b91c1c; font-weight: 600; padding: 15px 20px; display: flex; align-items: center; gap: 12px;">
                        <i class="fa fa-exclamation-circle" style="font-size: 18px;"></i>
                        <span>
                            <?php
                            switch ($_GET['error']) {
                                case 'slot_taken':
                                    echo "This slot was just booked by someone else. Please select a different time.";
                                    break;
                                case 'address_required':
                                    echo "An address is required for Home Service. Please go back to Step 2 and provide your details.";
                                    break;
                                case 'outside_hours':
                                    echo "Selected time is no longer available. Please select another slot.";
                                    break;
                                default:
                                    echo "Something went wrong. Please try again.";
                            }
                            ?>
                        </span>
                    </div>
                <?php endif; ?>

                <!-- STEP 1 -->
                <div class="step-container active" id="step-1">
                    <div class="date-slots-flex">
                        <div class="calendar-panel">
                            <div id="inlinePicker"></div>
                        </div>
                        <div class="slots-panel" id="slotsSection" style="display: none;">
                            <div class="slots-panel-header">
                                <span class="panel-title">Available Slots</span>
                                <span class="selected-date-badge" id="selectedDateLabel">Select Date</span>
                            </div>
                            <div class="slots-list" id="slotsGrid">
                                <!-- JS Populated -->
                            </div>
                        </div>
                        <div id="emptySlots"
                            style="display: none; grid-column: 2; padding: 40px; text-align: center; background: #fffaf0; border-radius: 16px; border: 1px solid #fbd38d;">
                            <div style="font-weight: 800; color: #9c4221;">No Available Slots</div>
                            <p style="font-size: 13px; color: #a0522d; margin: 0;">Please select another date on the
                                calendar.</p>
                        </div>
                    </div>
                </div>

                <!-- STEP 2 -->
                <div class="step-container" id="step-2">
                    <div class="client-card">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                                <h3 class="form-section-title">Client Details</h3>
                                <p class="form-section-sub">Please provide your contact information to confirm the
                                    appointment.</p>
                            </div>
                            <button type="button" class="btn btn-sm btn-default" id="fetchProfileBtn"
                                style="border-radius: 10px; font-weight: 700;">
                                Fetch Profile
                            </button>
                        </div>

                        <?php
                        $modeNameLower = strtolower($service['mode_name'] ?? '');
                        $isHybrid = ($service['service_mode_id'] == 3 || $modeNameLower == 'hybrid');
                        $isHome = ($service['service_mode_id'] == 2 || strpos($modeNameLower, 'home') !== false);
                        ?>

                        <?php if ($isHybrid): // Hybrid ?>
                            <div class="input-group-custom"
                                style="margin-top: 20px; padding: 20px; background: #f8fafc; border-radius: 16px; border: 1px solid var(--border-color);">
                                <label
                                    style="margin-bottom: 15px; display: block; font-size: 14px; color: var(--text-dark);">Choose
                                    Service Location</label>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    <label class="mode-select-card" style="margin: 0;">
                                        <input type="radio" name="selected_mode_id" value="1" checked
                                            onclick="toggleAddressRequirement(false)" style="display: none;">
                                        <div class="mode-card-content">
                                            <i class="fa fa-building-o"
                                                style="font-size: 20px; color: var(--primary-blue); margin-bottom: 8px; display: block;"></i>
                                            <span class="mode-card-title">Visit Office</span>
                                            <p class="mode-card-desc">At provider's location</p>
                                        </div>
                                    </label>
                                    <label class="mode-select-card" style="margin: 0;">
                                        <input type="radio" name="selected_mode_id" value="2"
                                            onclick="toggleAddressRequirement(true)" style="display: none;">
                                        <div class="mode-card-content">
                                            <i class="fa fa-home"
                                                style="font-size: 24px; color: var(--primary-blue); margin-bottom: 8px; display: block;"></i>
                                            <span class="mode-card-title">Home Service</span>
                                            <p class="mode-card-desc">We come to you</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <style>
                                .mode-select-card {
                                    cursor: pointer;
                                    transition: all 0.2s;
                                }

                                .mode-card-content {
                                    padding: 15px;
                                    background: #fff;
                                    border: 2px solid #e2e8f0;
                                    border-radius: 12px;
                                    text-align: center;
                                }

                                .mode-select-card input:checked+.mode-card-content {
                                    border-color: var(--primary-blue);
                                    background: #f0f9f9;
                                }

                                .mode-card-title {
                                    display: block;
                                    font-weight: 800;
                                    font-size: 14px;
                                    margin-bottom: 4px;
                                    color: var(--text-dark);
                                }

                                .mode-card-desc {
                                    font-size: 11px;
                                    color: var(--text-muted);
                                    margin: 0;
                                }
                            </style>
                        <?php elseif ($isHome): // Home Service ?>
                            <input type="hidden" name="selected_mode_id" value="2">
                            <div class="alert alert-info"
                                style="margin-top: 15px; border-radius: 12px; background: #eef5f4; border: 1px solid #dbeae9; color: #3b7d7a; font-weight: 600;">
                                This is a Home Service. Please provide your address below.
                            </div>
                        <?php else: // Visit Office ?>
                            <input type="hidden" name="selected_mode_id" value="1">
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group-custom">
                                    <label>First Name <span style="color: #ef4444;">*</span></label>
                                    <div class="input-with-icon">
                                        <i class="fa fa-user"></i>
                                        <input type="text" name="first_name" id="c_first_name" class="wizard-input"
                                            placeholder="John"
                                            value="<?= htmlspecialchars($customer['first_name'] ?? '') ?>">
                                    </div>
                                    <span class="error-msg">Please enter your first name</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group-custom">
                                    <label>Last Name <span style="color: #ef4444;">*</span></label>
                                    <div class="input-with-icon">
                                        <i class="fa fa-user-o"></i>
                                        <input type="text" name="last_name" id="c_last_name" class="wizard-input"
                                            placeholder="Doe"
                                            value="<?= htmlspecialchars($customer['last_name'] ?? '') ?>">
                                    </div>
                                    <span class="error-msg">Please enter your last name</span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group-custom">
                                    <label>Email Address <span style="color: #ef4444;">*</span></label>
                                    <div class="input-with-icon">
                                        <i class="fa fa-envelope-o"></i>
                                        <input type="email" id="c_email" class="wizard-input"
                                            value="<?= htmlspecialchars($customer['email']) ?>" readonly
                                            style="background: #f8fafc;">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group-custom">
                                    <label>Phone Number <span style="color: #ef4444;">*</span></label>
                                    <div class="input-with-icon">
                                        <i class="fa fa-phone"></i>
                                        <input type="tel" name="customer_phone" id="c_phone" class="wizard-input"
                                            placeholder="10 Digit Number"
                                            value="<?= htmlspecialchars($customer['mobile_number'] ?? '') ?>"
                                            maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    </div>
                                    <span class="error-msg">Please enter a valid 10-digit phone number</span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group-custom">
                                    <label>Age <span style="color: #ef4444;">*</span></label>
                                    <div class="input-with-icon">
                                        <i class="fa fa-birthday-cake"></i>
                                        <input type="number" name="customer_age" id="c_age" class="wizard-input"
                                            placeholder="Years" value="<?= htmlspecialchars($customer['age'] ?? '') ?>">
                                    </div>
                                    <span class="error-msg">Please enter your age</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group-custom">
                                    <label>Gender <span style="color: #ef4444;">*</span></label>
                                    <div class="input-with-icon">
                                        <i class="fa fa-venus-mars"></i>
                                        <select name="customer_gender" id="c_gender" class="wizard-input">
                                            <option value="">Select Gender</option>
                                            <option value="male" <?= ($customer['gender'] ?? '') == 'male' ? 'selected' : '' ?>>Male</option>
                                            <option value="female" <?= ($customer['gender'] ?? '') == 'female' ? 'selected' : '' ?>>Female</option>
                                            <option value="other" <?= ($customer['gender'] ?? '') == 'other' ? 'selected' : '' ?>>Other</option>
                                        </select>
                                    </div>
                                    <span class="error-msg">Please select your gender</span>
                                </div>
                            </div>
                        </div>

                        <div class="input-group-custom">
                            <label>Full Address</label>
                            <div class="input-with-icon">
                                <i class="fa fa-map-marker"></i>
                                <input type="text" name="customer_address" id="c_address" class="wizard-input"
                                    placeholder="Street, Apartment, Locality"
                                    value="<?= htmlspecialchars($customer['address'] ?? '') ?>">
                            </div>
                            <span class="error-msg">Full address is required for home service</span>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group-custom">
                                    <label>City</label>
                                    <div class="input-with-icon">
                                        <i class="fa fa-building-o"></i>
                                        <input type="text" name="customer_city" id="c_city" class="wizard-input"
                                            placeholder="Your City"
                                            value="<?= htmlspecialchars($customer['city'] ?? '') ?>">
                                    </div>
                                    <span class="error-msg">City is required</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group-custom">
                                    <label>Pincode</label>
                                    <div class="input-with-icon">
                                        <i class="fa fa-map-pin"></i>
                                        <input type="text" name="customer_pincode" id="c_pincode" class="wizard-input"
                                            placeholder="6 Digits"
                                            value="<?= htmlspecialchars($customer['pincode'] ?? '') ?>">
                                    </div>
                                    <span class="error-msg">Valid 6-digit pincode is required</span>
                                </div>
                            </div>
                        </div>

                        <div class="input-group-custom">
                            <label>Special Notes or Requirements</label>
                            <div class="input-with-icon">
                                <i class="fa fa-commenting-o" style="top: 20px; transform: none;"></i>
                                <textarea name="client_note" class="wizard-input" rows="3"
                                    placeholder="Is there anything else we should know before your appointment?"><?= htmlspecialchars($appointment['client_note'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <!-- Legal Section Checkboxes -->
                        <div class="legal-section"
                            style="margin-top: 25px; border-top: 1px solid var(--border-color); padding-top: 20px;">
                            <div style="display: flex; align-items: flex-start; gap: 12px; margin-bottom: 12px;">
                                <input type="checkbox" id="agree_terms" required
                                    style="margin-top: 4px; width: 18px; height: 18px;">
                                <label for="agree_terms"
                                    style="font-size: 14px; font-weight: 600; color: var(--text-muted); cursor: pointer;">
                                    I have read and agree to the <a href="#"
                                        onclick="showLegal('Terms & Conditions', `<?= addslashes(htmlspecialchars($service['terms_conditions'] ?? 'Standard terms and conditions apply for this service.')) ?>`); return false;"
                                        style="color: var(--primary-blue); text-decoration: underline;">Terms &
                                        Conditions</a>
                                </label>
                            </div>
                            <div style="display: flex; align-items: flex-start; gap: 12px;">
                                <input type="checkbox" id="agree_privacy" required
                                    style="margin-top: 4px; width: 18px; height: 18px;">
                                <label for="agree_privacy"
                                    style="font-size: 14px; font-weight: 600; color: var(--text-muted); cursor: pointer;">
                                    I agree to the <a href="#"
                                        onclick="showLegal('Privacy Policy', `<?= addslashes(htmlspecialchars($service['privacy_policy'] ?? 'We value your privacy. Your data will only be used to manage this booking.')) ?>`); return false;"
                                        style="color: var(--primary-blue); text-decoration: underline;">Privacy
                                        Policy</a>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="feature-boxes">
                        <div class="feature-box blue">
                            <h4>Secure Data</h4>
                            <p>Your information is encrypted and never shared with third parties.</p>
                        </div>
                        <div class="feature-box">
                            <h4>Reminders</h4>
                            <p>We'll send you a confirmation and a reminder before your slot.</p>
                        </div>
                        <div class="feature-box">
                            <h4>Easy Rescheduling</h4>
                            <p>Need to change? Reschedule easily through your TimeBuddy portal.</p>
                        </div>
                    </div>
                </div>

                <!-- STEP 3 -->
                <div class="step-container" id="step-3">
                    <p class="form-section-sub" style="margin-top: -20px; margin-bottom: 30px;">Please verify your
                        appointment details below before finalizing your booking.</p>

                    <div class="review-card">
                        <img src="<?= $service['image_path'] ? BASE_URL . '/' . $service['image_path'] : 'https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200' ?>"
                            class="review-img">
                        <div class="review-body">
                            <span class="selected-service-tag">Selected Service</span>
                            <h2 class="service-name-confirm"><?= htmlspecialchars($service['service_name']) ?></h2>

                            <div class="confirm-details-grid">
                                <div class="detail-item-confirm">
                                    <div>
                                        <span class="d-label">Provider</span>
                                        <span class="d-val"><?= htmlspecialchars($service['provider_name']) ?></span>
                                    </div>
                                </div>
                                <div class="detail-item-confirm">
                                    <div>
                                        <span class="d-label">Duration</span>
                                        <span class="d-val"><?= $service['duration'] ?> Minutes</span>
                                    </div>
                                </div>
                                <div class="detail-item-confirm">
                                    <div>
                                        <span class="d-label">Date & Time</span>
                                        <span class="d-val" id="final-start">--</span>
                                    </div>
                                </div>
                                <?php if (!$reschedule_id): ?>
                                    <div class="detail-item-confirm"
                                        style="grid-column: span 2; background: #f0fdf4; border: 1px solid #dcfce7;">
                                        <div style="flex-grow: 1;">
                                            <span class="d-label" style="color: #15803d;">Payment Summary</span>
                                            <div
                                                style="display: flex; justify-content: space-between; align-items: center; margin-top: 5px;">
                                                <div>
                                                    <span class="d-val" style="font-size: 16px;">Total:
                                                        <?= getSetting('currency') ?>
                                                        <?= number_format($service['price'], 2) ?></span>
                                                </div>
                                                <?php if (!empty($service['advance_type']) && $service['advance_value'] > 0):
                                                    $adv = ($service['advance_type'] == 'fixed') ? (float) $service['advance_value'] : ((float) $service['price'] * (float) $service['advance_value'] / 100);
                                                    $rem = (float) $service['price'] - $adv;
                                                    ?>
                                                    <div style="text-align: right;">
                                                        <div style="font-size: 12px; font-weight: 700; color: #15803d;">Advance:
                                                            <?= getSetting('currency') ?>         <?= number_format($adv, 2) ?>
                                                        </div>
                                                        <div style="font-size: 11px; font-weight: 600; color: #64748b;">
                                                            Remaining:
                                                            <?= getSetting('currency') ?>         <?= number_format($rem, 2) ?>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="detail-item-confirm"
                                    style="grid-column: span 2; background: #fff; border: 1px dashed var(--border-color);">
                                    <div
                                        style="flex-grow: 1; display: flex; justify-content: space-between; align-items: center;">
                                        <div>
                                            <span class="d-label">Cancellation Policy</span>
                                            <span class="d-val"
                                                style="text-transform: capitalize;"><?= htmlspecialchars($service['refund_policy'] ?: 'standard') ?>
                                                Policy</span>
                                            <div
                                                style="font-size: 11px; color: #10b981; font-weight: 700; margin-top: 2px;">
                                                <i class="fa fa-clock-o"></i> 30-Min Grace Period Included
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="client-info-confirm">
                        <span class="edit-info-link" onclick="navigateToStep(2)">Edit</span>
                        <h3>Client Information</h3>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="client-val-row">
                                    <label>Full Name</label>
                                    <span id="final-cust-name">--</span>
                                </div>
                                <div class="client-val-row">
                                    <label>Email Address</label>
                                    <span><?= htmlspecialchars($customer['email']) ?></span>
                                </div>
                                <div class="client-val-row">
                                    <label>Phone Number</label>
                                    <span id="final-cust-phone">--</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="client-val-row">
                                    <label>Gender / Age</label>
                                    <span id="final-cust-meta">--</span>
                                </div>
                                <div class="client-val-row">
                                    <label>Address</label>
                                    <span id="final-cust-address">--</span>
                                </div>
                                <div class="client-val-row">
                                    <label>Special Notes</label>
                                    <span id="final-cust-note"
                                        style="font-style: italic; color: var(--text-muted);">None provided</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="stepError">Please select a time slot to continue.</div>
            </div>

            <!-- FOOTER -->
            <footer class="wizard-footer">
                <button type="button" class="btn-wizard btn-back-wizard" id="backBtn" style="visibility: hidden;">
                    Back
                </button>
                <div style="flex-grow: 1;"></div>
                <button type="button" class="btn-wizard btn-next-wizard" id="nextBtn" disabled>
                    Next Step
                </button>
                <button type="submit" class="btn-wizard btn-next-wizard" id="confirmBtn" style="display: none;">
                    <?php if (isset($reschedule_id) && $reschedule_id): ?>
                        Update Appointment
                    <?php elseif (!empty($service['advance_type']) && $service['advance_value'] > 0): ?>
                        Pay Advance & Confirm Appointment
                    <?php else: ?>
                        Confirm Appointment
                    <?php endif; ?>
                </button>
            </footer>
        </form>
    </div>

    <!-- Legal Modal -->
    <div id="legalModal" class="legal-modal"
        style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px);">
        <div class="legal-modal-content"
            style="background: #fff; margin: 8vh auto; padding: 25px 30px; border-radius: 4px; width: 90%; max-width: 600px; max-height: 80vh; overflow-y: auto; position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.2);">
            <h2 id="legalTitle" style="margin-bottom: 20px; font-weight: 800; font-size: 22px;"></h2>
            <div id="legalBody"
                style="color: #4b5563; line-height: 1.7; white-space: pre-line; font-size: 14px; text-align: left;">
            </div>
            <button onclick="closeLegal()" class="btn-wizard btn-next-wizard"
                style="margin-top: 20px; width: 100%; justify-content: center;">Close</button>
        </div>
    </div>

    <!-- JS Logic -->
    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        let currentActiveStep = 1;
        const totalWizardSteps = 3;

        // Toggle address requirement visibility and indicator
        window.toggleAddressRequirement = function (isRequired) {
            const addressFields = [$('#c_address'), $('#c_city'), $('#c_pincode')];

            addressFields.forEach(el => {
                const label = el.closest('.input-group-custom').find('label');
                if (isRequired) {
                    if (!label.find('.required-star').length) {
                        label.append(' <span class="required-star" style="color: #ef4444;">*</span>');
                    }
                    el.attr('placeholder', el.attr('id') === 'c_address' ? 'Enter your exact house address (Required)' : 'Required');
                } else {
                    label.find('.required-star').remove();
                    el.attr('placeholder', el.attr('id') === 'c_address' ? 'Street, Apartment, Locality (Optional)' : 'Optional');
                }
            });
        };

        // Initialize mode-based requirements
        $(document).ready(function () {
            const initialMode = $('input[name="selected_mode_id"]:checked').val() || $('input[name="selected_mode_id"]').val();
            if (initialMode == '2') {
                toggleAddressRequirement(true);
            }
        });

        // Customer Data for Auto-fill
        const profileData = <?= json_encode([
            'firstName' => $customer['first_name'] ?? '',
            'lastName' => $customer['last_name'] ?? '',
            'phone' => $customer['mobile_number'] ?? '',
            'age' => $customer['age'] ?? '',
            'gender' => $customer['gender'] ?? '',
            'address' => $customer['address'] ?? '',
            'city' => $customer['city'] ?? '',
            'pincode' => $customer['pincode'] ?? ''
        ]) ?>;

        $(document).ready(function () {

            // 0. Profile Fetch Handler
            $('#fetchProfileBtn').click(function () {
                $(this).html('Fetching...');
                setTimeout(() => {
                    $('#c_first_name').val(profileData.firstName || '');
                    $('#c_last_name').val(profileData.lastName || '');
                    $('#c_phone').val(profileData.phone);
                    $('#c_age').val(profileData.age);
                    $('#c_gender').val(profileData.gender);
                    $('#c_address').val(profileData.address);
                    $('#c_city').val(profileData.city);
                    $('#c_pincode').val(profileData.pincode);

                    // Clear errors
                    $('.input-group-custom').removeClass('has-error');
                    $('.error-msg').hide();
                    $('#stepError').hide();

                    $(this).html('<i class="fa fa-check"></i> Data Fetched').addClass('btn-success').removeClass('btn-default');
                }, 400);
            });

            // Auto-clear error on input
            $(document).on('input change', '.wizard-input', function () {
                $(this).closest('.input-group-custom').removeClass('has-error');
                $(this).closest('.input-group-custom').find('.error-msg').fadeOut();
                if ($('.input-group-custom.has-error').length === 0) {
                    $('#stepError').hide();
                }
            });

            // Auto-clear error on input
            $(document).on('input change', '.wizard-input', function () {
                $(this).removeClass('error');
                if ($('.wizard-input.error').length === 0) {
                    $('#stepError').hide();
                }
            });


            // 1. Setup Premium Flatpickr
            const fp = flatpickr("#inlinePicker", {
                inline: true,
                minDate: "today",
                maxDate: new Date().fp_incr(30),
                dateFormat: "Y-m-d",
                onChange: function (selectedDates, dateStr) {
                    $('#inputDate').val(dateStr);
                    loadTimes(dateStr);
                }
            });

            // 2. Navigation Control
            $('#nextBtn').click(function () {
                if (currentActiveStep === 2) {
                    if (!validateStep2()) return;
                }
                if (currentActiveStep < totalWizardSteps) navigateToStep(currentActiveStep + 1);
            });

            function validateStep2() {
                let isValid = true;
                const requiredFields = ['c_first_name', 'c_last_name', 'c_phone', 'c_age', 'c_gender', 'c_address', 'c_city', 'c_pincode'];

                $('.input-group-custom').removeClass('has-error');
                $('.error-msg').hide();
                $('#stepError').hide();

                const selectedModeId = $('input[name="selected_mode_id"]:checked').val() || $('input[name="selected_mode_id"]').val();

                requiredFields.forEach(id => {
                    const el = $(`#${id}`);
                    const group = el.closest('.input-group-custom');

                    // Specific Logic: Address fields are optional for Office Visit (1)
                    if (selectedModeId == '1') {
                        if (id === 'c_address' || id === 'c_city' || id === 'c_pincode') return;
                    }

                    if (!el.val() || el.val().trim() === "") {
                        group.addClass('has-error');
                        group.find('.error-msg').show();
                        isValid = false;
                    }

                    // Extra validation for phone
                    if (id === 'c_phone' && el.val() && el.val().length < 10) {
                        group.addClass('has-error');
                        group.find('.error-msg').text("Please enter a valid 10-digit phone number").show();
                        isValid = false;
                    }

                    // Extra validation for pincode if home service
                    if (id === 'c_pincode' && selectedModeId == '2' && el.val() && el.val().length < 6) {
                        group.addClass('has-error');
                        group.find('.error-msg').text("Valid 6-digit pincode is required").show();
                        isValid = false;
                    }
                });

                if (isValid && (!$('#agree_terms').is(':checked') || !$('#agree_privacy').is(':checked'))) {
                    isValid = false;
                    $('#stepError').text("Please agree to the Terms and Privacy Policy to continue.").show();
                }

                if (!isValid) {
                    if (!$('#stepError').is(':visible') && $('.input-group-custom.has-error').length > 0) {
                        $('#stepError').text("Please fix the highlighted errors in the form.").show();
                    }
                    $('#stepError').fadeIn();
                    window.scrollTo({ top: $('#step-2').offset().top - 100, behavior: 'smooth' });
                }

                return isValid;
            }

            $('#backBtn').click(function () {
                if (currentActiveStep > 1) navigateToStep(currentActiveStep - 1);
            });

            window.navigateToStep = function (step) {
                // Animation & Visiblity
                $('.step-container').removeClass('active');
                $(`#step-${step}`).addClass('active');

                // Progress Labels & Bar
                const titles = ["", "Select Date and Time", "Your Details", "Review & Confirm"];
                const percs = ["", "33%", "66%", "100%"];
                const barWidths = ["", "33%", "66%", "100%"];

                $('#stepCounterLabel').text(`STEP ${step} OF 3`);
                $('#stepTitleLabel').text(titles[step]);
                $('#progressPercLabel').text(`${percs[step]} Complete`);
                $('#progressBarFill').css('width', barWidths[step]);

                // Breadcrumbs
                $('.breadcrumb-item').removeClass('active');
                for (let i = 1; i <= step; i++) {
                    $(`#bread-${i}`).addClass('active');
                }

                currentActiveStep = step;

                // Footer Buttons
                $('#backBtn').css('visibility', step > 1 ? 'visible' : 'hidden');
                $('#nextBtn').toggle(step < totalWizardSteps);
                $('#confirmBtn').toggle(step === totalWizardSteps);

                // Summary Updates
                if (step === 3) {
                    try {
                        const dateVal = $('#inputDate').val();
                        let prettyDate = "--";
                        if (dateVal) {
                            const dateObj = new Date(dateVal);
                            if (!isNaN(dateObj)) {
                                prettyDate = dateObj.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                            }
                        }
                        const timeVal = $('.time-slot.active').text() || "--";

                        $('#final-start').text(`${prettyDate}, ${timeVal}`);
                        $('#final-cust-name').text(`${$('#c_first_name').val()} ${$('#c_last_name').val()}` || "--");
                        $('#final-cust-phone').text($('#c_phone').val() || "--");
                        $('#final-cust-meta').text(`${$('#c_gender').val() || "N/A"} / ${$('#c_age').val() || "--"} years`);

                        // Handle Mode in Summary
                        const selectedModeId = $('input[name="selected_mode_id"]:checked').val() || $('input[name="selected_mode_id"]').val();
                        let modeText = "";
                        let addressVal = "";

                        if (selectedModeId == '2') {
                            modeText = '<span style="color: #3b7d7a; font-weight: 800;">[Home Visit]</span> ';
                            addressVal = `${$('#c_address').val() || "N/A"}, ${$('#c_city').val() || ""} - ${$('#c_pincode').val() || ""}`;
                        } else {
                            modeText = '<span style="color: #64748b; font-weight: 800;">[Office Visit]</span> ';
                            addressVal = `<?= addslashes(htmlspecialchars($service['business_address'] ?? 'Clinic/Office Location')) ?>`;
                        }

                        $('#final-cust-address').html(modeText + addressVal);

                        const noteEl = $('textarea[name="client_note"]');
                        const note = noteEl.length ? noteEl.val().trim() : "";
                        $('#final-cust-note').text(note ? note : "None provided");
                    } catch (e) {
                        console.error("Summary update failed", e);
                    }
                }

                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            // Legal Agreement Handler (Auto-clear error)
            $(document).on('change', '#agree_terms, #agree_privacy', function () {
                if ($('#agree_terms').is(':checked') && $('#agree_privacy').is(':checked')) {
                    $('#stepError').hide();
                }
            });

            window.showLegal = function (title, content) {
                $('#legalTitle').text(title);
                // Clean content by trimming top/bottom and each line
                const cleanContent = content.trim().split('\n').map(line => line.trim()).join('\n');
                $('#legalBody').html(cleanContent);
                $('#legalModal').fadeIn(200);
                $('body').css('overflow', 'hidden');
            }

            window.showRefundPolicy = function (type) {
                let title = "Refund Policy: " + type.charAt(0).toUpperCase() + type.slice(1);
                let html = "";

                if (type === 'flexible') {
                    html = `
                        <div class="policy-modal-card">
                            <div class="policy-modal-header" style="background: #ecfdf5; border-bottom: 1px solid #d1fae5;">
                                <strong style="color: #065f46;">Flexible Policy</strong>
                            </div>
                            <div class="policy-modal-body">
                                <div class="policy-tier"><span class="tier-dot" style="background:#10b981"></span>Any Customer Cancellation → <strong>100% Refund</strong></div>
                            </div>
                        </div>`;
                } else if (type === 'strict') {
                    html = `
                        <div class="policy-modal-card">
                            <div class="policy-modal-header" style="background: #fef2f2; border-bottom: 1px solid #fee2e2;">
                                <strong style="color: #991b1b;">Strict Policy</strong>
                            </div>
                            <div class="policy-modal-body">
                                <div class="policy-tier"><span class="tier-dot" style="background:#ef4444"></span>Any Customer Cancellation → <strong>No Refund</strong></div>
                            </div>
                        </div>`;
                } else {
                    html = `
                        <div class="policy-modal-card">
                            <div class="policy-modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <strong style="color: #1e293b;">Standard Policy</strong>
                            </div>
                            <div class="policy-modal-body">
                                <div class="policy-tier"><span class="tier-dot" style="background:#10b981"></span>Cancel 24h+ before → <strong>100% Refund</strong></div>
                                <div class="policy-tier"><span class="tier-dot" style="background:#f59e0b"></span>Cancel 12-24h before → <strong>50% Refund</strong></div>
                                <div class="policy-tier"><span class="tier-dot" style="background:#ef4444"></span>Cancel within 12h → <strong>No Refund</strong></div>
                            </div>
                        </div>`;
                }

                html += `
                    <div style="background: #fff; padding: 15px; border-radius: 12px; border: 1px dashed #cbd5e1; margin-top: 10px;">
                        <p style="margin: 0; font-size: 13px; color: #64748b;">
                            <strong>Note:</strong> If the provider cancels your appointment, you will always receive a <strong>100% refund</strong>, regardless of the policy above.
                        </p>
                    </div>`;

                $('#legalTitle').text(title);
                $('#legalBody').html(html);
                $('#legalModal').fadeIn(200);
                $('body').css('overflow', 'hidden');
            }

            window.closeLegal = function () {
                $('#legalModal').fadeOut(200);
                $('body').css('overflow', '');
            }

            // Close modal on click outside
            $(window).click(function (event) {
                if ($(event.target).is('#legalModal')) closeLegal();
            });


            // 3. AJAX Slot Loading
            function loadTimes(date) {
                const dateObj = new Date(date);
                const dateLabel = dateObj.toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric' });
                $('#selectedDateLabel').text(dateLabel);

                $('#slotsGrid').empty().append('<div style="padding: 20px; text-align: center; color: #64748b;">Checking slots...</div>');
                $('#slotsSection').show();
                $('#emptySlots').hide();
                $('#nextBtn').prop('disabled', true);

                $.ajax({
                    url: '<?= BASE_URL ?>/booking/getSlots',
                    data: {
                        service_id: <?= $service['id'] ?>,
                        date: date,
                        exclude_app_id: '<?= $reschedule_id ?? '' ?>'
                    },
                    success: function (data) {
                        $('#slotsGrid').empty();
                        if (data.length > 0) {
                            data.forEach(s => {
                                $('#slotsGrid').append(`<div class="time-slot" data-time="${s.time}">${s.display}</div>`);
                            });
                        } else {
                            $('#slotsSection').hide();
                            $('#emptySlots').show();
                        }
                    }
                });
            }

            // 4. Selection Interaction
            $(document).on('click', '.time-slot', function () {
                $('.time-slot').removeClass('active');
                $(this).addClass('active');
                $('#inputTime').val($(this).data('time'));
                $('#nextBtn').prop('disabled', false);
            });


            // 5. Submit & Payment Handler
            $('#bookingWizard').on('submit', function (e) {
                const btn = $('#confirmBtn');
                const advanceRequired = <?= (!$reschedule_id && !empty($service['advance_type']) && $service['advance_value'] > 0) ? 'true' : 'false' ?>;

                if (advanceRequired && !$('#razorpay_payment_id').val()) {
                    e.preventDefault();

                    // Proceed with standard submission first to CREATE the pending appointment
                    // This creates the order which we can then link to Razorpay.
                    // BUT! We need the order_id before we can call rzp.open() properly.

                    btn.html('Initializing Payment...').prop('disabled', true);

                    // 5a. Submit the form via AJAX to get the appointment ID
                    const formData = $(this).serialize();
                    $.ajax({
                        url: '<?= BASE_URL ?>/booking/confirm?ajax=1',
                        method: 'POST',
                        data: formData,
                        dataType: 'json',
                        success: function (response) {
                            if (response.success && response.status === 'pending_payment') {
                                // 5b. Now create the Razorpay order
                                $.ajax({
                                    url: '<?= url("/payment/createOrder") ?>',
                                    method: 'POST',
                                    data: {
                                        appointment_id: response.appointment_id,
                                        csrf_token: $('input[name="csrf_token"]').val()
                                    },
                                    dataType: 'json',
                                    success: function (rzpOrder) {
                                        if (rzpOrder.error) {
                                            alert('Payment Initialization Failed: ' + rzpOrder.error);
                                            btn.html('Confirm Book').prop('disabled', false);
                                            return;
                                        }

                                        // 5c. Open Razorpay Popup
                                        const options = {
                                            "key": rzpOrder.key_id,
                                            "amount": rzpOrder.amount,
                                            "currency": "INR",
                                            "name": rzpOrder.name,
                                            "description": rzpOrder.description,
                                            "order_id": rzpOrder.order_id,
                                            "prefill": {
                                                "name": rzpOrder.prefill_name,
                                                "email": rzpOrder.prefill_email
                                            },
                                            "theme": { "color": "#3b7d7a" },
                                            "handler": function (paymentResult) {
                                                // 5d. Payment Success! Finalize verification
                                                const finalForm = $('<form method="POST" action="<?= url("/payment/verify") ?>"></form>');
                                                finalForm.append(`<input type="hidden" name="razorpay_payment_id" value="${paymentResult.razorpay_payment_id}">`);
                                                finalForm.append(`<input type="hidden" name="razorpay_order_id" value="${paymentResult.razorpay_order_id}">`);
                                                finalForm.append(`<input type="hidden" name="razorpay_signature" value="${paymentResult.razorpay_signature}">`);
                                                $('body').append(finalForm);
                                                finalForm.submit();
                                            },
                                            "modal": {
                                                "ondismiss": function () {
                                                    btn.html('Confirm Appointment').prop('disabled', false);

                                                    // Cleanup the pending appointment
                                                    $.post('<?= BASE_URL ?>/booking/abort', {
                                                        appointment_id: response.appointment_id,
                                                        csrf_token: $('input[name="csrf_token"]').val()
                                                    });

                                                    alert('Payment cancelled. To secure your slot, payment is required.');
                                                }
                                            }
                                        };
                                        const rzp = new Razorpay(options);
                                        rzp.open();
                                    },
                                    error: function () {
                                        alert('Could not connect to payment gateway.');
                                        btn.html('Confirm Book').prop('disabled', false);
                                    }
                                });
                            } else if (response.error) {
                                alert(response.error);
                                btn.html('Confirm Book').prop('disabled', false);
                            } else {
                                // If it didn't require payment after all (e.g. status changed), redirect normally
                                window.location.href = response.redirect;
                            }
                        },
                        error: function () {
                            alert('Submission failed. Check your internet.');
                            btn.html('Confirm Book').prop('disabled', false);
                        }
                    });
                } else {
                    // Regular non-payment submission
                    btn.html('Securing Slot...').prop('disabled', true);
                }
            });
        });
    </script>

</body>

</html>
