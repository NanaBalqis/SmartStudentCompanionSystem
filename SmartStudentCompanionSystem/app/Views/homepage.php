<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Smart Student Companion System</title>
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
                radial-gradient(circle at top left, rgba(0, 255, 213, 0.18), transparent 35%),
                radial-gradient(circle at bottom right, rgba(153, 69, 255, 0.20), transparent 40%),
                linear-gradient(135deg, #080b14, #0d1020 55%, #060812);
            color: #ffffff;
            overflow-x: hidden;
        }

        .page-wrapper {
            width: 100%;
            min-height: 100vh;
            padding: 30px 7%;
            position: relative;
        }

        .glow-circle {
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(0, 255, 213, 0.18);
            filter: blur(80px);
            top: 120px;
            right: 120px;
            z-index: 0;
        }

        .glow-circle-2 {
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(148, 74, 255, 0.18);
            filter: blur(90px);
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
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.3px;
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
            gap: 24px;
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

        .hero {
            position: relative;
            z-index: 3;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 45px;
            align-items: center;
            padding: 80px 0 45px;
        }

        .hero-badge {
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
            margin-bottom: 24px;
            box-shadow: 0 0 25px rgba(0, 255, 213, 0.10);
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 72px);
            line-height: 1.05;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .hero h1 span {
            background: linear-gradient(90deg, #00ffd5, #a477ff, #ffcc70);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            max-width: 620px;
            color: #b9c1e6;
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 34px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 16px 26px;
            border-radius: 16px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            box-shadow: 0 0 35px rgba(0, 255, 213, 0.35);
            transition: 0.3s ease;
        }

        .primary-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 0 45px rgba(0, 255, 213, 0.50);
        }

        .secondary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 15px 24px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.05);
            transition: 0.3s ease;
        }

        .secondary-btn:hover {
            border-color: rgba(0, 255, 213, 0.55);
            color: #00ffd5;
            transform: translateY(-4px);
        }

        .dashboard-preview {
            position: relative;
            padding: 22px;
            border-radius: 32px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(20px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.50);
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .dashboard-title h3 {
            font-size: 20px;
            margin-bottom: 4px;
        }

        .dashboard-title p {
            font-size: 13px;
            color: #9ca7d3;
        }

        .status-pill {
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(0, 255, 213, 0.12);
            color: #00ffd5;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid rgba(0, 255, 213, 0.25);
        }

        .stress-card {
            padding: 24px;
            border-radius: 26px;
            background:
                linear-gradient(135deg, rgba(0, 255, 213, 0.14), rgba(138, 92, 255, 0.12)),
                rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            margin-bottom: 20px;
        }

        .stress-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
        }

        .stress-card h2 {
            font-size: 42px;
            margin-bottom: 4px;
        }

        .stress-card p {
            color: #b8c1e6;
            font-size: 14px;
        }

        .mood-icon {
            width: 58px;
            height: 58px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .progress-box {
            margin-top: 18px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #cdd4f7;
            margin-bottom: 10px;
        }

        .progress-bar {
            width: 100%;
            height: 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
            overflow: hidden;
        }

        .progress-fill {
            width: 68%;
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #00ffd5, #8a5cff);
            box-shadow: 0 0 20px rgba(0, 255, 213, 0.55);
        }

        .mini-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .mini-card {
            padding: 18px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.10);
        }

        .mini-card span {
            display: block;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .mini-card h4 {
            font-size: 15px;
            margin-bottom: 6px;
        }

        .mini-card p {
            color: #9fa9d4;
            font-size: 12px;
            line-height: 1.5;
        }

        .features-section {
            position: relative;
            z-index: 3;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            padding: 25px 0 50px;
        }

        .feature-card {
            padding: 24px;
            border-radius: 26px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.11);
            backdrop-filter: blur(14px);
            transition: 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            border-color: rgba(0, 255, 213, 0.35);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: rgba(0, 255, 213, 0.12);
            color: #00ffd5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 16px;
        }

        .feature-card h3 {
            font-size: 17px;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #aeb7df;
            font-size: 13px;
            line-height: 1.7;
        }

        .bottom-cta {
            position: relative;
            z-index: 3;
            margin: 20px 0 40px;
            padding: 34px;
            border-radius: 30px;
            background:
                linear-gradient(135deg, rgba(0, 255, 213, 0.13), rgba(138, 92, 255, 0.13)),
                rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.13);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .bottom-cta h2 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .bottom-cta p {
            color: #b6c0ea;
            font-size: 14px;
            line-height: 1.7;
        }

        .record-preview {
            color: #aeb7df;
            font-size: 12px;
            margin-top: 6px;
        }

        @media (max-width: 1050px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .features-section {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-preview {
                max-width: 650px;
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

            .hero {
                padding-top: 50px;
            }

            .hero p {
                font-size: 15px;
            }

            .features-section {
                grid-template-columns: 1fr;
            }

            .mini-grid {
                grid-template-columns: 1fr;
            }

            .bottom-cta {
                flex-direction: column;
                align-items: flex-start;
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
            <a href="<?= base_url('/') ?>" class="active">Home</a>
            <a href="<?= base_url('/my-analysis') ?>">My Analysis</a>
            <a href="<?= base_url('/progress') ?>">Progress</a>
            <a href="<?= base_url('/wellness-tips') ?>">Wellness Tips</a>
            <a href="<?= base_url('/history') ?>">History</a>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">

        <div class="hero-content">
            <div class="hero-badge">
                ✨ AI-powered student wellness dashboard
            </div>

            <h1>
                Understand Your <span>Stress Level</span> Before It Controls You.
            </h1>

            <p>
                Smart Student Companion System helps students check their stress level based on lifestyle habits such as study hours,
                sleep, physical activity, social time, extracurricular activities, and GPA. Get instant prediction with supportive
                AI-based wellness advice.
            </p>

            <div class="hero-actions">
                <a href="<?= base_url('/my-analysis') ?>" class="primary-btn">
                    Start My Analysis →
                </a>

                <a href="#features" class="secondary-btn">
                    Explore Features
                </a>
            </div>
        </div>

        <!-- DASHBOARD MOCKUP -->
        <div class="dashboard-preview">

            <div class="dashboard-header">
                <div class="dashboard-title">
                    <h3>Wellness Overview</h3>
                    <p>Today’s student balance preview</p>
                </div>

                <div class="status-pill">
                    <?= esc($liveStatus ?? 'System Preview') ?>
                </div>
            </div>

            <div class="stress-card">
                <div class="stress-card-top">
                    <div>
                        <h2><?= esc($wellnessScore ?? 68) ?>%</h2>
                        <p>Average wellness balance</p>
                    </div>

                    <div class="mood-icon">
                        🌙
                    </div>
                </div>

                <div class="progress-box">
                    <div class="progress-label">
                        <span>Student Lifestyle Balance</span>
                        <span><?= esc($stressLabel ?? 'Moderate') ?></span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?= esc($wellnessScore ?? 68) ?>%;"></div>
                    </div>
                </div>
            </div>

            <div class="mini-grid">
                <div class="mini-card">
                    <span>📚</span>
                    <h4>Study Load</h4>
                    <p>Analyze daily study hours and academic pressure.</p>
                </div>

                <div class="mini-card">
                    <span>😴</span>
                    <h4>Sleep Pattern</h4>
                    <p>Check how sleep habits may affect stress level.</p>
                </div>

                <div class="mini-card">
                    <span>🏃</span>
                    <h4>Activity</h4>
                    <p>Review physical activity and lifestyle balance.</p>
                </div>

                <div class="mini-card">
                    <span>🤖</span>
                    <h4>AI Advisor</h4>
                    <p>Receive short and supportive wellness advice.</p>
                </div>
            </div>

        </div>

    </section>

    <!-- FEATURES -->
    <section class="features-section" id="features">

        <div class="feature-card">
            <div class="feature-icon">🧠</div>
            <h3>Stress Prediction</h3>
            <p>
                Predicts student stress level using lifestyle and academic input through the trained model.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Confidence Score</h3>
            <p>
                Shows prediction confidence to help users understand how reliable the result is.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💬</div>
            <h3>AI Wellness Advice</h3>
            <p>
                Provides friendly and non-clinical advice based on the user’s predicted stress level.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🌱</div>
            <h3>Student Wellness</h3>
            <p>
                Encourages better study-life balance, rest, physical activity, and self-awareness.
            </p>
        </div>

    </section>

    <!-- BOTTOM CTA -->
    <section class="bottom-cta">
        <div>
            <h2>Ready to check your stress level?</h2>
            <p>
                Start your analysis now and receive a prediction with personalized student-friendly guidance.
            </p>
        </div>

        <a href="<?= base_url('/register') ?>" class="primary-btn">
            Go to My Analysis →
        </a>
    </section>

</div>

</body>
</html>