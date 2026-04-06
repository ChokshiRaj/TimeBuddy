<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?= getSetting('site_name') ?: 'TimeBuddy' ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3b7d7a;
            --primary-light: #4e9e9a;
            --secondary: #6366f1;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --bg-soft: #f9fafb;
            --white: #ffffff;
            --glass: rgba(255, 255, 255, 0.8);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-soft);
            color: var(--text-main);
            line-height: 1.7;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero-banner {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            padding: 100px 0 80px;
            color: var(--white);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(59, 125, 122, 0.2) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero-banner h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -1px;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-banner p {
            font-size: 20px;
            color: #d1d5db;
            max-width: 700px;
            margin: 0 auto;
            font-weight: 400;
            animation: fadeInUp 1s ease-out;
        }

        /* Content Sections */
        .content-wrapper {
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        .main-card {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            padding: 60px;
            border: 1px solid rgba(0, 0, 0, 0.03);
            margin-bottom: 80px;
        }

        .section-tag {
            display: inline-block;
            background: rgba(59, 125, 122, 0.1);
            color: var(--primary);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .about-content h2 {
            font-size: 32px;
            font-weight: 700;
            color: #111;
            margin: 40px 0 25px;
            position: relative;
        }

        .about-content p {
            font-size: 17px;
            color: var(--text-muted);
            margin-bottom: 25px;
        }

        /* Feature Cards */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 50px 0;
        }

        .feature-card {
            background: #fcfcfc;
            padding: 35px;
            border-radius: 16px;
            border: 1px solid #f3f4f6;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
            border-color: var(--primary-light);
        }

        .feature-card h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #111;
        }

        .feature-icon-wrapper {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-bottom: 20px;
            font-size: 20px;
        }

        /* Why Us List */
        .check-list {
            list-style: none;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .check-list li {
            font-size: 16px;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            background: #f9fafb;
            border-radius: 10px;
            transition: background 0.2s;
        }

        .check-list li:hover {
            background: #f3f4f6;
        }

        .check-list li i {
            color: var(--primary);
            font-size: 18px;
        }

        /* Back Button */
        .back-nav {
            margin-top: 50px;
            text-align: center;
        }

        .btn-modern-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 30px;
            background: #111;
            color: white;
            border-radius: 50px;
            text-decoration: none !important;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-modern-back:hover {
            background: var(--primary);
            color: white;
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(59, 125, 122, 0.2);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .hero-banner h1 { font-size: 36px; }
            .main-card { padding: 30px 20px; }
            .feature-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

    <?php
    if (file_exists('app/views/partials/header.php')) {
        include 'app/views/partials/header.php';
    }
    ?>

    <section class="hero-banner">
        <div class="container">
            <h1>Our Story</h1>
            <p>We are on a mission to make professional services accessible to everyone, everywhere. Booking your next appointment should be as simple as a single click.</p>
        </div>
    </section>

    <div class="container content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="main-card">
                    <div class="about-content">
                        <span class="section-tag">About TimeBuddy</span>
                        <h2>Who We Are</h2>
                        <p>TimeBuddy is a modern platform designed to bridge the gap between talented service providers and customers. We have developed this system for the small local Service Providers which want to grow their business. We understand that time is your most valuable asset, which is why we've built a system that handles the scheduling, so you don't have to.</p>
                        
                        <p>What started as a simple idea to help local businesses manage their calendars has grown into a comprehensive tool used by hundreds of professionals to streamline their daily operations.</p>

                        <div class="feature-grid">
                            <div class="feature-card">
                                <div class="feature-icon-wrapper">
                                    <i class="glyphicon glyphicon-user"></i>
                                </div>
                                <h3>For Customers</h3>
                                <p>Discover top-rated experts in your neighborhood. Compare prices, read verified reviews, and secure your spot instantly without the phone tag.</p>
                            </div>
                            <div class="feature-card">
                                <div class="feature-icon-wrapper">
                                    <i class="glyphicon glyphicon-briefcase"></i>
                                </div>
                                <h3>For Businesses</h3>
                                <p>Take your business to the next level with automated bookings, staff management, and insightful analytics. Spend less time on admin and more on your craft.</p>
                            </div>
                        </div>

                        <h2>Our Commitment</h2>
                        <p>We believe technology should be helpful, not complicated. That's why we prioritize clean design and simple workflows. Our goal is to empower small businesses with the same tools that big corporations use, but with a personal touch that fits their local community.</p>

                        <h2>Why TimeBuddy?</h2>
                        <div style="margin-top: 30px;">
                            <ul class="check-list">
                                <li><i class="glyphicon glyphicon-ok"></i> Simple & Easy Interface</li>
                                <li><i class="glyphicon glyphicon-ok"></i> Under 60-Second Booking</li>
                                <li><i class="glyphicon glyphicon-ok"></i> Secure Data Protection</li>
                                <li><i class="glyphicon glyphicon-ok"></i> 24/7 Support Team</li>
                                <li><i class="glyphicon glyphicon-ok"></i> No Hidden Fees</li>
                                <li><i class="glyphicon glyphicon-ok"></i> Mobile Friendly</li>
                            </ul>
                        </div>
                    </div>

                    <div class="back-nav">
                        <a href="<?= BASE_URL ?>/" class="btn-modern-back">
                            <i class="glyphicon glyphicon-arrow-left"></i> Return to Homepage
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    if (file_exists('app/views/partials/footer.php')) {
        include 'app/views/partials/footer.php';
    }
    ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>

</html>
