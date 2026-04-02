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
            background-color: #fffafb;
        }

        .form-control.is-valid {
            border-color: #10b981 !important;
            background-color: #f0fdf4;
        }

        .valid-feedback {
            color: #10b981;
            font-size: 12px;
            font-weight: 600;
            margin-top: 6px;
            display: none;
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
                <?php 
                $errors = $_SESSION['reg_errors'] ?? [];
                $old = $_SESSION['old_input'] ?? [];
                unset($_SESSION['reg_errors'], $_SESSION['old_input']);
                ?>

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
                            <div class="form-group <?= isset($errors['full_name']) ? 'has-error' : '' ?>">
                                <label>Owner Full Name</label>
                                <input type="text" name="full_name" id="full_name" class="form-control"
                                    placeholder="John Doe" value="<?= htmlspecialchars($old['full_name'] ?? '') ?>">
                                <span class="error-msg" id="name_err" style="<?= isset($errors['full_name']) ? 'display:block' : '' ?>"><?= $errors['full_name'] ?? 'Enter your full name (min 3 chars)' ?></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group <?= isset($errors['email']) ? 'has-error' : '' ?>">
                                <label>Email Address</label>
                                <input type="email" name="email" id="email" class="form-control"
                                    placeholder="business@email.com" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                                <span class="error-msg" id="email_err" style="<?= isset($errors['email']) ? 'display:block' : '' ?>"><?= $errors['email'] ?? 'Enter a valid email address' ?></span>
                                <span class="valid-feedback" id="email_ok">Email is available!</span>
                            </div>
                        </div>
                    </div>

                    <div class="section-title">Business Information</div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group <?= isset($errors['business_name']) ? 'has-error' : '' ?>">
                                <label>Business / Clinic Name</label>
                                <input type="text" name="business_name" id="business_name" class="form-control"
                                    placeholder="e.g. Zen Spa" value="<?= htmlspecialchars($old['business_name'] ?? '') ?>">
                                <span class="error-msg" id="biz_err" style="<?= isset($errors['business_name']) ? 'display:block' : '' ?>"><?= $errors['business_name'] ?? 'Business name is required' ?></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group <?= isset($errors['phone_number']) ? 'has-error' : '' ?>">
                                <label>Phone Number</label>
                                <input type="tel" name="phone_number" id="phone_number" class="form-control"
<<<<<<< HEAD
                                    placeholder="10 Digit Number" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                <span class="error-msg" id="phone_err">Enter a valid 10-digit number</span>
=======
                                    placeholder="10 Digit Number" value="<?= htmlspecialchars($old['phone_number'] ?? '') ?>">
                                <span class="error-msg" id="phone_err" style="<?= isset($errors['phone_number']) ? 'display:block' : '' ?>"><?= $errors['phone_number'] ?? 'Enter a valid 10-digit number' ?></span>
>>>>>>> bdc669a8a5c332763ddbfa28175760f80e9763a1
                            </div>
                        </div>
                    </div>

                    <div class="form-group <?= isset($errors['category_id']) ? 'has-error' : '' ?>">
                        <label>Business Category</label>
                        <select name="category_id" id="category_id" class="form-control">
                            <option value="">-- Select Your Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= (isset($old['category_id']) && $old['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error-msg" id="cat_err" style="<?= isset($errors['category_id']) ? 'display:block' : '' ?>"><?= $errors['category_id'] ?? 'Please select a business category' ?></span>
                    </div>

                    <div class="form-group <?= isset($errors['address']) ? 'has-error' : '' ?>">
                        <label>Business Address</label>
                        <textarea name="address" id="address" class="form-control" rows="2"
                            placeholder="Street, City, Zip"><?= htmlspecialchars($old['address'] ?? '') ?></textarea>
                        <span class="error-msg" id="addr_err" style="<?= isset($errors['address']) ? 'display:block' : '' ?>"><?= $errors['address'] ?? 'Address is required' ?></span>
                    </div>

                    <div class="form-group <?= isset($errors['service_description']) ? 'has-error' : '' ?>">
                        <label>Service Description</label>
                        <textarea name="service_description" id="service_description" class="form-control" rows="3"
                            placeholder="Explain your services (min 20 chars)..."><?= htmlspecialchars($old['service_description'] ?? '') ?></textarea>
                        <span class="error-msg" id="desc_err" style="<?= isset($errors['service_description']) ? 'display:block' : '' ?>"><?= $errors['service_description'] ?? 'Description must be at least 20 characters' ?></span>
                    </div>

                    <div class="section-title">Security</div>
                    <div class="form-group <?= isset($errors['password']) ? 'has-error' : '' ?>">
                        <label>Password</label>
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Min 6 chars + 1 number">
                        <span class="error-msg" id="pass_err" style="<?= isset($errors['password']) ? 'display:block' : '' ?>"><?= $errors['password'] ?? 'Password must be 6+ chars and contain a number' ?></span>
                    </div>

                    <div class="form-group" id="confirm_pass_group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirm" id="password_confirm" class="form-control"
                            placeholder="Repeat your password">
                        <span class="error-msg" id="conf_pass_err">Passwords do not match</span>
                    </div>

                    <div class="form-group <?= isset($errors['accept_terms']) ? 'has-error' : '' ?>" style="margin-top: 30px;">
                        <div class="checkbox">
                            <label style="font-size: 13px; color: #64748b;">
                                <input type="checkbox" name="accept_terms" id="accept_terms" <?= isset($old['accept_terms']) ? 'checked' : '' ?> required>
                                I agree to the <a href="<?= BASE_URL ?>/home/terms" target="_blank">Terms</a> and <a
                                    href="<?= BASE_URL ?>/home/privacy" target="_blank">Privacy Policy</a>
                            </label>
                        </div>
                        <span class="error-msg" id="terms_err" style="<?= isset($errors['accept_terms']) ? 'display:block' : '' ?>"><?= $errors['accept_terms'] ?? 'You must agree to the terms to proceed' ?></span>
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
            const BASE_URL = '<?= BASE_URL ?>';

            // Validation Helper
            function validateField(id, condition, errorMsg) {
                const field = $('#' + id);
                const group = field.closest('.form-group');
                const errSpan = group.find('.error-msg');

                if (condition) {
                    group.removeClass('has-error');
                    field.addClass('is-valid').removeClass('is-invalid');
                    errSpan.hide();
                    return true;
                } else {
                    group.addClass('has-error');
                    field.removeClass('is-valid').addClass('is-invalid');
                    errSpan.text(errorMsg).show();
                    return false;
                }
            }

            // Real-time Validations
            $('#full_name').on('input', function () {
                validateField('full_name', $(this).val().trim().length >= 3, 'Full name must be at least 3 characters.');
            });

            $('#business_name').on('input', function () {
                validateField('business_name', $(this).val().trim() !== "", 'Business name is required.');
            });

            $('#phone_number').on('input', function () {
                const phoneRegex = /^[0-9]{10}$/;
                validateField('phone_number', phoneRegex.test($(this).val().trim()), 'Enter a valid 10-digit phone number.');
            });

            $('#category_id').on('change', function () {
                validateField('category_id', $(this).val() !== "", 'Please select a business category.');
            });

            $('#address').on('input', function () {
                validateField('address', $(this).val().trim() !== "", 'Business address is required.');
            });

            $('#service_description').on('input', function () {
                validateField('service_description', $(this).val().trim().length >= 20, 'Description must be at least 20 characters.');
            });

            $('#password').on('input', function () {
                const passRegex = /^(?=.*[0-9]).{6,}$/;
                validateField('password', passRegex.test($(this).val()), 'Password must be 6+ chars and contain a number.');
            });

            // Email AJAX Validation
            let emailTimeout;
            $('#email').on('input', function () {
                const email = $(this).val().trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                const group = $(this).closest('.form-group');
                const errSpan = $('#email_err');
                const okSpan = $('#email_ok');

                clearTimeout(emailTimeout);
                okSpan.hide();

                if (!emailRegex.test(email)) {
                    group.addClass('has-error');
                    $(this).removeClass('is-valid').addClass('is-invalid');
                    errSpan.text('Enter a valid email address.').show();
                    return;
                }

                emailTimeout = setTimeout(() => {
                    $.get(`${BASE_URL}/auth/checkEmailAvailability?email=${email}`, function (res) {
                        const data = JSON.parse(res);
                        if (data.available) {
                            group.removeClass('has-error');
                            $('#email').addClass('is-valid').removeClass('is-invalid');
                            errSpan.hide();
                            okSpan.fadeIn();
                        } else {
                            group.addClass('has-error');
                            $('#email').removeClass('is-valid').addClass('is-invalid');
                            errSpan.text('This email is already registered.').show();
                            okSpan.hide();
                        }
                    });
                }, 500);
            });

            // Final Submit Validation
            $('#providerForm').on('submit', function (e) {
                let isValid = true;

                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                const passRegex = /^(?=.*[0-9]).{6,}$/;
                const phoneRegex = /^[0-9]{10}$/;
                const pass = $('#password').val();
                const pass_conf = $('#password_confirm').val();

                if (!validateField('full_name', $('#full_name').val().trim().length >= 3, 'Full name must be at least 3 characters.')) isValid = false;
                if (!validateField('email', emailRegex.test($('#email').val().trim()), 'Enter a valid email address.')) isValid = false;
                if (!validateField('business_name', $('#business_name').val().trim() !== "", 'Business name is required.')) isValid = false;
                if (!validateField('phone_number', phoneRegex.test($('#phone_number').val().trim()), 'Enter a valid 10-digit phone number.')) isValid = false;
                if (!validateField('category_id', $('#category_id').val() !== "", 'Please select a business category.')) isValid = false;
                if (!validateField('address', $('#address').val().trim() !== "", 'Business address is required.')) isValid = false;
                if (!validateField('service_description', $('#service_description').val().trim().length >= 20, 'Description must be at least 20 characters.')) isValid = false;
                if (!validateField('password', passRegex.test(pass), 'Password must be 6+ chars and contain a number.')) isValid = false;
                
                // Confirm Password Check
                if (pass !== pass_conf) {
                    $('#confirm_pass_group').addClass('has-error');
                    $('#conf_pass_err').show();
                    isValid = false;
                } else {
                    $('#confirm_pass_group').removeClass('has-error');
                    $('#conf_pass_err').hide();
                }

                if (!$('#accept_terms').is(':checked')) {
                    $('#terms_err').show();
                    isValid = false;
                }

                // Double check email availability before submit if it's invalid
                if ($('#email').hasClass('is-invalid')) isValid = false;

                if (!isValid) {
                    e.preventDefault();
                    // Scroll to first error
                    $('html, body').animate({
                        scrollTop: ($('.has-error').first().offset().top - 100)
                    }, 500);
                } else {
                    $('#submitBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Finalizing Registration...');
                }
            });
        });
    </script>
</body>

</html>