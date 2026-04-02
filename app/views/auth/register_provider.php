<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TimeBuddy - Provider Registration</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #eef5f4 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .auth-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .auth-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            width: 100%;
            max-width: 800px;
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        .auth-header {
            background: #1a1a1aff;
            padding: 30px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #ffffff;
        }

        .auth-header-text h3 {
            font-weight: 800;
            font-size: 24px;
            margin: 0;
            letter-spacing: -0.01em;
        }

        .auth-header-text p {
            margin-top: 5px;
            opacity: 0.7;
            font-size: 14px;
            font-weight: 500;
        }

        .auth-body {
            padding: 40px;
        }

        .form-group label {
            font-weight: 700;
            font-size: 13px;
            color: #1e293b;
            margin-bottom: 8px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-control {
            height: 50px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            padding: 10px 16px;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: none !important;
        }

        textarea.form-control {
            height: auto;
        }

        .form-control:focus {
            border-color: #3b7d7a;
            background: #fcfdfd;
        }

        .btn-premium {
            background: #3b7d7a;
            color: #ffffff;
            height: 55px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            border: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 20px rgba(59, 125, 122, 0.2);
            margin-top: 20px;
        }

        .btn-premium:hover {
            background: #2d615e;
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(59, 125, 122, 0.3);
            color: #ffffff;
        }

        .auth-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #64748b;
        }

        .auth-footer a {
            color: #3b7d7a;
            font-weight: 700;
            text-decoration: none;
        }

        .error-msg {
            color: #ef4444;
            font-size: 12px;
            font-weight: 600;
            margin-top: 6px;
            display: none;
        }

        .has-error .form-control {
            border-color: #ef4444 !important;
        }

        .section-title {
            font-size: 12px;
            font-weight: 800;
            color: #3b7d7a;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin: 25px 0 15px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .alert {
            border-radius: 12px;
            border: none;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-header-text">
                    <h3>Provider Registration</h3>
                    <p>Start growing your business with <?= getSetting('site_name') ?></p>
                </div>
                <div style="font-size: 40px; opacity: 0.2;">
                    <i class="fa fa-briefcase"></i>
                </div>
            </div>

            <div class="auth-body">
                <?php if (isset($_SESSION['reg_error'])): ?>
                    <div class="alert alert-danger" style="font-weight: 600;">
                        <i class="fa fa-exclamation-circle" style="margin-right: 8px;"></i>
                        <?= $_SESSION['reg_error'];
                        unset($_SESSION['reg_error']); ?>
                    </div>
                <?php endif; ?>

                <form id="providerForm" action="<?= BASE_URL ?>/auth/handleRegister" method="POST" novalidate>
                    <?= csrfTokenInput() ?>
                    <input type="hidden" name="role" value="provider">

                    <div class="section-title">Personal Details</div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Owner Full Name</label>
                                <input type="text" name="full_name" id="full_name" class="form-control"
                                    placeholder="John Doe">
                                <span class="error-msg" id="name_err">Enter your full name (min 3 chars)</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="email" id="email" class="form-control"
                                    placeholder="business@email.com">
                                <span class="error-msg" id="email_err">Enter a valid email address</span>
                            </div>
                        </div>
                    </div>

                    <div class="section-title">Business Information</div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Business / Clinic Name</label>
                                <input type="text" name="business_name" id="business_name" class="form-control"
                                    placeholder="e.g. Zen Spa">
                                <span class="error-msg" id="biz_err">Business name is required</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" name="phone_number" id="phone_number" class="form-control"
                                    placeholder="10 Digit Number" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                <span class="error-msg" id="phone_err">Enter a valid 10-digit number</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Business Category</label>
                        <select name="category_id" id="category_id" class="form-control">
                            <option value="">-- Select Your Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error-msg" id="cat_err">Please select a business category</span>
                    </div>

                    <div class="form-group">
                        <label>Business Address</label>
                        <textarea name="address" id="address" class="form-control" rows="2"
                            placeholder="Street, City, Zip"></textarea>
                        <span class="error-msg" id="addr_err">Address is required</span>
                    </div>

                    <div class="form-group">
                        <label>Service Description</label>
                        <textarea name="service_description" id="service_description" class="form-control" rows="3"
                            placeholder="Explain your services (min 20 chars)..."></textarea>
                        <span class="error-msg" id="desc_err">Description must be at least 20 characters</span>
                    </div>

                    <div class="section-title">Security</div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Min 6 chars + 1 number">
                        <span class="error-msg" id="pass_err">Password must be 6+ chars and contain a number</span>
                    </div>

                    <div class="form-group" style="margin-top: 30px;">
                        <div class="checkbox">
                            <label style="font-size: 13px; color: #64748b;">
                                <input type="checkbox" name="accept_terms" id="accept_terms" required>
                                I agree to the <a href="<?= BASE_URL ?>/home/terms" target="_blank">Terms</a> and <a
                                    href="<?= BASE_URL ?>/home/privacy" target="_blank">Privacy Policy</a>
                            </label>
                        </div>
                        <span class="error-msg" id="terms_err">You must agree to the terms to proceed</span>
                    </div>

                    <button type="submit" id="submitBtn" class="btn btn-premium btn-block">
                        Submit Application <i class="fa fa-paper-plane" style="margin-left: 8px; font-size: 13px;"></i>
                    </button>
                </form>

                <div class="auth-footer">
                    Already have an account? <a href="<?= BASE_URL ?>/auth/login">Login here</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#providerForm').on('submit', function (e) {
                let isValid = true;
                $('.form-group').removeClass('has-error');
                $('.error-msg').hide();

                if ($('#full_name').val().trim().length < 3) {
                    $('#full_name').closest('.form-group').addClass('has-error');
                    $('#name_err').show();
                    isValid = false;
                }
                if ($('#business_name').val().trim() === "") {
                    $('#business_name').closest('.form-group').addClass('has-error');
                    $('#biz_err').show();
                    isValid = false;
                }
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test($('#email').val())) {
                    $('#email').closest('.form-group').addClass('has-error');
                    $('#email_err').show();
                    isValid = false;
                }
                const phoneRegex = /^[0-9]{10}$/;
                if (!phoneRegex.test($('#phone_number').val().trim())) {
                    $('#phone_number').closest('.form-group').addClass('has-error');
                    $('#phone_err').show();
                    isValid = false;
                }
                if ($('#category_id').val() === "") {
                    $('#category_id').closest('.form-group').addClass('has-error');
                    $('#cat_err').show();
                    isValid = false;
                }
                if ($('#address').val().trim() === "") {
                    $('#address').closest('.form-group').addClass('has-error');
                    $('#addr_err').show();
                    isValid = false;
                }
                if ($('#service_description').val().trim().length < 20) {
                    $('#service_description').closest('.form-group').addClass('has-error');
                    $('#desc_err').show();
                    isValid = false;
                }
                const passRegex = /^(?=.*[0-9]).{6,}$/;
                if (!passRegex.test($('#password').val())) {
                    $('#password').closest('.form-group').addClass('has-error');
                    $('#pass_err').show();
                    isValid = false;
                }
                if (!$('#accept_terms').is(':checked')) {
                    $('#accept_terms').closest('.form-group').addClass('has-error');
                    $('#terms_err').show();
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                } else {
                    $('#submitBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
                }
            });
        });
    </script>
</body>

</html>