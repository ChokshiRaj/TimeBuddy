<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <style>
        body {
            background-color: #f6f9fc;
            font-family: 'Inter', sans-serif;
            color: #1e293b;
            padding-top: 90px;
        }

        .profile-sidebar {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            border: 1px solid #e2e8f0;
            text-align: center;
            margin-bottom: 20px;
        }

        .avatar-circle {
            width: 100px;
            height: 100px;
            background: #3b7d7a;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: 700;
            margin: 0 auto 20px;
        }

        .profile-sidebar h3 {
            margin: 0 0 5px;
            font-weight: 700;
        }

        .email-label {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
            display: block;
        }

        .stat-box {
            background: #f8fafc;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            font-size: 13px;
            color: #64748b;
            font-weight: 600;
        }

        .stat-value {
            font-size: 18px;
            color: #1e293b;
            font-weight: 700;
        }

        .progress-container {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
            text-align: left;
        }

        .progress-bar-bg {
            height: 8px;
            background: #f1f5f9;
            border-radius: 4px;
            margin-top: 8px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: #3b7d7a;
            border-radius: 4px;
        }

        .main-card {
            background: #fff;
            border-radius: 15px;
            padding: 35px;
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }

        .form-section-title {
            font-size: 14px;
            font-weight: 700;
            color: #3b7d7a;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 30px 0 20px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 10px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #94a3b8;
            margin-bottom: 8px;
            display: block;
        }

        .form-input {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
            font-weight: 500;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            border-color: #3b7d7a;
            outline: none;
        }

        .btn-submit {
            background: #3b7d7a;
            color: #000;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 700;
            width: 100%;
            margin-top: 20px;
            text-transform: uppercase;
        }

        .btn-submit:hover {
            background: #346e6b;
        }

        .btn-outline {
            display: block;
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
            color: #1e293b;
            font-weight: 600;
            text-align: center;
            margin-top: 15px;
            text-decoration: none !important;
        }

        .btn-outline:hover {
            background: #f8fafc;
        }

        @media (max-width: 991px) {
            .profile-sidebar {
                margin-bottom: 30px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }

            .main-card {
                padding: 24px 20px;
                border-radius: 12px;
            }

            .btn-submit {
                font-size: 14px;
                padding: 14px;
            }

            .profile-sidebar {
                padding: 20px;
            }

            .form-section-title {
                margin: 20px 0 15px;
                font-size: 12px;
            }

            .stat-box {
                padding: 12px;
            }

            .stat-value {
                font-size: 16px;
            }
        }

        /* Validation Styling */
        .error-msg {
            color: #ef4444;
            font-size: 11px;
            font-weight: 600;
            margin-top: 4px;
            display: none;
        }

        .has-error .form-input {
            border-color: #ef4444 !important;
            background-color: #fffafb !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="profile-sidebar">
                    <div class="avatar-circle" style="overflow: hidden; padding: 0;">
                        <?php 
                        $displayFullName = trim(($profile['first_name'] ?? '') . ' ' . ($profile['last_name'] ?? ''));
                        if (empty($displayFullName)) $displayFullName = $profile['full_name'];
                        ?>
                        <?php if (!empty($profile['avatar'])): ?>
                            <img src="<?= BASE_URL . '/' . $profile['avatar'] ?>" alt="Profile"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <?= strtoupper(substr($displayFullName, 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <h3><?= htmlspecialchars($displayFullName) ?></h3>
                    <span class="email-label"><?= htmlspecialchars($profile['email']) ?></span>

                    <div class="stat-box">
                        <span class="stat-label">Total Bookings</span>
                        <span class="stat-value"><?= $stats['total_bookings'] ?></span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-label">Upcoming</span>
                        <span class="stat-value"><?= $stats['upcoming_bookings'] ?></span>
                    </div>

                    <div class="progress-container">
                        <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 12px;">
                            <span>Profile Completion</span>
                            <span><?= $stats['completion_percent'] ?>%</span>
                        </div>
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="width: <?= $stats['completion_percent'] ?>%"></div>
                        </div>
                    </div>

                    <a href="<?= BASE_URL ?>/customer/bookings" class="btn-outline">
                        <i class="fas fa-calendar-alt"></i> My Schedule
                    </a>
                </div>
            </div>

            <!-- Content -->
            <div class="col-md-8">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"
                        style="border-radius: 10px; border: none; background: #ecfdf5; color: #065f46; margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i> <?= $_SESSION['success'];
                        unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>

                <div class="main-card">
                    <h2 style="margin: 0 0 10px; font-weight: 700;">Account Settings</h2>
                    <p style="color: #64748b; margin-bottom: 0;">Manage your profile and personal details.</p>

                    <form action="<?= BASE_URL ?>/customer/profile" method="POST" enctype="multipart/form-data">
                        <?= csrfTokenInput() ?>
                        <div class="form-section-title">Profile Photo</div>
                        <div style="margin-bottom: 25px;">
                            <label class="form-label">Update Profile Picture</label>
                            <input type="file" name="avatar" class="form-input" accept="image/*">
                            <span style="font-size: 11px; color: #94a3b8; display: block; margin-top: 5px;">Supports:
                                JPG, PNG, WEBP. Max 2MB.</span>
                        </div>

                        <div class="form-section-title">Personal Info</div>

                        <div class="row">
                            <div class="col-md-6" style="margin-bottom: 20px;">
                                <div class="form-group">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-input" name="first_name" id="first_name"
                                        value="<?= htmlspecialchars($profile['first_name'] ?? '') ?>" placeholder="John" required>
                                    <span class="error-msg">First name is required</span>
                                </div>
                            </div>
                            <div class="col-md-6" style="margin-bottom: 20px;">
                                <div class="form-group">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-input" name="last_name" id="last_name"
                                        value="<?= htmlspecialchars($profile['last_name'] ?? '') ?>" placeholder="Doe" required>
                                    <span class="error-msg">Last name is required</span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6" style="margin-bottom: 20px;">
                                <div class="form-group">
                                    <label class="form-label">Mobile Number</label>
                                    <input type="tel" class="form-input" name="mobile_number" id="mobile_number"
                                        value="<?= htmlspecialchars($profile['mobile_number'] ?? '') ?>"
                                        placeholder="10 Digit Number" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                    <span class="error-msg">Valid 10-digit mobile number is required</span>
                                </div>
                            </div>
                            <div class="col-md-3" style="margin-bottom: 20px;">
                                <div class="form-group">
                                    <label class="form-label">Age</label>
                                    <input type="number" class="form-input" name="age" id="age"
                                        value="<?= htmlspecialchars($profile['age'] ?? '') ?>" required>
                                    <span class="error-msg">Age is required</span>
                                </div>
                            </div>
                            <div class="col-md-3" style="margin-bottom: 20px;">
                                <div class="form-group">
                                    <label class="form-label">Gender</label>
                                    <select class="form-input" name="gender" required>
                                        <option value="male" <?= ($profile['gender'] == 'male') ? 'selected' : '' ?>>Male
                                        </option>
                                        <option value="female" <?= ($profile['gender'] == 'female') ? 'selected' : '' ?>>Female
                                        </option>
                                        <option value="other" <?= ($profile['gender'] == 'other') ? 'selected' : '' ?>>Other
                                        </option>
                                        <option value="prefer_not_to_say" <?= ($profile['gender'] == 'prefer_not_to_say' || !$profile['gender']) ? 'selected' : '' ?>>N/A</option>
                                    </select>
                                    <span class="error-msg">Gender is required</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-section-title">Address & Location</div>

                        <div style="margin-bottom: 20px;">
                            <div class="form-group">
                                <label class="form-label">Street Address</label>
                                <textarea class="form-input" name="address" id="address"
                                    rows="3" required><?= htmlspecialchars($profile['address'] ?? '') ?></textarea>
                                <span class="error-msg">Address is required</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6" style="margin-bottom: 20px;">
                                <div class="form-group">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-input" name="city" id="city"
                                        value="<?= htmlspecialchars($profile['city'] ?? '') ?>" placeholder="New York" required>
                                    <span class="error-msg">City is required</span>
                                </div>
                            </div>
                            <div class="col-md-6" style="margin-bottom: 20px;">
                                <div class="form-group">
                                    <label class="form-label">Pincode</label>
                                    <input type="text" class="form-input" name="pincode" id="pincode"
                                        value="<?= htmlspecialchars($profile['pincode'] ?? '') ?>" placeholder="10001" required>
                                    <span class="error-msg">Pincode is required</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit">Save Profile Updates</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'app/views/partials/footer.php'; ?>
    <script>
        $(document).ready(function () {
            // Form Validation
            $('form').on('submit', function (e) {
                let isValid = true;
                $('.form-group').removeClass('has-error');
                $('.error-msg').hide();

                $(this).find('[required]').each(function () {
                    if (!$(this).val() || $(this).val().trim() === "") {
                        isValid = false;
                        $(this).closest('.form-group').addClass('has-error');
                        $(this).closest('.form-group').find('.error-msg').fadeIn();
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    if($('.has-error').length > 0) {
                        $('html, body').animate({
                            scrollTop: ($('.has-error').first().offset().top - 120)
                        }, 500);
                    }
                }
            });

            // Auto-clear
            $('.form-input').on('input change', function () {
                if ($(this).val().trim() !== "") {
                    $(this).closest('.form-group').removeClass('has-error');
                    $(this).closest('.form-group').find('.error-msg').fadeOut();
                }
            });
        });
    </script>
</body>

</html>