<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TimeBuddy - Forgot Password</title>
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
            max-width: 420px;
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
            line-height: 1.5;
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
            display: inline-flex;
            align-items: center;
            gap: 8px;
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
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <h3>Reset Password</h3>
                <p>Enter your email and we'll send you instructions to reset your password.</p>
            </div>

            <div class="auth-body">
                <form action="<?= BASE_URL ?>/auth/processForgotPassword" method="POST">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="your@email.com">
                        <span class="error-text" id="email-error">Please enter a valid email address</span>
                    </div>

                    <button type="submit" class="btn btn-premium btn-block">
                        Send Reset Link <i class="fa fa-paper-plane" style="margin-left: 8px; font-size: 12px;"></i>
                    </button>
                </form>

                <div class="auth-footer">
                    <a href="<?= BASE_URL ?>/auth/login">
                        <i class="fa fa-arrow-left"></i> Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            $('form').on('submit', function (e) {
                const input = $('#email');
                const email = input.val().trim();
                const errorSpan = $('#email-error');
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                input.closest('.form-group').removeClass('has-error');
                errorSpan.hide();

                if (!emailRegex.test(email)) {
                    e.preventDefault();
                    input.closest('.form-group').addClass('has-error');
                    errorSpan.show();
                    return false;
                }
            });
        });
    </script>
</body>

</html>