<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="SIMARSIP - Sistem Informasi Persuratan DISKOMINFO Aceh Tamiang">

    <meta name="author"
        content="DISKOMINFO Aceh Tamiang">

    <title>SIMARSIP | Sistem Informasi Persuratan</title>


    {{-- =========================================================
         GOOGLE FONT
    ========================================================== --}}
    <link rel="preconnect"
        href="https://fonts.googleapis.com">

    <link rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap"
        rel="stylesheet">


    {{-- =========================================================
         BOOTSTRAP
    ========================================================== --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    {{-- =========================================================
         BOOTSTRAP ICON
    ========================================================== --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    {{-- =========================================================
         AOS
    ========================================================== --}}
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css"
        rel="stylesheet">


    <style>

        /* =========================================================
           ROOT
        ========================================================== */

        :root {

            --primary: #1677ff;
            --primary-2: #0b5ed7;
            --primary-dark: #063b83;
            --deep: #031b3d;

            --cyan: #35c6ff;
            --purple: #7567ff;

            --bg: #f5f8fd;
            --bg-soft: #eef5ff;

            --white: #ffffff;

            --text: #15243a;
            --muted: #64748b;
            --muted-light: #94a3b8;

            --border: #e4ebf5;

            --success: #16a34a;

            --shadow-sm:
                0 10px 30px rgba(3, 27, 61, .07);

            --shadow-md:
                0 18px 50px rgba(3, 27, 61, .11);

            --shadow-lg:
                0 30px 90px rgba(3, 27, 61, .18);

            --gradient-main:
                linear-gradient(
                    135deg,
                    #1677ff 0%,
                    #0b5ed7 45%,
                    #063b83 100%
                );

            --gradient-soft:
                linear-gradient(
                    135deg,
                    #eef6ff 0%,
                    #f8fbff 50%,
                    #eef3ff 100%
                );

            --gradient-dark:
                linear-gradient(
                    135deg,
                    #031b3d 0%,
                    #063b83 55%,
                    #075fc7 100%
                );
        }


        /* =========================================================
           RESET
        ========================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }


        body {
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: var(--white);
            overflow-x: hidden;
            line-height: 1.7;
        }


        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
        }


        a {
            text-decoration: none;
        }


        /* =========================================================
           NAVBAR
        ========================================================== */

        .navbar-custom {

            position: fixed;

            top: 0;
            left: 0;

            width: 100%;

            z-index: 9999;

            padding: 14px 0;

            background:
                rgba(255,255,255,.82);

            backdrop-filter: blur(22px);

            -webkit-backdrop-filter: blur(22px);

            border-bottom:
                1px solid rgba(226,232,240,.65);

            transition: .35s ease;
        }


        .navbar-custom.scrolled {

            padding: 9px 0;

            background:
                rgba(255,255,255,.96);

            box-shadow:
                0 12px 35px rgba(3,27,61,.10);
        }


        .navbar-inner {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 25px;
        }


        /* =========================================================
           BRAND
        ========================================================== */

        .brand {

            display: flex;

            align-items: center;

            gap: 11px;

            color: var(--deep);

            flex-shrink: 0;
        }


        .brand-logo {

            width: 44px;
            height: 44px;

            border-radius: 13px;

            display: flex;

            align-items: center;
            justify-content: center;

            color: white;

            font-size: 19px;

            background:
                var(--gradient-main);

            box-shadow:
                0 9px 25px rgba(22,119,255,.25);

            position: relative;

            overflow: hidden;
        }

        .brand-logo img {
    width: 130%;
    height: 130%;

    display: block;

    object-fit: contain;
    object-position: center;
}


        .brand-logo::after {

            content: "";

            position: absolute;

            width: 70px;
            height: 70px;

            border-radius: 50%;

            border:
                1px solid rgba(255,255,255,.25);

            top: -35px;
            right: -35px;
        }


        .brand-text {

            display: flex;

            flex-direction: column;

            line-height: 1.1;
        }


        .brand-title {

            color: var(--deep);

            font-family: 'Poppins', sans-serif;

            font-size: 18px;

            font-weight: 800;

            letter-spacing: -.5px;
        }


        .brand-subtitle {

            color: var(--muted);

            font-size: 8px;

            font-weight: 700;

            letter-spacing: 1.2px;

            margin-top: 4px;
        }


        /* =========================================================
           DESKTOP MENU
        ========================================================== */

        .desktop-menu {

            display: flex;

            align-items: center;

            gap: 4px;

            padding: 5px;

            background: rgba(247,249,252,.9);

            border:
                1px solid #e9eef6;

            border-radius: 15px;
        }


        .desktop-menu a {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 9px 13px;

            border-radius: 10px;

            color: var(--muted);

            font-size: 11px;

            font-weight: 700;

            transition: .25s ease;
        }


        .desktop-menu a:hover,
        .desktop-menu a.active {

            color: var(--primary);

            background: white;

            box-shadow:
                0 4px 15px rgba(3,27,61,.07);
        }


        /* =========================================================
           LOGIN BUTTON
        ========================================================== */

        .btn-login {

            display: inline-flex;

            align-items: center;
            justify-content: center;

            gap: 8px;

            padding: 11px 17px;

            border-radius: 11px;

            color: white !important;

            background:
                var(--gradient-main);

            font-size: 11px;

            font-weight: 700;

            box-shadow:
                0 8px 22px rgba(22,119,255,.23);

            transition: .3s ease;
        }


        .btn-login:hover {

            transform:
                translateY(-2px);

            box-shadow:
                0 13px 30px rgba(22,119,255,.30);
        }


        /* =========================================================
           MOBILE MENU
        ========================================================== */

        .navbar-toggler {

            width: 42px;
            height: 42px;

            border:
                1px solid var(--border);

            border-radius: 11px;

            background: white;

            color: var(--primary);

            box-shadow:
                var(--shadow-sm);
        }


        .mobile-menu {

            margin-top: 13px;

            padding: 10px;

            background: white;

            border:
                1px solid var(--border);

            border-radius: 16px;

            box-shadow:
                var(--shadow-md);
        }


        .mobile-menu a {

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 11px 13px;

            border-radius: 10px;

            color: var(--muted);

            font-size: 12px;

            font-weight: 600;
        }


        .mobile-menu a:hover,
        .mobile-menu a.active {

            color: var(--primary);

            background:
                var(--bg-soft);
        }


        .mobile-menu .mobile-login {

            margin-top: 7px;

            color: white !important;

            justify-content: center;

            background:
                var(--gradient-main);
        }


        /* =========================================================
           HERO
        ========================================================== */

        .hero {

            position: relative;

            min-height: 100vh;

            display: flex;

            align-items: center;

            overflow: hidden;

            padding:
                125px 0 80px;

            background:
                var(--deep);
        }


        /* =========================================================
           BACKGROUND SLIDESHOW
        ========================================================== */

        .hero-slideshow {

            position: absolute;

            inset: 0;

            z-index: 0;
        }


        .hero-slide {

            position: absolute;

            inset: 0;

            background-size: cover;

            background-position: center;

            opacity: 0;

            transform: scale(1.08);

            transition:
                opacity 1.4s ease,
                transform 7s ease;
        }


        .hero-slide.active {

            opacity: 1;

            transform: scale(1);
        }


        .hero-slide::before {

            content: "";

            position: absolute;

            inset: 0;

            background:
                radial-gradient(
                    circle at 75% 35%,
                    rgba(53,198,255,.22),
                    transparent 30%
                );
        }


        .hero-slide::after {

            content: "";

            position: absolute;

            inset: 0;

            background:
                linear-gradient(
                    90deg,
                    rgba(3,27,61,.97) 0%,
                    rgba(3,27,61,.90) 35%,
                    rgba(3,27,61,.72) 62%,
                    rgba(3,27,61,.48) 100%
                );
        }


        /* =========================================================
           DECORATIVE HERO ELEMENT
        ========================================================== */

        .hero-decoration {

            position: absolute;

            width: 550px;
            height: 550px;

            border-radius: 50%;

            border:
                1px solid rgba(255,255,255,.07);

            right: -220px;
            top: 50%;

            transform:
                translateY(-50%);

            z-index: 1;

            animation:
                rotateDecoration 25s linear infinite;
        }


        .hero-decoration::before {

            content: "";

            position: absolute;

            inset: 65px;

            border-radius: 50%;

            border:
                1px solid rgba(53,198,255,.08);
        }


        @keyframes rotateDecoration {

            from {
                transform:
                    translateY(-50%)
                    rotate(0deg);
            }

            to {
                transform:
                    translateY(-50%)
                    rotate(360deg);
            }
        }


        /* =========================================================
           HERO CONTENT
        ========================================================== */

        .hero-content {

            position: relative;

            z-index: 3;

            max-width: 650px;
        }


        .hero-badge {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            padding: 8px 13px;

            margin-bottom: 20px;

            border-radius: 50px;

            color: white;

            background:
                rgba(255,255,255,.09);

            border:
                1px solid rgba(255,255,255,.15);

            backdrop-filter:
                blur(10px);

            font-size: 10px;

            font-weight: 700;
        }


        .hero-badge i {

            color: #62e6b1;
        }


        .hero h1 {

            color: white;

            font-size:
                clamp(38px, 5vw, 61px);

            line-height: 1.10;

            letter-spacing: -2px;

            margin-bottom: 20px;
        }


        .hero h1 span {

            background:
                linear-gradient(
                    90deg,
                    #65c7ff,
                    #8e9bff
                );

            -webkit-background-clip: text;

            -webkit-text-fill-color: transparent;
        }


        .hero-description {

            color:
                rgba(255,255,255,.76);

            font-size: 14px;

            max-width: 610px;

            margin-bottom: 28px;
        }


        /* =========================================================
           HERO BUTTON
        ========================================================== */

        .hero-buttons {

            display: flex;

            align-items: center;

            gap: 11px;

            flex-wrap: wrap;
        }


        .btn-primary-custom {

            display: inline-flex;

            align-items: center;
            justify-content: center;

            gap: 8px;

            padding: 13px 19px;

            border-radius: 11px;

            color: white !important;

            background:
                var(--gradient-main);

            font-size: 11px;

            font-weight: 700;

            box-shadow:
                0 12px 30px rgba(22,119,255,.30);

            transition: .3s ease;
        }


        .btn-primary-custom:hover {

            transform:
                translateY(-3px);

            box-shadow:
                0 17px 35px rgba(22,119,255,.40);
        }


        .btn-outline-custom {

            display: inline-flex;

            align-items: center;
            justify-content: center;

            gap: 8px;

            padding: 13px 19px;

            border-radius: 11px;

            color: white !important;

            background:
                rgba(255,255,255,.07);

            border:
                1px solid rgba(255,255,255,.20);

            backdrop-filter:
                blur(10px);

            font-size: 11px;

            font-weight: 700;

            transition: .3s ease;
        }


        .btn-outline-custom:hover {

            transform:
                translateY(-3px);

            background:
                rgba(255,255,255,.13);
        }


        .hero-info {

            display: flex;

            align-items: center;

            gap: 23px;

            margin-top: 28px;

            flex-wrap: wrap;
        }


        .hero-info-item {

            display: flex;

            align-items: center;

            gap: 7px;

            color:
                rgba(255,255,255,.70);

            font-size: 10px;

            font-weight: 600;
        }


        .hero-info-item i {

            color: #5dbbff;

            font-size: 14px;
        }


        /* =========================================================
           DASHBOARD AREA
        ========================================================== */

        .dashboard-wrapper {

            position: relative;

            z-index: 4;

            width: 100%;

            max-width: 510px;

            margin-left: auto;
        }


        /* =========================================================
           DASHBOARD CARD
        ========================================================== */

        .dashboard-card {

            position: relative;

            padding: 22px;

            border-radius: 25px;

            background:
                linear-gradient(
                    145deg,
                    rgba(255,255,255,.98),
                    rgba(248,251,255,.95)
                );

            border:
                1px solid rgba(255,255,255,.70);

            box-shadow:
                0 35px 100px rgba(0,0,0,.27);

            overflow: hidden;

            animation:
                dashboardFloat 6s ease-in-out infinite;
        }


        .dashboard-card::before {

            content: "";

            position: absolute;

            width: 210px;
            height: 210px;

            border-radius: 50%;

            background:
                rgba(22,119,255,.07);

            top: -120px;
            right: -80px;
        }


        .dashboard-card::after {

            content: "";

            position: absolute;

            width: 160px;
            height: 160px;

            border-radius: 50%;

            background:
                rgba(117,103,255,.05);

            bottom: -90px;
            left: -70px;
        }


        @keyframes dashboardFloat {

            0%,
            100% {
                transform:
                    translateY(0);
            }

            50% {
                transform:
                    translateY(-7px);
            }
        }


        /* =========================================================
           DASHBOARD HEADER
        ========================================================== */

        .dashboard-header {

            position: relative;

            z-index: 2;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 15px;

            margin-bottom: 18px;
        }


        .dashboard-title {

            display: flex;

            align-items: center;

            gap: 10px;
        }


        .dashboard-title-icon {

            width: 40px;
            height: 40px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 12px;

            color: white;

            background:
                var(--gradient-main);

            box-shadow:
                0 8px 20px rgba(22,119,255,.22);
        }


        .dashboard-title h6 {

            margin: 0;

            color: var(--deep);

            font-size: 13px;
        }


        .dashboard-title small {

            display: block;

            color: var(--muted);

            font-size: 8px;

            margin-top: 2px;
        }


        .system-status {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 7px 10px;

            border-radius: 50px;

            color: var(--success);

            background:
                #ecfdf3;

            font-size: 8px;

            font-weight: 800;

            white-space: nowrap;
        }


        .system-status span {

            width: 7px;
            height: 7px;

            border-radius: 50%;

            background:
                var(--success);

            animation:
                statusPulse 1.8s infinite;
        }


        @keyframes statusPulse {

            0% {
                box-shadow:
                    0 0 0 0
                    rgba(22,163,74,.45);
            }

            70% {
                box-shadow:
                    0 0 0 7px
                    rgba(22,163,74,0);
            }

            100% {
                box-shadow:
                    0 0 0 0
                    rgba(22,163,74,0);
            }
        }


        /* =========================================================
           DASHBOARD COUNT
        ========================================================== */

        .mini-stats {

            position: relative;

            z-index: 2;

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 10px;
        }


        .mini-stat {

            position: relative;

            min-height: 145px;

            padding: 17px;

            border-radius: 17px;

            background:
                rgba(255,255,255,.92);

            border:
                1px solid #e7edf6;

            box-shadow:
                0 7px 20px rgba(3,27,61,.04);

            overflow: hidden;

            transition:
                transform .35s ease,
                box-shadow .35s ease,
                border-color .35s ease;

            animation:
                statFloat 4.5s ease-in-out infinite;
        }


        .mini-stat:nth-child(2) {
            animation-delay: .5s;
        }


        .mini-stat:nth-child(3) {
            animation-delay: 1s;
        }


        .mini-stat:nth-child(4) {
            animation-delay: 1.5s;
        }


        @keyframes statFloat {

            0%,
            100% {
                transform:
                    translateY(0);
            }

            50% {
                transform:
                    translateY(-3px);
            }
        }


        .mini-stat::before {

            content: "";

            position: absolute;

            width: 80px;
            height: 80px;

            border-radius: 50%;

            background:
                rgba(22,119,255,.045);

            right: -30px;
            bottom: -30px;
        }


        .mini-stat:hover {

            transform:
                translateY(-6px);

            box-shadow:
                0 16px 30px rgba(3,27,61,.09);

            border-color:
                rgba(22,119,255,.18);
        }


        .mini-stat-icon {

            position: relative;

            z-index: 2;

            width: 39px;
            height: 39px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 11px;

            color: var(--primary);

            background:
                linear-gradient(
                    135deg,
                    #edf6ff,
                    #e5f0ff
                );

            font-size: 16px;

            margin-bottom: 14px;

            transition: .3s ease;
        }


        .mini-stat:hover
        .mini-stat-icon {

            transform:
                rotate(-6deg)
                scale(1.08);
        }


        .mini-stat h4 {

            position: relative;

            z-index: 2;

            margin: 0;

            color: var(--deep);

            font-family: 'Poppins', sans-serif;

            font-size: 31px;

            font-weight: 800;

            line-height: 1;

            min-height: 31px;
        }


        .mini-stat-label {

            position: relative;

            z-index: 2;

            display: block;

            margin-top: 8px;

            color: var(--muted);

            font-size: 9px;

            font-weight: 700;
        }


        .mini-stat-number-line {

            position: absolute;

            left: 17px;
            right: 17px;
            bottom: 12px;

            height: 2px;

            border-radius: 10px;

            background:
                linear-gradient(
                    90deg,
                    var(--primary),
                    transparent
                );

            opacity: .45;
        }


        /* =========================================================
           DASHBOARD FOOTER
        ========================================================== */

        .dashboard-footer {

            position: relative;

            z-index: 2;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 15px;

            margin-top: 13px;

            padding-top: 13px;

            border-top:
                1px solid #e9eef5;
        }


        .dashboard-footer-item {

            display: flex;

            align-items: center;

            gap: 7px;

            color: var(--muted);

            font-size: 8px;

            font-weight: 600;
        }


        .dashboard-footer-item i {

            color: var(--primary);

            font-size: 13px;
        }


        /* =========================================================
           SLIDER DOT
        ========================================================== */

        .slider-controls {

            position: absolute;

            left: 50%;

            bottom: 23px;

            transform:
                translateX(-50%);

            z-index: 5;

            display: flex;

            align-items: center;

            gap: 6px;
        }


        .slider-dot {

            width: 7px;
            height: 7px;

            padding: 0;

            border: 0;

            border-radius: 50%;

            background:
                rgba(255,255,255,.35);

            transition: .3s ease;
        }


        .slider-dot.active {

            width: 22px;

            border-radius: 20px;

            background:
                white;
        }


        /* =========================================================
           STATISTICS
        ========================================================== */

        .stats-section {

            position: relative;

            padding: 25px 0;

            background:
                var(--gradient-soft);

            border-bottom:
                1px solid var(--border);
        }


        .stat-item {

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 11px;

            padding: 8px 12px;

            transition: .3s ease;
        }


        .stat-item:hover {

            transform:
                translateY(-4px);
        }


        .stat-item-icon {

            width: 42px;
            height: 42px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 12px;

            color: var(--primary);

            background: white;

            box-shadow:
                0 7px 18px rgba(3,27,61,.07);
        }


        .stat-item strong {

            display: block;

            color: var(--deep);

            font-size: 16px;

            font-weight: 800;
        }


        .stat-item span {

            display: block;

            color: var(--muted);

            font-size: 8px;

            font-weight: 600;
        }


        /* =========================================================
           GENERAL SECTION
        ========================================================== */

        section {

            scroll-margin-top: 90px;
        }


        .section {

            padding: 95px 0;
        }


        .section-soft {

            background:
                var(--gradient-soft);
        }


        .section-label {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            color: var(--primary);

            font-size: 9px;

            font-weight: 800;

            letter-spacing: 1.4px;

            text-transform: uppercase;

            margin-bottom: 12px;
        }


        .section-label::before {

            content: "";

            width: 25px;
            height: 2px;

            border-radius: 10px;

            background:
                var(--primary);
        }


        .section-title {

            color: var(--deep);

            font-size:
                clamp(28px,4vw,41px);

            line-height: 1.18;

            letter-spacing: -1px;

            margin-bottom: 14px;
        }


        .section-description {

            color: var(--muted);

            font-size: 13px;

            max-width: 650px;
        }


        /* =========================================================
           ABOUT CARD
        ========================================================== */

        .about-card {

            position: relative;

            height: 100%;

            padding: 27px;

            border-radius: 19px;

            background: white;

            border:
                1px solid var(--border);

            box-shadow:
                var(--shadow-sm);

            overflow: hidden;

            transition: .35s ease;
        }


        .about-card::after {

            content: "";

            position: absolute;

            width: 120px;
            height: 120px;

            border-radius: 50%;

            background:
                rgba(22,119,255,.045);

            right: -55px;
            bottom: -55px;
        }


        .about-card:hover {

            transform:
                translateY(-7px);

            box-shadow:
                var(--shadow-md);
        }


        .about-icon {

            width: 48px;
            height: 48px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 14px;

            color: var(--primary);

            background:
                linear-gradient(
                    135deg,
                    #edf6ff,
                    #e4efff
                );

            font-size: 20px;

            margin-bottom: 19px;

            transition: .3s ease;
        }


        .about-card:hover
        .about-icon {

            transform:
                rotate(-7deg)
                scale(1.08);
        }


        .about-card h5 {

            color: var(--deep);

            font-size: 15px;

            margin-bottom: 8px;
        }


        .about-card p {

            color: var(--muted);

            font-size: 11px;

            margin: 0;
        }


        /* =========================================================
           FEATURE CARD
        ========================================================== */

        .feature-card {

            position: relative;

            height: 100%;

            padding: 24px;

            border-radius: 19px;

            background: white;

            border:
                1px solid var(--border);

            box-shadow:
                var(--shadow-sm);

            overflow: hidden;

            transition: .35s ease;
        }


        .feature-card::before {

            content: "";

            position: absolute;

            width: 110px;
            height: 110px;

            border-radius: 50%;

            background:
                rgba(22,119,255,.05);

            right: -50px;
            top: -50px;

            transition: .4s ease;
        }


        .feature-card:hover {

            transform:
                translateY(-7px);

            box-shadow:
                var(--shadow-md);

            border-color:
                rgba(22,119,255,.17);
        }


        .feature-card:hover::before {

            transform:
                scale(1.4);
        }


        .feature-icon {

            position: relative;

            z-index: 2;

            width: 47px;
            height: 47px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 13px;

            color: var(--primary);

            background:
                linear-gradient(
                    135deg,
                    #edf6ff,
                    #e3efff
                );

            font-size: 20px;

            margin-bottom: 18px;

            transition: .3s ease;
        }


        .feature-card:hover
        .feature-icon {

            transform:
                translateY(-3px)
                rotate(-6deg);
        }


        .feature-card h5 {

            position: relative;

            z-index: 2;

            color: var(--deep);

            font-size: 14px;

            margin-bottom: 7px;
        }


        .feature-card p {

            position: relative;

            z-index: 2;

            color: var(--muted);

            font-size: 10px;

            margin: 0;
        }


        /* =========================================================
           INFORMATION
        ========================================================== */

        .info-list {

            margin-top: 28px;
        }


        .info-item {

            display: flex;

            align-items: flex-start;

            gap: 12px;

            margin-bottom: 20px;
        }


        .info-item-icon {

            flex-shrink: 0;

            width: 39px;
            height: 39px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 11px;

            color: var(--primary);

            background:
                #edf6ff;
        }


        .info-item h6 {

            color: var(--deep);

            font-size: 12px;

            margin-bottom: 3px;
        }


        .info-item p {

            color: var(--muted);

            font-size: 10px;

            margin: 0;
        }


        /* =========================================================
           INFORMATION PANEL
        ========================================================== */

        .info-panel {

            position: relative;

            padding: 43px;

            border-radius: 25px;

            overflow: hidden;

            background:
                var(--gradient-dark);

            color: white;

            box-shadow:
                var(--shadow-lg);
        }


        .info-panel::before {

            content: "";

            position: absolute;

            width: 280px;
            height: 280px;

            border-radius: 50%;

            border:
                1px solid rgba(255,255,255,.08);

            right: -90px;
            top: -120px;

            animation:
                rotateDecoration 18s linear infinite;
        }


        .info-panel::after {

            content: "";

            position: absolute;

            width: 170px;
            height: 170px;

            border-radius: 50%;

            background:
                rgba(53,198,255,.07);

            left: -100px;
            bottom: -100px;
        }


        .info-panel-content {

            position: relative;

            z-index: 2;
        }


        .info-panel-label {

            color:
                rgba(255,255,255,.62);

            font-size: 9px;

            font-weight: 800;

            letter-spacing: 1.2px;

            margin-bottom: 9px;
        }


        .info-panel h3 {

            font-size: 29px;

            line-height: 1.2;

            margin-bottom: 13px;
        }


        .info-panel p {

            color:
                rgba(255,255,255,.70);

            font-size: 11px;

            margin-bottom: 25px;
        }


        .info-panel-stat {

            display: grid;

            grid-template-columns:
                repeat(2,1fr);

            gap: 10px;
        }


        .info-stat {

            padding: 15px;

            border-radius: 13px;

            background:
                rgba(255,255,255,.08);

            border:
                1px solid rgba(255,255,255,.08);

            transition: .3s ease;
        }


        .info-stat:hover {

            transform:
                translateY(-4px);

            background:
                rgba(255,255,255,.13);
        }


        .info-stat strong {

            display: block;

            font-size: 18px;
        }


        .info-stat span {

            color:
                rgba(255,255,255,.60);

            font-size: 8px;
        }


        /* =========================================================
           CTA
        ========================================================== */

        .cta-section {

            position: relative;

            padding: 85px 0;

            overflow: hidden;

            background:
                var(--gradient-soft);
        }


        .cta-box {

            position: relative;

            overflow: hidden;

            padding: 55px 40px;

            border-radius: 26px;

            text-align: center;

            color: white;

            background:
                var(--gradient-dark);

            box-shadow:
                var(--shadow-lg);
        }


        .cta-box::before {

            content: "";

            position: absolute;

            width: 250px;
            height: 250px;

            border-radius: 50%;

            border:
                1px solid rgba(255,255,255,.08);

            left: -100px;
            top: -130px;
        }


        .cta-box::after {

            content: "";

            position: absolute;

            width: 280px;
            height: 280px;

            border-radius: 50%;

            background:
                rgba(53,198,255,.08);

            right: -130px;
            bottom: -170px;
        }


        .cta-content {

            position: relative;

            z-index: 2;
        }


        .cta-box h2 {

            font-size: 31px;

            margin-bottom: 11px;
        }


        .cta-box p {

            color:
                rgba(255,255,255,.70);

            font-size: 12px;

            max-width: 570px;

            margin:
                0 auto 25px;
        }


        /* =========================================================
           CONTACT
        ========================================================== */

        .contact-card {

            height: 100%;

            display: flex;

            align-items: flex-start;

            gap: 13px;

            padding: 23px;

            border-radius: 18px;

            background: white;

            border:
                1px solid var(--border);

            box-shadow:
                var(--shadow-sm);

            transition: .35s ease;
        }


        .contact-card:hover {

            transform:
                translateY(-6px);

            box-shadow:
                var(--shadow-md);
        }


        .contact-icon {

            flex-shrink: 0;

            width: 43px;
            height: 43px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 12px;

            color: var(--primary);

            background:
                #edf6ff;

            font-size: 17px;
        }


        .contact-card h6 {

            color: var(--deep);

            font-size: 12px;

            margin-bottom: 5px;
        }


        .contact-card p {

            color: var(--muted);

            font-size: 9px;

            margin: 0;
        }


        /* =========================================================
           FOOTER
        ========================================================== */

        footer {

            padding: 58px 0 23px;

            background:
                var(--deep);

            color: white;
        }


        .footer-brand {

            display: flex;

            align-items: center;

            gap: 10px;

            margin-bottom: 14px;
        }


        .footer-brand-logo {

            width: 40px;
            height: 40px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 11px;

            background:
                linear-gradient(
                    135deg,
                    rgba(22,119,255,.8),
                    rgba(7,95,199,.8)
                );

            color: white;
        }


        .footer-brand strong {

            display: block;

            font-family: 'Poppins', sans-serif;

            font-size: 16px;
        }


        .footer-brand small {

            color:
                rgba(255,255,255,.48);

            font-size: 7px;

            letter-spacing: 1px;
        }


        .footer-description {

            color:
                rgba(255,255,255,.55);

            max-width: 370px;

            font-size: 10px;
        }


        .footer-title {

            font-size: 11px;

            font-weight: 800;

            margin-bottom: 14px;
        }


        .footer-links {

            display: flex;

            justify-content: flex-end;

            gap: 18px;

            flex-wrap: wrap;
        }


        .footer-links a {

            color:
                rgba(255,255,255,.55);

            font-size: 9px;

            transition: .25s ease;
        }


        .footer-links a:hover {

            color: white;
        }


        footer hr {

            margin:
                33px 0 19px;

            border-color:
                rgba(255,255,255,.09);
        }


        .footer-bottom {

            display: flex;

            align-items: center;

            justify-content: space-between;
        }


        .footer-bottom p {

            color:
                rgba(255,255,255,.42);

            font-size: 8px;

            margin: 0;
        }


        .back-top {

            width: 34px;
            height: 34px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 9px;

            color: white;

            background:
                rgba(255,255,255,.08);

            transition: .25s ease;
        }


        .back-top:hover {

            color: white;

            background:
                var(--primary);

            transform:
                translateY(-3px);
        }


        /* =========================================================
           RESPONSIVE TABLET
        ========================================================== */

        @media (max-width: 991px) {

            .desktop-menu {
                display: none;
            }

            .hero {

                padding-top: 125px;

                padding-bottom: 75px;
            }


            .hero-content {

                text-align: center;

                margin:
                    0 auto;
            }


            .hero-description {

                margin-left: auto;
                margin-right: auto;
            }


            .hero-buttons,
            .hero-info {

                justify-content: center;
            }


            .dashboard-wrapper {

                margin:
                    35px auto 0;

                max-width: 520px;
            }


            .footer-links {

                justify-content:
                    flex-start;

                margin-top: 20px;
            }


            .footer-title {

                text-align:
                    left !important;
            }
        }


        @media (min-width: 992px) {

            .mobile-menu {

                display:
                    none !important;
            }
        }


        /* =========================================================
           MOBILE
        ========================================================== */

        @media (max-width: 575px) {

            .navbar-custom {

                padding:
                    9px 0;
            }


            .brand-logo {

                width: 39px;
                height: 39px;

                font-size: 17px;
            }


            .brand-title {

                font-size: 16px;
            }


            .brand-subtitle {

                font-size: 6px;
            }


            .hero {

                min-height:
                    auto;

                padding:
                    120px 0 70px;
            }


            .hero h1 {

                font-size: 34px;

                letter-spacing:
                    -1.4px;
            }


            .hero-description {

                font-size: 12px;
            }


            .hero-buttons {

                flex-direction:
                    column;

                width: 100%;
            }


            .btn-primary-custom,
            .btn-outline-custom {

                width: 100%;
            }


            .hero-info {

                gap: 11px;

                justify-content:
                    center;
            }


            .dashboard-wrapper {

                margin-top:
                    35px;
            }


            .dashboard-card {

                padding:
                    16px;

                border-radius:
                    20px;
            }


            .dashboard-header {

                align-items:
                    flex-start;
            }


            .dashboard-title small {

                max-width:
                    170px;
            }


            .system-status {

                font-size:
                    7px;

                padding:
                    6px 8px;
            }


            .mini-stats {

                gap:
                    8px;
            }


            .mini-stat {

                min-height:
                    125px;

                padding:
                    13px;
            }


            .mini-stat-icon {

                width:
                    35px;

                height:
                    35px;

                margin-bottom:
                    11px;
            }


            .mini-stat h4 {

                font-size:
                    26px;

                min-height:
                    26px;
            }


            .mini-stat-label {

                font-size:
                    8px;
            }


            .dashboard-footer {

                flex-direction:
                    column;

                align-items:
                    flex-start;

                gap:
                    7px;
            }


            .section {

                padding:
                    65px 0;
            }


            .section-title {

                font-size:
                    27px;
            }


            .info-panel {

                padding:
                    30px 24px;

                margin-top:
                    10px;
            }


            .info-panel h3 {

                font-size:
                    26px;
            }


            .cta-box {

                padding:
                    38px 20px;
            }


            .cta-box h2 {

                font-size:
                    25px;
            }


            .footer-bottom {

                gap:
                    15px;
            }
        }


        /* =========================================================
           REDUCED MOTION
        ========================================================== */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {

                animation-duration:
                    .01ms !important;

                animation-iteration-count:
                    1 !important;

                scroll-behavior:
                    auto !important;

                transition-duration:
                    .01ms !important;
            }
        }


/* =========================================================
   PREMIUM COLOR SYSTEM — SIMARSIP / DISKOMINFOSAN ACEH TAMIANG
   Palette: Navy • Royal Blue • Cyan • Teal • Warm Gold
   Tujuan: konsisten, elegan, resmi, tidak terlalu ramai.
========================================================= */

:root {
    --primary: #1261A6 !important;
    --primary-2: #0B78C5 !important;
    --primary-dark: #084B83 !important;
    --deep: #071E3D !important;

    --cyan: #21B6D7 !important;
    --purple: #5B6EE1 !important;
    --teal: #0E8F9F !important;
    --gold: #E6A62C !important;

    --bg: #F4F8FC !important;
    --bg-soft: #EAF4FB !important;
    --white: #FFFFFF !important;

    --text: #172B45 !important;
    --muted: #61738A !important;
    --muted-light: #94A6BA !important;

    --border: #DCE8F2 !important;
    --success: #159A68 !important;

    --shadow-sm: 0 10px 30px rgba(7, 30, 61, .07) !important;
    --shadow-md: 0 18px 50px rgba(7, 30, 61, .11) !important;
    --shadow-lg: 0 30px 90px rgba(7, 30, 61, .18) !important;

    --gradient-main: linear-gradient(135deg, #0B78C5 0%, #1261A6 48%, #084B83 100%) !important;
    --gradient-soft: linear-gradient(135deg, #F4FAFE 0%, #EAF4FB 52%, #F7FBFF 100%) !important;
    --gradient-dark: linear-gradient(135deg, #061A34 0%, #084B83 58%, #0B78C5 100%) !important;
    --gradient-cyan: linear-gradient(135deg, #21B6D7 0%, #0E8F9F 100%) !important;
}

/* ---------- BODY / SECTION BACKGROUNDS ---------- */
body {
    background: #FFFFFF;
}

.stats-section {
    background:
        linear-gradient(180deg, #F8FBFE 0%, #EDF6FC 100%) !important;
}

.section {
    position: relative;
}

.section:nth-of-type(even) {
    background: #FFFFFF;
}

.section-soft {
    background:
        radial-gradient(circle at 10% 20%, rgba(33,182,215,.07), transparent 25%),
        linear-gradient(135deg, #F3F8FC 0%, #EAF4FB 100%) !important;
}

/* ---------- NAVBAR ---------- */
.navbar-custom {
    background: rgba(255,255,255,.90) !important;
    border-bottom: 1px solid rgba(18,97,166,.12) !important;
}

.navbar-custom.scrolled {
    background: rgba(255,255,255,.98) !important;
    box-shadow: 0 12px 35px rgba(7,30,61,.12) !important;
}

.brand-title {
    color: var(--deep) !important;
}

.brand-subtitle {
    color: #71849A !important;
}

.desktop-menu {
    background: #F4F8FC !important;
    border-color: #DCE8F2 !important;
}

.desktop-menu a:hover,
.desktop-menu a.active {
    color: var(--primary) !important;
    background: #FFFFFF !important;
    box-shadow: 0 5px 16px rgba(18,97,166,.10) !important;
}

.btn-login,
.btn-primary-custom,
.mobile-menu .mobile-login {
    background: var(--gradient-main) !important;
}

/* ---------- HERO ---------- */
.hero {
    background: var(--deep) !important;
}

.hero-slide::before {
    background:
        radial-gradient(circle at 75% 35%, rgba(33,182,215,.24), transparent 28%),
        radial-gradient(circle at 88% 78%, rgba(11,120,197,.22), transparent 24%) !important;
}

.hero-slide::after {
    background:
        linear-gradient(
            90deg,
            rgba(6,26,52,.97) 0%,
            rgba(6,26,52,.88) 38%,
            rgba(8,75,131,.66) 68%,
            rgba(8,75,131,.42) 100%
        ) !important;
}

.hero-badge {
    background: rgba(33,182,215,.11) !important;
    border-color: rgba(103,218,237,.28) !important;
}

.hero-badge i {
    color: #65D5E5 !important;
}

.hero h1 span {
    background: linear-gradient(90deg, #69D9EA 0%, #70B9FF 55%, #B9D8FF 100%) !important;
    -webkit-background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
}

.hero-info-item i {
    color: #67D7E8 !important;
}

.btn-outline-custom {
    background: rgba(255,255,255,.08) !important;
    border-color: rgba(255,255,255,.25) !important;
}

.btn-outline-custom:hover {
    background: rgba(33,182,215,.15) !important;
    border-color: rgba(103,218,237,.35) !important;
}

/* ---------- DASHBOARD ---------- */
.dashboard-card {
    background:
        linear-gradient(145deg, rgba(255,255,255,.99), rgba(242,248,253,.97)) !important;
    border-color: rgba(255,255,255,.88) !important;
    box-shadow: 0 35px 100px rgba(0,25,55,.30) !important;
}

.dashboard-card::before {
    background: rgba(33,182,215,.08) !important;
}

.dashboard-card::after {
    background: rgba(18,97,166,.06) !important;
}

.dashboard-title-icon {
    background: var(--gradient-main) !important;
}

.system-status {
    color: #12815A !important;
    background: #EAF9F3 !important;
}

.system-status span {
    background: #159A68 !important;
}

.mini-stat {
    background: rgba(255,255,255,.96) !important;
    border-color: #DCE8F2 !important;
}

.mini-stat:hover {
    border-color: rgba(18,97,166,.28) !important;
    box-shadow: 0 18px 34px rgba(7,30,61,.10) !important;
}

.mini-stat::before {
    background: rgba(18,97,166,.045) !important;
}

/* Setiap statistik punya aksen yang masih satu keluarga warna */
.mini-stat:nth-child(1) .mini-stat-icon {
    color: #1261A6 !important;
    background: linear-gradient(135deg,#E8F3FC,#D9ECFA) !important;
}
.mini-stat:nth-child(2) .mini-stat-icon {
    color: #0E8F9F !important;
    background: linear-gradient(135deg,#E7F9FB,#D6F1F4) !important;
}
.mini-stat:nth-child(3) .mini-stat-icon {
    color: #4D68C9 !important;
    background: linear-gradient(135deg,#EEF0FF,#E1E6FF) !important;
}
.mini-stat:nth-child(4) .mini-stat-icon {
    color: #B77B18 !important;
    background: linear-gradient(135deg,#FFF7E5,#FDECC7) !important;
}

.mini-stat:nth-child(1) .mini-stat-number-line {
    background: linear-gradient(90deg,#1261A6,transparent) !important;
}
.mini-stat:nth-child(2) .mini-stat-number-line {
    background: linear-gradient(90deg,#0E8F9F,transparent) !important;
}
.mini-stat:nth-child(3) .mini-stat-number-line {
    background: linear-gradient(90deg,#5B6EE1,transparent) !important;
}
.mini-stat:nth-child(4) .mini-stat-number-line {
    background: linear-gradient(90deg,#E6A62C,transparent) !important;
}

/* ---------- STATISTICS BAR ---------- */
.stat-item-icon {
    color: var(--primary) !important;
    background: #FFFFFF !important;
    border: 1px solid #E0EBF4;
}

.stat-item:nth-child(2) .stat-item-icon {
    color: var(--teal) !important;
}

.stat-item:nth-child(3) .stat-item-icon {
    color: #5B6EE1 !important;
}

.stat-item:nth-child(4) .stat-item-icon {
    color: #B77B18 !important;
}

.stat-item strong {
    color: var(--deep) !important;
}

/* ---------- SECTION HEADINGS ---------- */
.section-label {
    color: var(--primary) !important;
}

.section-label::before {
    background: var(--gradient-cyan) !important;
}

.section-title {
    color: var(--deep) !important;
}

.section-description {
    color: #61738A !important;
}

/* ---------- ABOUT CARDS ---------- */
.about-card,
.feature-card,
.contact-card {
    background: rgba(255,255,255,.98) !important;
    border-color: #DCE8F2 !important;
    box-shadow: 0 10px 30px rgba(7,30,61,.065) !important;
}

.about-card:hover,
.feature-card:hover,
.contact-card:hover {
    border-color: rgba(18,97,166,.22) !important;
    box-shadow: 0 20px 48px rgba(7,30,61,.11) !important;
}

.about-card::after,
.feature-card::before {
    background: rgba(33,182,215,.055) !important;
}

.about-icon,
.feature-icon,
.info-item-icon,
.contact-icon {
    color: var(--primary) !important;
    background: linear-gradient(135deg,#EAF5FC,#DDEFF9) !important;
}

.feature-card:nth-child(2) .feature-icon {
    color: var(--teal) !important;
    background: linear-gradient(135deg,#E9F9FB,#DDF3F5) !important;
}

.feature-card:nth-child(3) .feature-icon {
    color: #5268CA !important;
    background: linear-gradient(135deg,#EEF0FF,#E4E8FF) !important;
}

.feature-card:nth-child(4) .feature-icon {
    color: #B77B18 !important;
    background: linear-gradient(135deg,#FFF7E6,#FDEDCB) !important;
}

.feature-card:nth-child(5) .feature-icon,
.feature-card:nth-child(6) .feature-icon {
    color: var(--primary) !important;
}

.about-card h5,
.feature-card h5,
.contact-card h6,
.info-item h6 {
    color: var(--deep) !important;
}

/* ---------- INFORMATION PANEL ---------- */
.info-panel {
    background:
        radial-gradient(circle at 90% 10%, rgba(33,182,215,.20), transparent 24%),
        linear-gradient(135deg,#061A34 0%,#084B83 58%,#0B78C5 100%) !important;
}

.info-panel::after {
    background: rgba(33,182,215,.09) !important;
}

.info-stat {
    background: rgba(255,255,255,.075) !important;
    border-color: rgba(255,255,255,.12) !important;
}

.info-stat:hover {
    background: rgba(255,255,255,.13) !important;
}

/* ---------- CTA ---------- */
.cta-section {
    background:
        radial-gradient(circle at 15% 50%, rgba(33,182,215,.08), transparent 26%),
        linear-gradient(135deg,#F3F8FC,#EAF4FB) !important;
}

.cta-box {
    background:
        radial-gradient(circle at 82% 15%, rgba(33,182,215,.18), transparent 25%),
        linear-gradient(135deg,#061A34 0%,#084B83 60%,#0B78C5 100%) !important;
}

.cta-box::after {
    background: rgba(33,182,215,.10) !important;
}

/* ---------- CONTACT ---------- */
.contact-icon {
    color: var(--primary) !important;
}

/* ---------- FOOTER ---------- */
footer {
    background:
        linear-gradient(145deg,#05172E 0%,#071E3D 58%,#084B83 100%) !important;
}

.footer-brand-logo {
    background: linear-gradient(135deg,rgba(11,120,197,.95),rgba(33,182,215,.82)) !important;
}

.footer-links a:hover {
    color: #69D9EA !important;
}

.back-top:hover {
    background: var(--gradient-cyan) !important;
}

/* ---------- MICRO DETAILS ---------- */
a {
    transition: color .25s ease, background .25s ease, border-color .25s ease, transform .25s ease;
}

::selection {
    background: #1261A6;
    color: #FFFFFF;
}

.navbar-toggler {
    color: var(--primary) !important;
    border-color: #DCE8F2 !important;
}

.mobile-menu a:hover,
.mobile-menu a.active {
    color: var(--primary) !important;
    background: #EAF4FB !important;
}

.slider-dot.active {
    background: #FFFFFF !important;
}

/* Fokus visual untuk presentasi */
.btn-primary-custom:hover,
.btn-login:hover {
    box-shadow: 0 17px 38px rgba(18,97,166,.35) !important;
}

@media (max-width: 575px) {
    .section-soft {
        background:
            linear-gradient(180deg,#F3F8FC 0%,#EAF4FB 100%) !important;
    }
}

    

/* =========================================================
   FINAL LAYOUT / SPACING FIX — SIMARSIP
   Fokus: saat menu diklik, judul section langsung terlihat
   dekat di bawah navbar. Jarak atas tidak dibuat terlalu kosong.
========================================================= */

/* Area setiap section dibuat lebih ringkas dan proporsional */
.section {
    padding: 56px 0 78px !important;
    scroll-margin-top: 76px !important;
}

/* Header section tidak terlalu jauh dari kartu */
.section > .container > .row.mb-5 {
    margin-bottom: 34px !important;
}

/* Heading lebih rapat agar konten cepat masuk ke viewport */
.section-label {
    margin-bottom: 9px !important;
}

.section-title {
    margin-bottom: 10px !important;
}

.section-description {
    line-height: 1.65 !important;
}

/* Khusus halaman fitur: tetap lega tetapi tidak membuang ruang */
#fitur {
    padding-top: 56px !important;
    padding-bottom: 78px !important;
}

#fitur .feature-card {
    min-height: 100% !important;
}

/* Tentang */
#tentang {
    padding-top: 58px !important;
    padding-bottom: 78px !important;
}

/* Informasi */
#informasi {
    padding-top: 58px !important;
    padding-bottom: 78px !important;
}

/* Kontak */
#kontak {
    padding-top: 58px !important;
    padding-bottom: 78px !important;
}

/* CTA tidak dibuat terlalu tinggi */
.cta-section {
    padding: 68px 0 !important;
}

/* Navbar sedikit lebih compact sehingga area konten terasa lebih luas */
.navbar-custom {
    padding: 11px 0 !important;
}

.navbar-custom.scrolled {
    padding: 8px 0 !important;
}

/* Saat anchor diklik, browser juga memakai offset yang konsisten */
html {
    scroll-padding-top: 76px !important;
}

/* Scroll target jangan tertutup navbar */
section[id] {
    scroll-margin-top: 76px !important;
}

/* =========================================================
   DESKTOP / LAPTOP
========================================================= */
@media (min-width: 992px) {
    .section {
        padding-top: 56px !important;
        padding-bottom: 78px !important;
    }

    .section > .container > .row.mb-5 {
        margin-bottom: 32px !important;
    }

    #fitur {
        padding-top: 56px !important;
    }
}

/* =========================================================
   TABLET
========================================================= */
@media (max-width: 991px) {
    .section {
        padding: 52px 0 68px !important;
        scroll-margin-top: 70px !important;
    }

    .section > .container > .row.mb-5 {
        margin-bottom: 28px !important;
    }

    html {
        scroll-padding-top: 70px !important;
    }

    section[id] {
        scroll-margin-top: 70px !important;
    }
}

/* =========================================================
   MOBILE
========================================================= */
@media (max-width: 575px) {
    .section {
        padding: 42px 0 58px !important;
        scroll-margin-top: 64px !important;
    }

    .section > .container > .row.mb-5 {
        margin-bottom: 24px !important;
    }

    #fitur,
    #tentang,
    #informasi,
    #kontak {
        padding-top: 42px !important;
        padding-bottom: 58px !important;
    }

    .section-label {
        margin-bottom: 8px !important;
    }

    .section-title {
        margin-bottom: 9px !important;
    }

    .section-description {
        font-size: 12px !important;
    }

    html {
        scroll-padding-top: 64px !important;
    }

    section[id] {
        scroll-margin-top: 64px !important;
    }
}



/* =========================================================
   ULTRA COMPACT SECTION SPACING — FINAL FIX
   Tujuan: setelah menu diklik, judul section langsung berada
   dekat di bawah navbar. Tidak ada ruang kosong berlebihan.
========================================================= */

html {
    scroll-padding-top: 72px !important;
}

section[id] {
    scroll-margin-top: 72px !important;
}

.section {
    padding-top: 22px !important;
    padding-bottom: 64px !important;
}

.section > .container > .row.mb-5 {
    margin-top: 0 !important;
    margin-bottom: 24px !important;
}

.section-label {
    margin-top: 0 !important;
    margin-bottom: 7px !important;
}

.section-title {
    margin-top: 0 !important;
    margin-bottom: 8px !important;
}

.section-description {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}

#tentang,
#fitur,
#informasi,
#kontak {
    padding-top: 22px !important;
    padding-bottom: 64px !important;
}

/* Jangan biarkan margin bawaan Bootstrap membuat heading turun */
#tentang .row.mb-5,
#fitur .row.mb-5,
#informasi .row.mb-5,
#kontak .row.mb-5 {
    margin-top: 0 !important;
    margin-bottom: 24px !important;
}

/* Tampilan fitur dibuat lebih rapat agar kartu cepat terlihat */
#fitur .feature-card {
    min-height: 100% !important;
}

/* Tablet */
@media (max-width: 991px) {
    html {
        scroll-padding-top: 68px !important;
    }

    section[id] {
        scroll-margin-top: 68px !important;
    }

    .section,
    #tentang,
    #fitur,
    #informasi,
    #kontak {
        padding-top: 20px !important;
        padding-bottom: 56px !important;
    }

    .section > .container > .row.mb-5,
    #tentang .row.mb-5,
    #fitur .row.mb-5,
    #informasi .row.mb-5,
    #kontak .row.mb-5 {
        margin-bottom: 22px !important;
    }
}

/* Mobile */
@media (max-width: 575px) {
    html {
        scroll-padding-top: 60px !important;
    }

    section[id] {
        scroll-margin-top: 60px !important;
    }

    .section,
    #tentang,
    #fitur,
    #informasi,
    #kontak {
        padding-top: 16px !important;
        padding-bottom: 48px !important;
    }

    .section > .container > .row.mb-5,
    #tentang .row.mb-5,
    #fitur .row.mb-5,
    #informasi .row.mb-5,
    #kontak .row.mb-5 {
        margin-bottom: 18px !important;
    }
}

</style>

</head>


<body>


{{-- =========================================================
     NAVBAR
========================================================= --}}

<nav id="mainNavbar"
    class="navbar-custom">

    <div class="container">

        <div class="navbar-inner">


            {{-- BRAND --}}

            <a href="#home"
                class="brand">

                <div class="brand-logo">
        <img
            src="{{ asset('images/logo.png') }}"
            alt="Logo Diskominfo"
        >
    </div>

                <div class="brand-text">

                    <span class="brand-title">
                        SIMARSIP
                    </span>

                    <span class="brand-subtitle">
                        DISKOMINFO ACEH TAMIANG
                    </span>

                </div>

            </a>


            {{-- DESKTOP MENU --}}

            <div class="desktop-menu">

                <a href="#home"
                    class="nav-item-link active">

                    <i class="bi bi-house-door"></i>
                    Beranda

                </a>


                <a href="#tentang"
                    class="nav-item-link">

                    <i class="bi bi-info-circle"></i>
                    Tentang

                </a>


                <a href="#fitur"
                    class="nav-item-link">

                    <i class="bi bi-grid"></i>
                    Fitur

                </a>


                <a href="#informasi"
                    class="nav-item-link">

                    <i class="bi bi-lightbulb"></i>
                    Informasi

                </a>


                <a href="#kontak"
                    class="nav-item-link">

                    <i class="bi bi-telephone"></i>
                    Kontak

                </a>

            </div>


            {{-- LOGIN --}}

            <div class="d-flex align-items-center gap-2">

                <a href="{{ route('login') }}"
                    class="btn-login d-none d-lg-inline-flex">

                    <i class="bi bi-box-arrow-in-right"></i>

                    Masuk

                </a>


                <button class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mobileMenu"
                    aria-controls="mobileMenu"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                    <i class="bi bi-list fs-5"></i>

                </button>

            </div>

        </div>


        {{-- MOBILE MENU --}}

        <div id="mobileMenu"
            class="collapse">

            <div class="mobile-menu">

                <a href="#home"
                    class="mobile-link active">

                    <i class="bi bi-house-door"></i>
                    Beranda

                </a>


                <a href="#tentang"
                    class="mobile-link">

                    <i class="bi bi-info-circle"></i>
                    Tentang

                </a>


                <a href="#fitur"
                    class="mobile-link">

                    <i class="bi bi-grid"></i>
                    Fitur

                </a>


                <a href="#informasi"
                    class="mobile-link">

                    <i class="bi bi-lightbulb"></i>
                    Informasi

                </a>


                <a href="#informasi"
                    class="mobile-link">

                    <i class="bi bi-telephone"></i>
                    Kontak

                </a>


                <a href="{{ route('login') }}"
                    class="mobile-link mobile-login">

                    <i class="bi bi-box-arrow-in-right"></i>

                    Masuk ke Sistem

                </a>

            </div>

        </div>

    </div>

</nav>



{{-- =========================================================
     HERO
========================================================= --}}

<section id="home"
    class="hero">


    {{-- BACKGROUND SLIDESHOW --}}

    <div class="hero-slideshow">

        <div class="hero-slide active"
            style="background-image:url('{{ asset('images/hero-1.jpg') }}');">
        </div>

        <div class="hero-slide"
            style="background-image:url('{{ asset('images/hero-2.jpg') }}');">
        </div>

        <div class="hero-slide"
            style="background-image:url('{{ asset('images/hero-3.jpg') }}');">
        </div>

        <div class="hero-slide"
            style="background-image:url('{{ asset('images/hero-4.jpg') }}');">
        </div>

    </div>


    <div class="hero-decoration"></div>


    <div class="container position-relative">

        <div class="row align-items-center g-5">


            {{-- HERO TEXT --}}

            <div class="col-lg-7">

                <div class="hero-content"
                    data-aos="fade-right">


                    <div class="hero-badge">

                        <i class="bi bi-patch-check-fill"></i>

                        Sistem Informasi Resmi

                    </div>


                    <h1>

                        Kelola Surat Lebih

                        <span>
                            Digital
                        </span>

                        & Terintegrasi

                    </h1>


                    <p class="hero-description">

                        SIMARSIP merupakan Sistem Informasi Persuratan
                        untuk membantu pengelolaan surat masuk,
                        surat keluar, Surat Perintah Tugas, serta
                        pengarsipan dokumen secara lebih cepat,
                        terstruktur dan aman.

                    </p>


                    <div class="hero-buttons">

                        <a href="{{ route('login') }}"
                            class="btn-primary-custom">

                            <i class="bi bi-box-arrow-in-right"></i>

                            Masuk ke Sistem

                        </a>


                        <a href="#tentang"
                            class="btn-outline-custom">

                            <i class="bi bi-arrow-down-circle"></i>

                            Pelajari Sistem

                        </a>

                    </div>


                    <div class="hero-info">

                        <div class="hero-info-item">

                            <i class="bi bi-diagram-3"></i>

                            Terintegrasi

                        </div>


                        <div class="hero-info-item">

                            <i class="bi bi-shield-check"></i>

                            Aman

                        </div>


                        <div class="hero-info-item">

                            <i class="bi bi-phone"></i>

                            Responsif

                        </div>

                    </div>

                </div>

            </div>



            {{-- DASHBOARD --}}

            <div class="col-lg-5">

                <div class="dashboard-wrapper"
                    data-aos="fade-left">


                    <div class="dashboard-card">


                        {{-- HEADER --}}

                        <div class="dashboard-header">

                            <div class="dashboard-title">

                                <div class="dashboard-title-icon">

                                    <i class="bi bi-bar-chart-fill"></i>

                                </div>


                                <div>

                                    <h6>
                                        Ringkasan Persuratan
                                    </h6>

                                    <small>
                                        Sistem Informasi DISKOMINFO Aceh Tamiang
                                    </small>

                                </div>

                            </div>


                            <div class="system-status">

                                <span></span>

                                Sistem Aktif

                            </div>

                        </div>



                        {{-- COUNT DATA --}}

                        <div class="mini-stats">


                            {{-- SURAT MASUK --}}

                            <div class="mini-stat">

                                <div class="mini-stat-icon">

                                    <i class="bi bi-envelope-arrow-down"></i>

                                </div>


                                <h4 id="statSuratMasuk">

                                    <span class="data-loading"></span>

                                </h4>


                                <span class="mini-stat-label">
                                    Surat Masuk
                                </span>


                                <div class="mini-stat-number-line"></div>

                            </div>



                            {{-- SURAT KELUAR --}}

                            <div class="mini-stat">

                                <div class="mini-stat-icon">

                                    <i class="bi bi-envelope-arrow-up"></i>

                                </div>


                                <h4 id="statSuratKeluar">

                                    <span class="data-loading"></span>

                                </h4>


                                <span class="mini-stat-label">
                                    Surat Keluar
                                </span>


                                <div class="mini-stat-number-line"></div>

                            </div>



                            {{-- SPT --}}

                            <div class="mini-stat">

                                <div class="mini-stat-icon">

                                    <i class="bi bi-file-earmark-text"></i>

                                </div>


                                <h4 id="statSPT">

                                    <span class="data-loading"></span>

                                </h4>


                                <span class="mini-stat-label">
                                    Surat Tugas / SPT
                                </span>


                                <div class="mini-stat-number-line"></div>

                            </div>



                            {{-- ARSIP --}}

                            <div class="mini-stat">

                                <div class="mini-stat-icon">

                                    <i class="bi bi-archive"></i>

                                </div>


                                <h4 id="statArsip">

                                    <span class="data-loading"></span>

                                </h4>


                                <span class="mini-stat-label">
                                    Arsip Surat
                                </span>


                                <div class="mini-stat-number-line"></div>

                            </div>

                        </div>



                        {{-- DASHBOARD FOOTER --}}

                        <div class="dashboard-footer">

                            <div class="dashboard-footer-item">

                                <i class="bi bi-database-check"></i>

                                Data terhubung dengan sistem

                            </div>


                            <div class="dashboard-footer-item">

                                <i class="bi bi-shield-check"></i>

                                Data aman & terintegrasi

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- SLIDER DOTS --}}

    <div class="slider-controls">

        <button class="slider-dot active"
            data-slide="0">
        </button>

        <button class="slider-dot"
            data-slide="1">
        </button>

        <button class="slider-dot"
            data-slide="2">
        </button>

        <button class="slider-dot"
            data-slide="3">
        </button>

    </div>

</section>



{{-- =========================================================
     STATISTICS
========================================================= --}}

<section class="stats-section">

    <div class="container">

        <div class="row g-3">


            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <div class="stat-item-icon">

                        <i class="bi bi-diagram-3"></i>

                    </div>

                    <div>

                        <strong>
                            01
                        </strong>

                        <span>
                            Platform Terintegrasi
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <div class="stat-item-icon">

                        <i class="bi bi-clock-history"></i>

                    </div>

                    <div>

                        <strong>
                            24/7
                        </strong>

                        <span>
                            Akses Sistem
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <div class="stat-item-icon">

                        <i class="bi bi-file-earmark-check"></i>

                    </div>

                    <div>

                        <strong>
                            100%
                        </strong>

                        <span>
                            Digitalisasi Dokumen
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-6 col-lg-3">

                <div class="stat-item">

                    <div class="stat-item-icon">

                        <i class="bi bi-grid-1x2"></i>

                    </div>

                    <div>

                        <strong>
                            4+
                        </strong>

                        <span>
                            Modul Persuratan
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
     TENTANG
========================================================= --}}

<section id="tentang"
    class="section">

    <div class="container">


        <div class="row mb-5">

            <div class="col-lg-7"
                data-aos="fade-up">

                <div class="section-label">
                    Tentang SIMARSIP
                </div>

                <h2 class="section-title">

                    Administrasi Persuratan
                    Lebih Terorganisir

                </h2>

                <p class="section-description">

                    SIMARSIP membantu proses administrasi
                    persuratan menjadi lebih cepat,
                    terstruktur dan mudah dipantau
                    dalam satu sistem.

                </p>

            </div>

        </div>



        <div class="row g-4">


            <div class="col-md-4"
                data-aos="fade-up">

                <div class="about-card">

                    <div class="about-icon">

                        <i class="bi bi-lightning-charge"></i>

                    </div>

                    <h5>
                        Proses Lebih Cepat
                    </h5>

                    <p>

                        Pengelolaan surat dapat dilakukan
                        secara digital sehingga proses
                        administrasi menjadi lebih efisien.

                    </p>

                </div>

            </div>



            <div class="col-md-4"
                data-aos="fade-up"
                data-aos-delay="100">

                <div class="about-card">

                    <div class="about-icon">

                        <i class="bi bi-folder-check"></i>

                    </div>

                    <h5>
                        Arsip Terstruktur
                    </h5>

                    <p>

                        Dokumen surat tersimpan secara
                        terorganisir sehingga lebih mudah
                        ditemukan kembali.

                    </p>

                </div>

            </div>



            <div class="col-md-4"
                data-aos="fade-up"
                data-aos-delay="200">

                <div class="about-card">

                    <div class="about-icon">

                        <i class="bi bi-shield-lock"></i>

                    </div>

                    <h5>
                        Data Lebih Aman
                    </h5>

                    <p>

                        Data persuratan dikelola menggunakan
                        sistem terpusat sehingga pengelolaan
                        dokumen lebih aman.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
     FITUR
========================================================= --}}

<section id="fitur"
    class="section section-soft">

    <div class="container">


        <div class="row mb-5">

            <div class="col-lg-7"
                data-aos="fade-up">

                <div class="section-label">
                    Fitur Sistem
                </div>

                <h2 class="section-title">

                    Semua Kebutuhan Persuratan
                    Dalam Satu Sistem

                </h2>

                <p class="section-description">

                    SIMARSIP menyediakan berbagai fitur
                    untuk membantu pengelolaan administrasi
                    surat secara digital.

                </p>

            </div>

        </div>



        <div class="row g-4">


            {{-- 1 --}}

            <div class="col-md-6 col-lg-4"
                data-aos="fade-up">

                <div class="feature-card">

                    <div class="feature-icon">

                        <i class="bi bi-envelope-arrow-down"></i>

                    </div>

                    <h5>
                        Surat Masuk
                    </h5>

                    <p>

                        Pencatatan dan pengelolaan
                        surat masuk secara digital
                        dan terstruktur.

                    </p>

                </div>

            </div>



            {{-- 2 --}}

            <div class="col-md-6 col-lg-4"
                data-aos="fade-up"
                data-aos-delay="100">

                <div class="feature-card">

                    <div class="feature-icon">

                        <i class="bi bi-envelope-arrow-up"></i>

                    </div>

                    <h5>
                        Surat Keluar
                    </h5>

                    <p>

                        Kelola surat keluar dengan
                        lebih cepat dan mudah
                        melalui sistem terpusat.

                    </p>

                </div>

            </div>



            {{-- 3 --}}

            <div class="col-md-6 col-lg-4"
                data-aos="fade-up"
                data-aos-delay="200">

                <div class="feature-card">

                    <div class="feature-icon">

                        <i class="bi bi-file-earmark-text"></i>

                    </div>

                    <h5>
                        Surat Perintah Tugas
                    </h5>

                    <p>

                        Membantu pengelolaan dan
                        pencatatan Surat Perintah
                        Tugas secara digital.

                    </p>

                </div>

            </div>



            {{-- 4 --}}

            <div class="col-md-6 col-lg-4"
                data-aos="fade-up">

                <div class="feature-card">

                    <div class="feature-icon">

                        <i class="bi bi-archive"></i>

                    </div>

                    <h5>
                        Arsip Digital
                    </h5>

                    <p>

                        Menyimpan dokumen persuratan
                        secara terstruktur dan mudah
                        diakses kembali.

                    </p>

                </div>

            </div>



            {{-- 5 --}}

            <div class="col-md-6 col-lg-4"
                data-aos="fade-up"
                data-aos-delay="100">

                <div class="feature-card">

                    <div class="feature-icon">

                        <i class="bi bi-search"></i>

                    </div>

                    <h5>
                        Pencarian Dokumen
                    </h5>

                    <p>

                        Temukan dokumen persuratan
                        dengan lebih cepat menggunakan
                        pencarian sistem.

                    </p>

                </div>

            </div>



            {{-- 6 --}}

            <div class="col-md-6 col-lg-4"
                data-aos="fade-up"
                data-aos-delay="200">

                <div class="feature-card">

                    <div class="feature-icon">

                        <i class="bi bi-bar-chart"></i>

                    </div>

                    <h5>
                        Laporan Persuratan
                    </h5>

                    <p>

                        Memudahkan pemantauan dan
                        penyajian informasi persuratan
                        secara terpusat.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
     INFORMASI
========================================================= --}}

<section id="informasi"
    class="section">

    <div class="container">

        <div class="row align-items-center g-5">


            <div class="col-lg-6"
                data-aos="fade-right">

                <div class="section-label">
                    Informasi
                </div>

                <h2 class="section-title">

                    Digitalisasi Persuratan
                    Untuk Administrasi
                    Yang Lebih Efisien

                </h2>

                <p class="section-description">

                    Dengan SIMARSIP, proses pengelolaan
                    dokumen persuratan dapat dilakukan
                    secara lebih terpusat dan terorganisir.

                </p>



                <div class="info-list">


                    <div class="info-item">

                        <div class="info-item-icon">

                            <i class="bi bi-diagram-3"></i>

                        </div>

                        <div>

                            <h6>
                                Pengelolaan Terpusat
                            </h6>

                            <p>

                                Seluruh proses persuratan
                                dikelola dalam satu sistem.

                            </p>

                        </div>

                    </div>



                    <div class="info-item">

                        <div class="info-item-icon">

                            <i class="bi bi-clock"></i>

                        </div>

                        <div>

                            <h6>
                                Menghemat Waktu
                            </h6>

                            <p>

                                Proses pencatatan dan pencarian
                                dokumen menjadi lebih cepat.

                            </p>

                        </div>

                    </div>



                    <div class="info-item">

                        <div class="info-item-icon">

                            <i class="bi bi-shield-check"></i>

                        </div>

                        <div>

                            <h6>
                                Pengelolaan Aman
                            </h6>

                            <p>

                                Data persuratan dikelola
                                menggunakan sistem digital.

                            </p>

                        </div>

                    </div>


                </div>

            </div>



            <div class="col-lg-6"
                data-aos="fade-left">

                <div class="info-panel">

                    <div class="info-panel-content">


                        <div class="info-panel-label">

                            SIMARSIP

                        </div>


                        <h3>

                            Persuratan Digital
                            Lebih Mudah.

                        </h3>


                        <p>

                            Satu platform untuk mendukung
                            pengelolaan surat dan arsip
                            DISKOMINFO Aceh Tamiang.

                        </p>


                        <div class="info-panel-stat">


                            <div class="info-stat">

                                <strong>
                                    Cepat
                                </strong>

                                <span>
                                    Proses lebih efisien
                                </span>

                            </div>


                            <div class="info-stat">

                                <strong>
                                    Aman
                                </strong>

                                <span>
                                    Data lebih terlindungi
                                </span>

                            </div>


                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
     CTA
========================================================= --}}

<section class="cta-section">

    <div class="container">

        <div class="cta-box"
            data-aos="zoom-in">

            <div class="cta-content">

                <h2>

                    Siap Mengelola Persuratan
                    Secara Digital?

                </h2>


                <p>

                    Gunakan SIMARSIP untuk membantu
                    proses administrasi persuratan menjadi
                    lebih cepat, terstruktur dan efisien.

                </p>


                <a href="{{ route('login') }}"
                    class="btn-primary-custom">

                    <i class="bi bi-box-arrow-in-right"></i>

                    Masuk ke Sistem

                </a>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
     KONTAK
========================================================= --}}

<section id="kontak"
    class="section section-soft">

    <div class="container">


        <div class="row mb-5">

            <div class="col-lg-7"
                data-aos="fade-up">

                <div class="section-label">
                    Kontak
                </div>

                <h2 class="section-title">
                    Informasi Kontak
                </h2>

                <p class="section-description">

                    Informasi umum mengenai
                    SIMARSIP dan DISKOMINFO Aceh Tamiang.

                </p>

            </div>

        </div>



        <div class="row g-4">


            <div class="col-md-4"
                data-aos="fade-up">

                <div class="contact-card">

                    <div class="contact-icon">

                        <i class="bi bi-geo-alt"></i>

                    </div>

                    <div>

                        <h6>
                            Alamat
                        </h6>

                        <p>

                            Jl. Ir. H. Djuanda, Komplek Perkantoran Pemerintah Kabupaten Aceh Tamiang, Kabupaten Aceh Tamiang, Provinsi Aceh

                        </p>

                    </div>

                </div>

            </div>



            <div class="col-md-4"
                data-aos="fade-up"
                data-aos-delay="100">

                <div class="contact-card">

                    <div class="contact-icon">

                        <i class="bi bi-envelope"></i>

                    </div>

                    <div>

                        <h6>
                            Email
                        </h6>

                        <p>

                            Gunakan kanal email resmi
                            instansi untuk kebutuhan
                            komunikasi dan informasi.

                        </p>

                    </div>

                </div>

            </div>



            <div class="col-md-4"
                data-aos="fade-up"
                data-aos-delay="200">

                <div class="contact-card">

                    <div class="contact-icon">

                        <i class="bi bi-headset"></i>

                    </div>

                    <div>

                        <h6>
                            Dukungan Sistem
                        </h6>

                        <p>

                            Hubungi pengelola sistem
                            apabila membutuhkan bantuan
                            penggunaan SIMARSIP.

                        </p>

                    </div>

                </div>

            </div>

            </div>

    </div>

</section>



{{-- =========================================================
     FOOTER
========================================================= --}}

<footer>

    <div class="container">

        <div class="row">


            <div class="col-lg-6">

                <div class="footer-brand">

                    <div class="footer-brand-logo">

                        <i class="bi bi-envelope-paper-fill"></i>

                    </div>

                    <div>

                        <strong>
                            SIMARSIP
                        </strong>

                        <small>
                            DISKOMINFO ACEH TAMIANG
                        </small>

                    </div>

                </div>


                <p class="footer-description">

                    Sistem Informasi Persuratan untuk
                    mendukung digitalisasi pengelolaan
                    administrasi persuratan DISKOMINFO
                    Aceh Tamiang.

                </p>

            </div>



            <div class="col-lg-6">

                <div class="footer-title text-lg-end">

                    Navigasi

                </div>


                <div class="footer-links">

                    <a href="#home">
                        Beranda
                    </a>

                    <a href="#tentang">
                        Tentang
                    </a>

                    <a href="#fitur">
                        Fitur
                    </a>

                    <a href="#informasi">
                        Informasi
                    </a>

                    <a href="#informasi">
                        Kontak
                    </a>

                    <a href="{{ route('login') }}">
                        Login
                    </a>

                </div>

            </div>

        </div>


        <hr>


        <div class="footer-bottom">

            <p>

                © {{ date('Y') }}
                SIMARSIP.
                DISKOMINFO Aceh Tamiang.

            </p>


            <a href="#home"
                class="back-top"
                aria-label="Kembali ke atas">

                <i class="bi bi-arrow-up"></i>

            </a>

        </div>

    </div>

</footer>



{{-- =========================================================
     BOOTSTRAP JS
========================================================= --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


{{-- =========================================================
     AOS JS
========================================================= --}}

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js">
</script>



<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        /* =====================================================
           AOS
        ====================================================== */

        AOS.init({

            duration: 800,

            once: true,

            offset: 80

        });



        /* =====================================================
           NAVBAR SCROLL
        ====================================================== */

        const navbar =
            document.getElementById(
                'mainNavbar'
            );


        function handleNavbar() {

            if (window.scrollY > 30) {

                navbar.classList.add(
                    'scrolled'
                );

            } else {

                navbar.classList.remove(
                    'scrolled'
                );

            }

        }


        handleNavbar();


        window.addEventListener(
            'scroll',
            handleNavbar
        );



        /* =====================================================
           HERO SLIDESHOW
        ====================================================== */

        const slides =
            document.querySelectorAll(
                '.hero-slide'
            );


        const dots =
            document.querySelectorAll(
                '.slider-dot'
            );


        let currentSlide = 0;


        function showSlide(index) {

            slides.forEach(
                slide => {

                    slide.classList.remove(
                        'active'
                    );

                }
            );


            dots.forEach(
                dot => {

                    dot.classList.remove(
                        'active'
                    );

                }
            );


            if (slides[index]) {

                slides[index].classList.add(
                    'active'
                );

            }


            if (dots[index]) {

                dots[index].classList.add(
                    'active'
                );

            }


            currentSlide = index;

        }


        function nextSlide() {

            const next =
                (
                    currentSlide + 1
                )
                %
                slides.length;


            showSlide(next);

        }


        let slideInterval =
            setInterval(
                nextSlide,
                5500
            );


        dots.forEach(
            (dot, index) => {

                dot.addEventListener(
                    'click',
                    function () {

                        showSlide(index);


                        clearInterval(
                            slideInterval
                        );


                        slideInterval =
                            setInterval(
                                nextSlide,
                                5500
                            );

                    }
                );

            }
        );



        /* =====================================================
           ACTIVE NAVIGATION
        ====================================================== */

        const sections =
            document.querySelectorAll(
                'section[id]'
            );


        const navLinks =
            document.querySelectorAll(
                '.nav-item-link'
            );


        const mobileLinks =
            document.querySelectorAll(
                '.mobile-link'
            );


        function setActiveNav(current) {

            navLinks.forEach(
                link => {

                    link.classList.remove(
                        'active'
                    );


                    if (
                        link.getAttribute(
                            'href'
                        )
                        ===
                        '#' + current
                    ) {

                        link.classList.add(
                            'active'
                        );

                    }

                }
            );


            mobileLinks.forEach(
                link => {

                    link.classList.remove(
                        'active'
                    );


                    if (
                        link.getAttribute(
                            'href'
                        )
                        ===
                        '#' + current
                    ) {

                        link.classList.add(
                            'active'
                        );

                    }

                }
            );

        }


        function updateActiveNav() {

            let current = 'home';


            sections.forEach(
                section => {

                    const sectionTop =
                        section.offsetTop - 180;


                    if (
                        window.scrollY >=
                        sectionTop
                    ) {

                        current =
                            section.getAttribute(
                                'id'
                            );

                    }

                }
            );


            setActiveNav(current);

        }


        window.addEventListener(
            'scroll',
            updateActiveNav
        );


        updateActiveNav();



        /* =====================================================
           MOBILE MENU
        ====================================================== */

        mobileLinks.forEach(
            link => {

                link.addEventListener(
                    'click',
                    function () {

                        const menu =
                            document.getElementById(
                                'mobileMenu'
                            );


                        const collapse =
                            bootstrap.Collapse
                                .getInstance(menu);


                        if (collapse) {

                            collapse.hide();

                        }

                    }
                );

            }
        );



        /* =====================================================
           SMOOTH SCROLL
        ====================================================== */

        document
            .querySelectorAll(
                'a[href^="#"]'
            )
            .forEach(
                anchor => {

                    anchor.addEventListener(
                        'click',
                        function (event) {

                            const targetId =
                                this.getAttribute(
                                    'href'
                                );


                            if (
                                targetId === '#'
                            ) {

                                return;

                            }


                            const target =
                                document.querySelector(
                                    targetId
                                );


                            if (!target) {

                                return;

                            }


                            event.preventDefault();


                            const navbarHeight =
                                navbar.offsetHeight;

                            /*
                             * Section diberi padding atas yang lebih kecil.
                             * Scroll diarahkan tepat di bawah navbar agar
                             * judul section tidak terasa terlalu turun.
                             */
                            const targetPosition =
                                target.getBoundingClientRect().top
                                + window.scrollY
                                - navbarHeight
                                + 4;

                            window.scrollTo({
                                top: Math.max(0, targetPosition),
                                behavior: 'smooth'
                            });

                        }
                    );

                }
            );



        /* =====================================================
           COUNT ANIMATION
        ====================================================== */

        function animateCount(
            element,
            target
        ) {

            if (!element) {

                return;

            }


            target =
                Number(target) || 0;


            const duration = 1200;


            const startTime =
                performance.now();


            function update(currentTime) {

                const elapsed =
                    currentTime
                    -
                    startTime;


                const progress =
                    Math.min(
                        elapsed /
                        duration,
                        1
                    );


                const eased =
                    1 -
                    Math.pow(
                        1 - progress,
                        3
                    );


                const currentValue =
                    Math.floor(
                        eased *
                        target
                    );


                element.textContent =
                    currentValue.toLocaleString(
                        'id-ID'
                    );


                if (
                    progress < 1
                ) {

                    requestAnimationFrame(
                        update
                    );

                } else {

                    element.textContent =
                        target.toLocaleString(
                            'id-ID'
                        );

                }

            }


            requestAnimationFrame(
                update
            );

        }



        /* =====================================================
           LOAD COUNT DARI LARAVEL
        ====================================================== */

        async function loadDashboardCounts() {

            try {


                const response =
                    await fetch(
                        "{{ route('dashboard.counts') }}",
                        {

                            method:
                                'GET',

                            headers: {

                                'Accept':
                                    'application/json',

                                'X-Requested-With':
                                    'XMLHttpRequest'

                            }

                        }
                    );


                if (!response.ok) {

                    throw new Error(
                        'HTTP Error: '
                        +
                        response.status
                    );

                }


                const result =
                    await response.json();


                console.log(
                    'DATA DASHBOARD:',
                    result
                );


                if (!result.success) {

                    throw new Error(
                        result.message
                        ||
                        'Gagal mengambil data dashboard.'
                    );

                }


                /* =============================================
                   SURAT MASUK
                ============================================== */

                animateCount(

                    document.getElementById(
                        'statSuratMasuk'
                    ),

                    result.data.surat_masuk

                );


                /* =============================================
                   SURAT KELUAR
                ============================================== */

                animateCount(

                    document.getElementById(
                        'statSuratKeluar'
                    ),

                    result.data.surat_keluar

                );


                /* =============================================
                   SPT
                ============================================== */

                animateCount(

                    document.getElementById(
                        'statSPT'
                    ),

                    result.data.spt

                );


                /* =============================================
                   ARSIP
                ============================================== */

                animateCount(

                    document.getElementById(
                        'statArsip'
                    ),

                    result.data.arsip

                );


            } catch (error) {


                console.error(
                    'Gagal memuat jumlah surat:',
                    error
                );


                document.getElementById(
                    'statSuratMasuk'
                ).textContent = '-';


                document.getElementById(
                    'statSuratKeluar'
                ).textContent = '-';


                document.getElementById(
                    'statSPT'
                ).textContent = '-';


                document.getElementById(
                    'statArsip'
                ).textContent = '-';

            }

        }



        /* =====================================================
           JALANKAN COUNT
        ====================================================== */

        loadDashboardCounts();


    }

);

</script>


</body>

</html>