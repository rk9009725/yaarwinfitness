<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yaarwin Fitness GYM - Unleash Your Peak Fitness & Performance</title>
    <meta name="description" content="Join Yaarwin Fitness Gym for 24/7 access, elite personal training, metabolic HIIT, sauna recovery, and cutting-edge fitness facilities. Claim your free 7-day trial today!">
    <meta name="keywords" content="gym, fitness club, personal trainer, workout, HIIT, weightlifting, 24/7 gym, bodybuilding, sauna">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,600;0,700;0,800;1,400&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-dark: #090a0f;
            --bg-card: rgba(18, 20, 29, 0.75);
            --bg-card-border: rgba(255, 255, 255, 0.08);
            --accent-primary: #ccff00; /* Neon Lime */
            --accent-primary-hover: #b3e600;
            --accent-secondary: #00f0ff; /* Cyan */
            --accent-orange: #ff5500;
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --font-head: 'Syne', sans-serif;
            --font-body: 'Plus Jakarta Sans', sans-serif;
            --radius-lg: 16px;
            --radius-md: 10px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            font-family: var(--font-body);
            background-color: var(--bg-dark);
            color: var(--text-main);
            overflow-x: hidden;
        }

        body {
            line-height: 1.6;
        }

        /* Typography & Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #050608;
        }
        ::-webkit-scrollbar-thumb {
            background: #262936;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-primary);
        }

        h1, h2, h3, h4, .font-head {
            font-family: var(--font-head);
            text-transform: uppercase;
            letter-spacing: -0.02em;
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 28px;
            font-weight: 700;
            font-size: 15px;
            border-radius: 50px;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid transparent;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: var(--accent-primary);
            color: #000;
            box-shadow: 0 0 20px rgba(204, 255, 0, 0.3);
        }

        .btn-primary:hover {
            background: var(--accent-primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 0 30px rgba(204, 255, 0, 0.5);
        }

        .btn-secondary {
            background: transparent;
            border-color: rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .btn-secondary:hover {
            border-color: var(--accent-primary);
            color: var(--accent-primary);
            background: rgba(204, 255, 0, 0.05);
            transform: translateY(-2px);
        }

        /* Glassmorphism Card */
        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--bg-card-border);
            border-radius: var(--radius-lg);
            padding: 32px;
            transition: var(--transition);
        }

        .glass-card:hover {
            border-color: rgba(204, 255, 0, 0.3);
            transform: translateY(-4px);
        }

        /* Header / Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            padding: 20px 0;
            transition: var(--transition);
        }

        .navbar.scrolled {
            background: rgba(9, 10, 15, 0.9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 14px 0;
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000;
            font-size: 20px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--accent-primary);
        }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 140px 0 80px;
            background: linear-gradient(to right, rgba(9, 10, 15, 0.92) 40%, rgba(9, 10, 15, 0.6)), url('assets/images/hero.jpg') center/cover no-repeat;
        }

        .hero::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 150px;
            background: linear-gradient(to top, var(--bg-dark), transparent);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(204, 255, 0, 0.1);
            border: 1px solid rgba(204, 255, 0, 0.3);
            border-radius: 30px;
            color: var(--accent-primary);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 24px;
            text-transform: uppercase;
        }

        .hero-title {
            font-size: clamp(40px, 6vw, 76px);
            line-height: 1.05;
            font-weight: 800;
            margin-bottom: 24px;
            max-width: 850px;
        }

        .hero-subtitle {
            font-size: 18px;
            color: var(--text-muted);
            max-width: 600px;
            margin-bottom: 40px;
        }

        .hero-btns {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 60px;
        }

        .hero-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            max-width: 900px;
            background: rgba(18, 20, 29, 0.8);
            border: 1px solid var(--bg-card-border);
            padding: 24px;
            border-radius: var(--radius-lg);
            backdrop-filter: blur(10px);
        }

        .stat-item h3 {
            font-size: 32px;
            color: var(--accent-primary);
            font-weight: 800;
            margin-bottom: 4px;
        }

        .stat-item p {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }

        /* Section Headings */
        .section-header {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 60px;
        }

        .section-tag {
            color: var(--accent-primary);
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 12px;
            display: block;
        }

        .section-title {
            font-size: clamp(28px, 4vw, 44px);
            margin-bottom: 16px;
        }

        .section-desc {
            color: var(--text-muted);
            font-size: 16px;
        }

        /* Features Section */
        .features {
            padding: 100px 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 28px;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: rgba(204, 255, 0, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-primary);
            font-size: 26px;
            margin-bottom: 24px;
        }

        .feature-card h3 {
            font-size: 20px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 15px;
        }

        /* Programs Section */
        .programs {
            padding: 100px 0;
            background: rgba(13, 14, 21, 0.6);
        }

        .program-tabs {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 10px 24px;
            background: var(--bg-card);
            border: 1px solid var(--bg-card-border);
            color: var(--text-muted);
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
        }

        .tab-btn.active, .tab-btn:hover {
            background: var(--accent-primary);
            color: #000;
            border-color: var(--accent-primary);
        }

        .programs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 28px;
        }

        .program-card {
            position: relative;
            overflow: hidden;
            border-radius: var(--radius-lg);
            background: var(--bg-card);
            border: 1px solid var(--bg-card-border);
            transition: var(--transition);
        }

        .program-card:hover {
            transform: translateY(-6px);
            border-color: rgba(204, 255, 0, 0.4);
        }

        .program-body {
            padding: 28px;
        }

        .program-tag {
            display: inline-block;
            padding: 4px 12px;
            background: rgba(0, 240, 255, 0.1);
            color: var(--accent-secondary);
            font-size: 12px;
            font-weight: 700;
            border-radius: 20px;
            margin-bottom: 16px;
            text-transform: uppercase;
        }

        .program-card h3 {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .program-card p {
            color: var(--text-muted);
            font-size: 15px;
            margin-bottom: 20px;
        }

        .program-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 14px;
            color: var(--text-muted);
        }

        .program-meta span i {
            color: var(--accent-primary);
            margin-right: 6px;
        }

        /* BMI Calculator */
        .calculator-section {
            padding: 100px 0;
        }

        .calc-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .calc-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .input-group label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .input-group input, .input-group select {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-md);
            color: #fff;
            font-family: inherit;
            font-size: 15px;
            outline: none;
            transition: var(--transition);
        }

        .input-group input:focus, .input-group select:focus {
            border-color: var(--accent-primary);
            box-shadow: 0 0 10px rgba(204, 255, 0, 0.2);
        }

        .calc-result-box {
            text-align: center;
            padding: 40px;
            background: linear-gradient(145deg, rgba(204, 255, 0, 0.05), rgba(0, 240, 255, 0.05));
            border: 1px solid rgba(204, 255, 0, 0.2);
            border-radius: var(--radius-lg);
        }

        .bmi-score {
            font-size: 64px;
            font-weight: 800;
            color: var(--accent-primary);
            line-height: 1;
            margin: 16px 0 8px;
        }

        .bmi-status {
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 24px;
        }

        .bmi-gauge {
            width: 100%;
            height: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            margin-bottom: 24px;
        }

        .bmi-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #00f0ff, #ccff00, #ff5500);
            border-radius: 10px;
            transition: width 0.8s ease;
        }

        /* Pricing Section */
        .pricing {
            padding: 100px 0;
            background: rgba(13, 14, 21, 0.6);
        }

        .pricing-toggle-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 50px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 56px;
            height: 28px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(255, 255, 255, 0.1);
            transition: .4s;
            border-radius: 34px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: var(--accent-primary);
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider:before {
            transform: translateX(28px);
        }

        .discount-badge {
            background: var(--accent-orange);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 20px;
            text-transform: uppercase;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 28px;
        }

        .price-card {
            position: relative;
            background: var(--bg-card);
            border: 1px solid var(--bg-card-border);
            border-radius: var(--radius-lg);
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
        }

        .price-card.popular {
            border-color: var(--accent-primary);
            box-shadow: 0 0 30px rgba(204, 255, 0, 0.15);
        }

        .popular-badge {
            position: absolute;
            top: -14px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--accent-primary);
            color: #000;
            font-size: 12px;
            font-weight: 800;
            padding: 4px 16px;
            border-radius: 20px;
            text-transform: uppercase;
        }

        .price-val {
            font-size: 48px;
            font-weight: 800;
            color: #fff;
            margin: 20px 0;
            display: flex;
            align-items: baseline;
        }

        .price-val span {
            font-size: 16px;
            color: var(--text-muted);
            font-weight: 400;
            margin-left: 6px;
        }

        .price-features {
            list-style: none;
            margin-bottom: 32px;
            flex-grow: 1;
        }

        .price-features li {
            margin-bottom: 14px;
            font-size: 15px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .price-features li i {
            color: var(--accent-primary);
        }

        /* Trainers Section */
        .trainers {
            padding: 100px 0;
        }

        .trainers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 28px;
        }

        .trainer-card {
            background: var(--bg-card);
            border: 1px solid var(--bg-card-border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: var(--transition);
        }

        .trainer-card:hover {
            transform: translateY(-6px);
            border-color: rgba(204, 255, 0, 0.3);
        }

        .trainer-img {
            width: 100%;
            height: 320px;
            object-fit: cover;
        }

        .trainer-info {
            padding: 24px;
        }

        .trainer-info h3 {
            font-size: 20px;
            margin-bottom: 4px;
        }

        .trainer-role {
            color: var(--accent-primary);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
            display: block;
        }

        .trainer-socials {
            display: flex;
            gap: 12px;
            margin-top: 16px;
        }

        .trainer-socials a {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            transition: var(--transition);
        }

        .trainer-socials a:hover {
            background: var(--accent-primary);
            color: #000;
        }

        /* Testimonials */
        .testimonials {
            padding: 100px 0;
            background: rgba(13, 14, 21, 0.6);
        }

        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 28px;
        }

        .review-card {
            padding: 32px;
            background: var(--bg-card);
            border: 1px solid var(--bg-card-border);
            border-radius: var(--radius-lg);
        }

        .stars {
            color: #ffb703;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .review-text {
            color: var(--text-muted);
            font-size: 15px;
            font-style: italic;
            margin-bottom: 24px;
        }

        .reviewer {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .reviewer-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #000;
        }

        .reviewer-info h4 {
            font-size: 16px;
            color: #fff;
        }

        .reviewer-info span {
            font-size: 13px;
            color: var(--accent-primary);
            font-weight: 600;
        }

        /* FAQ Accordion */
        .faq {
            padding: 100px 0;
        }

        .faq-accordion {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .faq-item {
            background: var(--bg-card);
            border: 1px solid var(--bg-card-border);
            border-radius: var(--radius-md);
            overflow: hidden;
        }

        .faq-question {
            width: 100%;
            padding: 20px 24px;
            background: none;
            border: none;
            color: #fff;
            font-family: inherit;
            font-size: 18px;
            font-weight: 700;
            text-align: left;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            padding: 0 24px;
            color: var(--text-muted);
            font-size: 15px;
        }

        .faq-item.active .faq-answer {
            padding: 0 24px 20px;
            max-height: 200px;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
            color: var(--accent-primary);
        }

        /* Contact & CTA Banner */
        .cta-banner {
            padding: 80px 0;
            background: linear-gradient(135deg, rgba(204, 255, 0, 0.1), rgba(0, 240, 255, 0.1));
            border-top: 1px solid rgba(204, 255, 0, 0.2);
            border-bottom: 1px solid rgba(0, 240, 255, 0.2);
            text-align: center;
        }

        .cta-banner h2 {
            font-size: clamp(32px, 5vw, 52px);
            margin-bottom: 16px;
        }

        /* Footer */
        .footer {
            padding: 80px 0 30px;
            background: #050608;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 40px;
            margin-bottom: 60px;
        }

        .footer-col h4 {
            color: #fff;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            color: var(--text-muted);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--accent-primary);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            color: var(--text-muted);
            font-size: 14px;
        }

        /* Modal Popup */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: #10121a;
            border: 1px solid var(--accent-primary);
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 480px;
            padding: 36px;
            position: relative;
            box-shadow: 0 0 40px rgba(204, 255, 0, 0.2);
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 20px;
            cursor: pointer;
        }

        .modal-close:hover {
            color: var(--accent-primary);
        }

        /* Responsive Breakpoints */
        @media (max-width: 992px) {
            .calc-wrapper {
                grid-template-columns: 1fr;
            }
            .hero-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: #0d0e15;
                flex-direction: column;
                padding: 24px;
                gap: 20px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .nav-links.active {
                display: flex;
            }
            .mobile-toggle {
                display: block;
            }
            .hero-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>

    <!-- Header / Navbar -->
    <header class="navbar" id="navbar">
        <div class="container nav-container">
            <a href="#" class="logo">
                <div class="logo-icon"><i class="fa-solid fa-bolt"></i></div>
                <span>YAARWIN<span class="gradient-text">FITNESS</span></span>
            </a>
            
            <ul class="nav-links" id="navLinks">
                <li><a href="#home">Home</a></li>
                <li><a href="#why-us">Why Us</a></li>
                <li><a href="#programs">Programs</a></li>
                <li><a href="#bmi-calc">BMI Calculator</a></li>
                <li><a href="#pricing">Membership</a></li>
                <li><a href="#trainers">Trainers</a></li>
                <li><a href="#faq">FAQ</a></li>
            </ul>

            <button class="btn btn-primary" onclick="openModal()">
                Free 7-Day Pass
            </button>

            <button class="mobile-toggle" id="mobileToggle">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-badge">
                <i class="fa-solid fa-fire"></i> Premium Fitness & Performance Hub
            </div>
            <h1 class="hero-title">
                FORGE YOUR BODY. <br>
                <span class="gradient-text">DOMINATE YOUR GOALS.</span>
            </h1>
            <p class="hero-subtitle">
                Transform your physique, strength, and stamina with world-class certified trainers, 24/7 VIP access, custom nutrition programs, and cutting-edge bio-hacking recovery facilities.
            </p>

            <div class="hero-btns">
                <button class="btn btn-primary" onclick="openModal()">
                    <i class="fa-solid fa-dumbbell"></i> Start 7-Day Free Trial
                </button>
                <a href="#programs" class="btn btn-secondary">
                    Explore Programs
                </a>
            </div>

            <div class="hero-stats">
                <div class="stat-item">
                    <h3>10,000+</h3>
                    <p>Active Members</p>
                </div>
                <div class="stat-item">
                    <h3>45+</h3>
                    <p>Expert Coaches</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>VIP Gym Access</p>
                </div>
                <div class="stat-item">
                    <h3>99.4%</h3>
                    <p>Success Rate</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us / Features -->
    <section class="features" id="why-us">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Why Yaarwin Fitness</span>
                <h2 class="section-title">THE ULTIMATE FITNESS EXPERIENCE</h2>
                <p class="section-desc">We combine elite equipment, biomechanical precision, and high-energy community environment to get you results faster.</p>
            </div>

            <div class="features-grid">
                <div class="glass-card feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-dumbbell"></i></div>
                    <h3>Pro Hammer Strength Gear</h3>
                    <p>Biomechanically calibrated plates, power racks, and customized resistance machines built for maximal muscular growth and safety.</p>
                </div>

                <div class="glass-card feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-clock"></i></div>
                    <h3>24/7 Unlimited Access</h3>
                    <p>Work out on your own schedule. Seamless keycard and mobile access 365 days a year with round-the-clock secure entry.</p>
                </div>

                <div class="glass-card feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-utensils"></i></div>
                    <h3>Custom Macro Nutrition</h3>
                    <p>Dedicated nutritional planning by certified sports dietitians to accelerate fat loss, muscle building, and recovery.</p>
                </div>

                <div class="glass-card feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-temperature-low"></i></div>
                    <h3>Cryo & Sauna Recovery Zone</h3>
                    <p>Infrared saunas, cold plunge tubs, and Theragun percussive therapy bars to eliminate soreness and supercharge recovery.</p>
                </div>

                <div class="glass-card feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-chart-line"></i></div>
                    <h3>3D Body Composition Scans</h3>
                    <p>Track exact muscle distribution, body fat percentage, and metabolic rate with monthly high-precision InBody 770 scans.</p>
                </div>

                <div class="glass-card feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-user-group"></i></div>
                    <h3>High-Energy Group Classes</h3>
                    <p>From metabolic conditioning to boxing and mobility, stay motivated with intense, coach-led team sessions daily.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Workout Programs -->
    <section class="programs" id="programs">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Targeted Workouts</span>
                <h2 class="section-title">EXPLORE OUR PROGRAMS</h2>
                <p class="section-desc">Designed for every fitness level—whether you want to build raw strength, burn body fat, or master combat mobility.</p>
            </div>

            <div class="program-tabs">
                <button class="tab-btn active" data-filter="all">All Programs</button>
                <button class="tab-btn" data-filter="strength">Strength</button>
                <button class="tab-btn" data-filter="hiit">HIIT & Fat Loss</button>
                <button class="tab-btn" data-filter="boxing">Combat & MMA</button>
            </div>

            <div class="programs-grid">
                <div class="program-card" data-category="strength">
                    <div class="program-body">
                        <span class="program-tag">Strength & Mass</span>
                        <h3>Hypertrophy & Powerlifting</h3>
                        <p>Master squats, deadlifts, and benching with expert bio-mechanics coaching. Heavy compound movements engineered for density.</p>
                        <div class="program-meta">
                            <span><i class="fa-regular fa-clock"></i> 60 Mins</span>
                            <span><i class="fa-solid fa-bolt"></i> High Intensity</span>
                        </div>
                    </div>
                </div>

                <div class="program-card" data-category="hiit">
                    <div class="program-body">
                        <span class="program-tag">Fat Loss</span>
                        <h3>Metabolic HIIT Blast</h3>
                        <p>Maximum calorie burn in minimum time. Fast-paced circuit training using assault bikes, kettlebells, and plyometrics.</p>
                        <div class="program-meta">
                            <span><i class="fa-regular fa-clock"></i> 45 Mins</span>
                            <span><i class="fa-solid fa-fire"></i> 800+ Cal Burn</span>
                        </div>
                    </div>
                </div>

                <div class="program-card" data-category="boxing">
                    <div class="program-body">
                        <span class="program-tag">Combat</span>
                        <h3>Boxing & Kickboxing MMA</h3>
                        <p>Learn real strike mechanics, heavy bag combinations, and core conditioning while shedding stress and fat.</p>
                        <div class="program-meta">
                            <span><i class="fa-regular fa-clock"></i> 60 Mins</span>
                            <span><i class="fa-solid fa-shield"></i> All Levels</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BMI & Fitness Calculator Section -->
    <section class="calculator-section" id="bmi-calc">
        <div class="container">
            <div class="calc-wrapper">
                <div>
                    <span class="section-tag">Interactive Tool</span>
                    <h2 class="section-title">CALCULATE YOUR FITNESS METRICS</h2>
                    <p class="section-desc" style="margin-bottom: 30px;">
                        Find out your Body Mass Index (BMI) and recommended daily calorie targets to tailor your custom training regimen.
                    </p>

                    <form class="calc-form" id="bmiForm">
                        <div class="input-group">
                            <label for="height">Height (cm)</label>
                            <input type="number" id="height" placeholder="e.g. 178" required min="100" max="250">
                        </div>

                        <div class="input-group">
                            <label for="weight">Weight (kg)</label>
                            <input type="number" id="weight" placeholder="e.g. 75" required min="30" max="250">
                        </div>

                        <div class="input-group">
                            <label for="fitnessGoal">Primary Goal</label>
                            <select id="fitnessGoal">
                                <option value="fat-loss">Fat Loss & Toning</option>
                                <option value="muscle-build">Muscle Growth & Hypertrophy</option>
                                <option value="strength">Maximum Power & Strength</option>
                                <option value="endurance">Stamina & Athletic Conditioning</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Calculate Now <i class="fa-solid fa-calculator"></i>
                        </button>
                    </form>
                </div>

                <div class="calc-result-box">
                    <h3>Your Fitness Profile</h3>
                    <div class="bmi-score" id="bmiValue">--.-</div>
                    <div class="bmi-status" id="bmiCategory">Enter details to calculate</div>
                    
                    <div class="bmi-gauge">
                        <div class="bmi-fill" id="bmiFill"></div>
                    </div>

                    <p id="recommendationText" style="color: var(--text-muted); font-size: 15px;">
                        Fill in your measurements to get tailored nutrition and class recommendations.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Membership Plans & Pricing -->
    <section class="pricing" id="pricing">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Transparent Pricing</span>
                <h2 class="section-title">CHOOSE YOUR MEMBERSHIP</h2>
                <p class="section-desc">No hidden contracts. No sign-up fees. Cancel or freeze anytime.</p>
            </div>

            <div class="pricing-toggle-wrapper">
                <span style="font-weight:700;">Monthly Billing</span>
                <label class="switch">
                    <input type="checkbox" id="pricingToggle">
                    <span class="slider"></span>
                </label>
                <span style="font-weight:700;">Annual Pass</span>
                <span class="discount-badge">Save 20%</span>
            </div>

            <div class="pricing-grid">
                <!-- Basic Plan -->
                <div class="price-card">
                    <h3>Basic Pass</h3>
                    <p style="color:var(--text-muted); font-size:14px;">Essential gym access for independent lifters</p>
                    <div class="price-val">
                        $<span class="amount" data-monthly="39" data-annual="30">39</span>
                        <span>/ month</span>
                    </div>
                    <ul class="price-features">
                        <li><i class="fa-solid fa-check"></i> Standard 6AM-10PM Gym Access</li>
                        <li><i class="fa-solid fa-check"></i> All Cardio & Weight Equipment</li>
                        <li><i class="fa-solid fa-check"></i> Locker Room & Showers</li>
                        <li><i class="fa-solid fa-check"></i> Free High-Speed Wi-Fi</li>
                    </ul>
                    <button class="btn btn-secondary" onclick="openModal('Basic Pass')">Select Plan</button>
                </div>

                <!-- Pro Plan -->
                <div class="price-card popular">
                    <div class="popular-badge">Most Popular</div>
                    <h3>Pro Forge</h3>
                    <p style="color:var(--text-muted); font-size:14px;">Complete package for serious transformations</p>
                    <div class="price-val">
                        $<span class="amount" data-monthly="69" data-annual="55">69</span>
                        <span>/ month</span>
                    </div>
                    <ul class="price-features">
                        <li><i class="fa-solid fa-check"></i> <strong>24/7 Unlimited VIP Access</strong></li>
                        <li><i class="fa-solid fa-check"></i> Unlimited Group Fitness Classes</li>
                        <li><i class="fa-solid fa-check"></i> Infrared Sauna & Cold Plunge Access</li>
                        <li><i class="fa-solid fa-check"></i> 2 Personal Trainer Sessions / month</li>
                        <li><i class="fa-solid fa-check"></i> Monthly InBody 3D Scan</li>
                    </ul>
                    <button class="btn btn-primary" onclick="openModal('Pro Forge')">Get Started</button>
                </div>

                <!-- Elite Plan -->
                <div class="price-card">
                    <h3>VIP Elite</h3>
                    <p style="color:var(--text-muted); font-size:14px;">1-on-1 dedicated coaching & full VIP lounge</p>
                    <div class="price-val">
                        $<span class="amount" data-monthly="119" data-annual="95">119</span>
                        <span>/ month</span>
                    </div>
                    <ul class="price-features">
                        <li><i class="fa-solid fa-check"></i> Everything in Pro Forge Plan</li>
                        <li><i class="fa-solid fa-check"></i> 1-on-1 Weekly Dedicated Personal Trainer</li>
                        <li><i class="fa-solid fa-check"></i> Customized Monthly Diet & Macro Plan</li>
                        <li><i class="fa-solid fa-check"></i> Free Guest Pass Every Month</li>
                        <li><i class="fa-solid fa-check"></i> Complimentary Towel & Protein Shakes</li>
                    </ul>
                    <button class="btn btn-secondary" onclick="openModal('VIP Elite')">Select Plan</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Expert Trainers -->
    <section class="trainers" id="trainers">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">World-Class Coaches</span>
                <h2 class="section-title">MEET OUR ELITE TRAINERS</h2>
                <p class="section-desc">Certified strength specialists, bodybuilders, and nutritionists here to guide your every rep.</p>
            </div>

            <div class="trainers-grid">
                <div class="trainer-card">
                    <img src="assets/images/trainer1.jpg" alt="Alex Vance" class="trainer-img">
                    <div class="trainer-info">
                        <h3>Alex Vance</h3>
                        <span class="trainer-role">Head Powerlifting & Strength Coach</span>
                        <p style="color: var(--text-muted); font-size: 14px;">10+ years coaching national powerlifters and strength athletes.</p>
                        <div class="trainer-socials">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#"><i class="fa-brands fa-twitter"></i></a>
                            <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>

                <div class="trainer-card">
                    <img src="assets/images/trainer2.jpg" alt="Sarah Jenkins" class="trainer-img">
                    <div class="trainer-info">
                        <h3>Sarah Jenkins</h3>
                        <span class="trainer-role">HIIT & Athletic Conditioning Director</span>
                        <p style="color: var(--text-muted); font-size: 14px;">Specializes in rapid body recomposition and endurance mechanics.</p>
                        <div class="trainer-socials">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#"><i class="fa-brands fa-youtube"></i></a>
                            <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>

                <div class="trainer-card">
                    <img src="assets/images/hero.jpg" alt="Marcus Thorne" class="trainer-img">
                    <div class="trainer-info">
                        <h3>Marcus Thorne</h3>
                        <span class="trainer-role">Combat & Boxing Specialist</span>
                        <p style="color: var(--text-muted); font-size: 14px;">Former pro kickboxer teaching agility, speed, and mental toughness.</p>
                        <div class="trainer-socials">
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#"><i class="fa-brands fa-facebook"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="reviews">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Real Transformations</span>
                <h2 class="section-title">WHAT OUR MEMBERS SAY</h2>
                <p class="section-desc">Join thousands who transformed their lives at Yaarwin Fitness Gym.</p>
            </div>

            <div class="reviews-grid">
                <div class="review-card">
                    <div class="stars">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="review-text">"Yaarwin Fitness completely changed my approach to fitness. The 24/7 access fits my busy schedule and the trainers are top tier. I lost 24 lbs in 3 months!"</p>
                    <div class="reviewer">
                        <div class="reviewer-avatar">DM</div>
                        <div class="reviewer-info">
                            <h4>David Miller</h4>
                            <span>Lost 24 lbs in 12 Weeks</span>
                        </div>
                    </div>
                </div>

                <div class="review-card">
                    <div class="stars">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="review-text">"The sauna and cold plunge recovery zone is a total gamechanger. Best equipment in the city and an incredible supportive environment."</p>
                    <div class="reviewer">
                        <div class="reviewer-avatar">EC</div>
                        <div class="reviewer-info">
                            <h4>Emma Chen</h4>
                            <span>Pro Member - 2 Years</span>
                        </div>
                    </div>
                </div>

                <div class="review-card">
                    <div class="stars">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="review-text">"As a powerlifter, finding a gym with high quality plates and racks was essential. Yaarwin Fitness has the best gear hands down."</p>
                    <div class="reviewer">
                        <div class="reviewer-avatar">RK</div>
                        <div class="reviewer-info">
                            <h4>Robert Kowalski</h4>
                            <span>Competitive Powerlifter</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq" id="faq">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Got Questions?</span>
                <h2 class="section-title">FREQUENTLY ASKED QUESTIONS</h2>
            </div>

            <div class="faq-accordion">
                <div class="faq-item">
                    <button class="faq-question">
                        How does the 7-Day Free Pass work?
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Simply fill out our online form or visit the front desk with your ID. You'll receive full access to our equipment, group classes, and locker facilities for 7 consecutive days with zero obligation.
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        What are your operating hours?
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        We are open 24 hours a day, 7 days a week, 365 days a year for all Pro and VIP Elite members. Staffed hours are Mon-Fri (6AM - 10PM) and Sat-Sun (8AM - 8PM).
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Can I freeze or cancel my membership anytime?
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Yes! We believe in earning your membership every month. You can freeze or cancel your plan anytime with a simple 7-day notice through our mobile app or front desk.
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Are group classes included in the membership?
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Group classes are 100% included in all Pro Forge and VIP Elite plans. Basic pass holders can purchase individual class drop-in tickets for $15 per session.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Banner -->
    <section class="cta-banner">
        <div class="container">
            <h2>READY TO TRANSFORMATION YOUR LIFE?</h2>
            <p style="color: var(--text-muted); font-size: 18px; margin-bottom: 30px;">
                Start your 7-day trial today and experience the Yaarwin Fitness difference.
            </p>
            <button class="btn btn-primary" onclick="openModal()">
                Claim Your Free Pass Now <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a href="#" class="logo" style="margin-bottom: 20px;">
                        <div class="logo-icon"><i class="fa-solid fa-bolt"></i></div>
                        <span>YAARWIN<span class="gradient-text">FITNESS</span></span>
                    </a>
                    <p style="color: var(--text-muted); font-size: 14px;">
                        Premier 24/7 fitness facility built for strength, performance, and total body transformation.
                    </p>
                </div>

                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#why-us">Why Choose Us</a></li>
                        <li><a href="#programs">Workout Programs</a></li>
                        <li><a href="#pricing">Membership Plans</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Gym Hours</h4>
                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 8px;">
                        <strong>Members:</strong> 24/7 Unlimited Access
                    </p>
                    <p style="color: var(--text-muted); font-size: 14px;">
                        <strong>Staffed Desk:</strong><br>
                        Mon - Fri: 6:00 AM - 10:00 PM<br>
                        Sat - Sun: 8:00 AM - 8:00 PM
                    </p>
                </div>

                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 8px;">
                        <i class="fa-solid fa-location-dot" style="color:var(--accent-primary);"></i> 742 Performance Way, Metro City
                    </p>
                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 8px;">
                        <i class="fa-solid fa-phone" style="color:var(--accent-primary);"></i> (555) 890-3482
                    </p>
                    <p style="color: var(--text-muted); font-size: 14px;">
                        <i class="fa-solid fa-envelope" style="color:var(--accent-primary);"></i> info@yaarwinfitnessgym.com
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y"); ?> Yaarwin Fitness GYM. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Lead Generation / Registration Modal -->
    <div class="modal" id="passModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button>
            <h3 id="modalTitle" style="font-size: 24px; margin-bottom: 8px;">CLAIM FREE 7-DAY PASS</h3>
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px;">Enter your details to receive your instant digital gym pass via SMS / Email.</p>
            
            <form id="leadForm" onsubmit="handleFormSubmit(event)">
                <div class="input-group" style="margin-bottom: 16px;">
                    <label>Full Name</label>
                    <input type="text" required placeholder="John Doe">
                </div>
                <div class="input-group" style="margin-bottom: 16px;">
                    <label>Email Address</label>
                    <input type="email" required placeholder="john@example.com">
                </div>
                <div class="input-group" style="margin-bottom: 24px;">
                    <label>Phone Number</label>
                    <input type="tel" required placeholder="(555) 000-0000">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Get Instant Pass</button>
            </form>

            <div id="modalSuccess" style="display: none; text-align: center; padding: 20px 0;">
                <i class="fa-solid fa-circle-check" style="font-size: 48px; color: var(--accent-primary); margin-bottom: 16px;"></i>
                <h4>Pass Claimed Successfully!</h4>
                <p style="color: var(--text-muted); font-size: 14px; margin-top: 8px;">We've sent your 7-day pass details to your email and phone. Show it at the front desk to activate!</p>
            </div>
        </div>
    </div>

    <!-- JavaScript Interactivity -->
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const navLinks = document.getElementById('navLinks');
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // Close mobile nav when clicking a link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });

        // Program Tabs Filtering
        const tabBtns = document.querySelectorAll('.tab-btn');
        const programCards = document.querySelectorAll('.program-card');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                tabBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');
                programCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Interactive BMI Calculator
        const bmiForm = document.getElementById('bmiForm');
        bmiForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const h = parseFloat(document.getElementById('height').value) / 100;
            const w = parseFloat(document.getElementById('weight').value);
            const goal = document.getElementById('fitnessGoal').value;

            if (h > 0 && w > 0) {
                const bmi = (w / (h * h)).toFixed(1);
                document.getElementById('bmiValue').textContent = bmi;

                let category = '';
                let fillPercent = 0;
                let recommendation = '';

                if (bmi < 18.5) {
                    category = 'Underweight';
                    fillPercent = 25;
                    recommendation = 'Focus on Hypertrophy & Powerlifting with a calorie surplus.';
                } else if (bmi >= 18.5 && bmi < 24.9) {
                    category = 'Normal Weight (Optimal Fitness)';
                    fillPercent = 50;
                    recommendation = 'Great shape! Maintain with balanced HIIT and Strength training.';
                } else if (bmi >= 25 && bmi < 29.9) {
                    category = 'Overweight';
                    fillPercent = 75;
                    recommendation = 'Combine Metabolic HIIT Blast with custom macro nutrition planning.';
                } else {
                    category = 'Obese';
                    fillPercent = 100;
                    recommendation = 'We recommend our Body Transformation 90-Day Bootcamp and 1-on-1 coaching.';
                }

                document.getElementById('bmiCategory').textContent = category;
                document.getElementById('bmiFill').style.width = fillPercent + '%';
                document.getElementById('recommendationText').textContent = recommendation;
            }
        });

        // Pricing Monthly / Annual Toggle
        const pricingToggle = document.getElementById('pricingToggle');
        const priceAmounts = document.querySelectorAll('.price-val .amount');

        pricingToggle.addEventListener('change', () => {
            const isAnnual = pricingToggle.checked;
            priceAmounts.forEach(amt => {
                amt.textContent = isAnnual ? amt.getAttribute('data-annual') : amt.getAttribute('data-monthly');
            });
        });

        // FAQ Accordion
        const faqQuestions = document.querySelectorAll('.faq-question');
        faqQuestions.forEach(btn => {
            btn.addEventListener('click', () => {
                const item = btn.parentElement;
                item.classList.toggle('active');
            });
        });

        // Modal Functionality
        const modal = document.getElementById('passModal');
        function openModal(planName) {
            if (planName) {
                document.getElementById('modalTitle').textContent = `CLAIM ${planName.toUpperCase()}`;
            } else {
                document.getElementById('modalTitle').textContent = 'CLAIM FREE 7-DAY PASS';
            }
            modal.classList.add('active');
            document.getElementById('leadForm').style.display = 'block';
            document.getElementById('modalSuccess').style.display = 'none';
        }

        function closeModal() {
            modal.classList.remove('active');
        }

        function handleFormSubmit(e) {
            e.preventDefault();
            document.getElementById('leadForm').style.display = 'none';
            document.getElementById('modalSuccess').style.display = 'block';
        }
    </script>
</body>
</html>
