<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Launchpad - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3b7d7a;
            --primary-light: #f0fdfc;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
        }

        body {
            background-color: var(--bg);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            overflow-x: hidden;
        }

        .launchpad-container {
            max-width: 1000px;
            margin: 60px auto;
            padding: 0 20px;
        }

        /* --- Header Section --- */
        .launchpad-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .launchpad-header h1 {
            font-weight: 800;
            font-size: 36px;
            letter-spacing: -0.03em;
            margin-bottom: 12px;
            color: var(--text-main);
        }

        .launchpad-header p {
            font-size: 18px;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
        }

        /* --- Progress Section --- */
        .overall-progress {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 24px;
            border: 1px solid var(--border);
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03);
        }

        .progress-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            flex-shrink: 0;
        }

        .progress-value {
            font-weight: 800;
            font-size: 24px;
            color: var(--primary);
        }

        .progress-text {
            flex-grow: 1;
        }

        .progress-text h3 {
            margin: 0 0 5px 0;
            font-weight: 700;
            font-size: 20px;
        }

        .progress-text p {
            margin: 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        /* --- Checklist Cards --- */
        .launch-hub {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }

        .launch-card {
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px solid var(--border);
            padding: 32px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            display: flex;
            flex-direction: column;
            text-decoration: none !important;
        }

        .launch-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border-color: var(--primary);
        }

        .card-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 24px;
        }

        .launch-card.completed .card-icon {
            background: #d1fae5;
            color: var(--success);
        }

        .launch-card h4 {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 12px;
            color: var(--text-main);
        }

        .launch-card p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 24px;
            flex-grow: 1;
        }

        .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
        }

        .status-pill {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 4px 12px;
            border-radius: 20px;
        }

        .status-pending { background: #fff7ed; color: #9a3412; }
        .status-ready { background: #ecfdf5; color: #065f46; }

        .action-link {
            font-weight: 700;
            font-size: 13px;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* --- Big Launch Button --- */
        .launch-footer {
            text-align: center;
            margin-top: 60px;
        }

        .btn-launch {
            background: var(--primary);
            color: white;
            padding: 18px 60px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 18px;
            border: none;
            box-shadow: 0 10px 30px rgba(59, 125, 122, 0.3);
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .btn-launch:disabled {
            background: #cbd5e1;
            box-shadow: none;
            cursor: not-allowed;
            opacity: 0.7;
        }

        .btn-launch:not(:disabled):hover {
            transform: scale(1.05);
            background: #2d615e;
            box-shadow: 0 15px 40px rgba(59, 125, 122, 0.4);
            color: white;
        }

        /* --- Top Pill --- */
        .status-top-pill {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 10px 20px;
            border-radius: 30px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            z-index: 1000;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--warning);
            box-shadow: 0 0 10px var(--warning);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.5); opacity: 0.5; }
            100% { transform: scale(1); opacity: 1; }
        }

        @media (max-width: 768px) {
            .launch-hub { grid-template-columns: 1fr; }
            .overall-progress { flex-direction: column; text-align: center; }
            .launchpad-header h1 { font-size: 28px; }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <!-- Accountability Pill -->
    <div class="status-top-pill">
        <div class="dot"></div>
        <span>Account Setup in Progress</span>
    </div>

    <div class="launchpad-container">
        <div class="launchpad-header">
            <p style="text-transform: uppercase; font-weight: 800; color: var(--primary); letter-spacing: 0.2em; font-size: 11px; margin-bottom: 10px;">Quick Initialization</p>
            <h1>Setup Your Business Hub</h1>
            <p>Welcome to TimeBuddy! Complete these three mission-critical steps to launch your profile and start accepting bookings.</p>
        </div>

        <div class="overall-progress">
            <div class="progress-circle">
                <div class="progress-value"><?= $onboarding['percent_complete'] ?>%</div>
            </div>
            <div class="progress-text">
                <?php if ($onboarding['is_launch_ready']): ?>
                    <h3 style="color: var(--success);"><i class="fa fa-circle-check"></i> All Systems Go!</h3>
                    <p style="color: var(--success); font-weight: 500;">Your hub is fully configured. Launch your profile to start accepting bookings.</p>
                <?php else: ?>
                    <h3>Preparation Progress</h3>
                    <p>You have completed <strong><?= $onboarding['steps_done'] ?> out of 3</strong> steps required to go live.</p>
                <?php endif; ?>
                <div class="progress" style="height: 10px; border-radius: 10px; margin-top: 15px; background: #f1f5f9; position: relative; overflow: visible;">
                    <div class="progress-bar" style="width: <?= $onboarding['percent_complete'] ?>%; background: <?= $onboarding['is_launch_ready'] ? 'var(--success)' : 'var(--primary)' ?>; border-radius: 10px; transition: all 1s cubic-bezier(0.34, 1.56, 0.64, 1);"></div>
                </div>
            </div>
            <?php if ($onboarding['is_launch_ready']): ?>
                <div style="flex-shrink: 0;">
                    <form action="<?= BASE_URL ?>/provider/launchBusiness" method="POST">
                        <button type="submit" class="btn-launch" style="padding: 15px 30px; font-size: 15px; margin: 0; transform: scale(1.05); animation: pulse_launch 2s infinite;">
                            <i class="fa fa-rocket"></i> Launch Now
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <style>
            @keyframes pulse_launch {
                0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
                70% { box-shadow: 0 0 0 15px rgba(16, 185, 129, 0); }
                100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
            }
        </style>

        <div class="launch-hub">
            <!-- STEP 1: IDENTITY -->
            <a href="<?= BASE_URL ?>/provider/profile" class="launch-card <?= $onboarding['identity'] ? 'completed' : '' ?>">
                <div class="card-icon">
                    <i class="fa fa-id-card"></i>
                </div>
                <h4>I. Identity</h4>
                <p>Tell your customers who you are. Add your business location, phone number, and experience details.</p>
                <div class="card-footer">
                    <span class="status-pill <?= $onboarding['identity'] ? 'status-ready' : 'status-pending' ?>">
                        <?= $onboarding['identity'] ? 'Ready' : 'Incomplete' ?>
                    </span>
                    <span class="action-link">
                        <?= $onboarding['identity'] ? 'Edit' : 'Configure' ?> <i class="fa fa-arrow-right"></i>
                    </span>
                </div>
            </a>

            <!-- STEP 2: OPERATIONS -->
            <a href="<?= BASE_URL ?>/provider/settings" class="launch-card <?= $onboarding['operations'] ? 'completed' : '' ?>">
                <div class="card-icon">
                    <i class="fa fa-cogs"></i>
                </div>
                <h4>II. Operations</h4>
                <p>Define how you get paid. Setup your Razorpay keys and configure your custom refund & booking policies.</p>
                <div class="card-footer">
                    <span class="status-pill <?= $onboarding['operations'] ? 'status-ready' : 'status-pending' ?>">
                        <?= $onboarding['operations'] ? 'Ready' : 'Incomplete' ?>
                    </span>
                    <span class="action-link">
                        <?= $onboarding['operations'] ? 'Edit' : 'Configure' ?> <i class="fa fa-arrow-right"></i>
                    </span>
                </div>
            </a>

            <!-- STEP 3: AVAILABILITY -->
            <a href="<?= BASE_URL ?>/provider/mySchedule" class="launch-card <?= $onboarding['availability'] ? 'completed' : '' ?>">
                <div class="card-icon">
                    <i class="fa fa-calendar-check"></i>
                </div>
                <h4>III. Availability</h4>
                <p>Open your doors. Set your weekly working hours and break times so customers know when to book you.</p>
                <div class="card-footer">
                    <span class="status-pill <?= $onboarding['availability'] ? 'status-ready' : 'status-pending' ?>">
                        <?= $onboarding['availability'] ? 'Ready' : 'Incomplete' ?>
                    </span>
                    <span class="action-link">
                        <?= $onboarding['availability'] ? 'Edit' : 'Configure' ?> <i class="fa fa-arrow-right"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="launch-footer">
            <form action="<?= BASE_URL ?>/provider/launchBusiness" method="POST">
                <button type="submit" class="btn-launch" <?= $onboarding['is_launch_ready'] ? '' : 'disabled' ?>>
                    <i class="fa fa-rocket"></i> Launch My Business Profile
                </button>
            </form>
            <p style="margin-top: 20px; font-size: 13px; color: var(--text-muted);">
                Once launched, your services will be publicly visible and you'll get access to your full analytics dashboard.
            </p>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>

</html>
