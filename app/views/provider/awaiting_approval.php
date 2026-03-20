<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Awaiting Approval - <?= getSetting('site_name') ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .card { background: white; border-radius: 20px; padding: 50px; text-align: center; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); max-width: 500px; width: 90%; }
        .icon-box { width: 100px; height: 100px; background: #ecfdf5; color: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; margin: 0 auto 30px; }
        h1 { font-weight: 800; color: #1e1b4b; margin-bottom: 20px; letter-spacing: -0.025em; }
        p { color: #64748b; font-size: 16px; line-height: 1.6; margin-bottom: 40px; }
        .btn-logout { background: #f1f5f9; color: #475569; padding: 12px 24px; border-radius: 12px; font-weight: 700; text-decoration: none; transition: all 0.2s; }
        .btn-logout:hover { background: #e2e8f0; color: #1e1b4b; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon-box">
            <i class="fa fa-clock"></i>
        </div>
        <h1>Application Submitted</h1>
        <p>Your business application has been submitted successfully! You will receive a mail or call from our team once approved. After that, you will be able to login to your dashboard.</p>
        <a href="<?= BASE_URL ?>/auth/logout" class="btn-logout">Sign Out</a>
    </div>
</body>
</html>
