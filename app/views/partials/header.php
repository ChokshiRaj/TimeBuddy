<?php
$site_name = function_exists('getSetting') ? getSetting('site_name') : 'TimeBuddy';
$user_role = $_SESSION['role'] ?? 'guest';
$user_id = $_SESSION['user_id'] ?? null;
$current_uri = $_SERVER['REQUEST_URI'];

$unread_notifications = [];
$unread_count = 0;
$current_user = null;

if ($user_id) {
    require_once 'app/models/User.php';
    $userModel = new User();
    $current_user = $userModel->getUserById($user_id);

    require_once 'app/models/Notification.php';
    $notif_model = new Notification();
    $unread_notifications = $notif_model->getUnread($user_id);
    $unread_count = count($unread_notifications);
}

function isActive($uri)
{
    global $current_uri;
    if ($uri === '/' && ($current_uri === BASE_URL . '/' || $current_uri === '/'))
        return 'active';
    return (strpos($current_uri, $uri) !== false) ? 'active' : '';
}

$dotColors = [
    'success' => '#10b981',
    'danger' => '#ef4444',
    'booking' => '#f59e0b',
    'info' => '#4f46e5',
];
?>

<!-- ===================== FONTS & ICONS ===================== -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="manifest" href="<?= BASE_URL ?>/manifest.json">

<!-- ===================== NAVBAR ===================== -->
<nav class="tb-navbar">
    <div class="tb-navbar__inner">

        <!-- ── BRAND ── -->
        <a class="tb-navbar__brand" href="<?= BASE_URL ?>/">
            <?php if ($logo = getSetting('site_logo')): ?>
                <img src="<?= $logo ?>" alt="<?= htmlspecialchars($site_name) ?>" class="tb-brand__logo">
            <?php endif; ?>
            <div class="tb-brand__text">
                <span class="tb-brand__name"><?= htmlspecialchars($site_name) ?></span>
                <small class="tb-brand__tagline">Book an appointment</small>
            </div>
        </a>

        <!-- ── DESKTOP NAV ── -->
        <ul class="tb-nav tb-nav--desktop">

            <?php if ($user_role == 'customer' || $user_role == 'guest'): ?>
                <li class="tb-nav__item <?= isActive('/') && !isActive('/auth') ? 'active' : '' ?>">
                    <a href="<?= BASE_URL ?>/">Home</a>
                </li>
                <li class="tb-nav__item <?= isActive('/booking/browse') ?>">
                    <a href="<?= BASE_URL ?>/booking/browse">Explore</a>
                </li>
            <?php endif; ?>

            <?php if ($user_role == 'admin'): ?>
                <li class="tb-nav__item <?= isActive('/') ? 'active' : '' ?>"><a href="<?= BASE_URL ?>/">Home</a></li>
                <li class="tb-nav__item <?= isActive('/admin/dashboard') ?>">
                    <a href="<?= BASE_URL ?>/admin/dashboard"><i class="fa fa-dashboard"></i> Dashboard</a>
                </li>
                <li
                    class="tb-nav__item tb-nav__item--dropdown <?= (isActive('/admin/payments') || isActive('/admin/advancePaymentOptions')) ? 'active' : '' ?>">
                    <a href="#" class="tb-nav__dropdown-toggle">
                        <i class="fa fa-credit-card"></i> Payments <i class="fa fa-caret-down tb-caret"></i>
                    </a>
                    <ul class="tb-dropdown">
                        <li><a href="<?= BASE_URL ?>/admin/advancePaymentOptions">Advance Payments</a></li>
                        <li><a href="<?= BASE_URL ?>/admin/payments">Payments Ledger</a></li>
                    </ul>
                </li>
                <li
                    class="tb-nav__item tb-nav__item--dropdown <?= (isActive('/admin/categories') || isActive('/admin/services') || isActive('/admin/providers') || isActive('/admin/users')) ? 'active' : '' ?>">
                    <a href="#" class="tb-nav__dropdown-toggle">
                        <i class="fa fa-cogs"></i> Manage <i class="fa fa-caret-down tb-caret"></i>
                    </a>
                    <ul class="tb-dropdown">
                        <li><a href="<?= BASE_URL ?>/admin/categories">Categories</a></li>
                        <li><a href="<?= BASE_URL ?>/admin/services">Services</a></li>
                        <li><a href="<?= BASE_URL ?>/admin/providers">Providers</a></li>
                        <li><a href="<?= BASE_URL ?>/admin/users">Users</a></li>
                    </ul>
                </li>
                <li class="tb-nav__item <?= isActive('/admin/settings') ?>">
                    <a href="<?= BASE_URL ?>/admin/settings"><i class="fa fa-sliders"></i> Settings</a>
                </li>
                <li class="tb-nav__item <?= isActive('/support/admin') ?>">
                    <a href="<?= BASE_URL ?>/support/admin"><i class="fa fa-envelope"></i> Support</a>
                </li>

            <?php elseif ($user_role == 'provider'): ?>
                <li class="tb-nav__item <?= isActive('/provider/dashboard') ?>">
                    <a href="<?= BASE_URL ?>/provider/dashboard"><i class="fa-solid fa-gauge"></i> Dashboard</a>
                </li>
                <li class="tb-nav__item <?= isActive('/provider/calendar') ?>">
                    <a href="<?= BASE_URL ?>/provider/calendar"><i class="fa fa-calendar"></i> Calendar</a>
                </li>
                <li class="tb-nav__item <?= isActive('/provider/mySchedule') ?>">
                    <a href="<?= BASE_URL ?>/provider/mySchedule"><i class="fa-regular fa-clock"></i> My Schedule</a>
                </li>
                <li class="tb-nav__item <?= isActive('/provider/services') ?>">
                    <a href="<?= BASE_URL ?>/provider/services"><i class="fa-solid fa-list-ul"></i> My Services</a>
                </li>
                <li class="tb-nav__item <?= isActive('/provider/clients') ?>">
                    <a href="<?= BASE_URL ?>/provider/clients"><i class="fa-solid fa-address-book"></i> Clients</a>
                </li>
                <li class="tb-nav__item <?= isActive('/provider/profile') ?>">
                    <a href="<?= BASE_URL ?>/provider/profile" class="tb-profile-link">
                        <?php if (!empty($current_user['avatar'])): ?>
                            <img src="<?= BASE_URL . '/' . $current_user['avatar'] ?>" class="tb-nav-avatar" alt="Profile">
                        <?php else: ?>
                            <i class="fa fa-user-circle"></i>
                        <?php endif; ?>
                        Profile
                    </a>
                </li>


            <?php elseif ($user_role == 'customer'): ?>
                <li class="tb-nav__item <?= isActive('/customer/bookings') ?>">
                    <a href="<?= BASE_URL ?>/customer/bookings"><i class="fa-regular fa-calendar-check"></i> My Bookings</a>
                </li>
                <li class="tb-nav__item <?= isActive('/customer/profile') ?>">
                    <a href="<?= BASE_URL ?>/customer/profile" class="tb-profile-link">
                        <?php if (!empty($current_user['avatar'])): ?>
                            <img src="<?= BASE_URL . '/' . $current_user['avatar'] ?>" class="tb-nav-avatar" alt="Profile">
                        <?php else: ?>
                            <i class="fa fa-user-circle"></i>
                        <?php endif; ?>
                        Profile
                    </a>
                </li>

            <?php else: ?>
                <li class="tb-nav__item"><a href="<?= BASE_URL ?>/auth/login">Login</a></li>
                <li class="tb-nav__item"><a href="<?= BASE_URL ?>/home/joinAsProvider" class="tb-btn-join">Join Now</a></li>
            <?php endif; ?>

            <?php if ($user_role !== 'guest'): ?>
                <!-- Desktop Notification Bell -->
                <li class="tb-nav__item tb-nav__item--dropdown tb-notif-dropdown" id="desktop-notif-wrapper">
                    <a href="#" class="tb-nav__dropdown-toggle tb-notif-toggle" id="desktop-bell">
                        <i class="fa-solid fa-bell"></i>
                        <?php if ($unread_count > 0): ?>
                            <span class="tb-badge" id="desktop-badge"><?= $unread_count ?></span>
                        <?php else: ?>
                            <span class="tb-badge tb-badge--hidden" id="desktop-badge"></span>
                        <?php endif; ?>
                    </a>
                    <!-- Desktop Notification Dropdown -->
                    <div class="tb-notif-panel tb-notif-panel--desktop" id="desktop-notif-panel">
                        <div class="tb-notif-panel__header">
                            <span>Notifications</span>
                            <span class="tb-notif-count-label" id="desktop-count-label">
                                <?php if ($unread_count > 0): ?><span class="tb-pill"><?= $unread_count ?>
                                        New</span><?php endif; ?>
                            </span>
                        </div>
                        <div class="tb-notif-panel__list" id="desktop-notif-list">
                            <?php if (empty($unread_notifications)): ?>
                                <div class="tb-notif-empty">
                                    <i class="fa fa-inbox"></i>
                                    <p>No new notifications</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($unread_notifications as $notif):
                                    $notif_link = $notif['link'] ?: '#';
                                    if ($notif_link !== '#' && strpos($notif_link, 'http') === false) {
                                        $notif_link = url($notif_link);
                                    }
                                    $dotColor = $dotColors[$notif['type'] ?? 'info'] ?? '#4f46e5';
                                    ?>
                                    <a href="#" class="tb-notif-item" data-id="<?= $notif['id'] ?>"
                                        data-href="<?= htmlspecialchars($notif_link) ?>">
                                        <span class="tb-notif-dot" style="background:<?= $dotColor ?>"></span>
                                        <div class="tb-notif-body">
                                            <div class="tb-notif-title"><?= htmlspecialchars($notif['title']) ?></div>
                                            <div class="tb-notif-msg"><?= htmlspecialchars($notif['message']) ?></div>
                                            <div class="tb-notif-time"><?= date('h:i A', strtotime($notif['created_at'])) ?></div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <div class="tb-notif-panel__footer">
                            <a href="#" class="tb-mark-all-read" id="desktop-mark-all">Mark All as Read</a>
                        </div>
                    </div>
                </li>

                <li class="tb-nav__item">
                    <a href="<?= BASE_URL ?>/auth/logout" class="tb-logout-link">
                        <i class="fa fa-sign-out"></i> Logout
                    </a>
                </li>
            <?php endif; ?>
        </ul>

        <!-- ── MOBILE RIGHT CONTROLS (Bell + Hamburger) — OUTSIDE menu ── -->
        <div class="tb-mobile-controls">
            <?php if ($user_role !== 'guest'): ?>
                <!-- Mobile Bell — taps to show/hide mobile panel -->
                <button class="tb-mobile-bell" id="mobile-bell-btn" aria-label="Notifications">
                    <i class="fa-solid fa-bell"></i>
                    <?php if ($unread_count > 0): ?>
                        <span class="tb-badge" id="mobile-badge"><?= $unread_count ?></span>
                    <?php else: ?>
                        <span class="tb-badge tb-badge--hidden" id="mobile-badge"></span>
                    <?php endif; ?>
                </button>
            <?php endif; ?>

            <!-- Hamburger -->
            <button class="tb-hamburger" id="hamburger-btn" aria-label="Toggle menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>

    <!-- ── MOBILE MENU (slides down) ── -->
    <div class="tb-mobile-menu" id="mobile-menu">
        <ul class="tb-nav tb-nav--mobile">

            <?php if ($user_role == 'customer' || $user_role == 'guest'): ?>
                <li><a href="<?= BASE_URL ?>/" class="<?= isActive('/') && !isActive('/auth') ? 'active' : '' ?>"><i
                            class="fa fa-home"></i> Home</a></li>
                <li><a href="<?= BASE_URL ?>/booking/browse" class="<?= isActive('/booking/browse') ?>"><i
                            class="fa fa-compass"></i> Explore</a></li>
            <?php endif; ?>

            <?php if ($user_role == 'admin'): ?>
                <li><a href="<?= BASE_URL ?>/"><i class="fa fa-home"></i> Home</a></li>
                <li><a href="<?= BASE_URL ?>/admin/dashboard" class="<?= isActive('/admin/dashboard') ?>"><i
                            class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li><a href="<?= BASE_URL ?>/admin/advancePaymentOptions"
                        class="<?= isActive('/admin/advancePaymentOptions') ?>"><i class="fa fa-credit-card"></i> Advance
                        Payments</a></li>
                <li><a href="<?= BASE_URL ?>/admin/payments" class="<?= isActive('/admin/payments') ?>"><i
                            class="fa fa-credit-card"></i> Payments</a></li>
                <li><a href="<?= BASE_URL ?>/admin/categories" class="<?= isActive('/admin/categories') ?>"><i
                            class="fa fa-tags"></i> Categories</a></li>
                <li><a href="<?= BASE_URL ?>/admin/services" class="<?= isActive('/admin/services') ?>"><i
                            class="fa fa-cogs"></i> Services</a></li>
                <li><a href="<?= BASE_URL ?>/admin/providers" class="<?= isActive('/admin/providers') ?>"><i
                            class="fa fa-briefcase"></i> Providers</a></li>
                <li><a href="<?= BASE_URL ?>/admin/users" class="<?= isActive('/admin/users') ?>"><i
                            class="fa fa-users"></i> Users</a></li>
                <li><a href="<?= BASE_URL ?>/admin/settings" class="<?= isActive('/admin/settings') ?>"><i
                            class="fa fa-sliders"></i> Settings</a></li>
                <li><a href="<?= BASE_URL ?>/support/admin" class="<?= isActive('/support/admin') ?>"><i
                            class="fa fa-envelope"></i> Support</a></li>

            <?php elseif ($user_role == 'provider'): ?>
                <li><a href="<?= BASE_URL ?>/provider/dashboard" class="<?= isActive('/provider/dashboard') ?>"><i
                            class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li><a href="<?= BASE_URL ?>/provider/calendar" class="<?= isActive('/provider/calendar') ?>"><i
                            class="fa fa-calendar"></i> Calendar</a></li>
                <li><a href="<?= BASE_URL ?>/provider/mySchedule" class="<?= isActive('/provider/mySchedule') ?>"><i
                            class="fa-regular fa-clock"></i> My Schedule</a></li>
                <li><a href="<?= BASE_URL ?>/provider/services" class="<?= isActive('/provider/services') ?>"><i
                            class="fa-solid fa-list-ul"></i> My Services</a></li>
                <li><a href="<?= BASE_URL ?>/provider/clients" class="<?= isActive('/provider/clients') ?>"><i
                            class="fa-solid fa-address-book"></i> Clients</a></li>
                <li>
                    <a href="<?= BASE_URL ?>/provider/profile" class="<?= isActive('/provider/profile') ?>">
                        <?php if (!empty($current_user['avatar'])): ?>
                            <img src="<?= BASE_URL . '/' . $current_user['avatar'] ?>" class="tb-nav-avatar" alt="Profile">
                        <?php else: ?>
                            <i class="fa fa-user-circle"></i>
                        <?php endif; ?>
                        Profile
                    </a>
                </li>


            <?php elseif ($user_role == 'customer'): ?>
                <li><a href="<?= BASE_URL ?>/customer/bookings" class="<?= isActive('/customer/bookings') ?>"><i
                            class="fa-regular fa-calendar-check"></i> My Bookings</a></li>
                <li>
                    <a href="<?= BASE_URL ?>/customer/profile" class="<?= isActive('/customer/profile') ?>">
                        <?php if (!empty($current_user['avatar'])): ?>
                            <img src="<?= BASE_URL . '/' . $current_user['avatar'] ?>" class="tb-nav-avatar" alt="Profile">
                        <?php else: ?>
                            <i class="fa fa-user-circle"></i>
                        <?php endif; ?>
                        Profile
                    </a>
                </li>

            <?php else: ?>
                <li><a href="<?= BASE_URL ?>/auth/login"><i class="fa fa-sign-in"></i> Login</a></li>
                <li><a href="<?= BASE_URL ?>/home/joinAsProvider"><i class="fa fa-star"></i> Join Now</a></li>
            <?php endif; ?>

            <?php if ($user_role !== 'guest'): ?>
                <li class="tb-mobile-logout">
                    <a href="<?= BASE_URL ?>/auth/logout"><i class="fa fa-sign-out"></i> Logout</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- ── MOBILE NOTIFICATION PANEL (slides from top, separate from menu) ── -->
    <?php if ($user_role !== 'guest'): ?>
        <div class="tb-mobile-notif-panel" id="mobile-notif-panel">
            <div class="tb-notif-panel__header">
                <span>Notifications</span>
                <span class="tb-notif-count-label" id="mobile-count-label">
                    <?php if ($unread_count > 0): ?><span class="tb-pill"><?= $unread_count ?> New</span><?php endif; ?>
                </span>
            </div>
            <div class="tb-notif-panel__list" id="mobile-notif-list">
                <?php if (empty($unread_notifications)): ?>
                    <div class="tb-notif-empty">
                        <i class="fa fa-inbox"></i>
                        <p>No new notifications</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($unread_notifications as $notif):
                        $notif_link = $notif['link'] ?: '#';
                        if ($notif_link !== '#' && strpos($notif_link, 'http') === false) {
                            $notif_link = url($notif_link);
                        }
                        $dotColor = $dotColors[$notif['type'] ?? 'info'] ?? '#4f46e5';
                        ?>
                        <a href="#" class="tb-notif-item" data-id="<?= $notif['id'] ?>"
                            data-href="<?= htmlspecialchars($notif_link) ?>">
                            <span class="tb-notif-dot" style="background:<?= $dotColor ?>"></span>
                            <div class="tb-notif-body">
                                <div class="tb-notif-title"><?= htmlspecialchars($notif['title']) ?></div>
                                <div class="tb-notif-msg"><?= htmlspecialchars($notif['message']) ?></div>
                                <div class="tb-notif-time"><?= date('h:i A', strtotime($notif['created_at'])) ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="tb-notif-panel__footer">
                <a href="#" class="tb-mark-all-read" id="mobile-mark-all">Mark All as Read</a>
            </div>
        </div>
    <?php endif; ?>
</nav>

<!-- Overlay for closing panels -->
<div class="tb-overlay" id="tb-overlay"></div>

<!-- Toast Container -->
<div id="toast-container"></div>

<?php if (function_exists('getSetting') && getSetting('cookie_notice_enabled') === 'on'): ?>
    <div id="cookie-notice" style="display: none;">
        <div class="cookie-notice__text">
            <?= htmlspecialchars_decode(getSetting('cookie_notice_content')) ?>
<<<<<<< HEAD
            <a href="<?= BASE_URL ?>/home/cookies" style="color: var(--nav-active); text-decoration: underline; margin-left:8px; font-weight:600;">Read Policy</a>
=======
            <a href="<?= BASE_URL ?>/home/cookies"
                style="color: var(--nav-active); text-decoration: underline; margin-left:8px; font-weight:600;">Read
                Policy</a>
>>>>>>> bdc669a8a5c332763ddbfa28175760f80e9763a1
        </div>
        <button id="accept-cookie-btn" class="cookie-notice__btn">Accept</button>
    </div>
<?php endif; ?>

<!-- ===================== STYLES ===================== -->
<style>
    /* ─── CSS Variables ─── */
    :root {
        --nav-h: 65px;
        --nav-bg: #0a0a0a;
        --nav-border: rgba(255, 255, 255, 0.08);
        --nav-text: #c8ccd4;
        --nav-text-hover: #ffffff;
        --nav-active: #3b7d7a;
        --nav-accent: #3b7d7a;
        --dropdown-bg: #111317;
        --dropdown-border: rgba(255, 255, 255, 0.07);
        --badge-bg: #ef4444;
        --panel-bg: #13151a;
        --panel-header-bg: #1a1d24;
        --mobile-menu-bg: #0d0f13;
        --radius: 12px;
        --transition: 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        --primary: #1a1a1a;
        --secondary: #3b7d7a;
        --accent: #f59e0b;
        --bg-light: #f8fafc;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --card-bg: #ffffff;
    }

    /* ─── Global Bootstrap Neutralizer for tb-navbar ─── */
    .tb-navbar *,
    .tb-navbar *::before,
    .tb-navbar *::after {
        box-sizing: border-box;
    }

    /* Kill any Bootstrap floats inside our navbar */
    .tb-navbar .tb-navbar__inner>* {
        float: none !important;
    }

    /* ─── Reset / Body ─── */
    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    body {
        background: var(--bg-light);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        padding-top: var(--nav-h) !important;
        color: var(--text-main);
        margin: 0;
    }

    /* ─── Navbar Shell ─── */
    .tb-navbar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        height: var(--nav-h) !important;
        width: 100% !important;
        background: var(--nav-bg) !important;
        border-bottom: 1px solid var(--nav-border) !important;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.35) !important;
        z-index: 2000 !important;
        overflow: visible !important;
        margin: 0 !important;
        padding: 0 !important;
        border-radius: 0 !important;
        /* Override any Bootstrap navbar styles */
        min-height: var(--nav-h) !important;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
    }

    .tb-navbar__inner {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        justify-content: flex-start !important;
        height: var(--nav-h) !important;
        width: 100% !important;
        padding: 0 24px !important;
        margin: 0 !important;
        box-sizing: border-box !important;
        gap: 0 !important;
        float: none !important;
    }

    /* ─── Brand ─── */
    .tb-navbar__brand {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        gap: 12px !important;
        text-decoration: none !important;
        flex-shrink: 0 !important;
        margin-right: 32px !important;
        float: none !important;
        padding: 0 !important;
        height: var(--nav-h) !important;
        line-height: normal !important;
    }

    .tb-brand__logo {
        height: 32px;
        width: auto;
        object-fit: contain;
    }

    .tb-brand__text {
        display: flex;
        flex-direction: column;
        line-height: 1;
    }

    .tb-brand__name {
        font-weight: 800;
        font-size: 17px;
        color: #ffffff;
        letter-spacing: -0.03em;
    }

    .tb-brand__tagline {
        font-size: 10px;
        font-weight: 500;
        color: #7a7f8a;
        letter-spacing: 0.04em;
        margin-top: 3px;
    }

    /* ─── Desktop Nav List ─── */
    .tb-nav {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .tb-nav--desktop {
        display: flex;
        align-items: center;
        gap: 2px;
        margin-left: auto;
    }

    .tb-nav__item>a,
    .tb-nav__item>.tb-nav__dropdown-toggle {
        display: flex;
        align-items: center;
        gap: 7px;
        height: var(--nav-h);
        padding: 0 15px;
        color: var(--nav-text);
        font-weight: 500;
        font-size: 13.5px;
        text-decoration: none;
        white-space: nowrap;
        position: relative;
        transition: color var(--transition), background var(--transition);
        cursor: pointer;
        background: none;
        border: none;
    }

    .tb-nav__item>a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 2px;
        background: var(--nav-accent);
        border-radius: 2px 2px 0 0;
        transition: width var(--transition);
    }

    .tb-nav__item>a:hover::after,
    .tb-nav__item.active>a::after {
        width: calc(100% - 20px);
    }

    .tb-nav__item>a:hover,
    .tb-nav__item.active>a,
    .tb-nav__item>.tb-nav__dropdown-toggle:hover {
        color: var(--nav-text-hover);
        background: rgba(255, 255, 255, 0.05);
    }

    .tb-nav__item.active>a {
        color: var(--nav-accent);
    }

    /* Caret */
    .tb-caret {
        font-size: 10px;
        opacity: 0.6;
        margin-left: 2px;
        transition: transform var(--transition);
    }

    .tb-nav__item--dropdown:hover .tb-caret {
        transform: rotate(180deg);
    }

    /* ─── Desktop Dropdown ─── */
    .tb-nav__item--dropdown {
        position: relative;
    }

    .tb-dropdown {
        display: none;
        position: absolute;
        top: calc(var(--nav-h) - 2px);
        left: 0;
        min-width: 190px;
        background: var(--dropdown-bg);
        border: 1px solid var(--dropdown-border);
        border-top: 2px solid var(--nav-accent);
        border-radius: 0 0 var(--radius) var(--radius);
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.45);
        list-style: none;
        padding: 6px 0;
        z-index: 100;
    }

    .tb-nav__item--dropdown:hover .tb-dropdown {
        display: block;
        animation: fadeDropDown 0.18s ease;
    }

    @keyframes fadeDropDown {
        from {
            opacity: 0;
            transform: translateY(-6px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .tb-dropdown li a {
        display: block;
        padding: 11px 20px;
        color: #c0c4ce;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: background var(--transition), color var(--transition);
        border-bottom: 1px solid var(--dropdown-border);
    }

    .tb-dropdown li:last-child a {
        border-bottom: none;
    }

    .tb-dropdown li a:hover {
        background: rgba(255, 255, 255, 0.07);
        color: #ffffff;
    }

    /* ─── Profile link / avatar ─── */
    .tb-profile-link {
        display: flex !important;
        align-items: center;
        gap: 8px;
    }

    .tb-nav-avatar {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        object-fit: cover;
        border: 1.5px solid rgba(255, 255, 255, 0.2);
        flex-shrink: 0;
    }

    /* ─── Join Now button ─── */
    .tb-btn-join {
        background: var(--nav-accent) !important;
        color: #fff !important;
        border-radius: 8px !important;
        padding: 8px 18px !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        height: auto !important;
        margin-left: 6px;
        transition: background var(--transition), transform var(--transition) !important;
    }

    .tb-btn-join:hover {
        background: #2d615e !important;
        transform: translateY(-1px);
    }

    .tb-btn-join::after {
        display: none !important;
    }

    /* ─── Logout link ─── */
    .tb-logout-link {
        color: #ff6b6b !important;
        font-weight: 700 !important;
    }

    .tb-logout-link:hover {
        background: rgba(255, 107, 107, 0.08) !important;
        color: #ff8080 !important;
    }

    /* ─── Badge ─── */
    .tb-badge {
        position: absolute;
        top: 14px;
        right: 6px;
        background: var(--badge-bg);
        color: #fff;
        font-size: 9px;
        font-weight: 800;
        min-width: 17px;
        height: 17px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 3px;
        border: 2px solid var(--nav-bg);
        line-height: 1;
        pointer-events: none;
        transition: transform 0.2s;
    }

    .tb-badge--hidden {
        display: none;
    }

    /* ─── Notification Bell (desktop, inside nav) ─── */
    .tb-notif-dropdown {
        position: relative;
    }

    .tb-notif-toggle {
        position: relative;
    }

    .tb-notif-toggle i {
        font-size: 17px;
    }

    /* ─── Notification Panel (shared styles) ─── */
    .tb-notif-panel {
        background: #fff;
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.18);
    }

    .tb-notif-panel--desktop {
        display: none;
        position: absolute;
        top: calc(var(--nav-h) - 2px);
        right: 0;
        width: 340px;
        border-top: 2px solid var(--nav-accent);
        border-radius: 0 0 var(--radius) var(--radius);
        z-index: 200;
        animation: fadeDropDown 0.18s ease;
    }

    .tb-notif-dropdown:hover .tb-notif-panel--desktop {
        display: block;
    }

    .tb-notif-panel__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        background: #f8fafc;
        border-bottom: 1px solid #e8ecf0;
        font-weight: 700;
        font-size: 13px;
        color: #1e293b;
    }

    .tb-pill {
        background: var(--nav-accent);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 20px;
    }

    .tb-notif-panel__list {
        max-height: 340px;
        overflow-y: auto;
        scrollbar-width: thin;
    }

    .tb-notif-panel__list::-webkit-scrollbar {
        width: 4px;
    }

    .tb-notif-panel__list::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .tb-notif-panel__list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .tb-notif-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 18px;
        text-decoration: none;
        border-bottom: 1px solid #f1f5f9;
        transition: background var(--transition);
        cursor: pointer;
        background: #fff;
    }

    .tb-notif-item:hover {
        background: #f8fafc;
    }

    .tb-notif-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
        margin-top: 5px;
    }

    .tb-notif-body {
        flex: 1;
    }

    .tb-notif-title {
        font-weight: 700;
        font-size: 13px;
        color: #1e293b;
        margin-bottom: 3px;
    }

    .tb-notif-msg {
        font-size: 12px;
        color: #64748b;
        line-height: 1.45;
    }

    .tb-notif-time {
        font-size: 10px;
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        margin-top: 6px;
        letter-spacing: 0.04em;
    }

    .tb-notif-empty {
        padding: 36px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .tb-notif-empty i {
        font-size: 28px;
        display: block;
        margin-bottom: 10px;
        opacity: 0.45;
    }

    .tb-notif-empty p {
        margin: 0;
        font-size: 13px;
    }

    .tb-notif-panel__footer {
        padding: 12px;
        text-align: center;
        background: #f8fafc;
        border-top: 1px solid #e8ecf0;
    }

    .tb-mark-all-read {
        font-size: 11px;
        font-weight: 700;
        color: var(--nav-accent);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        text-decoration: none;
    }

    .tb-mark-all-read:hover {
        color: #2d615e;
    }

    /* ─── Mobile Controls (Bell + Hamburger) ─── */
    .tb-mobile-controls {
        display: none;
        /* hidden on desktop */
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        gap: 8px !important;
        margin-left: auto !important;
        float: none !important;
        padding: 0 !important;
        /* Ensure it stays on same row as brand */
        flex-shrink: 0 !important;
        position: relative !important;
        z-index: 10 !important;
    }

    .tb-mobile-bell {
        position: relative;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e2e8f0;
        font-size: 16px;
        cursor: pointer;
        transition: background var(--transition), border-color var(--transition);
    }

    .tb-mobile-bell:hover,
    .tb-mobile-bell.active {
        background: rgba(59, 125, 122, 0.2);
        border-color: var(--nav-accent);
        color: #fff;
    }

    .tb-mobile-bell .tb-badge {
        top: 4px;
        right: 4px;
        border-color: var(--nav-bg);
    }

    .tb-hamburger {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px;
        width: 40px;
        height: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        cursor: pointer;
        transition: background var(--transition), border-color var(--transition);
        padding: 0;
    }

    .tb-hamburger:hover,
    .tb-hamburger.active {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.25);
    }

    .tb-hamburger span {
        display: block;
        width: 20px;
        height: 2px;
        background: #e2e8f0;
        border-radius: 2px;
        transition: transform 0.3s, opacity 0.3s, width 0.3s;
        transform-origin: center;
    }

    .tb-hamburger.active span:nth-child(1) {
        transform: translateY(7px) rotate(45deg);
    }

    .tb-hamburger.active span:nth-child(2) {
        opacity: 0;
        width: 0;
    }

    .tb-hamburger.active span:nth-child(3) {
        transform: translateY(-7px) rotate(-45deg);
    }

    /* ─── Mobile Menu (slides down) ─── */
    .tb-mobile-menu {
        display: none;
        /* shown only on mobile */
        position: absolute;
        top: var(--nav-h);
        left: 0;
        right: 0;
        background: var(--mobile-menu-bg);
        border-top: 1px solid var(--nav-border);
        border-bottom: 2px solid var(--nav-accent);
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.5);
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1900;
    }

    .tb-mobile-menu.open {
        max-height: calc(100vh - var(--nav-h));
        overflow-y: auto;
    }

    .tb-nav--mobile {
        display: flex;
        flex-direction: column;
        padding: 8px 0;
    }

    .tb-nav--mobile li {
        list-style: none;
    }

    .tb-nav--mobile li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 24px;
        color: #c8ccd4;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        transition: background var(--transition), color var(--transition);
    }

    .tb-nav--mobile li a:hover,
    .tb-nav--mobile li a.active {
        background: rgba(59, 125, 122, 0.12);
        color: var(--nav-accent);
    }

    .tb-nav--mobile li a i {
        width: 18px;
        text-align: center;
        font-size: 15px;
        opacity: 0.8;
    }

    .tb-nav--mobile li a img.tb-nav-avatar {
        width: 22px;
        height: 22px;
    }

    .tb-mobile-logout a {
        color: #ff6b6b !important;
        border-top: 1px solid rgba(255, 107, 107, 0.15) !important;
    }

    .tb-mobile-logout a:hover {
        background: rgba(255, 107, 107, 0.08) !important;
    }

    /* ─── Mobile Notification Panel ─── */
    .tb-mobile-notif-panel {
        display: none;
        /* shown only on mobile */
        position: absolute;
        top: var(--nav-h);
        left: 0;
        right: 0;
        background: #fff;
        border-top: 1px solid #e8ecf0;
        border-bottom: 2px solid var(--nav-accent);
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.18);
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1901;
        /* above mobile menu */
    }

    .tb-mobile-notif-panel.open {
        max-height: 420px;
        overflow-y: auto;
    }

    .tb-mobile-notif-panel .tb-notif-panel__list {
        max-height: 300px;
    }

    /* ─── Overlay ─── */
    .tb-overlay {
        display: none;
        position: fixed;
        inset: 0;
        top: var(--nav-h);
        background: rgba(0, 0, 0, 0.4);
        z-index: 1800;
        backdrop-filter: blur(2px);
    }

    .tb-overlay.active {
        display: block;
    }

    /* ─── Cookie Notice ─── */
    #cookie-notice {
        position: fixed;
        bottom: 20px;
        left: 20px;
        right: 20px;
        background: #fff;
        border: 1px solid #ddd;
        padding: 16px 20px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .cookie-notice__text {
        flex: 1;
        font-size: 13px;
        color: #475569;
    }

    .cookie-notice__btn {
        background: var(--nav-accent);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 22px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        flex-shrink: 0;
    }

    /* ─── Toast Container ─── */
    #toast-container {
        position: fixed;
        bottom: 28px;
        right: 28px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none;
    }

    .tb-toast {
        background: #fff;
        border-left: 4px solid var(--nav-accent);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.14);
        border-radius: 12px;
        padding: 14px 18px;
        min-width: 300px;
        max-width: 380px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        pointer-events: auto;
        cursor: pointer;
        animation: toastIn 0.38s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        transition: transform 0.2s, opacity 0.2s;
    }

    .tb-toast:hover {
        transform: translateY(-2px);
    }

    .tb-toast.fade-out {
        opacity: 0;
        transform: translateX(60px);
    }

    .tb-toast-icon {
        width: 34px;
        height: 34px;
        background: #eef5f4;
        color: var(--nav-accent);
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .tb-toast-title {
        font-weight: 800;
        font-size: 13px;
        color: #1e293b;
        margin-bottom: 3px;
    }

    .tb-toast-msg {
        font-size: 12px;
        color: #64748b;
        line-height: 1.4;
    }

    @keyframes toastIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* ─── Bootstrap btn overrides ─── */
    .btn {
        border-radius: 8px;
        font-weight: 500;
        padding: 8px 16px;
        transition: all 0.2s;
        border: none;
    }

    .btn-primary {
        background-color: #4f46e5;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .btn-primary:hover {
        background-color: #4338ca;
        transform: translateY(-1px);
    }

    <?php if (isset($user_role) && $user_role === 'provider'): ?>
        .btn-primary,
        .btn-info,
        .btn-add,
        .btn-premium,
        .btn-success:not(.btn-outline),
        .fc-button-primary,
        .fc-button,
        button[type="submit"]:not(.btn-danger):not(.btn-default) {
            background: #3b7d7a !important;
            background-color: #3b7d7a !important;
            border-color: #3b7d7a !important;
            color: #fff !important;
            border-radius: 12px !important;
            font-weight: 600 !important;
            box-shadow: 0 4px 12px rgba(59, 125, 122, 0.2) !important;
            border: none !important;
            text-transform: capitalize !important;
        }

        .btn-primary:hover,
        .btn-info:hover,
        .btn-add:hover,
        .btn-premium:hover,
        .btn-success:not(.btn-outline):hover,
        .fc-button-primary:hover,
        .fc-button:hover,
        button[type="submit"]:not(.btn-danger):not(.btn-default):hover {
            background: #2d615e !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 15px rgba(59, 125, 122, 0.3) !important;
            color: #fff !important;
        }

        .btn-default,
        .btn-details,
        .fc-today-button {
            border-radius: 12px !important;
            font-weight: 600 !important;
        }

    <?php endif; ?>

    /* ─── RESPONSIVE ─── */
    @media (max-width: 991px) {

        /* Hide desktop nav, show mobile controls */
        .tb-nav--desktop {
            display: none !important;
        }

        .tb-mobile-controls {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            gap: 8px !important;
            margin-left: auto !important;
            float: none !important;
        }

        .tb-mobile-menu {
            display: block;
        }

        /* managed by max-height */
        .tb-mobile-notif-panel {
            display: block;
        }

        /* managed by max-height */

        /* Force brand to not float */
        .tb-navbar__brand {
            margin-right: auto !important;
            flex-shrink: 1 !important;
        }

        .tb-brand__tagline {
            display: none;
        }
    }

    @media (min-width: 992px) {

        /* Hide mobile-only elements on desktop */
        .tb-mobile-controls {
            display: none !important;
        }

        .tb-mobile-menu {
            display: none !important;
        }

        .tb-mobile-notif-panel {
            display: none !important;
        }

        .tb-overlay {
            display: none !important;
        }
    }

    @media (max-width: 480px) {
        .tb-navbar__inner {
            padding: 0 14px;
        }

        .tb-brand__name {
            font-size: 15px;
        }

        #toast-container {
            bottom: 14px;
            right: 14px;
            left: 14px;
        }

        .tb-toast {
            min-width: auto;
            max-width: 100%;
        }
    }

    /* ─── Global Modal Fixes (Centering & Z-Index) ─── */
    .modal {
        z-index: 3000 !important;
        text-align: center !important;
        padding: 0 !important;
        overflow-y: auto !important;
    }

    .modal:before {
        content: '';
        display: inline-block;
        height: 100%;
        vertical-align: middle;
        margin-right: -4px;
    }

    .modal-dialog {
        display: inline-block !important;
        text-align: left !important;
        vertical-align: middle !important;
        float: none !important;
        margin: 10px auto !important;
    }

    .modal-backdrop {
        z-index: 2990 !important;
    }

    /* Override for mobile */
    @media (max-width: 768px) {
        .modal-dialog {
            width: 95% !important;
            margin: 10px auto !important;
        }
    }
</style>

<!-- ===================== SCRIPT ===================== -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        /* ── Element refs ── */
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileBellBtn = document.getElementById('mobile-bell-btn');
        const mobileNotifPanel = document.getElementById('mobile-notif-panel');
        const overlay = document.getElementById('tb-overlay');

        /* ── Hamburger toggle ── */
        if (hamburgerBtn && mobileMenu) {
            hamburgerBtn.addEventListener('click', function () {
                const isOpen = mobileMenu.classList.toggle('open');
                hamburgerBtn.classList.toggle('active', isOpen);

                // Close notification panel if open
                if (mobileNotifPanel) {
                    mobileNotifPanel.classList.remove('open');
                    if (mobileBellBtn) mobileBellBtn.classList.remove('active');
                }

                if (overlay) overlay.classList.toggle('active', isOpen);
            });

            // Close menu when any link inside is clicked
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', closeAllPanels);
            });
        }

        /* ── Mobile Bell toggle ── */
        if (mobileBellBtn && mobileNotifPanel) {
            mobileBellBtn.addEventListener('click', function () {
                const isOpen = mobileNotifPanel.classList.toggle('open');
                mobileBellBtn.classList.toggle('active', isOpen);

                // Close hamburger menu if open
                if (mobileMenu) {
                    mobileMenu.classList.remove('open');
                    if (hamburgerBtn) hamburgerBtn.classList.remove('active');
                }

                if (overlay) overlay.classList.toggle('active', isOpen);
            });
        }

        /* ── Overlay click: close everything ── */
        if (overlay) overlay.addEventListener('click', closeAllPanels);

        function closeAllPanels() {
            if (mobileMenu) mobileMenu.classList.remove('open');
            if (mobileNotifPanel) mobileNotifPanel.classList.remove('open');
            if (hamburgerBtn) hamburgerBtn.classList.remove('active');
            if (mobileBellBtn) mobileBellBtn.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
        }

        /* ── Notification Logic ── */
        const userId = <?= json_encode($user_id) ?>;
        if (!userId) return;

        // Badge elements
        const desktopBadge = document.getElementById('desktop-badge');
        const mobileBadge = document.getElementById('mobile-badge');

        // Count labels
        const desktopCountLabel = document.getElementById('desktop-count-label');
        const mobileCountLabel = document.getElementById('mobile-count-label');

        // Lists
        const desktopList = document.getElementById('desktop-notif-list');
        const mobileList = document.getElementById('mobile-notif-list');

        let currentCount = <?= $unread_count ?>;
        let lastKnownIds = [];

        function escapeHtml(text) {
            if (!text) return '';
            const d = document.createElement('div');
            d.textContent = text;
            return d.innerHTML;
        }

        function buildAbsLink(link) {
            if (!link || link === '#') return '#';
            if (link.startsWith('http')) return link;
            if (!link.startsWith('/')) link = '/' + link;
            return ('<?= url("") ?>' + link).replace(/([^:]\/)\/+/g, "$1");
        }

        function setPillHtml(count) {
            const html = count > 0 ? `<span class="tb-pill">${count} New</span>` : '';
            if (desktopCountLabel) desktopCountLabel.innerHTML = html;
            if (mobileCountLabel) mobileCountLabel.innerHTML = html;
        }

        function setBadge(count) {
            [desktopBadge, mobileBadge].forEach(el => {
                if (!el) return;
                if (count > 0) {
                    el.textContent = count;
                    el.classList.remove('tb-badge--hidden');
                } else {
                    el.textContent = '';
                    el.classList.add('tb-badge--hidden');
                }
            });
        }

        function buildNotifHtml(notifs) {
            if (!notifs || notifs.length === 0) {
                return `<div class="tb-notif-empty">
                        <i class="fa fa-inbox"></i>
                        <p>No new notifications</p>
                    </div>`;
            }
            const dotMap = { success: '#10b981', danger: '#ef4444', booking: '#f59e0b', info: '#4f46e5' };
            return notifs.map(n => {
                const link = buildAbsLink(n.link);
                const color = dotMap[n.type] || '#4f46e5';
                const time = new Date(n.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                return `<a href="#" class="tb-notif-item" data-id="${n.id}" data-href="${link}">
                        <span class="tb-notif-dot" style="background:${color}"></span>
                        <div class="tb-notif-body">
                            <div class="tb-notif-title">${escapeHtml(n.title)}</div>
                            <div class="tb-notif-msg">${escapeHtml(n.message)}</div>
                            <div class="tb-notif-time">${time}</div>
                        </div>
                    </a>`;
            }).join('');
        }

        function refreshNotifications() {
            fetch('<?= url('/notification/getLatest') ?>', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(r => r.json())
                .then(data => {
                    if (typeof data.unread_count !== 'undefined') {
                        currentCount = data.unread_count;
                        setBadge(currentCount);
                        setPillHtml(currentCount);
                    }
                    if (data.notifications) {
                        const html = buildNotifHtml(data.notifications);
                        if (desktopList) desktopList.innerHTML = html;
                        if (mobileList) mobileList.innerHTML = html;

                        // Show toasts for new ones
                        data.notifications.forEach(n => {
                            if (!lastKnownIds.includes(n.id)) {
                                lastKnownIds.push(n.id);
                                showToast(n);
                            }
                        });
                    }
                })
                .catch(e => console.warn('Notif poll error:', e));
        }

        /* ── Mark all read ── */
        document.querySelectorAll('.tb-mark-all-read').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                fetch('<?= url('/notification/markAllReadAjax') ?>', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                }).then(() => {
                    currentCount = 0;
                    setBadge(0);
                    setPillHtml(0);
                    const emptyHtml = buildNotifHtml([]);
                    if (desktopList) desktopList.innerHTML = emptyHtml;
                    if (mobileList) mobileList.innerHTML = emptyHtml;
                });
            });
        });

        /* ── Click on notification item (delegated) ── */
        document.addEventListener('click', function (e) {
            const item = e.target.closest('.tb-notif-item');
            if (!item) return;
            e.preventDefault();

            const id = item.dataset.id;
            const dest = item.dataset.href;

            // Optimistic badge decrement
            currentCount = Math.max(0, currentCount - 1);
            setBadge(currentCount);
            setPillHtml(currentCount);

            fetch('<?= url('/notification/markAsRead/') ?>' + id, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).finally(() => {
                if (dest && dest !== '#') {
                    window.location.href = dest;
                } else {
                    item.remove();
                }
            });
        });

        /* ── Toast ── */
        function showToast(notif) {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const link = buildAbsLink(notif.link);
            const dest = `<?= url('/notification/markAsRead/') ?>${notif.id}?redirect=${encodeURIComponent(link)}`;

            const toast = document.createElement('div');
            toast.className = 'tb-toast';
            toast.innerHTML = `
            <div class="tb-toast-icon"><i class="fa fa-bell"></i></div>
            <div>
                <div class="tb-toast-title">${escapeHtml(notif.title)}</div>
                <div class="tb-toast-msg">${escapeHtml(notif.message)}</div>
            </div>`;
            toast.onclick = () => window.location.href = dest;
            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('fade-out');
                setTimeout(() => toast.remove(), 420);
            }, 6000);
        }

        /* ── Initial load then poll ── */
        fetch('<?= url('/notification/getLatest') ?>')
            .then(r => r.json())
            .then(data => {
                if (data.notifications) lastKnownIds = data.notifications.map(n => n.id);
            });

        setInterval(refreshNotifications, 5000);

        /* ─── Persistent Cookie Notice ─── */
        const cookieNotice = document.getElementById('cookie-notice');
        const acceptBtn = document.getElementById('accept-cookie-btn');
<<<<<<< HEAD
        
=======

>>>>>>> bdc669a8a5c332763ddbfa28175760f80e9763a1
        if (cookieNotice && !localStorage.getItem('tb_cookie_accepted')) {
            // Slight delay to avoid layout shift instantly
            setTimeout(() => {
                cookieNotice.style.display = 'flex';
                cookieNotice.style.opacity = '0';
                cookieNotice.style.transition = 'opacity 0.4s ease';
                requestAnimationFrame(() => cookieNotice.style.opacity = '1');
            }, 800);
        }

        if (acceptBtn) {
            acceptBtn.addEventListener('click', () => {
                localStorage.setItem('tb_cookie_accepted', 'true');
                cookieNotice.style.opacity = '0';
                setTimeout(() => cookieNotice.style.display = 'none', 400);
            });
        }

        /* ── Service Worker ── */
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('<?= BASE_URL ?>/sw.js')
                    .then(reg => console.log('SW registered:', reg.scope))
                    .catch(err => console.warn('SW failed:', err));
            });
        }
    });
</script>