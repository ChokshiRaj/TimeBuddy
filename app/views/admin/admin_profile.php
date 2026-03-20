<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Details - <?= getSetting('site_name') ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; padding-bottom: 50px; }
        .container { margin-top: 30px; }
        .card { background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .profile-header { display: flex; align-items: center; gap: 20px; margin-bottom: 30px; }
        .avatar-box { width: 80px; height: 80px; background: #4f46e5; color: white; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; }
        .header-text h2 { margin: 0; font-weight: 800; color: #1e293b; }
        .header-text p { margin: 5px 0 0; color: #64748b; font-weight: 500; }
        .setting-row { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #f1f5f9; }
        .setting-label { font-weight: 700; color: #475569; font-size: 14px; }
        .setting-value { color: #1e293b; font-weight: 600; }
        .badge-role { background: #e0e7ff; color: #4338ca; padding: 4px 12px; border-radius: 100px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
    </style>
</head>
<body>
    <?php include 'app/views/partials/header.php'; ?>
    <div class="container">
        <a href="<?= BASE_URL ?>/admin/users" style="color: #4f46e5; font-weight: 600; text-decoration: none; margin-bottom: 20px; display: inline-block;">
            <i class="fa fa-arrow-left"></i> Back to Users
        </a>
        <div class="card">
            <div class="profile-header">
                <div class="avatar-box"><?= substr($admin['full_name'], 0, 1) ?></div>
                <div class="header-text">
                    <h2><?= htmlspecialchars($admin['full_name']) ?></h2>
                    <p><i class="fa fa-shield-halved"></i> Principal Administrator</p>
                </div>
            </div>

            <h4 style="font-weight: 800; margin-bottom: 20px;">Account Settings & Credentials</h4>
            
            <div class="setting-row">
                <span class="setting-label">Full Name</span>
                <span class="setting-value"><?= htmlspecialchars($admin['full_name']) ?></span>
            </div>
            <div class="setting-row">
                <span class="setting-label">Email Address</span>
                <span class="setting-value"><?= htmlspecialchars($admin['email']) ?></span>
            </div>
            <div class="setting-row">
                <span class="setting-label">Security Role</span>
                <span class="badge-role"><?= htmlspecialchars($admin['role']) ?></span>
            </div>
            <div class="setting-row">
                <span class="setting-label">Account Status</span>
                <span class="label label-<?= $admin['status'] == 'active' ? 'success' : 'danger' ?>" style="border-radius: 4px;"><?= strtoupper($admin['status']) ?></span>
            </div>
            <div class="setting-row">
                <span class="setting-label">Joined On</span>
                <span class="setting-value"><?= date('F d, Y', strtotime($admin['created_at'])) ?></span>
            </div>
            
            <div style="margin-top: 40px; padding: 20px; background: #fef2f2; border-radius: 12px; border: 1px solid #fee2e2;">
                <h5 style="color: #991b1b; font-weight: 800; margin-top: 0;"><i class="fa fa-triangle-exclamation"></i> Privacy Notice</h5>
                <p style="color: #b91c1c; font-size: 13px; margin: 0;">Sensitive security credentials like passwords and 2FA keys are never displayed for security purposes. If an admin has forgotten their password, use the <b>Reset Password</b> feature.</p>
            </div>
        </div>
    </div>
</body>
</html>
