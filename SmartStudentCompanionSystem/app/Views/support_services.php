<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Support Services | Smart Student Companion System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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
            z-index: 1;
        }

        .glow-circle,
        .glow-circle-2 {
            position: fixed;
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }

        .glow-circle {
            width: 300px;
            height: 300px;
            background: rgba(0, 255, 213, 0.16);
            filter: blur(90px);
            top: 100px;
            right: 100px;
        }

        .glow-circle-2 {
            width: 280px;
            height: 280px;
            background: rgba(148, 74, 255, 0.20);
            filter: blur(95px);
            bottom: 70px;
            left: 70px;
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

        .content {
            position: relative;
            z-index: 3;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .badge {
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
            margin-bottom: 18px;
        }

        .page-header h1 {
            font-size: 42px;
            line-height: 1.15;
            margin-bottom: 12px;
        }

        .page-header h1 span {
            background: linear-gradient(90deg, #00ffd5, #a477ff, #ffcc70);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-header p {
            color: #b9c1e6;
            font-size: 15px;
            line-height: 1.8;
            max-width: 900px;
        }

        .emergency-card {
            padding: 30px;
            margin-bottom: 30px;
            border-radius: 30px;
            background: rgba(255, 77, 109, 0.10);
            border: 1px solid rgba(255, 77, 109, 0.32);
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.35);
            display: flex;
            gap: 18px;
            align-items: flex-start;
        }

        .emergency-icon {
            width: 62px;
            height: 62px;
            border-radius: 22px;
            background: rgba(255, 77, 109, 0.16);
            color: #ff6b8a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            flex-shrink: 0;
        }

        .emergency-card h2 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .emergency-card p {
            color: #ffd6de;
            font-size: 14px;
            line-height: 1.8;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 30px;
        }

        .service-card,
        .note-card {
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.075);
            border: 1px solid rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.35);
        }

        .service-card {
            padding: 28px;
            transition: 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 255, 213, 0.35);
        }

        .service-top {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 18px;
        }

        .service-icon {
            width: 54px;
            height: 54px;
            border-radius: 18px;
            background: rgba(0, 255, 213, 0.12);
            color: #00ffd5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            flex-shrink: 0;
        }

        .service-category {
            color: #00ffd5;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .service-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .service-card p {
            color: #cdd4f7;
            font-size: 13px;
            line-height: 1.75;
            margin-bottom: 14px;
        }

        .detail-list {
            display: grid;
            gap: 12px;
            margin-top: 18px;
        }

        .detail-item {
            padding: 14px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            color: #dce3ff;
            font-size: 13px;
            line-height: 1.6;
        }

        .detail-item strong {
            color: #ffcc70;
        }

        .service-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 18px;
            padding: 13px 17px;
            border-radius: 15px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            box-shadow: 0 0 30px rgba(0, 255, 213, 0.30);
            transition: 0.3s ease;
        }

        .service-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 40px rgba(0, 255, 213, 0.45);
        }

        .note-card {
            padding: 30px;
            margin-bottom: 30px;
        }

        .note-card h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .note-card p {
            color: #cdd4f7;
            font-size: 14px;
            line-height: 1.8;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 18px;
            padding: 12px 18px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.13);
            color: #dce3ff;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            transition: 0.3s ease;
        }

        .back-btn:hover {
            color: #00ffd5;
            border-color: rgba(0, 255, 213, 0.35);
            transform: translateY(-3px);
        }

        @media (max-width: 1150px) {
            .services-grid {
                grid-template-columns: 1fr;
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

            .page-header h1 {
                font-size: 34px;
            }

            .emergency-card {
                flex-direction: column;
                padding: 24px;
            }

            .service-card,
            .note-card {
                padding: 24px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="glow-circle"></div>
    <div class="glow-circle-2"></div>

    <nav class="navbar">
        <div class="logo">
            <div class="logo-icon">✦</div>
            <span>Smart Student Companion</span>
        </div>

        <div class="nav-links">
            <a href="<?= base_url('/') ?>">Home</a>
            <a href="<?= base_url('/my-analysis') ?>">My Analysis</a>
            <a href="<?= base_url('/wellness-tips') ?>">Wellness Tips</a>
            <a href="<?= base_url('/progress') ?>">Progress</a>
            <a href="<?= base_url('/history') ?>">History</a>
            <a href="<?= base_url('/logout') ?>" class="logout-btn">Logout</a>
        </div>
    </nav>

    <main class="content">

        <section class="page-header">
            <a href="<?= base_url('/wellness-tips') ?>" class="back-btn">
                ← Back to Wellness Tips
            </a>
            <div class="badge">
                💙 Student support directory
            </div>

            <h1>
                Support Services for <span>Student Wellbeing.</span>
            </h1>

            <p>
                This page lists support options that students can refer to when they need counselling,
                emotional support, mental health guidance, or emergency help.
            </p>
        </section>

        <section class="emergency-card">
            <div class="emergency-icon">🚨</div>

            <div>
                <h2>Emergency Reminder</h2>
                <p>
                    If a student feels unsafe, at risk of self-harm, or needs urgent help, they should contact emergency services at
                    <strong>999</strong> or go to the nearest hospital emergency department immediately.
                </p>
            </div>
        </section>

        <section class="services-grid">
            <?php foreach ($services as $service): ?>
                <div class="service-card">
                    <div class="service-top">
                        <div class="service-icon">
                            <?= esc($service['icon']) ?>
                        </div>

                        <div>
                            <div class="service-category">
                                <?= esc($service['category']) ?>
                            </div>

                            <h3><?= esc($service['name']) ?></h3>
                        </div>
                    </div>

                    <p>
                        <?= esc($service['description']) ?>
                    </p>

                    <div class="detail-list">
                        <div class="detail-item">
                            <strong>Contact:</strong><br>
                            <?= esc($service['contact']) ?>
                        </div>

                        <div class="detail-item">
                            <strong>Location:</strong><br>
                            <?= esc($service['location']) ?>
                        </div>

                        <div class="detail-item">
                            <strong>Availability:</strong><br>
                            <?= esc($service['hours']) ?>
                        </div>
                    </div>

                    <a href="<?= esc($service['website']) ?>" target="_blank" class="service-link">
                        Visit Official Website →
                    </a>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="note-card">
            <h2>Important Note</h2>
            <p>
                This page is an informational directory only. The Smart Student Companion System does not provide medical diagnosis,
                clinical treatment, or emergency intervention. Students should contact qualified counsellors, healthcare professionals,
                hospitals, or emergency services when they need professional support.
            </p>
        </section>

    </main>

</div>

</body>
</html>