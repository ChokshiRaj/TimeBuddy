<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TimeBuddy - Customer Registration</title>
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
            max-width: 480px;
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        .auth-header {
            background: #1a1a1aff;
            padding: 40px 30px;
            text-align: center;
            color: #ffffff;
        }

        .auth-header h3 {
            font-weight: 800;
            font-size: 24px;
            margin: 0;
            letter-spacing: -0.01em;
        }

        .auth-header p {
            margin-top: 10px;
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

        .form-control:focus {
            border-color: #3b7d7a;
            background: #fcfdfd;
        }

        .btn-premium {
            background: #3b7d7a;
            color: #ffffff;
            height: 52px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            border: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 20px rgba(59, 125, 122, 0.2);
            margin-top: 10px;
        }

        .btn-premium:hover {
            background: #2d615e;
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(59, 125, 122, 0.3);
            color: #ffffff;
        }

        .btn-google {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            height: 52px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s ease;
            text-decoration: none !important;
            margin-top: 20px;
        }

        .btn-google:hover {
            background: #f8fafc;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 25px 0;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }

        .divider:not(:empty)::before {
            margin-right: 15px;
        }

        .divider:not(:empty)::after {
            margin-left: 15px;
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
            background-color: #fffafb !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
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
                <h3>Join as Customer</h3>
                <p>Simple and fast appointment booking</p>
            </div>

            <div class="auth-body">
                <?php 
                $errors = $_SESSION['reg_errors'] ?? [];
                $old = $_SESSION['old_input'] ?? [];
                unset($_SESSION['reg_errors'], $_SESSION['old_input']);
                ?>

                <?php if (isset($_SESSION['reg_error'])): ?>
                    <div class="alert alert-danger" style="border-radius: 12px;">
                        <i class="fa fa-exclamation-circle" style="margin-right: 8px;"></i>
                        <?= $_SESSION['reg_error'];
                        unset($_SESSION['reg_error']); ?>
                    </div>
                <?php endif; ?>

                <form id="regForm" action="<?= BASE_URL ?>/auth/handleRegister" method="POST">
                    <?= csrfTokenInput() ?>
                    <input type="hidden" name="role" value="customer">

                    <div class="form-group <?= isset($errors['full_name']) ? 'has-error' : '' ?>">
                        <label>Full Name</label>
                        <input type="text" name="full_name" id="full_name" class="form-control" placeholder="John Doe" value="<?= htmlspecialchars($old['full_name'] ?? '') ?>">
                        <span class="error-msg" id="name_err" style="<?= isset($errors['full_name']) ? 'display:block' : '' ?>"><?= $errors['full_name'] ?? 'Name must be at least 3 characters long' ?></span>
                    </div>
 
                    <div class="form-group <?= isset($errors['email']) ? 'has-error' : '' ?>">
                        <label>Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="john@example.com" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                        <span class="error-msg" id="email_err" style="<?= isset($errors['email']) ? 'display:block' : '' ?>"><?= $errors['email'] ?? 'Please enter a valid email address' ?></span>
                        <span class="valid-feedback" id="email_ok">Email is available!</span>
                    </div>
 
                    <div class="form-group <?= isset($errors['password']) ? 'has-error' : '' ?>">
                        <label>Password</label>
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Min. 6 characters">
                        <span class="error-msg" id="pass_err" style="<?= isset($errors['password']) ? 'display:block' : '' ?>"><?= $errors['password'] ?? 'Password must be at least 6 characters long' ?></span>
                    </div>

                    <div class="form-group" id="confirm_pass_group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirm" id="password_confirm" class="form-control"
                            placeholder="Repeat your password">
                        <span class="error-msg" id="conf_pass_err">Passwords do not match</span>
                    </div>

                    <button type="submit" id="regBtn" class="btn btn-premium btn-block">
                        Create Account <i class="fa fa-user-plus" style="margin-left: 8px; font-size: 12px;"></i>
                    </button>

                    <div class="divider">or sign up with</div>

                    <a href="<?= BASE_URL ?>/auth/googleLogin" class="btn-google">
                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google"
                            width="20">
                        Google
                    </a>
                </form>

                <div class="auth-footer">
                    Already have an account? <a href="<?= BASE_URL ?>/auth/login">Login here</a>
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                        Are you a service provider? <br>
                        <a href="<?= BASE_URL ?>/auth/registerProvider"
                            style="font-weight: bold; margin-top: 5px; display: inline-block;">Register as Provider</a>
                    </div>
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
                validateField('full_name', $(this).val().trim().length >= 3, 'Name must be at least 3 characters long.');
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

            $('#regForm').on('submit', function (e) {
                let isValid = true;
                const name = $('#full_name').val().trim();
                const email = $('#email').val().trim();
                const pass = $('#password').val();
                const pass_conf = $('#password_confirm').val();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                const passRegex = /^(?=.*[0-9]).{6,}$/;

                if (!validateField('full_name', name.length >= 3, 'Name must be at least 3 characters long.')) isValid = false;
                if (!validateField('email', emailRegex.test(email), 'Enter a valid email address.')) isValid = false;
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

                if ($('#email').hasClass('is-invalid')) isValid = false;

                if (!isValid) {
                    e.preventDefault();
                } else {
                    $('#regBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
                }
            });

            // Auto-clear
            $('.form-control').on('input change', function () {
                $(this).closest('.form-group').removeClass('has-error');
                $(this).closest('.form-group').find('.error-msg').fadeOut();
            });
        });
    </script>
</body>

</html>