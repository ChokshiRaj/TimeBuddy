<?php
$user_role = $_SESSION['role'] ?? 'guest';
$site_name = getSetting('site_name') ?: 'TimeBuddy';
?>
<footer class="sober-footer">
    <div class="container">
        <div class="footer-main">
            <div class="row">
                <!-- Column 1: Identity & Role Info -->
                <div class="col-lg-4 col-md-6 footer-brand-section">
                    <?php if ($user_role === 'admin'): ?>
                        <h3 class="footer-logo" style="color: #6366f1;">Admin Panel</h3>
                        <p class="footer-tagline">Global control center for <?= $site_name ?> infrastructure and system-wide
                            management.</p>
                        <div
                            style="display: flex; align-items: center; gap: 8px; color: #10b981; font-size: 13px; font-weight: 600; background: rgba(16, 185, 129, 0.1); padding: 8px 12px; border-radius: 8px; width: fit-content;">
                            <span class="system-pulse"></span>
                            System: Operational
                        </div>
                    <?php elseif ($user_role === 'provider'): ?>
                        <h3 class="footer-logo" style="color: #818cf8;">Partner Side</h3>
                        <p class="footer-tagline">Manage your professional business profile, services, and client
                            relationships with Ease.</p>
                        <a href="<?= url('/provider/profile') ?>"
                            style="color: #9ca3af; font-size: 13px; text-decoration: none;">
                            <i class="fa-solid fa-user-tie" style="margin-right: 5px;"></i> View Public Profile
                        </a>
                    <?php elseif ($user_role === 'customer'): ?>
                        <h3 class="footer-logo"><?= htmlspecialchars($site_name) ?></h3>
                        <p class="footer-tagline">Your personal dashboard for managing bookings and exploring premium
                            services.</p>
                    <?php else: ?>
                        <h3 class="footer-logo"><?= htmlspecialchars($site_name) ?></h3>
                        <p class="footer-tagline">Making appointment scheduling seamless and professional for everyone.</p>
                    <?php endif; ?>
                </div>

                <!-- Column 2: Role Specific Links -->
                <div class="col-lg-3 col-md-3 col-xs-6 footer-links-section">
                    <h5 class="footer-heading">
                        <?= ($user_role === 'admin' || $user_role === 'provider') ? 'Operations' : 'Discover' ?>
                    </h5>
                    <ul class="footer-links">
                        <?php if ($user_role === 'admin'): ?>
                            <li><a href="<?= url('/admin/dashboard') ?>">Dashboard</a></li>
                            <li><a href="<?= url('/admin/settings') ?>">Global Settings</a></li>
                            <li><a href="<?= url('/admin/categories') ?>">Categories</a></li>
                        <?php elseif ($user_role === 'provider'): ?>
                            <li><a href="<?= url('/provider/services') ?>">My Services</a></li>
                            <li><a href="<?= url('/provider/calendar') ?>">Booking Calendar</a></li>
                            <li><a href="<?= url('/provider/clients') ?>">Client Directory</a></li>
                        <?php else: ?>
                            <li><a href="<?= url('/') ?>">Home</a></li>
                            <li><a href="<?= url('/booking/browse') ?>">Explore Services</a></li>
                            <li><a href="<?= url('/auth/registerProvider') ?>">Join as Provider</a></li>
                            <li><a href="<?= url('/customer/bookings') ?>">My Bookings</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Column 3: Support & Legal -->
                <div class="col-lg-3 col-md-3 col-xs-6 footer-links-section">
                    <h5 class="footer-heading">Account & Help</h5>
                    <ul class="footer-links">
                        <?php if ($user_role === 'admin'): ?>
                             <li><a href="<?= url('/support/admin') ?>">Support Inbox</a></li>
                        <?php elseif ($user_role === 'provider'): ?>
                            <li><a href="<?= url('/support') ?>">Contact Support</a></li>
                            <li><a href="<?= url('/provider/reviews') ?>">Client Reviews</a></li>
                            <li><a href="<?= url('/provider/settings') ?>">Business Rules</a></li>
                        <?php else: ?>
                            <li><a href="<?= url('/support') ?>">Contact Support</a></li>
                            <li><a href="<?= url('/auth/login') ?>">Login Area</a></li>
                        <?php endif; ?>
                        <li><a href="<?= url('/home/terms') ?>">Terms of Use</a></li>
                        <li><a href="<?= url('/home/cookies') ?>">Cookie Policy</a></li>
                        <li><a href="<?= url('/home/about') ?>">About Us</a></li>
                    </ul>
                </div>

                <!-- Column 4: Social & Contact -->
                <div class="col-lg-2 col-md-12 footer-social-section">
                    <h5 class="footer-heading">Stay Connected</h5>
                    <div class="social-links-v2">
                        <?php
                        $socials = [
                            'facebook' => ['icon' => 'fa-brands fa-facebook-f', 'url' => getSetting('social_facebook')],
                            'instagram' => ['icon' => 'fa-brands fa-instagram', 'url' => getSetting('social_instagram')],
                            'twitter' => ['icon' => 'fa-brands fa-x-twitter', 'url' => getSetting('social_twitter')]
                        ];
                        foreach ($socials as $key => $s):
                            if ($s['url']): ?>
                                <a href="<?= $s['url'] ?>" class="social-icon-box" title="<?= ucfirst($key) ?>">
                                    <i class="<?= $s['icon'] ?>"></i>
                                </a>
                            <?php endif; endforeach; ?>
                    </div>
                    <?php if ($email = getSetting('contact_email')): ?>
                        <a href="mailto:<?= $email ?>"
                            style="margin-top: 20px; display: block; font-size: 13px; color: #9ca3af; text-decoration: none;">
                            <i class="fa-solid fa-envelope" style="margin-right: 8px; color: #6366f1;"></i>
                            <?= htmlspecialchars($email) ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="bottom-container">
                &copy; <?= date('Y') ?> <span style="color: #3b7d7a; font-weight: 700;">TimeBuddy</span>. All rights
                reserved.
            </div>
            <!--<div class="bottom-links">
                    <span>Designed and developed by</span>
                    <span class="divider"></span>
                    <span style="color: #ffffff; font-weight: 600; letter-spacing: 0.02em;">LUOKS STUDIOS</span>
                </div>-->
        </div>
    </div>
</footer>




<style>
    .system-pulse {
        width: 8px;
        height: 8px;
        background: #3b7d7a;
        border-radius: 50%;
        display: inline-block;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(59, 125, 122, 0.7);
        }

        70% {
            box-shadow: 0 0 0 10px rgba(59, 125, 122, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(59, 125, 122, 0);
        }
    }

    .sober-footer {
        background-color: #1a1a1a;
        /* Rich Black */
        color: #f3f4f6;
        padding: 60px 0 30px;
        font-family: 'Inter', sans-serif;
        margin-top: 60px;
        border-top: 1px solid #2d2d2d;
    }

    .footer-main {
        padding-bottom: 40px;
    }

    .footer-logo {
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 15px 0;
        color: #ffffff;
        letter-spacing: -0.01em;
    }

    .footer-tagline {
        color: #9ca3af;
        font-size: 14px;
        line-height: 1.5;
        margin-bottom: 25px;
        max-width: 280px;
    }

    .contact-card {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #9ca3af;
        text-decoration: none !important;
        font-size: 13px;
        transition: color 0.2s ease;
    }

    .contact-item i {
        color: #6366f1;
        width: 14px;
    }

    .contact-item:hover {
        color: #ffffff;
    }

    .footer-heading {
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 20px;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 12px;
    }

    .footer-links li a {
        color: #9ca3af;
        text-decoration: none !important;
        font-size: 14px;
        transition: color 0.2s ease;
    }

    .footer-links li a:hover {
        color: #ffffff;
    }

    .social-links-v2 {
        display: flex;
        gap: 12px;
    }

    .social-icon-box {
        width: 36px;
        height: 36px;
        background: #1f2937;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
        font-size: 14px;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }

    .social-icon-box:hover {
        background: #3b7d7a;
        color: #fff;
        transform: translateY(-2px);
    }

    .footer-bottom {
        border-top: 1px solid #1f2937;
        padding-top: 25px;
    }

    .bottom-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .copyright,
    .bottom-links {
        color: #6b7280;
        font-size: 13px;
    }

    .bottom-links {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .divider {
        width: 3px;
        height: 3px;
        background: #374151;
        border-radius: 50%;
    }

    @media (max-width: 991px) {

        .footer-brand-section,
        .footer-links-section {
            margin-bottom: 35px;
        }
    }

    @media (max-width: 575px) {
        .bottom-container {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<?php
/*
use LuoksStudios\Translate\Widget;
Widget::inject(['defaultLang' => 'hi']);*/
?>