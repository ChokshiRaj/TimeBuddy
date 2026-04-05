<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Settings - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Summernote CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote.min.css" rel="stylesheet">
    <style>
        body {}

        /* ── Policy Information Layout ───────────────────────── */
        .policy-info-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .policy-info-btn {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #e2e8f0;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 14px;
        }

        .policy-info-btn:hover {
            background: #e2e8f0;
            color: #3b7d7a;
            border-color: #3b7d7a;
            box-shadow: 0 0 0 4px rgba(59, 125, 122, 0.1);
        }

        .policy-modal-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 15px;
            background: #fff;
        }

        .policy-modal-header {
            padding: 12px 16px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            gap: 10px;
        }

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

        .container {
            padding-top: 0;
            padding-bottom: 50px;
        }

        .page-header {
            border: none;
            margin-bottom: 25px;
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
            color: #3b7d7a;
            margin: 0 0 5px 0;
        }

        .page-header p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        /* Tab Navigation - Admin Style but Teal */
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
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }

        .settings-nav .nav-pills>li>a:hover {
            background: #f1f5f9;
            color: #3b7d7a;
        }

        .settings-nav .nav-pills>li.active>a,
        .settings-nav .nav-pills>li.active>a:hover,
        .settings-nav .nav-pills>li.active>a:focus {
            background: #3b7d7a !important;
            color: #ffffff !important;
            border-color: #3b7d7a;
            box-shadow: 0 4px 6px -1px rgba(59, 125, 122, 0.2);
        }

        /* Settings Card */
        .settings-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            min-height: 500px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }

        .settings-content {
            padding: 40px;
        }

        .tab-pane h4 {
            font-weight: 800;
            font-size: 20px;
            color: #3b7d7a;
            margin-bottom: 25px;
            letter-spacing: -0.025em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 25px;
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
            border-color: #3b7d7a;
            box-shadow: 0 0 0 3px rgba(59, 125, 122, 0.1);
            outline: none;
        }

        .help-block {
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
        }

        /* Toggle Switch - Custom Styling */
        .toggle-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 25px;
            border-left: 4px solid #3b7d7a;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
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
            height: 18px;
            width: 18px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #3b7d7a;
        }

        input:checked+.slider:before {
            transform: translateX(24px);
        }

        /* Save Button */
        .save-bar {
            margin-top: 10px;
            padding-top: 30px;
            border-top: 1px solid #f1f5f9;
        }

        .btn-save {
            background-color: #3b7d7a;
            color: #ffffff;
            padding: 12px 40px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 16px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(59, 125, 122, 0.2);
            transition: all 0.2s;
        }

        .btn-save:hover {
            background-color: #2d6361;
            transform: translateY(-1px);
            box-shadow: 0 6px 10px -1px rgba(59, 125, 122, 0.3);
            color: #ffffff;
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 16px 20px;
            margin-bottom: 24px;
        }

        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .settings-nav {
                width: 100%;
            }

            .settings-nav .nav-pills {
                overflow-x: auto;
                white-space: nowrap;
                padding-bottom: 5px;
            }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>
    <?php include 'app/views/partials/onboarding_hud.php'; ?>

    <div class="container">
        <div class="page-header">
            <div>
                <h2>Booking Configuration</h2>
            </div>
            <div class="settings-nav">
                <ul class="nav nav-pills">
                    <li class="active">
                        <a href="#rules" data-toggle="tab">
                            <i class="fa fa-brain"></i> Appointment Rules
                        </a>
                    </li>
                    <li>
                        <a href="#legal" data-toggle="tab">
                            <i class="fa fa-shield-alt"></i> Safety & Legal
                        </a>
                    </li>
                    <li>
                        <a href="#payments" data-toggle="tab">
                            <i class="fa fa-credit-card"></i> Payment Settings
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <i class="fa fa-check-circle"></i> <strong>Success!</strong> Settings updated successfully.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <i class="fa fa-exclamation-circle"></i> <strong>Error!</strong> Failed to update settings.
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/provider/updateSettings" method="POST">
            <div class="settings-card">
                <div class="settings-content tab-content">

                    <!-- Appointment Rules Tab -->
                    <div class="tab-pane active" id="rules">
                        <h4><i class="fa fa-brain"></i> Booking & Appointment Rules</h4>

                        <div class="toggle-container">
                            <div>
                                <h5 style="margin: 0; font-weight: 700; color: #1e293b;">Auto-Confirm Bookings</h5>
                                <p style="margin: 6px 0 0 0; font-size: 13px; color: #64748b;">Instantly accept bookings
                                    without manual approval.</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="auto_confirm" <?= $settings['auto_confirm'] ? 'checked' : '' ?>>
                                <span class="slider round"></span>
                            </label>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Minimum Lead Time (Hours)</label>
                                    <input type="number" name="min_lead_time" class="form-control"
                                        value="<?= $settings['min_lead_time'] ?>" min="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Booking Window (Days)</label>
                                    <input type="number" name="booking_window" class="form-control"
                                        value="<?= $settings['booking_window'] ?>" min="1">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Advance Deposit Required</label>
                                    <select name="advance_payment_option_id" id="advanceOptionSelect" class="form-control">
                                        <?php foreach ($advanceOptions as $opt): ?>
                                            <option value="<?= $opt['id'] ?>"
                                                <?= ($settings['advance_payment_option_id'] == $opt['id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($opt['label']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="policy-info-header">
                                        <label style="margin: 0;">
                                            <i class="fa fa-undo" style="color:#ef4444;"></i>
                                            Refund Policy on Cancellation
                                        </label>
                                        <button type="button" class="policy-info-btn" data-toggle="modal"
                                            data-target="#refundPolicyModal" title="View Detailed Policy">
                                            <i class="fa fa-info"></i>
                                        </button>
                                    </div>

                                    <select name="refund_policy" class="form-control"
                                        style="border-radius: 10px; height: 45px;">
                                        <option value="standard" <?= ($settings['refund_policy'] ?? 'standard') === 'standard' ? 'selected' : '' ?>>
                                            Standard Policy — 100% / 50% / No refund tiers
                                        </option>
                                        <option value="flexible" <?= ($settings['refund_policy'] ?? '') === 'flexible' ? 'selected' : '' ?>>
                                            Flexible Policy — Always full refund
                                        </option>
                                        <option value="strict" <?= ($settings['refund_policy'] ?? '') === 'strict' ? 'selected' : '' ?>>
                                            Strict Policy — No refund on customer cancellation
                                        </option>
                                    </select>

                                    <p class="help-block" style="margin-top:10px;">
                                        <i class="fa fa-info-circle"></i>
                                        Choose how you want to handle cancellation refunds.
                                        Click the <strong>"i"</strong> button for detailed information on each tier.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Legal Tab -->
                    <div class="tab-pane" id="legal">
                        <h4><i class="fa fa-shield-alt"></i> Safety & Legal</h4>

                        <div class="form-group">
                            <label>Custom Terms & Conditions</label>
                            <textarea name="terms_conditions"
                                class="summernote"><?= $settings['terms_conditions'] ?? '' ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Custom Privacy Policy</label>
                            <textarea name="privacy_policy"
                                class="summernote"><?= $settings['privacy_policy'] ?? '' ?></textarea>
                        </div>
                    </div>

                    <!-- Payments Tab -->
                    <div class="tab-pane" id="payments">
                        <h4><i class="fa fa-credit-card"></i> Payment Provider Settings</h4>

                        <div id="paymentAlert" class="alert alert-info" style="display: none;">
                            <i class="fa fa-info-circle"></i> <strong>Note:</strong> You have selected "No Advance". Entering Razorpay keys is optional and not required to go live.
                        </div>

                        <div id="paymentInputs">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Razorpay Key ID</label>
                                    <input type="text" name="razorpay_key_id" class="form-control"
                                        value="<?= htmlspecialchars($settings['razorpay_key_id'] ?? '') ?>"
                                        placeholder="rzp_test_..." style="font-family: monospace;">
                                    <p class="help-block">Your public API key from Razorpay.</p>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Razorpay Key Secret</label>
                                    <input type="password" name="razorpay_key_secret" class="form-control"
                                        value="<?= htmlspecialchars($settings['razorpay_key_secret'] ?? '') ?>"
                                        placeholder="••••••••••••••••" style="font-family: monospace;">
                                    <p class="help-block">Your private API secret. This is stored securely.</p>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Razorpay Webhook Secret</label>
                                    <input type="password" name="razorpay_webhook_secret" class="form-control"
                                        value="<?= htmlspecialchars($settings['razorpay_webhook_secret'] ?? '') ?>"
                                        placeholder="••••••••••••••••" style="font-family: monospace;">
                                    <!--<p class="help-block">Used to verify events from Razorpay. Point yours to:
                                        <code><?= url('/payment/razorpayWebhook') ?></code></p>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="save-bar text-right">
                        <button type="submit" class="btn-save">
                            <i class="fa fa-save"></i> Save All Changes
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <!-- Summernote JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.summernote').summernote({
                height: 250,
                placeholder: 'Start typing here...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'table']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });

            // --- Payment Option Logic ---
            function togglePaymentInputs() {
                const selectedVal = $('#advanceOptionSelect').val();
                if (selectedVal == "1") { // No Advance
                    $('#paymentAlert').fadeIn();
                    $('#paymentInputs input').prop('disabled', true).css('opacity', '0.5');
                } else {
                    $('#paymentAlert').fadeOut();
                    $('#paymentInputs input').prop('disabled', false).css('opacity', '1');
                }
            }

            $('#advanceOptionSelect').change(togglePaymentInputs);
            togglePaymentInputs(); // Initial run
        });
    </script>
    <!-- Refund Policy Info Modal -->
    <div class="modal fade" id="refundPolicyModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
                <div class="modal-header" style="background: #3b7d7a; color: #fff; padding: 20px;">
                    <button type="button" class="close" data-dismiss="modal"
                        style="color: #fff; opacity: 1;">&times;</button>
                    <h4 class="modal-title" style="font-weight: 700;"><i class="fa fa-info-circle"></i> Refund Policy
                        Tiers</h4>
                </div>
                <div class="modal-body" style="padding: 25px; background: #f8fafc;">

                    <!-- Standard -->
                    <div class="policy-modal-card">
                        <div class="policy-modal-header" style="background: #ecfdf5; border-bottom: 1px solid #d1fae5;">
                            <strong style="color: #065f46;">Standard Policy (Recommended)</strong>
                        </div>
                        <div class="policy-modal-body">
                            <div class="policy-tier"><span class="tier-dot" style="background:#10b981"></span>Cancel
                                24h+ before → <strong>100% Refund</strong></div>
                            <div class="policy-tier"><span class="tier-dot" style="background:#f59e0b"></span>Cancel
                                12-24h before → <strong>50% Refund</strong></div>
                            <div class="policy-tier"><span class="tier-dot" style="background:#ef4444"></span>Cancel
                                within 12h → <strong>No Refund</strong></div>
                        </div>
                    </div>

                    <!-- Flexible -->
                    <div class="policy-modal-card">
                        <div class="policy-modal-header" style="background: #eff6ff; border-bottom: 1px solid #dbeafe;">
                            <strong style="color: #1e40af;">Flexible Policy</strong>
                        </div>
                        <div class="policy-modal-body">
                            <div class="policy-tier"><span class="tier-dot" style="background:#10b981"></span>Any
                                Customer Cancellation → <strong>100% Refund</strong></div>
                        </div>
                    </div>

                    <!-- Strict -->
                    <div class="policy-modal-card">
                        <div class="policy-modal-header" style="background: #fef2f2; border-bottom: 1px solid #fee2e2;">
                            <strong style="color: #991b1b;">Strict Policy</strong>
                        </div>
                        <div class="policy-modal-body">
                            <div class="policy-tier"><span class="tier-dot" style="background:#ef4444"></span>Any
                                Customer Cancellation → <strong>No Refund</strong></div>
                            <div class="policy-tier" style="font-size: 11px; margin-top: 5px; color: #ef4444;">
                                <strong>Block:</strong> Cancellation disabled within 24h of start.
                            </div>
                        </div>
                    </div>

                    <div
                        style="background: #fff; padding: 15px; border-radius: 12px; border: 1px dashed #cbd5e1; margin-top: 10px;">
                        <p style="margin: 0; font-size: 13px; color: #64748b;">
                            <i class="fa fa-bullhorn" style="color: #3b82f6;"></i>
                            <strong>Note:</strong> If the provider cancels, the customer <strong>always</strong>
                            receives a 100% refund, regardless of the policy selected.
                        </p>
                    </div>

                </div>
                <div class="modal-footer" style="border: none; padding: 15px; background: #f8fafc;">
                    <button type="button" class="btn btn-default" data-dismiss="modal"
                        style="border-radius: 10px; font-weight: 600;">Close</button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>