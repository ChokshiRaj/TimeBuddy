<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= getSetting('site_name') ?: 'TimeBuddy' ?> - System Settings</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .container {
            padding-top: 30px;
            padding-bottom: 50px;
        }

        .page-header {
            border: none;
            margin-bottom: 15px;
            padding-bottom: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-header h2 {
            font-weight: 800;
            font-size: 28px;
            letter-spacing: -0.025em;
            color: #1e1b4b;
            margin: 0 0 5px 0;
        }

        .page-header p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        .settings-nav .nav-pills {
            display: flex;
            gap: 10px;
        }

        .settings-nav .nav-pills>li {
            float: none;
        }

        .settings-nav .nav-pills>li>a {
            border-radius: 10px;
            color: #64748b;
            padding: 10px 20px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f1f5f9;
            border: 1px solid transparent;
        }

        .settings-nav .nav-pills>li>a:hover {
            background: #e2e8f0;
            color: #4f46e5;
        }

        .settings-nav .nav-pills>li.active>a,
        .settings-nav .nav-pills>li.active>a:hover,
        .settings-nav .nav-pills>li.active>a:focus {
            background: #ffffff !important;
            color: #4f46e5 !important;
            border-color: #4f46e5;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.1);
        }

        .settings-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            min-height: 500px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }

        .settings-content {
            padding: 40px;
        }

        .tab-pane h4 {
            font-weight: 800;
            font-size: 20px;
            color: #0f172a;
            margin-bottom: 15px;
            letter-spacing: -0.025em;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 10px 12px;
            height: auto;
            box-shadow: none;
            transition: all 0.2s;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        select.form-control {
            cursor: pointer;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .text-muted {
            color: #64748b !important;
            font-size: 12px;
        }

        .save-bar {
            margin-top: 5px;
            padding-top: 24px;
            border-top: 1px solid #f1f5f9;
        }

        .btn {
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-primary {
            background-color: #4f46e5;
            color: #ffffff;
            padding: 12px 32px;
            border-radius: 10px;
            font-weight: 700;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .btn-primary:hover {
            background-color: #4338ca;
            color: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
        }

        .btn-lg {
            padding: 12px 32px;
            font-size: 16px;
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 16px 20px;
            font-weight: 500;
            margin-bottom: 24px;
        }

        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-dismissible .close {
            position: relative;
            top: -2px;
            right: -10px;
            color: inherit;
            opacity: 0.6;
        }

        .alert-dismissible .close:hover {
            opacity: 1;
        }

        hr {
            border-top: 1px solid #f1f5f9;
            margin: 15px 0;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .settings-nav {
                width: 100%;
            }

            .settings-nav .nav-pills {
                overflow-x: auto;
                white-space: nowrap;
                padding-bottom: 5px;
                -webkit-overflow-scrolling: touch;
            }

            .settings-nav .nav-pills>li {
                flex-shrink: 0;
            }

            .settings-card {
                min-height: auto;
            }

            .settings-content {
                padding: 24px 20px;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding-top: 20px;
                padding-bottom: 40px;
            }

            .page-header h2 {
                font-size: 24px;
            }

            .settings-content {
                padding: 20px 16px;
            }

            .settings-content .row {
                margin-left: 0;
                margin-right: 0;
            }

            .settings-content .row>[class*='col-'] {
                padding-left: 0;
                padding-right: 0;
                margin-bottom: 15px;
            }

            .tab-pane h4 {
                font-size: 18px;
                margin-bottom: 20px;
            }

            .btn-lg {
                width: 100%;
                padding: 12px 20px;
            }
        }

        @media (max-width: 576px) {
            .settings-nav .nav-pills {
                gap: 8px;
            }

            .settings-nav .nav-pills>li>a {
                padding: 8px 14px;
                font-size: 13px;
            }

            .form-control {
                font-size: 13px;
            }

            .text-muted {
                font-size: 11px;
            }
        }

        /* Bluetooth-style Toggle Switch */
        .switch-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
            padding: 18px 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .switch-group:hover {
            border-color: #4f46e5;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.05);
        }

        .switch-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .switch-info i {
            font-size: 20px;
            color: #4f46e5;
            background: #eef2ff;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }

        .switch-text h5 {
            margin: 0;
            font-weight: 700;
            color: #0f172a;
            font-size: 15px;
        }

        .switch-text p {
            margin: 2px 0 0;
            font-size: 12px;
            color: #64748b;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 54px;
            height: 28px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        input:checked+.slider {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            box-shadow: 0 0 8px rgba(79, 70, 229, 0.3);
        }

        input:checked+.slider:before {
            transform: translateX(26px);
        }

        .slider.round {
            border-radius: 34px;
        }

        /* Password Toggle Styles */
        .password-toggle-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-toggle-group .form-control {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #64748b;
            transition: color 0.2s;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password:hover {
            color: #4f46e5;
        }

        /* Validation Styling */
        .error-msg {
            color: #ef4444;
            font-size: 11px;
            font-weight: 600;
            margin-top: 4px;
            display: none;
        }

        .has-error .form-control {
            border-color: #ef4444 !important;
            background-color: #fffafb !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <div>
                <h2>System Settings</h2>
            </div>
            <div class="settings-nav">
                <ul class="nav nav-pills">
                    <li class="active"><a href="#general" data-toggle="tab"><i
                                class="glyphicon glyphicon-info-sign"></i> General Info</a></li>
                    <li><a href="#branding" data-toggle="tab"><i class="glyphicon glyphicon-picture"></i>
                            Branding</a></li>
                    <li><a href="#legal" data-toggle="tab"><i class="glyphicon glyphicon-book"></i> Legal Documents</a>
                    </li>
                    <li><a href="#system" data-toggle="tab"><i class="glyphicon glyphicon-off"></i> Maintenance</a></li>
                    <li><a href="#mail" data-toggle="tab"><i class="glyphicon glyphicon-envelope"></i> Email Config</a>
                    </li>
                    <li><a href="#google" data-toggle="tab"><i class="glyphicon glyphicon-globe"></i> Google
                            Services</a></li>
                </ul>
            </div>
        </div>

        <?php if (isset($_GET['success']) || (isset($status) && $status === 'success')): ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <i class="glyphicon glyphicon-ok"></i> <strong>Updated!</strong> Settings saved successfully.
            </div>
        <?php endif; ?>

        <form action="/TimeBuddy/admin/updateSettings" method="POST">
            <?= csrfTokenInput() ?>
            <div class="settings-card">
                <div class="settings-content tab-content">

                    <div class="tab-pane active" id="general">
                        <h4>General Settings</h4>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Application Name</label>
                                    <input type="text" name="settings[site_name]" class="form-control"
                                        value="<?= $settings['site_name'] ?? '' ?>" required>
                                    <span class="error-msg">Application name is required</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Admin Contact Email</label>
                                    <input type="email" name="settings[contact_email]" class="form-control"
                                        value="<?= $settings['contact_email'] ?? '' ?>" required>
                                    <span class="error-msg">Valid admin email is required</span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Support Number</label>
                                    <input type="tel" name="settings[business_phone]" class="form-control"
                                        value="<?= $settings['business_phone'] ?? '' ?>" maxlength="10"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Business Address</label>
                                    <input type="text" name="settings[business_address]" class="form-control"
                                        value="<?= $settings['business_address'] ?? '' ?>">
                                </div>
                            </div>
                        </div>

                        <hr style="margin: 30px 0; border-color: #f1f5f9;">

                        <h4 style="font-size: 16px; margin-bottom: 20px;">Regional Settings</h4>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Currency</label>
                                    <select name="settings[currency]" class="form-control" required>
                                        <option value="₹" <?= ($settings['currency'] ?? '₹') == '₹' ? 'selected' : '' ?>>₹
                                            - Indian Rupee (INR)</option>
                                        <option value="$" <?= ($settings['currency'] ?? '') == '$' ? 'selected' : '' ?>>$ -
                                            US Dollar (USD)</option>
                                        <option value="€" <?= ($settings['currency'] ?? '') == '€' ? 'selected' : '' ?>>€ -
                                            Euro (EUR)</option>
                                        <option value="£" <?= ($settings['currency'] ?? '') == '£' ? 'selected' : '' ?>>£ -
                                            British Pound (GBP)</option>
                                        <option value="¥" <?= ($settings['currency'] ?? '') == '¥' ? 'selected' : '' ?>>¥ -
                                            Japanese Yen (JPY)</option>
                                        <option value="A$" <?= ($settings['currency'] ?? '') == 'A$' ? 'selected' : '' ?>>
                                            A$ - Australian Dollar (AUD)</option>
                                        <option value="C$" <?= ($settings['currency'] ?? '') == 'C$' ? 'selected' : '' ?>>
                                            C$ - Canadian Dollar (CAD)</option>
                                        <option value="CHF" <?= ($settings['currency'] ?? '') == 'CHF' ? 'selected' : '' ?>>CHF - Swiss Franc (CHF)</option>
                                        <option value="¥" <?= ($settings['currency'] ?? '') == '¥' ? 'selected' : '' ?>>¥ -
                                            Chinese Yuan (CNY)</option>
                                        <option value="د.إ" <?= ($settings['currency'] ?? '') == 'د.إ' ? 'selected' : '' ?>>د.إ - UAE Dirham (AED)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Timezone</label>
                                    <select name="settings[timezone]" class="form-control" required>

                                        <optgroup label="Asia">
                                            <option value="Asia/Kolkata" <?= ($settings['timezone'] ?? 'Asia/Kolkata') == 'Asia/Kolkata' ? 'selected' : '' ?>>India Standard Time
                                                (IST) - UTC+5:30</option>
                                            <option value="Asia/Dubai" <?= ($settings['timezone'] ?? '') == 'Asia/Dubai' ? 'selected' : '' ?>>Dubai (UAE) - UTC+4:00</option>
                                            <option value="Asia/Singapore" <?= ($settings['timezone'] ?? '') == 'Asia/Singapore' ? 'selected' : '' ?>>Singapore - UTC+8:00</option>
                                            <option value="Asia/Tokyo" <?= ($settings['timezone'] ?? '') == 'Asia/Tokyo' ? 'selected' : '' ?>>Tokyo (Japan) - UTC+9:00</option>
                                            <option value="Asia/Hong_Kong" <?= ($settings['timezone'] ?? '') == 'Asia/Hong_Kong' ? 'selected' : '' ?>>Hong Kong - UTC+8:00</option>
                                        </optgroup>
                                        <optgroup label="Europe">
                                            <option value="Europe/London" <?= ($settings['timezone'] ?? '') == 'Europe/London' ? 'selected' : '' ?>>London (UK) - UTC+0:00
                                            </option>
                                            <option value="Europe/Paris" <?= ($settings['timezone'] ?? '') == 'Europe/Paris' ? 'selected' : '' ?>>Paris (France) - UTC+1:00
                                            </option>
                                            <option value="Europe/Berlin" <?= ($settings['timezone'] ?? '') == 'Europe/Berlin' ? 'selected' : '' ?>>Berlin (Germany) - UTC+1:00
                                            </option>
                                        </optgroup>
                                        <optgroup label="Americas">
                                            <option value="America/New_York" <?= ($settings['timezone'] ?? '') == 'America/New_York' ? 'selected' : '' ?>>New York (USA) - UTC-5:00
                                            </option>
                                            <option value="America/Los_Angeles" <?= ($settings['timezone'] ?? '') == 'America/Los_Angeles' ? 'selected' : '' ?>>Los Angeles (USA) -
                                                UTC-8:00</option>
                                            <option value="America/Chicago" <?= ($settings['timezone'] ?? '') == 'America/Chicago' ? 'selected' : '' ?>>Chicago (USA) - UTC-6:00
                                            </option>
                                            <option value="America/Toronto" <?= ($settings['timezone'] ?? '') == 'America/Toronto' ? 'selected' : '' ?>>Toronto (Canada) - UTC-5:00
                                            </option>
                                        </optgroup>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Date Format</label>
                                    <select name="settings[date_format]" class="form-control">
                                        <option value="d/m/Y" <?= ($settings['date_format'] ?? 'd/m/Y') == 'd/m/Y' ? 'selected' : '' ?>>DD/MM/YYYY (31/12/2026)</option>
                                        <option value="m/d/Y" <?= ($settings['date_format'] ?? '') == 'm/d/Y' ? 'selected' : '' ?>>MM/DD/YYYY (12/31/2026)</option>
                                        <option value="Y-m-d" <?= ($settings['date_format'] ?? '') == 'Y-m-d' ? 'selected' : '' ?>>YYYY-MM-DD (2026-12-31)</option>
                                        <option value="d M Y" <?= ($settings['date_format'] ?? '') == 'd M Y' ? 'selected' : '' ?>>DD Mon YYYY (31 Dec 2026)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Time Format</label>
                                    <select name="settings[time_format]" class="form-control">
                                        <option value="12" <?= ($settings['time_format'] ?? '12') == '12' ? 'selected' : '' ?>>12-hour (2:30 PM)</option>
                                        <option value="24" <?= ($settings['time_format'] ?? '') == '24' ? 'selected' : '' ?>>24-hour (14:30)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="branding">
                        <h4>Branding & Identity</h4>
                        <hr>
                        <h4 style="font-size: 16px;">Social Media Links</h4>
                        <div class="form-group">
                            <label><i class="glyphicon glyphicon-link"></i> Facebook URL</label>
                            <input type="text" name="settings[social_facebook]" class="form-control"
                                value="<?= $settings['social_facebook'] ?? '' ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="glyphicon glyphicon-link"></i> Instagram URL</label>
                            <input type="text" name="settings[social_instagram]" class="form-control"
                                value="<?= $settings['social_instagram'] ?? '' ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="glyphicon glyphicon-link"></i> Twitter URL</label>
                            <input type="text" name="settings[social_twitter]" class="form-control"
                                value="<?= $settings['social_twitter'] ?? '' ?>">
                        </div>
                    </div>

                    <div class="tab-pane" id="legal">
                        <h4>Legal Documents</h4>
                        <div class="form-group">
                            <label>Terms and Conditions</label>
                            <textarea name="settings[terms_and_conditions]"
                                class="summernote"><?= $settings['terms_and_conditions'] ?? '' ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Privacy Policy</label>
                            <textarea name="settings[privacy_policy]"
                                class="summernote"><?= $settings['privacy_policy'] ?? '' ?></textarea>
                        </div>

                        <hr style="margin: 40px 0; border-color: #f1f5f9;">

                        <div class="switch-group">
                            <div class="switch-info">
                                <i class="glyphicon glyphicon-bullhorn"></i>
                                <div class="switch-text">
                                    <h5>Cookie Notice Banner</h5>
                                    <p>When enabled, a cookie consent banner will be shown to new visitors.</p>
                                </div>
                            </div>
                            <label class="switch">
                                <input type="hidden" name="settings[cookie_notice_enabled]" value="off">
                                <input type="checkbox" name="settings[cookie_notice_enabled]" id="cookieNoticeToggle"
                                    value="on" <?= ($settings['cookie_notice_enabled'] ?? 'off') == 'on' ? 'checked' : '' ?>>
                                <span class="slider round"></span>
                            </label>
                        </div>

                        <div class="form-group">
                            <label>Cookie Notice Message (Popup Content)</label>
                            <textarea name="settings[cookie_notice_content]"
                                class="summernote"><?= $settings['cookie_notice_content'] ?? 'We use cookies to improve your experience. By continuing to browse, you agree to our use of cookies.' ?></textarea>
                            <p class="text-muted">This message will appear in the cookie banner at the bottom of the
                                screen.</p>
                        </div>

                        <div class="form-group">
                            <label>Full Cookie Policy (Optional)</label>
                            <textarea name="settings[cookie_policy]"
                                class="summernote"><?= $settings['cookie_policy'] ?? '' ?></textarea>
                            <p class="text-muted">You can write your detailed cookie policy here for more transparency.
                            </p>
                        </div>
                    </div>

                    <div class="tab-pane" id="system">
                        <h4>Platform Control</h4>
                        <div class="switch-group">
                            <div class="switch-info">
                                <i class="glyphicon glyphicon-flash"></i>
                                <div class="switch-text">
                                    <h5>Live Mode</h5>
                                    <p>When enabled, the system operates in production environment.</p>
                                </div>
                            </div>
                            <label class="switch">
                                <input type="hidden" name="settings[mode]" value="test">
                                <input type="checkbox" name="settings[mode]" id="liveModeToggle" value="live"
                                    <?= ($settings['mode'] ?? 'live') == 'live' ? 'checked' : '' ?>>
                                <span class="slider round"></span>
                            </label>
                        </div>

                        <div class="switch-group">
                            <div class="switch-info">
                                <i class="glyphicon glyphicon-wrench"></i>
                                <div class="switch-text">
                                    <h5>Maintenance Mode</h5>
                                    <p>When enabled, only administrators can access the system.</p>
                                </div>
                            </div>
                            <label class="switch">
                                <input type="hidden" name="settings[maintenance_mode]" value="off">
                                <input type="checkbox" name="settings[maintenance_mode]" id="maintenanceModeToggle"
                                    value="on" <?= ($settings['maintenance_mode'] ?? 'off') == 'on' ? 'checked' : '' ?>>
                                <span class="slider round"></span>
                            </label>
                        </div>
                    </div>

                    <div class="tab-pane" id="mail">
                        <h4>Email Configuration (SMTP)</h4>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>SMTP Host</label>
                                    <input type="text" name="settings[smtp_host]" class="form-control"
                                        value="<?= $settings['smtp_host'] ?? 'smtp.gmail.com' ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>SMTP Port</label>
                                    <input type="number" name="settings[smtp_port]" class="form-control"
                                        value="<?= $settings['smtp_port'] ?? '587' ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>SMTP Username</label>
                                    <input type="text" name="settings[smtp_user]" class="form-control"
                                        value="<?= $settings['smtp_user'] ?? '' ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>SMTP Password</label>
                                    <div class="password-toggle-group">
                                        <input type="password" name="settings[smtp_pass]" class="form-control"
                                            value="<?= $settings['smtp_pass'] ?? '' ?>">
                                        <i class="glyphicon glyphicon-eye-open toggle-password"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>SMTP Encryption</label>
                                    <select name="settings[smtp_encryption]" class="form-control">
                                        <option value="tls" <?= ($settings['smtp_encryption'] ?? 'tls') == 'tls' ? 'selected' : '' ?>>TLS (Recommended)</option>
                                        <option value="ssl" <?= ($settings['smtp_encryption'] ?? '') == 'ssl' ? 'selected' : '' ?>>SSL</option>
                                        <option value="none" <?= ($settings['smtp_encryption'] ?? '') == 'none' ? 'selected' : '' ?>>None</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>From Email Name</label>
                                    <input type="text" name="settings[smtp_from_name]" class="form-control"
                                        value="<?= $settings['smtp_from_name'] ?? 'TimeBuddy' ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="google">
                        <h4>Google Services Configuration</h4>
                        <!--<div class="alert alert-info"
                            style="background-color: #f0f7ff; color: #004085; border-left: 4px solid #004085; margin-bottom: 25px;">
                            <i class="glyphicon glyphicon-info-sign"></i>
                            <strong>How to set up:</strong> Go to <a href="https://console.cloud.google.com/"
                                target="_blank" style="text-decoration: underline; font-weight: bold;">Google Cloud
                                Console</a>, create a project, and set up OAuth 2.0 credentials.
                            Set the Authorized Redirect URI to: <code
                                style="padding: 2px 5px; background: #fff; border: 1px solid #ddd;"><?= url('/auth/googleCallback') ?></code>
                        </div>-->

                        <div class="form-group">
                            <label>Google Client ID</label>
                            <input type="text" name="settings[google_client_id]" class="form-control"
                                value="<?= $settings['google_client_id'] ?? '' ?>" placeholder="Enter Google Client ID">
                        </div>

                        <div class="form-group">
                            <label>Google Client Secret</label>
                            <div class="password-toggle-group">
                                <input type="password" name="settings[google_client_secret]" class="form-control"
                                    value="<?= $settings['google_client_secret'] ?? '' ?>"
                                    placeholder="Enter Google Client Secret">
                                <i class="glyphicon glyphicon-eye-open toggle-password"></i>
                            </div>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label>Google Maps API Key</label>
                            <div class="password-toggle-group">
                                <input type="password" name="settings[google_maps_api_key]" class="form-control"
                                    value="<?= $settings['google_maps_api_key'] ?? '' ?>"
                                    placeholder="Enter Google Maps API Key">
                                <i class="glyphicon glyphicon-eye-open toggle-password"></i>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="save-bar text-right">
                <button type="submit" class="btn btn-primary btn-lg">Save All Changes</button>
            </div>
    </div>
    </div>
    </form>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote.min.js"></script>
    <script>
        $(document).ready(function () {
            // Password Toggle Handler
            $('.toggle-password').on('click', function () {
                const input = $(this).closest('.password-toggle-group').find('input');
                const icon = $(this);

                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('glyphicon-eye-open').addClass('glyphicon-eye-close');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('glyphicon-eye-close').addClass('glyphicon-eye-open');
                }
            });

            $('.summernote').summernote({
                height: 300,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'table']],
                    ['view', ['codeview']]
                ]
            });

            // Mutual Exclusivity for Live Mode and Maintenance Mode
            const liveToggle = $('#liveModeToggle');
            const maintenanceToggle = $('#maintenanceModeToggle');

            // Handle Live Mode change
            liveToggle.on('change', function () {
                if (this.checked) {
                    maintenanceToggle.prop('checked', false);
                }
            });

            // Handle Maintenance Mode change
            maintenanceToggle.on('change', function () {
                if (this.checked) {
                    liveToggle.prop('checked', false);
                }
            });

            // Make the entire card clickable
            $('.switch-group').on('click', function (e) {
                // If the user didn't click the checkbox itself (which handles itself), toggle it
                if (!$(e.target).closest('.switch').length) {
                    const checkbox = $(this).find('input[type="checkbox"]');
                    checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
                }
            });
        });
    </script>
</body>

</html>