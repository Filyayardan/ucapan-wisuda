<?php
$nama = isset($_GET['nama']) ? htmlspecialchars($_GET['nama']) : '';
$showCard = !empty($nama);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Graduation!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --color-primary: #C9A84C;
            --color-primary-light: #E8D48B;
            --color-primary-dark: #A67C00;
            --color-background: #0A0A0F;
            --color-foreground: #F5F0E8;
            --color-glass: rgba(255, 255, 255, 0.03);
            --color-glass-border: rgba(201, 168, 76, 0.15);
            --color-border: rgba(201, 168, 76, 0.3);
            --font-display: 'Playfair Display', serif;
            --font-body: 'Inter', sans-serif;
            --font-accent: 'Cormorant Garamond', serif;
        }

        body {
            font-family: var(--font-body);
            background: var(--color-background);
            color: var(--color-foreground);
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(ellipse at 20% 20%, rgba(201, 168, 76, 0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(201, 168, 76, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .slides {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            opacity: 0;
            transform: scale(0.95);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
            z-index: 1;
        }

        .slide.active {
            opacity: 1;
            transform: scale(1);
            pointer-events: all;
            z-index: 2;
        }

        .slide-content {
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        .glass-card {
            background: linear-gradient(145deg, rgba(20, 20, 35, 0.9) 0%, rgba(10, 10, 20, 0.95) 100%);
            border: 1px solid var(--color-glass-border);
            border-radius: 24px;
            padding: 50px 40px;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(20px);
            box-shadow: 
                0 25px 50px -12px rgba(0, 0, 0, 0.5),
                0 0 100px rgba(201, 168, 76, 0.05),
                inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--color-primary), transparent);
            opacity: 0.5;
        }

        /* ===== SLIDE 1: INPUT NAME ===== */
        .form-title {
            font-family: var(--font-display);
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 8px;
            background: linear-gradient(135deg, var(--color-primary-light) 0%, var(--color-primary) 50%, var(--color-primary-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-subtitle {
            font-family: var(--font-accent);
            font-size: 16px;
            font-style: italic;
            color: rgba(245, 240, 232, 0.5);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--color-primary);
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 16px 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--color-glass-border);
            border-radius: 12px;
            color: var(--color-foreground);
            font-family: var(--font-body);
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 30px rgba(201, 168, 76, 0.15);
        }

        .form-input::placeholder {
            color: rgba(245, 240, 232, 0.25);
        }

        .btn-primary {
            width: 100%;
            padding: 16px;
            margin-top: 10px;
            background: linear-gradient(135deg, var(--color-primary-dark) 0%, var(--color-primary) 50%, var(--color-primary-light) 100%);
            border: none;
            border-radius: 12px;
            color: var(--color-background);
            font-family: var(--font-body);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(201, 168, 76, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        /* ===== SLIDE 2: CONGRATULATIONS ===== */
        .congrats-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 25px;
            animation: bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .congrats-icon svg {
            width: 100%;
            height: 100%;
            filter: drop-shadow(0 0 30px rgba(201, 168, 76, 0.5));
        }

        .congrats-title {
            font-family: var(--font-display);
            font-size: 42px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 8px;
            background: linear-gradient(135deg, var(--color-primary-light) 0%, var(--color-primary) 50%, var(--color-primary-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInUp 0.8s ease-out 0.3s both;
        }

        .congrats-name {
            font-family: var(--font-display);
            font-size: 28px;
            font-weight: 600;
            color: var(--color-foreground);
            margin: 15px 0;
            animation: fadeInUp 0.8s ease-out 0.5s both;
        }

        .congrats-subtitle {
            font-family: var(--font-accent);
            font-size: 18px;
            font-style: italic;
            color: rgba(245, 240, 232, 0.6);
            margin-bottom: 10px;
            animation: fadeInUp 0.8s ease-out 0.7s both;
        }

        .congrats-message {
            font-family: var(--font-accent);
            font-size: 16px;
            line-height: 1.8;
            color: rgba(245, 240, 232, 0.7);
            margin: 25px 0;
            padding: 20px;
            background: rgba(201, 168, 76, 0.05);
            border-left: 3px solid var(--color-primary);
            border-radius: 0 12px 12px 0;
            text-align: left;
            animation: fadeInUp 0.8s ease-out 0.9s both;
        }

        .btn-next {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            background: transparent;
            border: 1px solid var(--color-primary);
            border-radius: 30px;
            color: var(--color-primary);
            font-family: var(--font-body);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-next:hover {
            background: var(--color-primary);
            color: var(--color-background);
            box-shadow: 0 0 30px rgba(201, 168, 76, 0.3);
        }

        .btn-next svg {
            width: 16px;
            height: 16px;
            transition: transform 0.3s ease;
        }

        .btn-next:hover svg {
            transform: translateX(5px);
        }

        /* ===== SLIDE 3: FLOWER BOUQUET ===== */
        .bouquet-slide .glass-card {
            background: linear-gradient(160deg, rgba(15, 12, 25, 0.92) 0%, rgba(8, 6, 18, 0.96) 40%, rgba(20, 10, 30, 0.93) 100%);
            border-color: rgba(201, 168, 76, 0.12);
            padding: 40px 35px 45px;
            position: relative;
        }

        .bouquet-slide .glass-card::after {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: 24px;
            background: conic-gradient(from 180deg, transparent, rgba(201, 168, 76, 0.15), transparent, rgba(201, 168, 76, 0.08), transparent);
            z-index: -1;
            animation: rotateBorder 6s linear infinite;
        }

        @keyframes rotateBorder {
            to { transform: rotate(360deg); }
        }

        .bouquet-container {
            position: relative;
            animation: bouquetEntrance 1.2s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes bouquetEntrance {
            0% { opacity: 0; transform: translateY(60px) scale(0.8); filter: blur(8px); }
            100% { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
        }

        .bouquet-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -55%);
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(201, 168, 76, 0.15) 0%, rgba(201, 168, 76, 0.05) 40%, transparent 70%);
            border-radius: 50%;
            filter: blur(30px);
            animation: glowPulse 4s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes glowPulse {
            0%, 100% { opacity: 0.6; transform: translate(-50%, -55%) scale(1); }
            50% { opacity: 1; transform: translate(-50%, -55%) scale(1.15); }
        }

        .bouquet-img {
            width: 100%;
            max-width: 420px;
            height: auto;
            max-height: 480px;
            margin: 0 auto 20px;
            display: block;
            object-fit: contain;
            border-radius: 16px;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.4)) drop-shadow(0 0 60px rgba(201, 168, 76, 0.2));
            animation: floatBouquet 4s ease-in-out infinite;
            position: relative;
            z-index: 2;
        }

        @keyframes floatBouquet {
            0%, 100% { transform: translateY(0) rotate(-1.5deg); }
            33% { transform: translateY(-10px) rotate(0.5deg); }
            66% { transform: translateY(-6px) rotate(-0.5deg); }
        }

        .bouquet-sparkles {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 3;
        }

        .b-sparkle {
            position: absolute;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: radial-gradient(circle, #FFD700, #FFF8DC);
            box-shadow: 0 0 6px 2px rgba(255, 215, 0, 0.6), 0 0 12px 4px rgba(255, 215, 0, 0.3);
            animation: bSparkle var(--dur) ease-in-out var(--delay) infinite;
        }

        .b-sparkle.star {
            width: 2px;
            height: 2px;
            border-radius: 0;
            background: #FFFDE0;
            box-shadow: 0 0 4px 1px rgba(255, 253, 224, 0.8);
        }

        @keyframes bSparkle {
            0%, 100% { opacity: 0; transform: scale(0) rotate(0deg); }
            50% { opacity: 1; transform: scale(1) rotate(180deg); }
        }

        .floating-petal {
            position: absolute;
            pointer-events: none;
            z-index: 1;
            opacity: 0;
            font-size: 16px;
            animation: petalFloat var(--dur) ease-in-out var(--delay) infinite;
        }

        @keyframes petalFloat {
            0% { opacity: 0; transform: translate(0, 0) rotate(0deg) scale(0.5); }
            15% { opacity: 0.7; }
            50% { opacity: 0.5; transform: translate(var(--tx), var(--ty)) rotate(180deg) scale(0.8); }
            85% { opacity: 0.3; }
            100% { opacity: 0; transform: translate(calc(var(--tx) * 1.5), calc(var(--ty) * 2)) rotate(360deg) scale(0.3); }
        }

        .bouquet-divider {
            width: 60px;
            height: 1px;
            margin: 0 auto 18px;
            background: linear-gradient(90deg, transparent, var(--color-primary), transparent);
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .bouquet-text {
            font-family: var(--font-display);
            font-size: 30px;
            font-weight: 700;
            letter-spacing: 0.5px;
            background: linear-gradient(135deg, var(--color-primary-light) 0%, var(--color-primary) 40%, #FFF8DC 50%, var(--color-primary) 60%, var(--color-primary-dark) 100%);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            animation: fadeInUp 0.8s ease-out 0.5s both, shimmerText 3s ease-in-out infinite;
        }

        @keyframes shimmerText {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .bouquet-subtitle {
            font-family: var(--font-accent);
            font-size: 17px;
            font-style: italic;
            color: rgba(245, 240, 232, 0.55);
            margin-bottom: 25px;
            letter-spacing: 0.5px;
            animation: fadeInUp 0.8s ease-out 0.7s both;
        }

        .sparkle {
            position: absolute;
            width: 8px;
            height: 8px;
            background: var(--color-primary);
            border-radius: 50%;
            animation: sparkle 2s ease-in-out infinite;
        }

        @keyframes sparkle {
            0%, 100% { opacity: 0; transform: scale(0); }
            50% { opacity: 1; transform: scale(1); }
        }

        /* ===== SLIDE 4: PERSONAL MESSAGE ===== */
        .from-label {
            font-family: var(--font-body);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--color-primary);
            margin-bottom: 25px;
        }

        .personal-message {
            font-family: var(--font-accent);
            font-size: 20px;
            line-height: 2;
            color: rgba(245, 240, 232, 0.85);
            font-style: italic;
            margin: 30px 0;
        }

        .sender-section {
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid var(--color-glass-border);
        }

        .from-text {
            font-family: var(--font-accent);
            font-size: 14px;
            color: rgba(245, 240, 232, 0.5);
            margin-bottom: 8px;
        }

        .sender-name {
            font-family: var(--font-display);
            font-size: 36px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--color-primary-light) 0%, var(--color-primary) 50%, var(--color-primary-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .wishes-row {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
        }

        .wish-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 15px 20px;
            background: var(--color-glass);
            border: 1px solid var(--color-glass-border);
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .wish-badge:hover {
            transform: translateY(-5px);
            border-color: var(--color-primary);
        }

        .wish-badge-icon {
            width: 28px;
            height: 28px;
            color: var(--color-primary);
        }

        .wish-badge-text {
            font-size: 11px;
            font-weight: 500;
            color: rgba(245, 240, 232, 0.6);
        }

        /* ===== CONFETTI / FIREWORKS ===== */
        .confetti-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: 100;
        }

        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            opacity: 0;
        }

        .confetti.circle { border-radius: 50%; }
        .confetti.square { border-radius: 2px; }
        .confetti.strip { width: 4px; height: 15px; border-radius: 2px; }

        @keyframes confettiFall {
            0% {
                opacity: 1;
                transform: translateY(-100px) rotate(0deg) scale(1);
            }
            100% {
                opacity: 0;
                transform: translateY(100vh) rotate(720deg) scale(0.5);
            }
        }

        .firework {
            position: fixed;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 101;
        }

        .firework-particle {
            position: absolute;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            animation: fireworkExplode 1s ease-out forwards;
        }

        @keyframes fireworkExplode {
            0% {
                opacity: 1;
                transform: translate(0, 0) scale(1);
            }
            100% {
                opacity: 0;
                transform: translate(var(--tx), var(--ty)) scale(0);
            }
        }

        .flower {
            position: fixed;
            pointer-events: none;
            z-index: 99;
            opacity: 0;
            font-size: 30px;
            animation: flowerFall linear forwards;
        }

        @keyframes flowerFall {
            0% {
                opacity: 0;
                transform: translateY(-50px) rotate(0deg) scale(0.5);
            }
            10% {
                opacity: 1;
                transform: translateY(0) rotate(30deg) scale(1);
            }
            90% {
                opacity: 1;
            }
            100% {
                opacity: 0;
                transform: translateY(100vh) rotate(360deg) scale(0.8);
            }
        }

        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--color-primary);
            border-radius: 50%;
            opacity: 0;
            animation: particleFloat linear infinite;
        }

        @keyframes particleFloat {
            0% { opacity: 0; transform: translateY(100vh); }
            10% { opacity: 0.4; }
            90% { opacity: 0.4; }
            100% { opacity: 0; transform: translateY(-100px); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.3); }
            50% { transform: scale(1.1); }
            70% { transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        @keyframes glow {
            0%, 100% { filter: drop-shadow(0 0 20px rgba(201, 168, 76, 0.4)); }
            50% { filter: drop-shadow(0 0 40px rgba(201, 168, 76, 0.7)); }
        }

        @media (max-width: 480px) {
            .glass-card {
                padding: 35px 25px;
            }

            .congrats-title {
                font-size: 32px;
            }

            .congrats-name {
                font-size: 22px;
            }

            .personal-message {
                font-size: 17px;
            }

            .sender-name {
                font-size: 28px;
            }

            .wishes-row {
                flex-direction: column;
                gap: 10px;
            }

            .bouquet-img {
                max-width: 320px;
                max-height: 380px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="particles" id="particles"></div>
    <div class="confetti-container" id="confettiContainer"></div>

    <div class="slides">

        <!-- SLIDE 1: INPUT NAME -->
        <div class="slide active" id="slide1">
            <div class="slide-content">
                <div class="glass-card">
                    <svg style="width:50px;height:50px;margin:0 auto 20px;display:block;color:var(--color-primary);animation:glow 3s ease-in-out infinite;" viewBox="0 0 64 64" fill="none">
                        <path d="M32 8L40 24L56 20L48 36H16L8 20L24 24L32 8Z" stroke="currentColor" stroke-width="2" fill="rgba(201, 168, 76, 0.1)"/>
                        <circle cx="32" cy="12" r="3" fill="currentColor"/>
                        <circle cx="8" cy="20" r="2.5" fill="currentColor"/>
                        <circle cx="56" cy="20" r="2.5" fill="currentColor"/>
                        <rect x="16" y="40" width="32" height="4" rx="2" fill="currentColor" opacity="0.8"/>
                        <path d="M20 48H44" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>

                    <h1 class="form-title">Siapa Namamu?</h1>
                    <p class="form-subtitle">Masukkan nama kamu untuk melanjutkan</p>

                    <div class="form-group">
                        <label class="form-label" for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" class="form-input" placeholder="Tulis nama kamu di sini..." autocomplete="off">
                    </div>

                    <button class="btn-primary" onclick="goToSlide2()">Lanjutkan</button>
                </div>
            </div>
        </div>

        <!-- SLIDE 2: CONGRATULATIONS -->
        <div class="slide" id="slide2">
            <div class="slide-content">
                <div class="glass-card">
                    <div class="congrats-icon">
                        <svg viewBox="0 0 64 64" fill="none">
                            <path d="M32 8L40 24L56 20L48 36H16L8 20L24 24L32 8Z" stroke="currentColor" stroke-width="2" fill="rgba(201, 168, 76, 0.15)"/>
                            <circle cx="32" cy="12" r="4" fill="currentColor"/>
                            <circle cx="8" cy="20" r="3" fill="currentColor"/>
                            <circle cx="56" cy="20" r="3" fill="currentColor"/>
                            <circle cx="24" cy="24" r="2.5" fill="currentColor"/>
                            <circle cx="40" cy="24" r="2.5" fill="currentColor"/>
                            <rect x="14" y="40" width="36" height="5" rx="2.5" fill="currentColor"/>
                            <path d="M18 50H46" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <h1 class="congrats-title">Happy Graduation!</h1>
                    <p class="congrats-name" id="congratsName"></p>
                    <p class="congrats-subtitle">The Real Journey of Life Has Just Begun</p>

                    <div class="congrats-message">
                        "Selamat atas wisudamu! Segala jerih payah, waktu yang tercurah, dan perjuanganmu selama ini 
                        akhirnya terbayar lunas dengan pencapaian yang membanggakan ini. 
                        Jadikanlah momen ini sebagai titik tolak untuk melangkah lebih jauh, merangkul peluang-peluang baru dengan penuh semangat dan keyakinan, 
                        serta teruslah memberikan dampak positif bagi dunia di sekitarmu dengan bekal ilmu dan pengalaman yang telah kamu raih. Sukses selalu untuk perjalananmu di masa depan!"
                    </div>

                    <button class="btn-next" onclick="goToSlide3()">
                        Dari Temanmu
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- SLIDE 3: FLOWER BOUQUET -->
        <div class="slide bouquet-slide" id="slide3">
            <div class="slide-content">
                <div class="glass-card">
                    <div class="bouquet-container">
                        <div class="bouquet-glow"></div>

                        <div class="floating-petal" style="top:5%;left:10%;--tx:30px;--ty:40px;--dur:5s;--delay:0s">🌸</div>
                        <div class="floating-petal" style="top:15%;right:8%;--tx:-25px;--ty:50px;--dur:6s;--delay:1s">🩷</div>
                        <div class="floating-petal" style="top:30%;left:5%;--tx:40px;--ty:30px;--dur:4.5s;--delay:0.5s">🌷</div>
                        <div class="floating-petal" style="top:25%;right:5%;--tx:-35px;--ty:45px;--dur:5.5s;--delay:1.5s">🌺</div>
                        <div class="floating-petal" style="top:8%;left:40%;--tx:15px;--ty:55px;--dur:6.5s;--delay:0.8s">💮</div>

                        <img class="bouquet-img" src="bunga.png" alt="Buket Bunga untukmu" loading="eager">

                        <div class="bouquet-sparkles">
                            <div class="b-sparkle" style="top:8%;left:18%;--dur:2.2s;--delay:0s"></div>
                            <div class="b-sparkle" style="top:5%;right:22%;--dur:2.8s;--delay:0.4s"></div>
                            <div class="b-sparkle star" style="top:12%;left:32%;--dur:3s;--delay:0.8s"></div>
                            <div class="b-sparkle" style="top:20%;right:15%;--dur:2.5s;--delay:1.2s"></div>
                            <div class="b-sparkle star" style="top:30%;left:8%;--dur:2.6s;--delay:0.2s"></div>
                            <div class="b-sparkle" style="top:35%;right:10%;--dur:3.2s;--delay:1.6s"></div>
                            <div class="b-sparkle star" style="top:45%;left:12%;--dur:2.4s;--delay:0.6s"></div>
                            <div class="b-sparkle" style="top:15%;left:60%;--dur:2.9s;--delay:1s"></div>
                            <div class="b-sparkle star" style="top:25%;right:28%;--dur:3.1s;--delay:1.4s"></div>
                            <div class="b-sparkle" style="top:40%;left:25%;--dur:2.7s;--delay:0.3s"></div>
                            <div class="b-sparkle star" style="top:10%;right:35%;--dur:2.3s;--delay:0.9s"></div>
                            <div class="b-sparkle" style="top:50%;right:20%;--dur:3.3s;--delay:1.8s"></div>
                        </div>
                    </div>

                    <div class="bouquet-divider"></div>

                    <p class="bouquet-text">Untukmu</p>
                    <p class="bouquet-subtitle">Seikat bunga untuk hari spesialmu</p>

                    <button class="btn-next" onclick="goToSlide4()">
                        Buka Pesan
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- SLIDE 4: PERSONAL MESSAGE -->
        <div class="slide" id="slide4">
            <div class="slide-content">
                <div class="glass-card">
                    <p class="from-label">Pesan Dari</p>

                    <div class="personal-message">
                        "Selamat merayakan kelulusan, sukses selalu!"
                    </div>

                    <div class="wishes-row">
                        <div class="wish-badge">
                            <svg class="wish-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                            </svg>
                            <span class="wish-badge-text">Sukses</span>
                        </div>
                        <div class="wish-badge">
                            <svg class="wish-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                            <span class="wish-badge-text">Bahagia</span>
                        </div>
                        <div class="wish-badge">
                            <svg class="wish-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M8 14s1.5 2 4 2 4-2 4-2"/>
                                <line x1="9" y1="9" x2="9.01" y2="9"/>
                                <line x1="15" y1="9" x2="15.01" y2="9"/>
                            </svg>
                            <span class="wish-badge-text">Sehat</span>
                        </div>
                    </div>

                    <div class="sender-section">
                        <p class="from-text">Dengan bangga,</p>
                        <p class="sender-name">Yardan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function createParticles() {
            const container = document.getElementById('particles');
            for (let i = 0; i < 20; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                p.style.left = Math.random() * 100 + '%';
                p.style.animationDuration = (Math.random() * 10 + 10) + 's';
                p.style.animationDelay = Math.random() * 10 + 's';
                p.style.width = p.style.height = (Math.random() * 4 + 2) + 'px';
                container.appendChild(p);
            }
        }

        function launchConfetti() {
            const container = document.getElementById('confettiContainer');
            const colors = ['#C9A84C', '#E8D48B', '#D4AF37', '#A67C00', '#F5F0E8', '#FFD700', '#FFA500', '#FF6B6B', '#4ECDC4', '#45B7D1'];
            const shapes = ['circle', 'square', 'strip'];

            for (let i = 0; i < 150; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti ' + shapes[Math.floor(Math.random() * shapes.length)];
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.top = '-20px';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animation = `confettiFall ${Math.random() * 2 + 2}s linear ${Math.random() * 1}s forwards`;
                container.appendChild(confetti);
            }

            setTimeout(() => { container.innerHTML = ''; }, 4000);
        }

        function createFirework(x, y) {
            const colors = ['#C9A84C', '#E8D48B', '#D4AF37', '#FFD700', '#FF6B6B', '#4ECDC4'];
            const particleCount = 30;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'firework-particle';
                particle.style.position = 'fixed';
                particle.style.left = x + 'px';
                particle.style.top = y + 'px';
                particle.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];

                const angle = (i / particleCount) * Math.PI * 2;
                const velocity = 80 + Math.random() * 60;
                const tx = Math.cos(angle) * velocity;
                const ty = Math.sin(angle) * velocity;

                particle.style.setProperty('--tx', tx + 'px');
                particle.style.setProperty('--ty', ty + 'px');

                document.body.appendChild(particle);
                setTimeout(() => particle.remove(), 1000);
            }
        }

        function launchFireworks() {
            const positions = [
                { x: window.innerWidth * 0.2, y: window.innerHeight * 0.3 },
                { x: window.innerWidth * 0.8, y: window.innerHeight * 0.25 },
                { x: window.innerWidth * 0.5, y: window.innerHeight * 0.2 },
                { x: window.innerWidth * 0.3, y: window.innerHeight * 0.4 },
                { x: window.innerWidth * 0.7, y: window.innerHeight * 0.35 },
            ];

            positions.forEach((pos, i) => {
                setTimeout(() => createFirework(pos.x, pos.y), i * 300);
            });
        }

        function launchFlowers() {
            const flowers = ['🌸', '🌺', '🌻', '🌷', '🌹', '💐', '🌼', '🏵️'];
            const container = document.body;

            for (let i = 0; i < 30; i++) {
                const flower = document.createElement('div');
                flower.className = 'flower';
                flower.textContent = flowers[Math.floor(Math.random() * flowers.length)];
                flower.style.left = Math.random() * 100 + '%';
                flower.style.fontSize = (Math.random() * 20 + 20) + 'px';
                flower.style.animationDuration = (Math.random() * 3 + 3) + 's';
                flower.style.animationDelay = Math.random() * 2 + 's';
                container.appendChild(flower);
            }

            setTimeout(() => {
                document.querySelectorAll('.flower').forEach(f => f.remove());
            }, 6000);
        }

        let friendName = '';

        function goToSlide2() {
            const nameInput = document.getElementById('nama');
            const name = nameInput.value.trim();

            if (!name) {
                nameInput.style.borderColor = '#DC2626';
                nameInput.placeholder = 'Nama harus diisi!';
                nameInput.focus();
                setTimeout(() => {
                    nameInput.style.borderColor = '';
                    nameInput.placeholder = 'Tulis nama kamu di sini...';
                }, 2000);
                return;
            }

            friendName = name;
            document.getElementById('congratsName').textContent = name;

            document.getElementById('slide1').classList.remove('active');
            document.getElementById('slide2').classList.add('active');

            setTimeout(() => {
                launchConfetti();
                launchFireworks();
                launchFlowers();
            }, 300);
        }

        function goToSlide3() {
            document.getElementById('slide2').classList.remove('active');
            document.getElementById('slide3').classList.add('active');

            setTimeout(() => {
                launchFlowers();
            }, 300);
        }

        function goToSlide4() {
            document.getElementById('slide3').classList.remove('active');
            document.getElementById('slide4').classList.add('active');

            setTimeout(() => {
                launchConfetti();
                launchFireworks();
            }, 300);
        }

        document.getElementById('nama').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') goToSlide2();
        });

        createParticles();
    </script>
</body>
</html>
