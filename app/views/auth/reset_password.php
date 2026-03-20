<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TimeBuddy - Set New Password</title>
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

        .text-danger {
            color: #ef4444;
            font-size: 12px;
            font-weight: 600;
            margin-top: 6px;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <h3>Set New Password</h3>
                <p>Create a secure password for your account</p>
            </div>

            <div class="auth-body">
                <form action="<?= BASE_URL ?>/auth/updateNewPassword" method="POST" id="resetForm">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? '') ?>">

                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Min. 6 characters" required minlength="6">
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                            placeholder="Repeat new password" required minlength="6">
                        <span id="match_error" class="text-danger" style="display:none;">Passwords do not match!</span>
                    </div>

                    <button type="submit" class="btn btn-premium btn-block">
                        Secure My Account <i class="fa fa-lock" style="margin-left: 8px; font-size: 12px;"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#resetForm').on('submit', function (e) {
                if ($('#password').val() !== $('#confirm_password').val()) {
                    e.preventDefault();
                    $('#match_error').fadeIn();
                }
            });
        });
    </script>
</body>

</html>