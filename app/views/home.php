<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= getSetting('site_name') ?> – Book an Appointment</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* ─────────────────────────────────────────
           TOKENS
        ───────────────────────────────────────── */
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

        /* ─────────────────────────────────────────
           RESET & BASE
        ───────────────────────────────────────── */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            background: var(--white);
            color: var(--ink);
            font-family: var(--font-body);
            margin: 0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ─────────────────────────────────────────
           HERO
        ───────────────────────────────────────── */
        .hero {
            position: relative;
            padding: 160px 0 180px;
            /* Adjusted to balance spacing and dropdown space */
            overflow: visible;
            /* Ensure dropdown is not clipped */
        }

        /* Decorative background blobs */
        .hero::before {
            content: '';
            position: absolute;
            top: -150px;
            right: -150px;
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(59, 125, 122, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -150px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.05) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        /* Animated dot grid */
        .hero-dots {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(var(--border) 1px, transparent 1px);
            background-size: 32px 32px;
            opacity: 0.4;
            pointer-events: none;
        }

        .hero__inner {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero h1 {
            font-family: var(--font-display);
            font-size: clamp(45px, 8vw, 88px);
            font-weight: 400;
            color: var(--ink);
            line-height: 1.05;
            letter-spacing: -0.03em;
            margin: 0 0 28px;
        }

        .hero h1 em {
            font-style: italic;
            color: var(--teal);
            position: relative;
            display: inline-block;
        }

        .hero h1 em::after {
            content: '';
            position: absolute;
            bottom: 15%;
            left: 0;
            width: 100%;
            height: 12px;
            background: var(--teal-light);
            z-index: -1;
            border-radius: 4px;
        }

        .hero-floating-tag {
            position: absolute;
            padding: 12px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            font-size: 14px;
            z-index: 3;
            animation: float 6s ease-in-out infinite;
            border: 1px solid var(--border);
        }

        .floating-1 {
            top: 20%;
            left: 5%;
            animation-delay: 0s;
        }

        .floating-2 {
            top: 60%;
            right: 5%;
            animation-delay: 2s;
        }

        .floating-3 {
            bottom: 10%;
            left: 15%;
            animation-delay: 1s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0);
            }

            50% {
                transform: translateY(-20px) rotate(2deg);
            }
        }

        .hero__sub {
            font-size: clamp(18px, 2.5vw, 22px);
            color: var(--ink-muted);
            font-weight: 400;
            max-width: 650px;
            margin: 0 auto 56px;
            line-height: 1.6;
        }

        /* ─── Search ─── */
        .search-wrap {
            position: relative;
            max-width: 620px;
            margin: 0 auto;
            animation: fadeUp 0.6s 0.3s ease both;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 2px solid var(--border);
            border-radius: var(--radius-xl);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            padding: 10px 10px 10px 28px;
            transition: all var(--transition);
        }

        .search-box:focus-within {
            border-color: var(--teal);
            box-shadow: 0 0 0 6px rgba(59, 125, 122, 0.1), 0 25px 60px rgba(0, 0, 0, 0.12);
            transform: translateY(-4px);
            background: white;
        }

        .search-box i {
            color: var(--ink-muted);
            font-size: 17px;
            flex-shrink: 0;
            margin-right: 12px;
        }

        .search-box input {
            flex: 1;
            border: none;
            background: transparent;
            font-family: var(--font-body);
            font-size: 16px;
            font-weight: 400;
            color: var(--ink);
            outline: none;
            padding: 10px 0;
        }

        .search-box input::placeholder {
            color: #9ca3af;
        }

        .search-btn {
            flex-shrink: 0;
            background: var(--teal);
            color: var(--white);
            border: none;
            border-radius: 40px;
            padding: 16px 36px;
            font-family: var(--font-body);
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all var(--transition);
            white-space: nowrap;
            box-shadow: 0 10px 20px rgba(59, 125, 122, 0.2);
        }

        .search-btn:hover {
            background: var(--teal-dark);
            transform: scale(1.05);
            box-shadow: 0 15px 30px rgba(59, 125, 122, 0.3);
        }

        .search-btn:hover {
            background: var(--teal-dark);
            transform: scale(1.03);
        }

        /* Search dropdown */
        .search-dropdown {
            position: absolute;
            top: calc(100% + 12px);
            left: 0;
            right: 0;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
            /* Stronger shadow */
            z-index: 1000;
            display: none;
            overflow-y: auto;
            /* Allow internal scroll */
            max-height: 480px;
            /* Prevent it from being too long */
            text-align: left;
        }

        .dd-section {
            padding: 16px 18px;
        }

        .dd-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--ink-muted);
            /* Restored original theme color */
            margin-bottom: 12px;
            display: block;
            opacity: 0.85;
        }

        .dd-item {
            display: flex;
            align-items: center;
            gap: 14px;
            /* More spacing */
            padding: 12px 14px;
            border-radius: var(--radius-sm);
            color: var(--ink-mid);
            font-size: 15px;
            /* Slightly larger text */
            font-weight: 500;
            cursor: pointer;
            transition: all var(--transition);
        }

        .dd-item:hover {
            background: var(--teal-light);
            color: var(--teal);
            transform: translateX(4px);
            /* Subtle slide in effect */
        }

        .dd-item i {
            width: 30px;
            height: 30px;
            background: var(--ink-faint);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        /* Hero stats strip */
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 52px;
            flex-wrap: wrap;
            animation: fadeUp 0.6s 0.4s ease both;
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat__num {
            font-family: var(--font-display);
            font-size: 30px;
            color: var(--ink);
            line-height: 1;
        }

        .hero-stat__lbl {
            font-size: 12px;
            color: var(--ink-muted);
            font-weight: 500;
            margin-top: 4px;
        }

        .hero-stat__divider {
            width: 1px;
            background: var(--border);
            height: 40px;
            align-self: center;
        }

        /* ─────────────────────────────────────────
           SECTION SHARED
        ───────────────────────────────────────── */
        .section {
            padding: 88px 0;
        }

        .section--alt {
            background: #fafbfc;
        }

        .section-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--teal);
            margin-bottom: 12px;
            display: block;
        }

        .section-title {
            font-family: var(--font-display);
            font-size: clamp(26px, 3.5vw, 42px);
            font-weight: 400;
            color: var(--ink);
            letter-spacing: -0.02em;
            margin: 0 0 16px;
            line-height: 1.18;
        }

        .section-sub {
            font-size: 16px;
            color: var(--ink-muted);
            max-width: 480px;
            line-height: 1.6;
            margin: 0;
        }

        .section-header {
            margin-bottom: 56px;
        }

        .section-header--center {
            text-align: center;
        }

        .section-header--center .section-sub {
            margin: 0 auto;
        }

        /* ─────────────────────────────────────────
           CATEGORY CARDS
        ───────────────────────────────────────── */
        .cat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 18px;
        }

        .cat-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 28px 16px 24px;
            text-align: center;
            cursor: pointer;
            transition: border-color var(--transition), box-shadow var(--transition), transform var(--transition);
            position: relative;
            overflow: hidden;
        }

        .cat-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--teal-glow);
            opacity: 0;
            transition: opacity var(--transition);
            border-radius: inherit;
        }

        .cat-card:hover {
            border-color: var(--teal);
            box-shadow: 0 12px 32px rgba(59, 125, 122, 0.13);
            transform: translateY(-5px);
        }

        .cat-card:hover::before {
            opacity: 1;
        }

        .cat-icon {
            width: 56px;
            height: 56px;
            background: var(--teal-light);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            color: var(--teal);
            font-size: 22px;
            transition: background var(--transition), transform var(--transition);
            position: relative;
            z-index: 1;
        }

        .cat-card:hover .cat-icon {
            background: var(--teal);
            color: var(--white);
            transform: scale(1.08) rotate(-4deg);
        }

        .cat-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--ink);
            margin: 0 0 5px;
            position: relative;
            z-index: 1;
        }

        .cat-hint {
            font-size: 12px;
            color: var(--ink-muted);
            margin: 0;
            position: relative;
            z-index: 1;
        }

        /* ─────────────────────────────────────────
           HOW IT WORKS
        ───────────────────────────────────────── */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0;
            position: relative;
        }

        .steps-grid::before {
            content: '';
            position: absolute;
            top: 32px;
            left: calc(16.666% + 16px);
            right: calc(16.666% + 16px);
            height: 1.5px;
            background: linear-gradient(to right, var(--teal), var(--teal));
            opacity: 0.25;
        }

        .step-card {
            text-align: center;
            padding: 0 32px;
        }

        .step-num {
            width: 64px;
            height: 64px;
            background: var(--white);
            border: 2px solid var(--teal);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 28px;
            font-family: var(--font-display);
            font-size: 26px;
            color: var(--teal);
            position: relative;
            z-index: 1;
            transition: background var(--transition), color var(--transition);
        }

        .step-card:hover .step-num {
            background: var(--teal);
            color: var(--white);
        }

        .step-card h4 {
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 400;
            color: var(--ink);
            margin: 0 0 14px;
        }

        .step-card p {
            font-size: 14px;
            color: var(--ink-muted);
            line-height: 1.7;
            margin: 0;
        }

        /* ─────────────────────────────────────────
           SERVICE CARDS
        ───────────────────────────────────────── */
        .carousel-wrap {
            position: relative;
        }

        .carousel-track {
            display: flex;
            gap: 22px;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding: 12px 4px 32px;
            scrollbar-width: none;
            -ms-overflow-style: none;
            scroll-snap-type: x mandatory;
        }

        .carousel-track::-webkit-scrollbar {
            display: none;
        }

        .carousel-item {
            flex: 0 0 300px;
            scroll-snap-align: start;
        }

        .svc-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: border-color var(--transition), box-shadow var(--transition), transform var(--transition);
            cursor: pointer;
            height: 100%;
        }

        .svc-card:hover {
            border-color: var(--teal);
            box-shadow: var(--shadow-lift);
            transform: translateY(-6px);
        }

        .svc-img-wrap {
            position: relative;
            height: 190px;
            overflow: hidden;
            background: var(--ink-faint);
        }

        .svc-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.55s ease;
        }

        .svc-card:hover .svc-img {
            transform: scale(1.08);
        }

        .svc-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: var(--teal);
            color: var(--white);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 5px 11px;
            border-radius: 50px;
        }

        .svc-body {
            padding: 22px 22px 20px;
        }

        .svc-tag {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--teal);
            display: block;
            margin-bottom: 8px;
        }

        .svc-name {
            font-family: var(--font-display);
            font-size: 19px;
            font-weight: 400;
            color: var(--ink);
            margin: 0 0 10px;
            line-height: 1.3;
        }

        .svc-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .svc-rating .stars {
            color: var(--gold);
        }

        .svc-rating .score {
            font-weight: 700;
            color: var(--ink);
        }

        .svc-rating .count {
            color: var(--ink-muted);
            font-size: 12px;
        }

        .svc-provider {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            color: var(--ink-muted);
            margin-bottom: 18px;
        }

        .svc-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            border-top: 1px solid var(--border);
            margin-bottom: 16px;
        }

        .svc-price {
            font-family: var(--font-display);
            font-size: 22px;
            color: var(--ink);
            line-height: 1;
        }

        .svc-price small {
            display: block;
            font-family: var(--font-body);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--ink-muted);
            margin-bottom: 2px;
        }

        .svc-dur {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            color: var(--ink-muted);
            font-weight: 500;
        }

        .svc-btn {
            display: block;
            width: 100%;
            padding: 13px;
            background: var(--ink);
            color: var(--white);
            text-align: center;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.02em;
            transition: background var(--transition), transform var(--transition);
        }

        .svc-btn:hover {
            background: var(--teal);
            color: var(--white);
            transform: translateY(-1px);
        }

        /* Carousel nav */
        .carousel-btn {
            position: absolute;
            top: calc(50% - 20px);
            transform: translateY(-50%);
            width: 46px;
            height: 46px;
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ink-mid);
            font-size: 14px;
            cursor: pointer;
            z-index: 10;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.09);
            transition: background var(--transition), color var(--transition), border-color var(--transition), transform var(--transition);
        }

        .carousel-btn:hover {
            background: var(--teal);
            color: var(--white);
            border-color: var(--teal);
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-btn--prev {
            left: -23px;
        }

        .carousel-btn--next {
            right: -23px;
        }

        /* Section header actions */
        .section-header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 44px;
        }

        .view-all-link {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 14px;
            font-weight: 700;
            color: var(--teal);
            transition: gap var(--transition), color var(--transition);
            white-space: nowrap;
            padding-bottom: 4px;
        }

        .view-all-link:hover {
            gap: 11px;
            color: var(--teal-dark);
        }

        /* ─────────────────────────────────────────
           CTA BANNER
        ───────────────────────────────────────── */
        .cta-banner {
            background: var(--ink);
            border-radius: var(--radius-xl);
            padding: 64px 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            position: relative;
            overflow: hidden;
            margin: 0 0 88px;
        }

        .cta-banner::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 360px;
            height: 360px;
            background: radial-gradient(circle, rgba(59, 125, 122, 0.35) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .cta-banner__text {
            position: relative;
            z-index: 1;
        }

        .cta-banner h2 {
            font-family: var(--font-display);
            font-size: clamp(24px, 3vw, 38px);
            font-weight: 400;
            color: var(--white);
            margin: 0 0 12px;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .cta-banner p {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.6);
            margin: 0;
            line-height: 1.6;
        }

        .cta-banner__actions {
            display: flex;
            gap: 12px;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }

        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 15px 28px;
            border-radius: var(--radius-md);
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all var(--transition);
            white-space: nowrap;
        }

        .cta-btn--primary {
            background: var(--teal);
            color: var(--white);
            border: none;
        }

        .cta-btn--primary:hover {
            background: #4a9c99;
            color: var(--white);
            transform: translateY(-2px);
        }

        .cta-btn--ghost {
            background: transparent;
            color: rgba(255, 255, 255, 0.7);
            border: 1.5px solid rgba(255, 255, 255, 0.2);
        }

        .cta-btn--ghost:hover {
            border-color: rgba(255, 255, 255, 0.5);
            color: var(--white);
        }

        /* ─────────────────────────────────────────
           ANIMATIONS
        ───────────────────────────────────────── */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ─────────────────────────────────────────
           NO RESULTS
        ───────────────────────────────────────── */
        #noResults {
            padding: 40px 20px;
            text-align: center;
            color: var(--ink-muted);
            font-size: 15px;
        }

        /* ─────────────────────────────────────────
           RESPONSIVE
        ───────────────────────────────────────── */
        @media (max-width: 991px) {
            .steps-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .steps-grid::before {
                display: none;
            }

            .step-card {
                padding: 0 20px;
            }

            .cta-banner {
                flex-direction: column;
                text-align: center;
                padding: 48px 32px;
            }

            .cta-banner__actions {
                flex-direction: column;
                width: 100%;
            }

            .cta-btn {
                justify-content: center;
            }

            .section-header-row {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }
        }

        @media (max-width: 767px) {
            .hero {
                padding: 80px 0 64px;
            }

            .hero-stats {
                gap: 24px;
            }

            .hero-stat__divider {
                display: none;
            }

            .search-box {
                padding: 6px 6px 6px 18px;
            }

            .search-btn {
                padding: 12px 20px;
                font-size: 13px;
            }

            .cat-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .section {
                padding: 64px 0;
            }

            .cta-banner {
                border-radius: var(--radius-lg);
                margin: 0 0 64px;
            }

            .carousel-item {
                flex: 0 0 260px;
            }

            .carousel-btn {
                display: none;
            }
        }

        @media (max-width: 400px) {
            .cat-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>
    <?php include 'app/views/partials/header.php'; ?>

    <!-- ═══════════════════════════════════════
         HERO
    ═══════════════════════════════════════ -->
    <section class="hero">
        <div class="hero-dots"></div>

        <div class="container">
            <div class="hero__inner" data-aos="fade-up">

                <h1>Find Experts for Your<br>Next <em>Appointment.</em></h1>

                <p class="hero__sub">Discover and book trusted local professionals for everything from wellness to legal
                    service — all in one simple place.</p>

                <div class="search-wrap">
                    <div class="search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" id="categorySearch" placeholder="What are you looking for today?…"
                            autocomplete="off">
                        <button class="search-btn">Find Experts</button>
                    </div>
                    <div id="searchSuggestions" class="search-dropdown"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════
         CATEGORIES
    ═══════════════════════════════════════ -->
    <section class="section">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">What are you looking for?</span>
                <h2 class="section-title">Browse by Category</h2>
                <p class="section-sub">From beauty to legal, we've got every service covered.</p>
            </div>

            <div class="cat-grid" id="categoryGrid">
                <?php foreach ($categories as $cat): ?>
                    <div class="cat-card reveal"
                        onclick="location.href='<?= BASE_URL ?>/booking/category/<?= $cat['id'] ?>'">
                        <div class="cat-icon">
                            <i class="fa <?= getCategoryIcon($cat['name']) ?>"></i>
                        </div>
                        <div class="cat-name"><?= htmlspecialchars($cat['name']) ?></div>
                        <div class="cat-hint">Explore Experts</div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="noResults" style="display:none;">
                <i class="fa fa-search" style="font-size:28px; margin-bottom:12px; display:block; opacity:.3;"></i>
                No categories match your search.
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════
         HOW IT WORKS
    ═══════════════════════════════════════ -->
    <section class="section section--alt">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <span class="section-eyebrow">The Process</span>
                <h2 class="section-title">Simple. Secure. Efficient.</h2>
                <p class="section-sub">Three steps is all it takes to get your appointment locked in.</p>
            </div>

            <div class="steps-grid">
                <div class="step-card reveal">
                    <div class="step-num">1</div>
                    <h4>Discover</h4>
                    <p>Browse hand-picked categories or search for a specific service. Find local experts tailored to
                        your exact needs.</p>
                </div>
                <div class="step-card reveal" style="transition-delay:0.1s">
                    <div class="step-num">2</div>
                    <h4>Schedule</h4>
                    <p>Pick a date and time that works for you using our live, conflict-free scheduling system with
                        real-time availability.</p>
                </div>
                <div class="step-card reveal" style="transition-delay:0.2s">
                    <div class="step-num">3</div>
                    <h4>Confirm</h4>
                    <p>Secure your appointment instantly and receive a professional digital receipt sent right to your
                        inbox.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════
         FEATURED SERVICES
    ═══════════════════════════════════════ -->
    <?php if (!empty($featuredServices)): ?>
        <section class="section">
            <div class="container">
                <div class="section-header-row reveal">
                    <div>
                        <span class="section-eyebrow">Handpicked for you</span>
                        <h2 class="section-title" style="margin-bottom:0;">Top Rated Specialists</h2>
                    </div>
                    <a href="<?= BASE_URL ?>/booking/browse" class="view-all-link">
                        View All <i class="fa fa-arrow-right"></i>
                    </a>
                </div>

                <div class="carousel-wrap">
                    <button class="carousel-btn carousel-btn--prev" id="prevBtn">
                        <i class="fa fa-chevron-left"></i>
                    </button>
                    <button class="carousel-btn carousel-btn--next" id="nextBtn">
                        <i class="fa fa-chevron-right"></i>
                    </button>

                    <div class="carousel-track" id="carouselTrack">
                        <?php foreach ($featuredServices as $service): ?>
                            <div class="carousel-item">
                                <div class="svc-card"
                                    onclick="location.href='<?= BASE_URL ?>/booking/service/<?= $service['id'] ?>'">
                                    <div class="svc-img-wrap">
                                        <img src="<?= $service['image_path'] ? BASE_URL . '/' . $service['image_path'] : 'https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=600&q=80' ?>"
                                            class="svc-img" alt="<?= htmlspecialchars($service['service_name']) ?>"
                                            loading="lazy">
                                    </div>
                                    <div class="svc-body">
                                        <span class="svc-tag"><?= htmlspecialchars($service['category_name']) ?></span>
                                        <h4 class="svc-name"><?= htmlspecialchars($service['service_name']) ?></h4>
                                        <div class="svc-rating">
                                            <span class="stars">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i
                                                        class="fa fa-<?= $i <= round($service['avg_rating']) ? 'star' : 'star-o' ?>"></i>
                                                <?php endfor; ?>
                                            </span>
                                            <span class="score"><?= number_format($service['avg_rating'], 1) ?></span>
                                            <span class="count">(<?= $service['total_reviews'] ?>)</span>
                                        </div>
                                        <div class="svc-provider">
                                            <i class="fa fa-map-marker"></i>
                                            <?= htmlspecialchars($service['business_name']) ?>
                                        </div>
                                        <div class="svc-footer">
                                            <div class="svc-price">
                                                <small>Price</small>
                                                <?= getSetting('currency') ?: '₹' ?>         <?= number_format($service['price'], 2) ?>
                                            </div>
                                            <div class="svc-dur">
                                                <i class="fa fa-clock-o"></i> <?= $service['duration'] ?> min
                                            </div>
                                        </div>
                                        <a href="<?= BASE_URL ?>/booking/service/<?= $service['id'] ?>" class="svc-btn">
                                            View &amp; Book <i class="fa fa-chevron-right" style="font-size:10px;"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- ═══════════════════════════════════════
         CTA BANNER
    ═══════════════════════════════════════ -->
    <div class="container">
        <div class="cta-banner reveal">
            <div class="cta-banner__text">
                <h2>Ready to grow your clientele?</h2>
                <p>Join hundreds of professionals already using TimeBuddy to manage appointments effortlessly.</p>
            </div>
            <div class="cta-banner__actions">
                <a href="<?= BASE_URL ?>/home/joinAsProvider" class="cta-btn cta-btn--primary">
                    <i class="fa fa-rocket"></i> Join as a Provider
                </a>
                <a href="<?= BASE_URL ?>/booking/browse" class="cta-btn cta-btn--ghost">
                    Explore Services
                </a>
            </div>
        </div>
    </div>

    <?php include 'app/views/partials/footer.php'; ?>

    <!-- ═══════════════════════════════════════
         SCRIPTS
    ═══════════════════════════════════════ -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        $(function () {
            AOS.init({
                duration: 800,
                offset: 100,
                once: true
            });

            /* ── Search Autocomplete ── */
            const $input = $('#categorySearch');
            const $drop = $('#searchSuggestions');
            let timer;

            $input.on('input', function () {
                const q = $.trim($(this).val());
                clearTimeout(timer);
                if (q.length < 2) { $drop.hide(); return; }

                timer = setTimeout(function () {
                    $.ajax({
                        url: '<?= BASE_URL ?>/home/searchSuggestions',
                        data: { q },
                        dataType: 'json',
                        success: function (data) {
                            if (!data.length) { $drop.hide(); return; }
                            const cats = data.filter(i => i.type === 'category');
                            const svcs = data.filter(i => i.type === 'service');
                            let html = '';
                            if (cats.length) {
                                html += '<div class="dd-section"><span class="dd-label">Categories</span>';
                                cats.forEach(i => {
                                    html += `<a href="<?= BASE_URL ?>/booking/category/${i.id}" class="dd-item">
                                            <i class="fa fa-th-large"></i><span>${i.text}</span></a>`;
                                });
                                html += '</div>';
                            }
                            if (svcs.length) {
                                html += '<div class="dd-section" style="border-top:1px solid #f1f5f9;"><span class="dd-label">Services</span>';
                                svcs.forEach(i => {
                                    html += `<a href="<?= BASE_URL ?>/booking/service/${i.id}" class="dd-item">
                                            <i class="fa fa-check-circle"></i><span>${i.text}</span></a>`;
                                });
                                html += '</div>';
                            }
                            $drop.html(html).show();
                        }
                    });
                }, 280);
            });

            /* ── Search Actions ── */
            const performSearch = () => {
                const q = $.trim($input.val());
                if (q) location.href = `<?= BASE_URL ?>/booking/browse?q=${encodeURIComponent(q)}`;
            };

            $('.search-btn').on('click', performSearch);
            $input.on('keypress', function (e) {
                if (e.which === 13) performSearch();
            });

            $(document).on('click', function (e) {
                if (!$(e.target).closest('.search-wrap').length) $drop.hide();
            });



            /* ── Carousel ── */
            const track = document.getElementById('carouselTrack');
            document.getElementById('prevBtn')?.addEventListener('click', () => {
                track.scrollBy({ left: -340, behavior: 'smooth' });
            });
            document.getElementById('nextBtn')?.addEventListener('click', () => {
                track.scrollBy({ left: 340, behavior: 'smooth' });
            });

            /* ── Scroll reveal ── */
            const revealEls = document.querySelectorAll('.reveal');
            const obs = new IntersectionObserver((entries) => {
                entries.forEach((e, i) => {
                    if (e.isIntersecting) {
                        setTimeout(() => e.target.classList.add('visible'), i * 60);
                        obs.unobserve(e.target);
                    }
                });
            }, { threshold: 0.12 });
            revealEls.forEach(el => obs.observe(el));
        });
    </script>
</body>

</html>