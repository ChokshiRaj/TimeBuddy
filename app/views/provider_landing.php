<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grow Your Business with <?= getSetting('site_name') ?> | Join as a Provider</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --teal: #3b7d7a;
            --teal-dark: #2a5c5a;
            --teal-light: #e8f4f3;
            --teal-glow: rgba(59, 125, 122, 0.12);
            --ink: #0f172a;
            --ink-mid: #334155;
            --ink-muted: #64748b;
            --ink-faint: #f8fafc;
            --white: #ffffff;
            --border: #e2e8f0;
            --gold: #f59e0b;
            --radius-sm: 12px;
            --radius-md: 20px;
            --radius-lg: 32px;
            --radius-xl: 48px;
            --shadow-card: 0 10px 40px rgba(0, 0, 0, 0.04);
            --shadow-lift: 0 20px 60px rgba(15, 23, 42, 0.12);
            --font-display: 'DM Serif Display', Georgia, serif;
            --font-body: 'Outfit', system-ui, sans-serif;
            --transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: var(--font-body);
            color: var(--ink);
            background-color: var(--white);
            overflow-x: hidden;
            line-height: 1.6;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: var(--font-display);
            font-weight: 400;
            color: var(--ink);
            margin-top: 0;
            letter-spacing: -0.02em;
        }

        .section-padding {
            padding: 100px 0;
        }

        /* Modern Button Styles */
        .btn-premium {
            padding: 16px 36px;
            font-size: 16px;
            font-weight: 700;
            border-radius: var(--radius-md);
            background: var(--teal);
            color: var(--white) !important;
            text-decoration: none !important;
            transition: all var(--transition);
            box-shadow: 0 10px 25px rgba(59, 125, 122, 0.3);
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-premium:hover {
            background: var(--teal-dark);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(59, 125, 122, 0.4);
        }

        .btn-outline-premium {
            padding: 16px 36px;
            font-size: 16px;
            font-weight: 700;
            border-radius: var(--radius-md);
            background: transparent;
            color: var(--teal) !important;
            border: 2px solid var(--teal);
            text-decoration: none !important;
            transition: all var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-outline-premium:hover {
            background: var(--teal-light);
            transform: translateY(-3px);
        }

        /* Hero Section */
        .hero-section {
            padding: 140px 0 80px;
            background: radial-gradient(circle at top right, var(--teal-light) 0%, #ffffff 60%);
            position: relative;
            overflow: hidden;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: var(--teal-light);
            color: var(--teal);
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 24px;
            border: 1px solid rgba(59, 125, 122, 0.2);
        }

        .hero-badge i {
            font-size: 14px;
        }

        .hero-title {
            font-size: 68px;
            line-height: 1.1;
            margin-bottom: 24px;
            letter-spacing: -2px;
            font-weight: 400;
            font-family: var(--font-display);
        }

        .hero-title span {
            color: var(--teal);
            position: relative;
        }

        .hero-description {
            font-size: 20px;
            color: var(--ink-muted);
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.7;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            align-items: center;
            justify-content: center;
        }

        /* Image Display */
        .hero-image-container {
            position: relative;
            margin-top: 60px;
            perspective: 1000px;
        }

        .hero-main-img {
            width: 100%;
            border-radius: 24px;
            box-shadow: 0 40px 80px rgba(15, 23, 42, 0.15);
            border: 8px solid white;
            object-fit: cover;
            height: 500px;
        }

        .floating-card {
            position: absolute;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 25px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            z-index: 2;
            animation: float 5s ease-in-out infinite;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .card-1 {
            top: 15%;
            left: -8%;
            animation-delay: 0s;
        }

        .card-2 {
            bottom: 15%;
            right: -8%;
            animation-delay: 1.5s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* Logo Cloud */
        .logo-cloud {
            padding: 40px 0;
            border-bottom: 1px solid var(--border);
            background: var(--white);
        }

        .logo-cloud p {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--ink-muted);
            margin-bottom: 20px;
        }

        .trusted-stats {
            display: flex;
            justify-content: center;
            gap: 60px;
            flex-wrap: wrap;
        }

        .trusted-stat {
            text-align: center;
        }

        .trusted-stat h4 {
            font-size: 36px;
            margin-bottom: 5px;
            color: var(--ink);
            font-family: var(--font-display);
        }

        .trusted-stat span {
            color: var(--ink-muted);
            font-weight: 500;
            font-size: 15px;
        }

        /* Comparison Section */
        .comparison-section {
            background-color: var(--ink-faint);
            padding: 100px 0;
        }

        .comparison-table {
            background: var(--white);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
        }

        .comp-header {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            padding: 30px 40px;
            background: var(--ink);
            color: var(--white);
            font-weight: 700;
            font-size: 18px;
        }

        .comp-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            padding: 25px 40px;
            border-bottom: 1px solid var(--border);
            align-items: center;
            transition: background var(--transition);
        }

        .comp-row:hover {
            background: var(--ink-faint);
        }

        .comp-feature {
            font-weight: 700;
            color: var(--ink);
            font-size: 16px;
        }

        .comp-manual {
            color: var(--ink-muted);
            text-align: center;
            font-weight: 500;
        }

        .comp-timebuddy {
            color: var(--teal);
            text-align: center;
            font-weight: 800;
            background: var(--teal-light);
            padding: 10px;
            border-radius: 12px;
        }

        /* Features Section */
        .feature-block {
            padding: 80px 0;
            display: flex;
            align-items: center;
        }

        .feature-block.reverse {
            flex-direction: row-reverse;
        }

        .feature-content {
            padding: 0 60px;
        }

        .feature-tag {
            display: inline-block;
            color: var(--teal);
            font-weight: 800;
            background: var(--teal-light);
            padding: 6px 14px;
            border-radius: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .feature-content h2 {
            font-size: 42px;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin-top: 30px;
        }

        .feature-list li {
            position: relative;
            padding-left: 40px;
            margin-bottom: 20px;
            font-size: 16px;
            font-weight: 500;
            color: var(--ink);
        }

        .feature-list li i {
            position: absolute;
            left: 0;
            top: 2px;
            color: var(--teal);
            font-size: 20px;
        }

        /* Mockup Window */
        .mockup-window {
            background: white;
            border-radius: 24px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .mockup-header {
            background: var(--ink-faint);
            padding: 15px 20px;
            display: flex;
            gap: 8px;
            border-bottom: 1px solid var(--border);
        }

        .mockup-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .mockup-dot.r {
            background: #ff5f56;
        }

        .mockup-dot.y {
            background: #ffbd2e;
        }

        .mockup-dot.g {
            background: #27c93f;
        }

        /* Testimonials */
        .testimonial-section {
            background: var(--ink-faint);
        }

        .testimonial-card {
            background: var(--white);
            padding: 40px;
            border-radius: 24px;
            box-shadow: var(--shadow-card);
            margin-bottom: 30px;
            border: 1px solid var(--border);
            transition: transform var(--transition);
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lift);
        }

        .testi-stars {
            color: var(--gold);
            margin-bottom: 20px;
            font-size: 18px;
        }

        .testi-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 25px;
            border-top: 1px solid var(--border);
            padding-top: 20px;
        }

        .testi-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        .testi-text {
            font-size: 18px;
            color: var(--ink);
            line-height: 1.6;
            font-weight: 500;
        }

        /* FAQ */
        .faq-item {
            margin-bottom: 15px;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            background: var(--white);
            overflow: hidden;
        }

        .faq-question {
            padding: 25px 30px;
            cursor: pointer;
            font-weight: 700;
            font-size: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--ink);
        }

        .faq-question:hover {
            color: var(--teal);
        }

        .faq-answer {
            padding: 0 30px 25px;
            color: var(--ink-muted);
            font-size: 16px;
            line-height: 1.6;
            display: none;
        }

        /* CTA */
        .bottom-cta {
            background: linear-gradient(135deg, var(--teal) 0%, var(--teal-dark) 100%);
            padding: 100px 0;
            text-align: center;
            color: ivory;
            border-radius: 40px;
            margin: 100px 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 40px 80px rgba(59, 125, 122, 0.4);
        }

        .bottom-cta h2 {
            color: white;
            font-size: 56px;
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
        }

        .bottom-cta p {
            font-size: 22px;
            opacity: 0.9;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
            z-index: 2;
        }

        .bottom-cta .btn-premium {
            background: white;
            color: var(--ink) !important;
            font-size: 18px;
            position: relative;
            z-index: 2;
        }

        /* Decorative Patterns */
        .pattern-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.1) 2px, transparent 2px);
            background-size: 30px 30px;
            opacity: 0.5;
            z-index: 1;
        }

        @media (max-width: 991px) {
            .hero-title {
                font-size: 48px;
            }

            .feature-block,
            .feature-block.reverse {
                flex-direction: column;
                text-align: center;
                gap: 50px;
            }

            .feature-content {
                padding: 0;
            }

            .feature-list li {
                padding-left: 0;
            }

            .feature-list li i {
                position: static;
                margin-right: 10px;
            }

            .pricing-grid {
                grid-template-columns: 1fr;
            }

            .pricing-card.featured {
                transform: none;
            }

            .comp-header,
            .comp-row {
                grid-template-columns: 1fr 1fr;
            }

            .comp-manual {
                display: none;
            }

            .floating-card {
                display: none;
            }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container" data-aos="fade-up">
            <span class="hero-badge"><i class="fa fa-star"></i> The Premium Tech Stack for Service Providers</span>
            <h1 class="hero-title">Automate Your Booking.<br><span>Scale Your Business.</span></h1>
            <p class="hero-description">Stop managing appointments via messy DMs and calls. TimeBuddy gives you a
                professional digital storefront with automated scheduling, payments, and client management.</p>

            <div class="hero-buttons">
                <a href="<?= BASE_URL ?>/auth/registerProvider" class="btn-premium">Get Started for Free <i
                        class="fa fa-arrow-right"></i></a>
                <a href="#how-it-works" class="btn-outline-premium">See How it Works</a>
            </div>

            <div class="hero-image-container" data-aos="zoom-in" data-aos-delay="200">
                <div class="floating-card card-1">
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div
                            style="width:40px; height:40px; background:#e8f4f3; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#3b7d7a;">
                            <i class="fa fa-check-circle"></i>
                        </div>
                        <div style="text-align:left;">
                            <div style="font-weight:800; font-size:14px;">Appointment Confirmed</div>
                            <div style="font-size:11px; color:#6b7280;">New booking from Sarah J.</div>
                        </div>
                    </div>
                </div>

                <div class="floating-card card-2">
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div
                            style="width:40px; height:40px; background:#fff4e6; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#f59e0b;">
                            <i class="fa fa-credit-card"></i>
                        </div>
                        <div style="text-align:left;">
                            <div style="font-weight:800; font-size:14px;">Payment Received</div>
                            <div style="font-size:11px; color:#6b7280;">₹1,200.00 added to balance</div>
                        </div>
                    </div>
                </div>

                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80"
                    alt="TimeBuddy Dashboard" class="hero-main-img">
            </div>
            </div>
        </div>
    </section>

    <!-- Logo/Stats Cloud -->
    <section class="logo-cloud text-center">
        <div class="container">
            <p>Trusted by thriving professionals worldwide</p>
            <div class="trusted-stats">
                <div class="trusted-stat">
                    <h4>10k+</h4>
                    <span>Active Providers</span>
                </div>
                <div class="trusted-stat">
                    <h4>1.2M</h4>
                    <span>Appointments Booked</span>
                </div>
                <div class="trusted-stat">
                    <h4>$50M+</h4>
                    <span>Revenue Processed</span>
                </div>
                <div class="trusted-stat">
                    <h4>4.9/5</h4>
                    <span>Provider Rating</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Comparison -->
    <section class="comparison-section">
        <div class="container">
            <div class="text-center" style="margin-bottom: 60px;">
                <h2 style="font-size: 42px;">Why Ditch the Old Way?</h2>
                <p class="hero-description">Manual booking management is throttling your growth. See the difference.</p>
            </div>

            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="comparison-table">
                        <div class="comp-header">
                            <div>Operational Feature</div>
                            <div class="text-center" style="opacity: 0.7;">Without TimeBuddy</div>
                            <div class="text-center" style="color:#a7f3d0;">With TimeBuddy</div>
                        </div>
                        <div class="comp-row">
                            <div class="comp-feature">Booking Acceptance</div>
                            <div class="comp-manual"><i class="fa fa-times" style="color:var(--danger)"></i> Manual
                                texts & calls</div>
                            <div class="comp-timebuddy"><i class="fa fa-bolt"></i> 24/7 Auto-Booking</div>
                        </div>
                        <div class="comp-row">
                            <div class="comp-feature">Client Reminders</div>
                            <div class="comp-manual"><i class="fa fa-times" style="color:var(--danger)"></i> Hoping they
                                remember</div>
                            <div class="comp-timebuddy"><i class="fa fa-envelope"></i> Automated Emails</div>
                        </div>
                        <div class="comp-row">
                            <div class="comp-feature">Schedule Management</div>
                            <div class="comp-manual"><i class="fa fa-times" style="color:var(--danger)"></i> Messy paper
                                planners</div>
                            <div class="comp-timebuddy"><i class="fa fa-calendar-alt"></i> Smart Drag-drop UI</div>
                        </div>
                        <div class="comp-row">
                            <div class="comp-feature">Business Insights</div>
                            <div class="comp-manual"><i class="fa fa-times" style="color:var(--danger)"></i> Guessing
                                profitability</div>
                            <div class="comp-timebuddy"><i class="fa fa-chart-pie"></i> Real-time Analytics</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="section-padding" id="features">
        <div class="container">

            <!-- Feature 1 -->
            <div class="feature-block">
                <div class="col-md-6">
                    <div class="mockup-window">
                        <div class="mockup-header">
                            <div class="mockup-dot r"></div>
                            <div class="mockup-dot y"></div>
                            <div class="mockup-dot g"></div>
                        </div>
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Dashboard View" style="width:100%; display:block;">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-content">
                        <span class="feature-tag">Command Center</span>
                        <h2>A Dashboard Built for Total Control.</h2>
                        <p style="font-size:18px; color:var(--text-muted); margin-bottom: 30px;">Stop jumping between
                            multiple apps. Manage your services, track daily appointments, and analyze revenue trends
                            from one beautiful interface.</p>

                        <ul class="feature-list">
                            <li><i class="fa fa-check-circle"></i> Clean, distraction-free interface</li>
                            <li><i class="fa fa-check-circle"></i> Revenue and conversion tracking</li>
                            <li><i class="fa fa-check-circle"></i> Easy toggle for active/inactive services</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="feature-block reverse">
                <div class="col-md-6">
                    <div class="mockup-window">
                        <div class="mockup-header">
                            <div class="mockup-dot r"></div>
                            <div class="mockup-dot y"></div>
                            <div class="mockup-dot g"></div>
                        </div>
                        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Client Management" style="width:100%; display:block;">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-content">
                        <span class="feature-tag">Client Experience</span>
                        <h2>Deliver a Premium User Journey.</h2>
                        <p style="font-size:18px; color:var(--text-muted); margin-bottom: 30px;">Build a high-end brand
                            perception. From the moment they arrive on your booking page to the post-appointment review,
                            looking professional has never been easier.</p>

                        <ul class="feature-list">
                            <li><i class="fa fa-check-circle"></i> Frictionless one-click booking</li>
                            <li><i class="fa fa-check-circle"></i> Beautiful, customizable provider profiles</li>
                            <li><i class="fa fa-check-circle"></i> Automated review solicitation</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Testimonials -->
    <section class="section-padding testimonial-section">
        <div class="container">
            <div class="text-center" style="margin-bottom: 80px;">
                <span class="hero-badge">Wall of Love</span>
                <h2 style="font-size: 42px;">Don't Just Take Our Word For It.</h2>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testi-stars">
                            <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                class="fa fa-star"></i><i class="fa fa-star"></i>
                        </div>
                        <div class="testi-text">"I used to spend my evenings replying to Instagram DMs trying to
                            schedule clients. Now I just drop my TimeBuddy link. My revenue is up 40% because I don't
                            miss inquiries anymore."</div>
                        <div class="testi-header">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80"
                                class="testi-avatar" alt="User">
                            <div>
                                <span class="testi-name">Dr. Sarah Jenkins</span>
                                <span class="testi-meta">Private Therapist</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testi-stars">
                            <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                class="fa fa-star"></i><i class="fa fa-star"></i>
                        </div>
                        <div class="testi-text">"The dashboard is stunning. It makes me feel like I have a dedicated
                            reception team. The automated reminders alone have reduced my no-shows to zero."</div>
                        <div class="testi-header">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80"
                                class="testi-avatar" alt="User">
                            <div>
                                <span class="testi-name">Marcus Thorne</span>
                                <span class="testi-meta">Corporate Consultant</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testi-stars">
                            <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                class="fa fa-star"></i><i class="fa fa-star"></i>
                        </div>
                        <div class="testi-text">"I run a busy barber shop and keeping track of who is coming in was a
                            nightmare. TimeBuddy is so easy to use, even my older clients book online now without
                            issues."</div>
                        <div class="testi-header">
                            <div
                                style="width:50px; height:50px; border-radius:50%; background:var(--brand-primary); color:white; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:20px;">
                                D</div>
                            <div>
                                <span class="testi-name">David Reyes</span>
                                <span class="testi-meta">Premium Barber</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- FAQ -->
    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <span class="hero-badge">Support</span>
                    <h2 style="font-size: 42px; margin: 15px 0;">Questions?<br>We have answers.</h2>
                    <p class="hero-description" style="margin-left:0; max-width: 400px;">Everything you need to know
                        about the product and billing. For anything else, our support team is 24/7.</p>
                </div>
                <div class="col-md-7">
                    <div class="faq-item">
                        <div class="faq-question">How quickly can I start accepting bookings? <i
                                class="fa fa-chevron-down" style="font-size:14px;"></i></div>
                        <div class="faq-answer">Almost instantly. Once you register, verify your email, and create your
                            first service listing, your public profile is live and ready to accept bookings from
                            clients.</div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">Do you take a percentage of my sales? <i class="fa fa-chevron-down"
                                style="font-size:14px;"></i></div>
                        <div class="faq-answer">No. Unlike marketplace apps that steal your margins, we only charge a
                            flat monthly subscription. Your revenue is 100% yours to keep.</div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">What if a client needs to cancel or reschedule? <i
                                class="fa fa-chevron-down" style="font-size:14px;"></i></div>
                        <div class="faq-answer">Clients get a self-service link in their confirmation email. Depending
                            on your cancellation policy, they can reschedule themselves automatically, freeing you from
                            manual admin work.</div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">Is the platform secure? <i class="fa fa-chevron-down"
                                style="font-size:14px;"></i></div>
                        <div class="faq-answer">Yes, we use industry-standard encryption to protect your data and your
                            clients' data. We are fully compliant with modern data protection regulations.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom CTA -->
    <section>
        <div class="container">
            <div class="bottom-cta">
                <div class="pattern-bg"></div>
                <h2>Stop Admin Work. Start Growing.</h2>
                <p>Join thousands of high-end professionals leveraging TimeBuddy to scale their businesses.</p>
                <a href="<?= BASE_URL ?>/auth/registerProvider" class="btn-premium">Create Your Account in 2 Mins</a>
                <div style="margin-top: 20px; font-weight: 500; font-size: 14px; opacity: 0.8;">No credit card required
                    for Starter account.</div>
            </div>
        </div>
    </section>

    <?php include 'app/views/partials/footer.php'; ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        $(document).ready(function () {
            AOS.init({
                duration: 1000,
                once: true,
                offset: 100
            });

            // FAQ Toggle
            $('.faq-question').click(function () {
                const answer = $(this).next('.faq-answer');
                const icon = $(this).find('i');

                if (answer.is(':visible')) {
                    answer.slideUp(300);
                    icon.css('transform', 'rotate(0deg)');
                } else {
                    // Close all other
                    $('.faq-answer').slideUp(300);
                    $('.faq-question i').css('transform', 'rotate(0deg)');

                    // Open current
                    answer.slideDown(300);
                    icon.css('transform', 'rotate(180deg)');
                }
                icon.css('transition', 'transform 0.3s ease');
            });

            // Smooth scroll
            $('a[href^="#"]').on('click', function (event) {
                var target = $(this.getAttribute('href'));
                if (target.length) {
                    event.preventDefault();
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top - 80
                    }, 800);
                }
            });
        });
    </script>
</body>

</html>