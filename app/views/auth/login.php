<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TimeBuddy - Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* Auth Page Specific Adjustments */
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
            max-width: 420px;
            overflow: hidden;
            transition: transform 0.3s ease;
            position: relative;
            z-index: 10;
        }

        .auth-header {
            background: #1a1a1aff;
            /* Matching --primary */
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
            border-color: #cbd5e1;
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

        .error-text {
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

        .forgot-link {
            font-size: 13px;
            font-weight: 600;
            color: #3b7d7a;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <h3>Welcome Back</h3>
                <p>Login to manage your appointments</p>
            </div>

            <div class="auth-body">
                <?php if (isset($_SESSION['reg_success'])): ?>
                    <div class="alert alert-success" style="border-radius: 12px;">
                        <?= $_SESSION['reg_success'];
                        unset($_SESSION['reg_success']); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['login_error'])): ?>
                    <div class="alert alert-danger" style="border-radius: 12px;">
                        <i class="fa fa-exclamation-circle" style="margin-right: 8px;"></i>
                        <?= $_SESSION['login_error'];
                        unset($_SESSION['login_error']); ?>
                    </div>
                <?php endif; ?>

                <form id="loginForm" action="<?= BASE_URL ?>/auth/authenticate" method="POST">
                    <?= csrfTokenInput() ?>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="example@mail.com">
                        <span class="error-text" id="emailError">Please enter a valid email address</span>
                    </div>

                    <div class="form-group">
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <label style="margin: 0;">Password</label>
                            <a href="<?= BASE_URL ?>/auth/forgotPassword" class="forgot-link">Forgot?</a>
                        </div>
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="••••••••">
                        <span class="error-text" id="passwordError">Password is required</span>
                    </div>

                    <button type="submit" class="btn btn-premium btn-block" id="loginBtn">
                        Sign In <i class="fa fa-arrow-right" style="margin-left: 8px; font-size: 12px;"></i>
                    </button>

                    <div class="divider">or continue with</div>

                    <a href="<?= BASE_URL ?>/auth/googleLogin" class="btn-google">
                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google"
                            width="20">
                        Google
                    </a>
                </form>

                <div class="auth-footer">
                    Don't have an account? <br>
                    <div style="margin-top: 10px; display: flex; justify-content: center; gap: 15px;">
                        <a href="<?= BASE_URL ?>/auth/registerCustomer">Join as User</a>
                        <span style="opacity: 0.3;">|</span>
                        <a href="<?= BASE_URL ?>/auth/registerProvider">Join as Provider</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#loginForm').on('submit', function (e) {
                let isValid = true;
                const email = $('#email').val();
                const password = $('#password').val();
                const emailReg = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                $('.form-group').removeClass('has-error');
                $('.error-text').hide();

                if (!emailReg.test(email)) {
                    $('#email').closest('.form-group').addClass('has-error');
                    $('#emailError').show();
                    isValid = false;
                }

                if (password.length < 1) {
                    $('#password').closest('.form-group').addClass('has-error');
                    $('#passwordError').show();
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                } else {
                    $('#loginBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Authenticating...');
                }
            });

            // Auto-clear
            $('.form-control').on('input change', function () {
                $(this).closest('.form-group').removeClass('has-error');
                $(this).closest('.form-group').find('.error-text').fadeOut();
            });
        });
    </script>
</body>

</html>