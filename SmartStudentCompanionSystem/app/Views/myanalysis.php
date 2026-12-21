<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Analysis | Smart Student Companion System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(0, 255, 213, 0.16), transparent 35%),
                radial-gradient(circle at bottom right, rgba(153, 69, 255, 0.22), transparent 40%),
                linear-gradient(135deg, #080b14, #0d1020 55%, #060812);
            color: #ffffff;
            overflow-x: hidden;
        }

        .page-wrapper {
            min-height: 100vh;
            width: 100%;
            padding: 30px 7%;
            position: relative;
        }

        .glow-circle {
            position: fixed;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(0, 255, 213, 0.16);
            filter: blur(90px);
            top: 100px;
            right: 100px;
            z-index: 0;
        }

        .glow-circle-2 {
            position: fixed;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(148, 74, 255, 0.20);
            filter: blur(95px);
            bottom: 70px;
            left: 70px;
            z-index: 0;
        }

        .navbar {
            position: relative;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(18px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
            margin-bottom: 35px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 700;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #071018;
            font-size: 22px;
            box-shadow: 0 0 25px rgba(0, 255, 213, 0.45);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-links a {
            color: #d8defa;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s ease;
        }

        .nav-links a:hover {
            color: #00ffd5;
        }

        .nav-links a:hover,
        .nav-links .active {
            color: #00ffd5;
        }

        .logout-btn {
            padding: 10px 16px;
            border-radius: 14px;
            background: rgba(255, 77, 109, 0.12);
            border: 1px solid rgba(255, 77, 109, 0.35);
            color: #ffb3c1 !important;
        }

        .main-layout {
            position: relative;
            z-index: 3;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 30px;
            align-items: start;
        }

        .left-panel,
        .right-panel,
        .result-card,
        .ai-card {
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.075);
            border: 1px solid rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.40);
        }

        .left-panel {
            padding: 32px;
        }

        .welcome-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(0, 255, 213, 0.10);
            border: 1px solid rgba(0, 255, 213, 0.25);
            color: #aefef2;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .left-panel h1 {
            font-size: 38px;
            line-height: 1.15;
            margin-bottom: 14px;
        }

        .left-panel h1 span {
            background: linear-gradient(90deg, #00ffd5, #a477ff, #ffcc70);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .left-panel p {
            color: #b9c1e6;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 24px;
        }

        .quick-info {
            display: grid;
            gap: 14px;
            margin-top: 25px;
        }

        .info-box {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            padding: 17px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
        }

        .info-icon {
            width: 42px;
            height: 42px;
            border-radius: 15px;
            background: rgba(0, 255, 213, 0.12);
            color: #00ffd5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
        }

        .info-box h4 {
            font-size: 15px;
            margin-bottom: 5px;
        }

        .info-box span {
            color: #aeb7df;
            font-size: 12px;
            line-height: 1.6;
        }

        .right-panel {
            padding: 32px;
        }

        .section-title {
            margin-bottom: 24px;
        }

        .section-title h2 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .section-title p {
            color: #aeb7df;
            font-size: 14px;
            line-height: 1.7;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group {
            margin-bottom: 2px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #dce3ff;
            margin-bottom: 8px;
        }

        .input-box {
            position: relative;
        }

        .input-box input {
            width: 100%;
            padding: 15px 15px 15px 46px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.13);
            outline: none;
            background: rgba(255, 255, 255, 0.07);
            color: #ffffff;
            font-size: 14px;
            transition: 0.3s ease;
        }

        .input-box input::placeholder {
            color: #8994c4;
        }

        .input-box input:focus {
            border-color: rgba(0, 255, 213, 0.60);
            box-shadow: 0 0 20px rgba(0, 255, 213, 0.12);
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #00ffd5;
            font-size: 16px;
        }

        .submit-btn {
            width: 100%;
            margin-top: 24px;
            padding: 17px 22px;
            border: none;
            border-radius: 18px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            font-weight: 800;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 0 35px rgba(0, 255, 213, 0.35);
            transition: 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 0 45px rgba(0, 255, 213, 0.50);
        }

        .submit-btn:disabled {
            opacity: 0.55;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .admin-reminder-btn {
            position: relative;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            padding: 14px 20px;
            border-radius: 15px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            box-shadow: 0 0 30px rgba(0, 255, 213, 0.30);
            transition: 0.3s ease;
        }

        .admin-reminder-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 40px rgba(0, 255, 213, 0.45);
        }

        .small-note {
            margin-top: 18px;
            padding: 15px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.09);
            color: #9fa9d4;
            font-size: 12px;
            line-height: 1.7;
        }

        .result-row,
        .action-row {
            position: relative;
            z-index: 3;
            margin-top: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            align-items: stretch;
        }

        .result-card,
        .ai-card,
        .study-plan-card,
        .early-warning-card,
        .insight-section {
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.075);
            border: 1px solid rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.40);
        }

        .result-card,
        .ai-card,
        .study-plan-card,
        .early-warning-card {
            padding: 30px;
        }

        .result-card,
        .ai-card {
            padding: 30px;
        }

        .result-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 22px;
        }

        .result-label {
            color: #aeb7df;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .result-value {
            font-size: 40px;
            font-weight: 800;
            line-height: 1.1;
        }

        .result-low {
            color: #00ffd5;
        }

        .result-moderate {
            color: #ffcc70;
        }

        .result-high {
            color: #ff6b8a;
        }

        .mood-circle {
            width: 68px;
            height: 68px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
        }

        .confidence-box {
            margin-top: 10px;
        }

        .confidence-label {
            display: flex;
            justify-content: space-between;
            color: #cdd4f7;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .progress-bar {
            width: 100%;
            height: 13px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #00ffd5, #8a5cff);
            box-shadow: 0 0 20px rgba(0, 255, 213, 0.55);
        }

        .advice-text {
            margin-top: 20px;
            padding: 18px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            color: #dce3ff;
            font-size: 14px;
            line-height: 1.8;
        }

        .ai-card h3 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .ai-card p {
            color: #aeb7df;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .ai-btn {
            width: 100%;
            padding: 16px 20px;
            border: none;
            border-radius: 17px;
            background: linear-gradient(135deg, #a477ff, #00ffd5);
            color: #071018;
            font-weight: 800;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 0 35px rgba(164, 119, 255, 0.35);
            transition: 0.3s ease;
        }

        .ai-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 0 45px rgba(164, 119, 255, 0.50);
        }

        .ai-response {
            margin-top: 22px;
            padding: 20px;
            border-radius: 20px;
            background: rgba(0, 255, 213, 0.075);
            border: 1px solid rgba(0, 255, 213, 0.18);
            color: #dce3ff;
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-line;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 16px;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .alert-success {
            background: rgba(0, 255, 170, 0.12);
            border: 1px solid rgba(0, 255, 170, 0.35);
            color: #aaffdf;
        }

        .alert-error {
            background: rgba(255, 77, 109, 0.12);
            border: 1px solid rgba(255, 77, 109, 0.35);
            color: #ffb3c1;
        }

        .insight-section {
            position: relative;
            z-index: 3;
            margin-top: 30px;
            padding: 30px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.075);
            border: 1px solid rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.40);
        }

        .insight-header {
            margin-bottom: 24px;
        }

        .insight-header h2 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .insight-header p {
            color: #aeb7df;
            font-size: 14px;
            line-height: 1.7;
        }

        .insight-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .insight-card {
            padding: 20px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            display: flex;
            gap: 15px;
            align-items: flex-start;
            transition: 0.3s ease;
        }

        .insight-card:hover {
            transform: translateY(-5px);
        }

        .insight-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .insight-content h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .insight-content p {
            color: #cdd4f7;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 12px;
        }

        .insight-suggestion {
            padding: 12px;
            border-radius: 14px;
            color: #dce3ff;
            font-size: 12px;
            line-height: 1.6;
            background: rgba(255, 255, 255, 0.06);
        }

        .insight-good {
            border-color: rgba(0, 255, 213, 0.25);
        }

        .insight-good .insight-icon {
            background: rgba(0, 255, 213, 0.12);
            color: #00ffd5;
        }

        .insight-warning {
            border-color: rgba(255, 107, 138, 0.28);
        }

        .insight-warning .insight-icon {
            background: rgba(255, 107, 138, 0.13);
            color: #ff6b8a;
        }

        .insight-moderate {
            border-color: rgba(255, 204, 112, 0.28);
        }

        .insight-moderate .insight-icon {
            background: rgba(255, 204, 112, 0.13);
            color: #ffcc70;
        }

        .study-plan-card {
            position: relative;
            z-index: 3;
            padding: 30px;
        }

        .study-plan-card h3 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .study-plan-card p {
            color: #aeb7df;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .study-plan-btn {
            width: 100%;
            padding: 16px 20px;
            border: none;
            border-radius: 17px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            font-weight: 800;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 0 35px rgba(0, 255, 213, 0.35);
            transition: 0.3s ease;
        }

        .study-plan-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 0 45px rgba(0, 255, 213, 0.50);
        }

        .study-plan-response {
            margin-top: 22px;
            padding: 22px;
            border-radius: 22px;
            background: rgba(0, 255, 213, 0.075);
            border: 1px solid rgba(0, 255, 213, 0.18);
            color: #dce3ff;
            font-size: 14px;
            line-height: 1.9;
            white-space: pre-line;
        }

        .early-warning-card {
            position: relative;
            z-index: 3;
            padding: 28px;
            display: flex;
            align-items: flex-start;
            gap: 18px;
        }

        .early-icon {
            width: 62px;
            height: 62px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            flex-shrink: 0;
        }

        .early-content h2 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .early-content p {
            color: #cdd4f7;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 14px;
        }

        .early-suggestion {
            padding: 15px;
            border-radius: 17px;
            background: rgba(255, 255, 255, 0.06);
            color: #dce3ff;
            font-size: 13px;
            line-height: 1.7;
        }

        .early-danger {
            border-color: rgba(255, 77, 109, 0.35);
        }

        .early-danger .early-icon {
            background: rgba(255, 77, 109, 0.13);
            color: #ff6b8a;
        }

        .early-warning {
            border-color: rgba(255, 204, 112, 0.35);
        }

        .early-warning .early-icon {
            background: rgba(255, 204, 112, 0.13);
            color: #ffcc70;
        }

        .early-moderate {
            border-color: rgba(164, 119, 255, 0.35);
        }

        .early-moderate .early-icon {
            background: rgba(164, 119, 255, 0.13);
            color: #a477ff;
        }

        .early-good {
            border-color: rgba(0, 255, 213, 0.30);
        }

        .early-good .early-icon {
            background: rgba(0, 255, 213, 0.12);
            color: #00ffd5;
        }

        .continue-chat-btn {
            width: 100%;
            padding: 15px 20px;
            border: none;
            border-radius: 17px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 0 35px rgba(0, 255, 213, 0.30);
            transition: 0.3s ease;
        }

        .continue-chat-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 0 45px rgba(0, 255, 213, 0.50);
        }

        @media (max-width: 1100px) {
            .main-layout,
            .result-row,
            .action-row {
                grid-template-columns: 1fr;
            }

            .left-panel h1 {
                font-size: 34px;
            }
        }

        @media (max-width: 768px) {
            .page-wrapper {
                padding: 20px;
            }

            .navbar {
                flex-direction: column;
                gap: 18px;
            }

            .nav-links {
                gap: 14px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .left-panel,
            .right-panel,
            .result-card,
            .ai-card {
                padding: 24px;
            }

            .result-value {
                font-size: 32px;
            }

            .insight-grid {
                grid-template-columns: 1fr;
            }

            .insight-section {
                padding: 24px;
            }

            .early-warning-card {
                flex-direction: column;
                padding: 24px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="glow-circle"></div>
    <div class="glow-circle-2"></div>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">
            <div class="logo-icon">✦</div>
            <span>Smart Student Companion</span>
        </div>

        <div class="nav-links">
            <a href="<?= base_url('/') ?>">Home</a>
            <a href="<?= base_url('/my-analysis') ?>" class="active">My Analysis</a>
            <a href="<?= base_url('/progress') ?>">Progress</a>
            <a href="<?= base_url('/wellness-tips') ?>">Wellness Tips</a>
            <a href="<?= base_url('/history') ?>">History</a>
            <a href="<?= base_url('/logout') ?>" class="logout-btn">Logout</a>
        </div>
    </nav>

    <?php if (session()->get('email') === getenv('ADMIN_EMAIL')): ?>
        <a href="<?= base_url('/send-daily-reminders') ?>" class="admin-reminder-btn">
            Send Daily Reminder Emails
        </a>
    <?php endif; ?>

    <!-- MAIN CONTENT -->
    <section class="main-layout">

        <!-- LEFT PANEL -->
        <div class="left-panel">
            <div class="welcome-badge">
                👋 Welcome, <?= session()->get('full_name') ?? 'Student' ?>
            </div>

            <h1>
                Check Your <span>Stress Level</span> Today.
            </h1>

            <p>
                Enter your daily lifestyle and academic information. The system will analyze your input
                and predict your stress level using the trained machine learning model.
            </p>

            <div class="quick-info">

                <div class="info-box">
                    <div class="info-icon">📚</div>
                    <div>
                        <h4>Study & Academic Load</h4>
                        <span>Study hours and GPA help the system understand academic pressure.</span>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon">😴</div>
                    <div>
                        <h4>Sleep & Recovery</h4>
                        <span>Sleep hours are important because poor rest can affect stress level.</span>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-icon">🌱</div>
                    <div>
                        <h4>Balanced Lifestyle</h4>
                        <span>Social time, activity, and extracurricular hours help measure student balance.</span>
                    </div>
                </div>

            </div>
        </div>

        <!-- RIGHT FORM PANEL -->
        <div class="right-panel">

            <div class="section-title">
                <h2>My Analysis</h2>
                <p>
                    Fill in all details below to generate your stress prediction result.
                </p>
            </div>

            <?php
                $hasSubmittedToday = isset($todayRecord) && !empty($todayRecord);
            ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if ($hasSubmittedToday): ?>
                <div class="alert alert-success">
                    You have already submitted your stress analysis today. Your next submission will be available tomorrow.
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/predict') ?>" method="post">

                <?= csrf_field() ?>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Study Hours</label>
                        <div class="input-box">
                            <span class="input-icon">📚</span>
                            <input 
                                type="number" 
                                step="0.1" 
                                name="study" 
                                placeholder="Example: 6"
                                value="<?= isset($formData['study']) ? esc($formData['study']) : '' ?>"
                                <?= $hasSubmittedToday ? 'readonly' : '' ?>
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Extracurricular Hours</label>
                        <div class="input-box">
                            <span class="input-icon">🎨</span>
                            <input 
                                type="number" 
                                step="0.1" 
                                name="extra" 
                                placeholder="Example: 2"
                                value="<?= isset($formData['extra']) ? esc($formData['extra']) : '' ?>"
                                <?= $hasSubmittedToday ? 'readonly' : '' ?>
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Sleep Hours</label>
                        <div class="input-box">
                            <span class="input-icon">😴</span>
                            <input 
                                type="number" 
                                step="0.1" 
                                name="sleep" 
                                placeholder="Example: 7"
                                value="<?= isset($formData['sleep']) ? esc($formData['sleep']) : '' ?>"
                                <?= $hasSubmittedToday ? 'readonly' : '' ?>
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Social Hours</label>
                        <div class="input-box">
                            <span class="input-icon">🫂</span>
                            <input 
                                type="number" 
                                step="0.1" 
                                name="social" 
                                placeholder="Example: 3"
                                value="<?= isset($formData['social']) ? esc($formData['social']) : '' ?>"
                                <?= $hasSubmittedToday ? 'readonly' : '' ?>
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Physical Activity Hours</label>
                        <div class="input-box">
                            <span class="input-icon">🏃</span>
                            <input 
                                type="number" 
                                step="0.1" 
                                name="physical" 
                                placeholder="Example: 1"
                                value="<?= isset($formData['physical']) ? esc($formData['physical']) : '' ?>"
                                <?= $hasSubmittedToday ? 'readonly' : '' ?>
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label>GPA</label>
                        <div class="input-box">
                            <span class="input-icon">🎓</span>
                            <input 
                                type="number" 
                                step="0.01" 
                                name="gpa" 
                                placeholder="Example: 3.50"
                                value="<?= isset($formData['gpa']) ? esc($formData['gpa']) : '' ?>"
                                <?= $hasSubmittedToday ? 'readonly' : '' ?>
                                required
                            >
                        </div>
                    </div>

                </div>

                <button type="submit" class="submit-btn" <?= $hasSubmittedToday ? 'disabled' : '' ?>>
                    <?= $hasSubmittedToday ? 'Submitted for Today ✓' : 'Analyze My Stress Level →' ?>
                </button>

            </form>

            <div class="small-note">
                This system provides non-clinical wellness support for students. It does not replace professional mental health advice.
            </div>

        </div>

    </section>

    <!-- RESULT SECTION -->
    <?php if (isset($result) && isset($confidence)): ?>

        <?php
            $resultClass = 'result-moderate';
            $moodIcon = '🌙';

            if (strtolower($result) === 'low') {
                $resultClass = 'result-low';
                $moodIcon = '😊';
            } elseif (strtolower($result) === 'high') {
                $resultClass = 'result-high';
                $moodIcon = '😟';
            } elseif (strtolower($result) === 'moderate') {
                $resultClass = 'result-moderate';
                $moodIcon = '😐';
            }

            $confidenceValue = floatval($confidence);
        ?>

        <!-- ROW 1: RESULT + EARLY WARNING -->
        <section class="result-row">

            <!-- RESULT CARD -->
            <div class="result-card">
                <div class="result-top">
                    <div>
                        <div class="result-label">Predicted Stress Level</div>
                        <div class="result-value <?= $resultClass ?>">
                            <?= esc($result) ?>
                        </div>
                    </div>

                    <div class="mood-circle">
                        <?= $moodIcon ?>
                    </div>
                </div>

                <div class="confidence-box">
                    <div class="confidence-label">
                        <span>Prediction Confidence</span>
                        <span><?= esc($confidence) ?>%</span>
                    </div>

                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?= esc($confidenceValue) ?>%;"></div>
                    </div>
                </div>

                <div class="advice-text">
                    <?php if (strtolower($result) === 'low'): ?>
                        Your stress level appears low. Keep maintaining healthy study habits, enough sleep, and balanced activities.
                    <?php elseif (strtolower($result) === 'moderate'): ?>
                        Your stress level appears moderate. Try to balance your study time with rest, physical activity, and short breaks.
                    <?php elseif (strtolower($result) === 'high'): ?>
                        Your stress level appears high. Consider reducing overload, improving rest, and talking to someone you trust if needed.
                    <?php else: ?>
                        Your result has been generated. Use this as a self-awareness guide to improve your daily routine.
                    <?php endif; ?>
                </div>
            </div>

            <!-- EARLY WARNING CARD -->
            <?php if (isset($earlyWarning) && !empty($earlyWarning)): ?>

                <?php
                    $warningClass = 'early-good';

                    if ($earlyWarning['level'] === 'danger') {
                        $warningClass = 'early-danger';
                    } elseif ($earlyWarning['level'] === 'warning') {
                        $warningClass = 'early-warning';
                    } elseif ($earlyWarning['level'] === 'moderate') {
                        $warningClass = 'early-moderate';
                    }
                ?>

                <div class="early-warning-card <?= $warningClass ?>">
                    <div class="early-icon">
                        <?= esc($earlyWarning['icon']) ?>
                    </div>

                    <div class="early-content">
                        <h2><?= esc($earlyWarning['title']) ?></h2>
                        <p><?= esc($earlyWarning['message']) ?></p>

                        <div class="early-suggestion">
                            <?= esc($earlyWarning['suggestion']) ?>
                        </div>
                    </div>
                </div>

            <?php endif; ?>

        </section>

        <!-- ROW 2: LIFESTYLE INSIGHTS FULL WIDTH -->
        <?php if (isset($insights) && !empty($insights)): ?>

            <section class="insight-section">
                <div class="insight-header">
                    <h2>Lifestyle Insight Analysis</h2>
                    <p>
                        These insights explain how your lifestyle inputs may relate to your stress prediction.
                    </p>
                </div>

                <div class="insight-grid">
                    <?php foreach ($insights as $insight): ?>

                        <?php
                            $insightClass = 'insight-moderate';

                            if ($insight['type'] === 'good') {
                                $insightClass = 'insight-good';
                            } elseif ($insight['type'] === 'warning') {
                                $insightClass = 'insight-warning';
                            }
                        ?>

                        <div class="insight-card <?= $insightClass ?>">
                            <div class="insight-icon">
                                <?= esc($insight['icon']) ?>
                            </div>

                            <div class="insight-content">
                                <h3><?= esc($insight['title']) ?></h3>
                                <p><?= esc($insight['message']) ?></p>

                                <div class="insight-suggestion">
                                    <?= esc($insight['suggestion']) ?>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                </div>
            </section>

        <?php endif; ?>

        <!-- ROW 3: AI ADVISOR + STUDY PLAN -->
        <section class="action-row">

            <!-- AI ADVISOR CARD -->
            <div class="ai-card">
                <h3>AI Wellness Advisor 🤖</h3>
                <p>
                    Get short, supportive and student-friendly advice based on your stress result and submitted lifestyle input.
                </p>

                <form action="<?= base_url('/askAI') ?>" method="post">
                    <?= csrf_field() ?>

                    <input type="hidden" name="result" value="<?= esc($result) ?>">
                    <input type="hidden" name="confidence" value="<?= esc($confidence) ?>">

                    <input type="hidden" name="study" value="<?= isset($formData['study']) ? esc($formData['study']) : '' ?>">
                    <input type="hidden" name="extra" value="<?= isset($formData['extra']) ? esc($formData['extra']) : '' ?>">
                    <input type="hidden" name="sleep" value="<?= isset($formData['sleep']) ? esc($formData['sleep']) : '' ?>">
                    <input type="hidden" name="social" value="<?= isset($formData['social']) ? esc($formData['social']) : '' ?>">
                    <input type="hidden" name="physical" value="<?= isset($formData['physical']) ? esc($formData['physical']) : '' ?>">
                    <input type="hidden" name="gpa" value="<?= isset($formData['gpa']) ? esc($formData['gpa']) : '' ?>">
                    <input type="hidden" name="existing_study_plan" value="<?= isset($studyPlan) ? esc($studyPlan) : '' ?>">

                    <button type="submit" class="ai-btn">
                        Ask AI Advisor →
                    </button>
                </form>

                <?php if (isset($aiAdvice) && !empty($aiAdvice)): ?>
                    <div class="ai-response">
                        <?= nl2br($aiAdvice) ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($aiAdvice) && !empty($aiAdvice)): ?>
                    <form action="<?= base_url('/ai-advisor/start') ?>" method="post" style="margin-top: 18px;">
                        <?= csrf_field() ?>

                        <input type="hidden" name="result" value="<?= esc($result) ?>">
                        <input type="hidden" name="confidence" value="<?= esc($confidence) ?>">
                        <input type="hidden" name="aiAdvice" value="<?= esc(strip_tags($aiAdvice)) ?>">

                        <input type="hidden" name="study" value="<?= isset($formData['study']) ? esc($formData['study']) : '' ?>">
                        <input type="hidden" name="extra" value="<?= isset($formData['extra']) ? esc($formData['extra']) : '' ?>">
                        <input type="hidden" name="sleep" value="<?= isset($formData['sleep']) ? esc($formData['sleep']) : '' ?>">
                        <input type="hidden" name="social" value="<?= isset($formData['social']) ? esc($formData['social']) : '' ?>">
                        <input type="hidden" name="physical" value="<?= isset($formData['physical']) ? esc($formData['physical']) : '' ?>">
                        <input type="hidden" name="gpa" value="<?= isset($formData['gpa']) ? esc($formData['gpa']) : '' ?>">

                        <button type="submit" class="continue-chat-btn">
                            Continue Chat with AI →
                        </button>
                    </form>

                <?php endif; ?>
            </div>

            <!-- STUDY PLAN CARD -->
            <div class="study-plan-card">
                <h3>AI Study Plan Generator 📚</h3>
                <p>
                    Generate a simple weekly study and wellness plan based on your stress result and lifestyle input.
                </p>

                <form action="<?= base_url('/generateStudyPlan') ?>" method="post">
                    <?= csrf_field() ?>

                    <input type="hidden" name="result" value="<?= esc($result) ?>">
                    <input type="hidden" name="confidence" value="<?= esc($confidence) ?>">

                    <input type="hidden" name="study" value="<?= isset($formData['study']) ? esc($formData['study']) : '' ?>">
                    <input type="hidden" name="extra" value="<?= isset($formData['extra']) ? esc($formData['extra']) : '' ?>">
                    <input type="hidden" name="sleep" value="<?= isset($formData['sleep']) ? esc($formData['sleep']) : '' ?>">
                    <input type="hidden" name="social" value="<?= isset($formData['social']) ? esc($formData['social']) : '' ?>">
                    <input type="hidden" name="physical" value="<?= isset($formData['physical']) ? esc($formData['physical']) : '' ?>">
                    <input type="hidden" name="gpa" value="<?= isset($formData['gpa']) ? esc($formData['gpa']) : '' ?>">
                    <input type="hidden" name="existing_ai_advice" value="<?= isset($aiAdvice) ? esc($aiAdvice) : '' ?>">

                    <button type="submit" class="study-plan-btn">
                        Generate My Study Plan →
                    </button>
                </form>

                <?php if (isset($studyPlan) && !empty($studyPlan)): ?>
                    <div class="study-plan-response">
                        <?= nl2br($studyPlan) ?>
                    </div>
                <?php endif; ?>
            </div>

        </section>

    <?php endif; ?>

</div>

</body>
</html>