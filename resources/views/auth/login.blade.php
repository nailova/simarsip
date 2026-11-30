<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="theme-color"
          content="#075fc7">

    <meta name="description"
          content="SIMARSIP - Sistem Informasi Manajemen Arsip Dinas Komunikasi, Informatika dan Persandian Kabupaten Aceh Tamiang">

    <link rel="icon"
          type="image/png"
          href="{{ asset('images/logo-simarsip.png') }}">

    <link rel="shortcut icon"
          href="{{ asset('favicon.ico') }}?v=5">

    <title>SIMARSIP - Login</title>


    <!-- =========================================================
         GOOGLE FONT
    ========================================================== -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap"
          rel="stylesheet">


    <!-- =========================================================
         CSS
    ========================================================== -->

    <style>

        /* =========================================================
           ROOT
        ========================================================== */

        :root {

            --blue-950: #031d3d;
            --blue-900: #052d5b;
            --blue-800: #074986;
            --blue-700: #075fc7;
            --blue-600: #087df0;
            --blue-500: #1595ff;

            --white: #ffffff;

            --text: #17324f;
            --muted: #6b8097;

            --input-bg: #f7faff;

            --border-light: rgba(255,255,255,.35);

            --shadow:
                0 25px 70px rgba(0, 20, 55, .30);

            --radius: 18px;
        }


        /* =========================================================
           RESET
        ========================================================== */

        *,
        *::before,
        *::after {

            margin: 0;
            padding: 0;

            box-sizing: border-box;
        }


        html {

            width: 100%;
            height: 100%;

            scroll-behavior: smooth;
        }


        body {

            width: 100%;
            min-height: 100vh;

            font-family: "Inter", Arial, sans-serif;

            color: var(--white);

            overflow: hidden;

            background:
                linear-gradient(
                    90deg,
                    rgba(3, 26, 61, .96) 0%,
                    rgba(4, 48, 92, .88) 35%,
                    rgba(5, 76, 138, .65) 70%,
                    rgba(7, 91, 160, .48) 100%
                ),
                url("{{ asset('images/gedung-dinas.jpg') }}")
                center center / cover no-repeat;
        }


        /* =========================================================
           BACKGROUND OVERLAY
        ========================================================== */

        body::before {

            content: "";

            position: fixed;

            inset: 0;

            z-index: 0;

            pointer-events: none;

            background:

                radial-gradient(
                    circle at 80% 15%,
                    rgba(41, 157, 255, .22),
                    transparent 28%
                ),

                radial-gradient(
                    circle at 15% 85%,
                    rgba(0, 123, 255, .15),
                    transparent 30%
                ),

                linear-gradient(
                    180deg,
                    rgba(0, 18, 45, .04),
                    rgba(0, 21, 53, .30)
                );
        }


        /* =========================================================
           PAGE
        ========================================================== */

        .page {

            position: relative;

            z-index: 1;

            width: 100%;
            height: 100vh;

            min-height: 600px;

            padding:
                20px
                clamp(28px, 5vw, 80px)
                15px;

            display: flex;

            flex-direction: column;
        }


        /* =========================================================
           TOP BRAND
        ========================================================== */

        .brand {

            display: flex;

            align-items: center;

            gap: 12px;

            flex-shrink: 0;

            width: max-content;
        }


        .brand-icon {

            width: 48px;
            height: 48px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 13px;

            background:
                linear-gradient(
                    145deg,
                    #2499ff,
                    #0759c9
                );

            border:
                1px solid
                rgba(255,255,255,.22);

            box-shadow:

                0 10px 25px
                rgba(0, 86, 190, .28),

                inset 0 1px 0
                rgba(255,255,255,.35);
        }


        .brand-icon svg {

            width: 27px;
            height: 27px;
        }


        .brand-name {

            font-family: "Poppins", sans-serif;

            font-size: 22px;

            line-height: 1;

            font-weight: 800;

            letter-spacing: -.7px;
        }


        .brand-sub {

            margin-top: 5px;

            font-size: 10px;

            font-weight: 500;

            color:
                rgba(255,255,255,.70);

            letter-spacing: .1px;
        }


        /* =========================================================
           MAIN AREA
        ========================================================== */

        .main {

            flex: 1;

            width: 100%;

            max-width: 1320px;

            margin:
                0 auto;

            display: grid;

            grid-template-columns:
                minmax(0, 1fr)
                440px;

            align-items: center;

            gap: clamp(50px, 7vw, 105px);

            min-height: 0;
        }


        /* =========================================================
           INTRO SECTION
        ========================================================== */

        .intro {

            width: 100%;

            max-width: 620px;

            transform:
                translateY(-4px);
        }


        .welcome {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            padding:
                7px 14px;

            border-radius: 50px;

            background:
                linear-gradient(
                    135deg,
                    rgba(8,132,245,.96),
                    rgba(9,103,208,.96)
                );

            border:
                1px solid
                rgba(255,255,255,.20);

            box-shadow:
                0 8px 20px
                rgba(0, 92, 210, .20);

            font-size: 12px;

            font-weight: 700;
        }


        .welcome::before {

            content: "";

            width: 6px;
            height: 6px;

            border-radius: 50%;

            background: #fff;

            box-shadow:
                0 0 10px
                rgba(255,255,255,.9);
        }


        /* =========================================================
           TITLE
        ========================================================== */

        .title {

            margin-top: 13px;

            margin-bottom: 0;

            font-family: "Poppins", sans-serif;

            font-size:
                clamp(52px, 5.2vw, 76px);

            line-height: .96;

            font-weight: 800;

            letter-spacing: -3.8px;

            color: #ffffff;
        }


        .title span {

            color:
                #1596ff;

            text-shadow:
                0 0 25px
                rgba(21,150,255,.15);
        }


        /* =========================================================
           DECORATIVE LINE
        ========================================================== */

        .line {

            position: relative;

            width: 235px;

            height: 4px;

            margin:
                15px 0 17px;

            border-radius: 20px;

            overflow: hidden;

            background:
                rgba(255,255,255,.18);
        }


        .line::before {

            content: "";

            position: absolute;

            inset: 0;

            width: 100%;

            background:
                linear-gradient(
                    90deg,
                    #0c86f4,
                    #38b1ff
                );

            transform-origin: left;

            animation:
                lineGrow 3s
                ease-in-out
                infinite;
        }


        @keyframes lineGrow {

            0%,
            100% {

                transform:
                    scaleX(0);
            }

            55%,
            75% {

                transform:
                    scaleX(1);
            }
        }


        /* =========================================================
           DESCRIPTION
        ========================================================== */

        .description {

            max-width: 560px;

            color:
                rgba(255,255,255,.88);

            font-size: 14px;

            line-height: 1.7;

            font-weight: 400;
        }


        .description strong {

            font-weight: 600;
        }


        /* =========================================================
           FEATURES
        ========================================================== */

        .features {

            display: flex;

            align-items: flex-start;

            gap: 16px;

            margin-top: 24px;
        }


        .feature {

            width: 112px;

            text-align: center;
        }


        .feature-icon {

            width: 48px;
            height: 48px;

            margin:
                0 auto 8px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 13px;

            background:
                linear-gradient(
                    145deg,
                    #0b89f8,
                    #0755b9
                );

            border:
                1px solid
                rgba(255,255,255,.17);

            box-shadow:

                0 9px 22px
                rgba(0, 75, 175, .30),

                inset 0 1px 0
                rgba(255,255,255,.20);

            transition:
                transform .25s ease,
                box-shadow .25s ease;
        }


        .feature:hover .feature-icon {

            transform:
                translateY(-4px);

            box-shadow:

                0 14px 27px
                rgba(0, 75, 175, .36),

                inset 0 1px 0
                rgba(255,255,255,.20);
        }


        .feature-icon svg {

            width: 25px;
            height: 25px;
        }


        .feature strong {

            display: block;

            margin-bottom: 2px;

            font-size: 11.5px;

            font-weight: 700;
        }


        .feature small {

            display: block;

            color:
                rgba(255,255,255,.66);

            font-size: 9px;

            line-height: 1.3;
        }


        /* =========================================================
           LOGIN CARD
        ========================================================== */

        .login-card {

            position: relative;

            width: 100%;

            max-width: 440px;

            justify-self: end;

            padding:
                25px 28px 23px;

            border-radius:
                var(--radius);

            background:

                linear-gradient(
                    145deg,
                    rgba(41,102,160,.72),
                    rgba(17,64,108,.70)
                );

            border:
                1px solid
                rgba(187,224,255,.60);

            backdrop-filter:
                blur(18px);

            -webkit-backdrop-filter:
                blur(18px);

            box-shadow:
                var(--shadow),

                inset
                0 1px 0
                rgba(255,255,255,.65);

            overflow: hidden;
        }


        /* TOP BLUE LINE */

        .login-card::before {

            content: "";

            position: absolute;

            top: 0;

            left: 25%;

            width: 50%;

            height: 3px;

            border-radius:
                0 0 10px 10px;

            background:
                linear-gradient(
                    90deg,
                    #0785f8,
                    #2ba9ff
                );

            box-shadow:
                0 0 14px
                rgba(0,148,255,.85);
        }


        /* CARD LIGHT EFFECT */

        .login-card::after {

            content: "";

            position: absolute;

            width: 180px;
            height: 180px;

            top: -110px;
            right: -80px;

            border-radius: 50%;

            background:
                rgba(90,184,255,.12);

            pointer-events: none;
        }


        /* =========================================================
           LOGIN HEADER
        ========================================================== */

        .login-head {

            position: relative;

            z-index: 2;

            display: flex;

            align-items: center;

            gap: 14px;

            margin-bottom: 19px;
        }


        .user-circle {

            width: 58px;
            height: 58px;

            flex-shrink: 0;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background:
                rgba(255,255,255,.96);

            box-shadow:

                0 8px 22px
                rgba(0,22,60,.18),

                inset
                0 1px 0
                rgba(255,255,255,.8);
        }


        .user-circle svg {

            width: 32px;
            height: 32px;
        }


        .login-head-text {

            flex: 1;

            text-align: left;
        }


        .login-title {

            font-family: "Poppins", sans-serif;

            color: #ffffff;

            font-size: 27px;

            line-height: 1.05;

            font-weight: 800;

            letter-spacing: -.8px;
        }


        .login-subtitle {

            margin-top: 5px;

            color:
                rgba(255,255,255,.72);

            font-size: 11.5px;

            line-height: 1.4;
        }


        /* =========================================================
           ALERT
        ========================================================== */

        .alert-error {

            position: relative;

            z-index: 3;

            margin-bottom: 12px;

            padding:
                9px 11px;

            border-radius: 9px;

            background:
                rgba(255,75,75,.14);

            border:
                1px solid
                rgba(255,140,140,.30);

            color:
                #ffe9e9;

            font-size: 11px;

            line-height: 1.45;
        }


        /* =========================================================
           FORM
        ========================================================== */

        .login-form {

            position: relative;

            z-index: 2;
        }


        .field {

            margin-bottom: 12px;
        }


        .field label {

            display: block;

            margin-bottom: 6px;

            color:
                rgba(255,255,255,.90);

            font-size: 11px;

            font-weight: 700;
        }


        /* =========================================================
           INPUT
        ========================================================== */

        .input-wrap {

            position: relative;

            width: 100%;
        }


        .input-icon {

            position: absolute;

            left: 14px;

            top: 50%;

            width: 18px;
            height: 18px;

            transform:
                translateY(-50%);

            color:
                #68839e;

            pointer-events: none;

            z-index: 2;
        }


        .input-wrap input {

            width: 100%;

            height: 46px;

            padding:
                0 43px;

            border:
                1px solid
                rgba(255,255,255,.52);

            border-radius: 10px;

            outline: none;

            background:
                rgba(248,251,255,.96);

            color:
                #183957;

            font-family:
                "Inter",
                sans-serif;

            font-size: 13px;

            transition:
                .2s ease;
        }


        .input-wrap input::placeholder {

            color:
                #8090a1;
        }


        .input-wrap input:hover {

            background:
                #ffffff;
        }


        .input-wrap input:focus {

            background:
                #ffffff;

            border-color:
                #1594ff;

            box-shadow:
                0 0 0 3px
                rgba(0,145,255,.16);
        }


        /* =========================================================
           PASSWORD BUTTON
        ========================================================== */

        .eye {

            position: absolute;

            right: 12px;

            top: 50%;

            width: 22px;
            height: 22px;

            padding: 0;

            display: flex;

            align-items: center;
            justify-content: center;

            transform:
                translateY(-50%);

            border: 0;

            background:
                transparent;

            color:
                #69819a;

            cursor: pointer;

            transition:
                color .2s ease;
        }


        .eye:hover {

            color:
                #087df0;
        }


        .eye svg {

            width: 20px;
            height: 20px;
        }


        /* =========================================================
           CAPTCHA
        ========================================================== */

        .captcha-box {

            width: 100%;

            display: flex;

            justify-content: center;

            align-items: center;

            margin:
                7px 0 12px;

            min-height: 62px;

            overflow: hidden;
        }


        /* =========================================================
           LOGIN BUTTON
        ========================================================== */

        .login-button {

            position: relative;

            width: 100%;

            height: 48px;

            border: 0;

            border-radius: 10px;

            background:
                linear-gradient(
                    100deg,
                    #0785f4,
                    #1767e2
                );

            color:
                #ffffff;

            font-family:
                "Inter",
                sans-serif;

            font-size: 13.5px;

            font-weight: 800;

            cursor: pointer;

            box-shadow:
                0 9px 22px
                rgba(0,91,221,.30);

            transition:
                transform .2s ease,
                box-shadow .2s ease,
                filter .2s ease;
        }


        .login-button:hover {

            transform:
                translateY(-2px);

            filter:
                brightness(1.05);

            box-shadow:
                0 13px 28px
                rgba(0,91,221,.38);
        }


        .login-button:active {

            transform:
                translateY(0);
        }


        .login-button .arrow {

            position: absolute;

            right: 17px;

            top: 50%;

            transform:
                translateY(-50%);

            font-size: 20px;

            font-weight: 400;
        }


        /* =========================================================
           DIVIDER
        ========================================================== */

        .or {

            display: flex;

            align-items: center;

            gap: 10px;

            margin:
                12px 0;

            color:
                rgba(255,255,255,.62);

            font-size: 10px;

            line-height: 1;
        }


        .or::before,
        .or::after {

            content: "";

            flex: 1;

            height: 1px;

            background:
                rgba(255,255,255,.23);
        }


        /* =========================================================
           HELP BUTTON
        ========================================================== */

        .help-button {

            width: 100%;

            height: 43px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 7px;

            border:
                1px solid
                rgba(255,255,255,.38);

            border-radius: 9px;

            background:
                rgba(255,255,255,.055);

            color:
                #ffffff;

            font-family:
                "Inter",
                sans-serif;

            font-size: 11.5px;

            font-weight: 700;

            cursor: pointer;

            transition:
                background .2s ease,
                border-color .2s ease,
                transform .2s ease;
        }


        .help-button:hover {

            background:
                rgba(255,255,255,.11);

            border-color:
                rgba(255,255,255,.58);

            transform:
                translateY(-1px);
        }


        .help-button svg {

            width: 17px;
            height: 17px;

            flex-shrink: 0;
        }


        /* =========================================================
           FOOTER
        ========================================================== */

        .footer {

            display: flex;

            align-items: center;

            gap: 8px;

            flex-shrink: 0;

            width: max-content;

            color:
                rgba(255,255,255,.56);

            font-size: 8.5px;

            line-height: 1.35;
        }


        .footer-logo {

            width: 28px;
            height: 28px;

            object-fit: contain;

            opacity: .88;
        }


        /* =========================================================
           LARGE DESKTOP
        ========================================================== */

        @media (min-width: 1500px) {

            .page {

                padding-left:
                    clamp(60px, 7vw, 120px);

                padding-right:
                    clamp(60px, 7vw, 120px);
            }


            .main {

                max-width:
                    1420px;

                grid-template-columns:
                    minmax(0, 1fr)
                    450px;

                gap: 120px;
            }


            .login-card {

                max-width:
                    450px;
            }


            .title {

                font-size: 78px;
            }
        }


        /* =========================================================
           LAPTOP
        ========================================================== */

        @media (max-width: 1200px)
               and (min-width: 901px) {

            .page {

                padding-left:
                    35px;

                padding-right:
                    35px;
            }


            .main {

                grid-template-columns:
                    minmax(0, 1fr)
                    400px;

                gap: 45px;
            }


            .title {

                font-size:
                    58px;

                letter-spacing:
                    -2.8px;
            }


            .description {

                font-size:
                    13px;
            }


            .features {

                gap:
                    10px;
            }


            .feature {

                width:
                    100px;
            }


            .login-card {

                max-width:
                    400px;

                padding:
                    22px 23px 20px;
            }


            .login-head {

                margin-bottom:
                    15px;
            }


            .user-circle {

                width:
                    52px;

                height:
                    52px;
            }
        }


        /* =========================================================
           TABLET
        ========================================================== */

        @media (max-width: 900px) {

            body {

                overflow-y:
                    auto;

                background:

                    linear-gradient(
                        180deg,
                        rgba(3,31,72,.94),
                        rgba(5,74,139,.82)
                    ),

                    url("{{ asset('images/gedung-dinas.jpg') }}")
                    center / cover no-repeat;
            }


            .page {

                height:
                    auto;

                min-height:
                    100vh;

                padding:
                    16px 22px 18px;
            }


            .main {

                grid-template-columns:
                    1fr;

                gap:
                    28px;

                padding:
                    30px 0;
            }


            .intro {

                max-width:
                    650px;

                margin:
                    0 auto;

                text-align:
                    center;

                transform:
                    none;
            }


            .line {

                margin-left:
                    auto;

                margin-right:
                    auto;
            }


            .description {

                margin:
                    0 auto;
            }


            .features {

                justify-content:
                    center;
            }


            .login-card {

                max-width:
                    460px;

                margin:
                    0 auto;

                justify-self:
                    center;
            }


            .footer {

                margin-top:
                    auto;
            }
        }


        /* =========================================================
           TABLET PORTRAIT
        ========================================================== */

        @media (max-width: 700px)
               and (min-width: 601px) {

            .main {

                gap:
                    22px;

                padding:
                    25px 0;
            }


            .title {

                font-size:
                    48px;
            }


            .description {

                font-size:
                    12.5px;
            }


            .features {

                margin-top:
                    17px;
            }


            .login-card {

                max-width:
                    620px;

                padding:
                    20px 24px;
            }


            .login-head {

                justify-content:
                    center;
            }


            .login-form-grid {

                display:
                    grid;

                grid-template-columns:
                    1fr 1fr;

                gap:
                    12px;
            }


            .field {

                margin-bottom:
                    0;
            }


            .captcha-box,
            .login-button,
            .or,
            .help-button {

                grid-column:
                    1 / -1;
            }
        }


        /* =========================================================
           MOBILE
        ========================================================== */

        @media (max-width: 600px) {

            .page {

                padding:
                    13px 14px 15px;
            }


            .brand {

                gap:
                    9px;
            }


            .brand-icon {

                width:
                    39px;

                height:
                    39px;

                border-radius:
                    10px;
            }


            .brand-icon svg {

                width:
                    22px;

                height:
                    22px;
            }


            .brand-name {

                font-size:
                    18px;
            }


            .brand-sub {

                font-size:
                    8px;
            }


            .main {

                gap:
                    22px;

                padding:
                    23px 0 20px;
            }


            .welcome {

                padding:
                    6px 11px;

                font-size:
                    10px;
            }


            .title {

                margin-top:
                    10px;

                font-size:
                    40px;

                letter-spacing:
                    -2px;
            }


            .line {

                width:
                    160px;

                height:
                    3px;

                margin:
                    11px auto 12px;
            }


            .description {

                max-width:
                    360px;

                font-size:
                    11px;

                line-height:
                    1.55;
            }


            .features {

                gap:
                    5px;

                margin-top:
                    18px;
            }


            .feature {

                width:
                    85px;
            }


            .feature-icon {

                width:
                    42px;

                height:
                    42px;

                border-radius:
                    11px;
            }


            .feature-icon svg {

                width:
                    21px;

                height:
                    21px;
            }


            .feature strong {

                font-size:
                    10px;
            }


            .feature small {

                font-size:
                    8px;
            }


            /* LOGIN CARD */

            .login-card {

                max-width:
                    390px;

                padding:
                    20px 17px 17px;

                border-radius:
                    16px;
            }


            .login-head {

                gap:
                    11px;

                margin-bottom:
                    14px;
            }


            .user-circle {

                width:
                    50px;

                height:
                    50px;
            }


            .user-circle svg {

                width:
                    28px;

                height:
                    28px;
            }


            .login-title {

                font-size:
                    22px;
            }


            .login-subtitle {

                margin-top:
                    3px;

                font-size:
                    10px;
            }


            .field {

                margin-bottom:
                    9px;
            }


            .field label {

                margin-bottom:
                    4px;

                font-size:
                    10px;
            }


            .input-wrap input {

                height:
                    44px;

                font-size:
                    12.5px;

                border-radius:
                    9px;
            }


            .captcha-box {

                margin:
                    6px 0 9px;

                min-height:
                    58px;
            }


            .login-button {

                height:
                    45px;

                font-size:
                    13px;
            }


            .login-button .arrow {

                right:
                    15px;

                font-size:
                    19px;
            }


            .or {

                margin:
                    10px 0;

                font-size:
                    9.5px;
            }


            .help-button {

                height:
                    40px;

                font-size:
                    10.5px;
            }


            .footer {

                font-size:
                    7.5px;
            }


            .footer-logo {

                width:
                    25px;

                height:
                    25px;
            }
        }


        /* =========================================================
           SMALL MOBILE
        ========================================================== */

        @media (max-width: 380px) {

            .page {

                padding-left:
                    11px;

                padding-right:
                    11px;
            }


            .main {

                gap:
                    19px;

                padding-top:
                    20px;
            }


            .title {

                font-size:
                    36px;
            }


            .description {

                font-size:
                    10.5px;
            }


            .features {

                gap:
                    1px;
            }


            .feature {

                width:
                    78px;
            }


            .feature-icon {

                width:
                    39px;

                height:
                    39px;
            }


            .login-card {

                padding:
                    18px 14px 15px;
            }


            .login-title {

                font-size:
                    21px;
            }


            .input-wrap input {

                height:
                    43px;
            }
        }


        /* =========================================================
           LANDSCAPE MOBILE
        ========================================================== */

        @media (max-height: 650px)
               and (max-width: 900px) {

            body {

                overflow-y:
                    auto;
            }


            .page {

                min-height:
                    100vh;

                padding-top:
                    10px;
            }


            .main {

                padding:
                    15px 0;

                gap:
                    15px;
            }


            .intro {

                display:
                    none;
            }


            .login-card {

                max-width:
                    470px;
            }


            .footer {

                margin-top:
                    0;
            }
        }


        /* =========================================================
           ACCESSIBILITY
        ========================================================== */

        button,
        input {

            font-family:
                inherit;
        }


        button:focus-visible,
        input:focus-visible {

            outline:
                3px solid
                rgba(82,177,255,.45);

            outline-offset:
                2px;
        }


        /* =========================================================
           REDUCE MOTION
        ========================================================== */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {

                animation-duration:
                    .01ms !important;

                animation-iteration-count:
                    1 !important;

                transition-duration:
                    .01ms !important;
            }
        }

    </style>

</head>


<body>


<div class="page">


    <!-- =========================================================
         BRAND
    ========================================================== -->

    <header class="brand">

        <div class="brand-icon">

            <svg viewBox="0 0 48 48"
                 fill="none">

                <path
                    d="M8 14h32v25H8V14Z"
                    fill="white"/>

                <path
                    d="M6 9h36v7H6V9Z"
                    fill="white"/>

                <path
                    d="M17 22h14M17 28h14"
                    stroke="#1479e8"
                    stroke-width="3"
                    stroke-linecap="round"/>

                <path
                    d="M20 34h8"
                    stroke="#1479e8"
                    stroke-width="3"
                    stroke-linecap="round"/>

            </svg>

        </div>


        <div>

            <div class="brand-name">
                SIMARSIP
            </div>

            <div class="brand-sub">
                Sistem Informasi Manajemen Arsip
            </div>

        </div>

    </header>



    <!-- =========================================================
         MAIN
    ========================================================== -->

    <main class="main">


        <!-- =====================================================
             INTRO
        ====================================================== -->

        <section class="intro">


            <div class="welcome">
                Selamat Datang di
            </div>


            <h1 class="title">
                SIMAR<span>SIP</span>
            </h1>


            <div class="line"></div>


            <div class="description">

                Sistem Informasi Manajemen Arsip
                <br>

                Dinas Komunikasi, Informatika dan Persandian
                <br>

                Kabupaten Aceh Tamiang

            </div>



            <!-- =================================================
                 FEATURES
            ================================================== -->

            <div class="features">


                <!-- FEATURE 1 -->

                <div class="feature">

                    <div class="feature-icon">

                        <svg
                            viewBox="0 0 48 48"
                            fill="none">

                            <path
                                d="M7 14h13l3 4h18v22H7V14Z"
                                stroke="white"
                                stroke-width="3"
                                stroke-linejoin="round"/>

                            <path
                                d="M7 18h34"
                                stroke="white"
                                stroke-width="3"/>

                            <path
                                d="M18 28h12"
                                stroke="white"
                                stroke-width="3"
                                stroke-linecap="round"/>

                        </svg>

                    </div>


                    <strong>
                        Kelola Arsip
                    </strong>

                    <small>
                        Lebih mudah
                    </small>

                </div>



                <!-- FEATURE 2 -->

                <div class="feature">

                    <div class="feature-icon">

                        <svg
                            viewBox="0 0 48 48"
                            fill="none">

                            <path
                                d="M24 6l15 6v10c0 10-6.5 17.5-15 20-8.5-2.5-15-10-15-20V12l15-6Z"
                                stroke="white"
                                stroke-width="3"
                                stroke-linejoin="round"/>

                            <path
                                d="m17 24 5 5 10-11"
                                stroke="white"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>

                        </svg>

                    </div>


                    <strong>
                        Aman
                    </strong>

                    <small>
                        Terpercaya
                    </small>

                </div>



                <!-- FEATURE 3 -->

                <div class="feature">

                    <div class="feature-icon">

                        <svg
                            viewBox="0 0 48 48"
                            fill="none">

                            <path
                                d="M15 36h21a9 9 0 0 0 1-18 14 14 0 0 0-26-3 10 10 0 0 0 4 21Z"
                                stroke="white"
                                stroke-width="3"/>

                            <path
                                d="M24 21v12m0 0-5-5m5 5 5-5"
                                stroke="white"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>

                        </svg>

                    </div>


                    <strong>
                        Terintegrasi
                    </strong>

                    <small>
                        &amp; Efisien
                    </small>

                </div>


            </div>


        </section>



        <!-- =====================================================
             LOGIN CARD
        ====================================================== -->

        <section class="login-card">


            <!-- =================================================
                 LOGIN HEADER
            ================================================== -->

            <div class="login-head">


                <div class="user-circle">

                    <svg
                        viewBox="0 0 48 48"
                        fill="none">

                        <circle
                            cx="24"
                            cy="16"
                            r="7"
                            fill="#1671df"/>

                        <path
                            d="M10 40c1.7-8.5 7-13 14-13s12.3 4.5 14 13"
                            fill="#1671df"/>

                    </svg>

                </div>


                <div class="login-head-text">

                    <h2 class="login-title">
                        Masuk
                    </h2>

                    <p class="login-subtitle">
                        Silakan masuk untuk melanjutkan
                    </p>

                </div>


            </div>



            <!-- =================================================
                 SESSION ERROR
            ================================================== -->

            @if(session('error'))

                <div class="alert-error">

                    {{ session('error') }}

                </div>

            @endif



            <!-- =================================================
                 VALIDATION ERROR
            ================================================== -->

            @if($errors->any())

                <div class="alert-error">

                    {{ $errors->first() }}

                </div>

            @endif



            <!-- =================================================
                 LOGIN FORM
            ================================================== -->

            <form
                method="POST"
                action="{{ secure_url('/login') }}"
                class="login-form">

                @csrf


                <!-- =================================================
                     USERNAME
                ================================================== -->

                <div class="field">

                    <label for="email">
                        Username / Email
                    </label>


                    <div class="input-wrap">


                        <svg
                            class="input-icon"
                            viewBox="0 0 24 24"
                            fill="none">

                            <circle
                                cx="12"
                                cy="8"
                                r="3.5"
                                stroke="currentColor"
                                stroke-width="2"/>

                            <path
                                d="M5 20c.8-4 3.1-6 7-6s6.2 2 7 6"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"/>

                        </svg>


                        <input
                            id="email"
                            type="text"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Username / Email"
                            autocomplete="username"
                            required
                            autofocus
                        >

                    </div>

                </div>



                <!-- =================================================
                     PASSWORD
                ================================================== -->

                <div class="field">

                    <label for="password">
                        Password
                    </label>


                    <div class="input-wrap">


                        <svg
                            class="input-icon"
                            viewBox="0 0 24 24"
                            fill="none">

                            <rect
                                x="5"
                                y="10"
                                width="14"
                                height="10"
                                rx="2"
                                stroke="currentColor"
                                stroke-width="2"/>

                            <path
                                d="M8 10V7a4 4 0 0 1 8 0v3"
                                stroke="currentColor"
                                stroke-width="2"/>

                        </svg>


                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Password"
                            autocomplete="current-password"
                            required
                        >


                        <button
                            type="button"
                            class="eye"
                            onclick="togglePassword()"
                            aria-label="Tampilkan password">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none">

                                <path
                                    d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"
                                    stroke="currentColor"
                                    stroke-width="2"/>

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="2.5"
                                    stroke="currentColor"
                                    stroke-width="2"/>

                            </svg>

                        </button>


                    </div>

                </div>



                <!-- =================================================
                     RECAPTCHA
                ================================================== -->

                <div class="captcha-box">

                    <div
                        class="g-recaptcha"
                        data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}">
                    </div>

                </div>



                <!-- =================================================
                     LOGIN BUTTON
                ================================================== -->

                <button
                    type="submit"
                    class="login-button">

                    Masuk

                    <span class="arrow">
                        →
                    </span>

                </button>



                <!-- =================================================
                     OR
                ================================================== -->

                <div class="or">

                    <span>
                        atau
                    </span>

                </div>



                <!-- =================================================
                     HELP
                ================================================== -->

                <button
                    type="button"
                    class="help-button"
                    onclick="window.location.href='mailto:diskominfosan@acehtamiangkab.go.id'">


                    <svg
                        viewBox="0 0 24 24"
                        fill="none">

                        <path
                            d="M5 12a7 7 0 0 1 14 0v4"
                            stroke="currentColor"
                            stroke-width="2"/>

                        <path
                            d="M5 15H3v-3h2v3Zm16 0h-2v-3h2v3Z"
                            stroke="currentColor"
                            stroke-width="2"/>

                        <path
                            d="M19 16c0 2-2 4-5 4h-2"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"/>

                    </svg>


                    <span>
                        Ada kendala? Hubungi Admin
                    </span>


                </button>


            </form>


        </section>


    </main>



    <!-- =========================================================
         FOOTER
    ========================================================== -->

    <footer class="footer">


        @if(file_exists(public_path('images/logo-aceh-tamiang.png')))

            <img
                class="footer-logo"
                src="{{ asset('images/logo-aceh-tamiang.png') }}"
                alt="Logo Aceh Tamiang">

        @endif


        <div>

            © 2026 SIMARSIP

            <br>

            Dinas Kominfo dan Persandian Kab. Aceh Tamiang

        </div>


    </footer>


</div>



<!-- =========================================================
     JAVASCRIPT
========================================================== -->

<script>

    function togglePassword() {

        const input =
            document.getElementById('password');

        const button =
            document.querySelector('.eye');

        if (!input) {
            return;
        }


        if (input.type === 'password') {

            input.type = 'text';

            if (button) {
                button.setAttribute(
                    'aria-label',
                    'Sembunyikan password'
                );
            }

        } else {

            input.type = 'password';

            if (button) {
                button.setAttribute(
                    'aria-label',
                    'Tampilkan password'
                );
            }
        }

    }

</script>



<!-- =========================================================
     GOOGLE RECAPTCHA
========================================================== -->

<script
    src="https://www.google.com/recaptcha/api.js"
    async
    defer>
</script>


</body>

</html>