<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wellness Tips | Smart Student Companion System</title>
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
            pointer-events: none;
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
            pointer-events: none;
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
            max-width: 850px;
        }

        .section-title {
            margin-bottom: 24px;
        }

        .section-title h2 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .section-title p {
            color: #aeb7df;
            font-size: 14px;
            line-height: 1.7;
        }

        .personalized-card,
        .daily-card,
        .support-card,
        .tips-card,
        .routine-card {
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.075);
            border: 1px solid rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.35);
        }

        .personalized-card {
            padding: 30px;
            margin-bottom: 30px;
        }

        .focus-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 24px;
        }

        .focus-tags span {
            padding: 9px 14px;
            border-radius: 999px;
            background: rgba(0, 255, 213, 0.10);
            border: 1px solid rgba(0, 255, 213, 0.25);
            color: #aefef2;
            font-size: 12px;
            font-weight: 600;
        }

        .recommended-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .recommended-tip {
            padding: 22px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            display: flex;
            gap: 16px;
            align-items: flex-start;
            transition: 0.3s ease;
        }

        .recommended-tip:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 255, 213, 0.35);
        }

        .recommended-icon {
            width: 50px;
            height: 50px;
            border-radius: 17px;
            background: rgba(0, 255, 213, 0.12);
            color: #00ffd5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .recommended-tip h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .recommended-tip p {
            color: #cdd4f7;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 12px;
        }

        .action-box {
            padding: 13px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.06);
            color: #dce3ff;
            font-size: 12px;
            line-height: 1.6;
        }

        .latest-record-box {
            margin-top: 20px;
            padding: 18px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            color: #cdd4f7;
            font-size: 13px;
            line-height: 1.8;
        }

        .latest-record-box strong {
            color: #00ffd5;
        }

        .top-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 24px;
            margin-bottom: 30px;
        }

        .daily-card,
        .support-card {
            padding: 30px;
        }

        .daily-card h2,
        .support-card h2,
        .tips-card h2,
        .routine-card h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .daily-card p,
        .support-card p {
            color: #cdd4f7;
            font-size: 15px;
            line-height: 1.8;
        }

        .daily-quote {
            margin-top: 20px;
            padding: 22px;
            border-radius: 22px;
            background: rgba(0, 255, 213, 0.075);
            border: 1px solid rgba(0, 255, 213, 0.18);
            font-size: 18px;
            font-weight: 600;
            line-height: 1.7;
            color: #ffffff;
        }

        .support-card {
            border-color: rgba(255, 204, 112, 0.28);
        }

        .support-note {
            margin-top: 18px;
            padding: 18px;
            border-radius: 20px;
            background: rgba(255, 204, 112, 0.09);
            border: 1px solid rgba(255, 204, 112, 0.18);
            color: #ffdf9e;
            font-size: 14px;
            line-height: 1.8;
        }

        .tips-card {
            padding: 30px;
            margin-bottom: 30px;
        }

        .tips-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .tip-category {
            padding: 22px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            transition: 0.3s ease;
        }

        .tip-category:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 255, 213, 0.35);
        }

        .tip-icon {
            width: 50px;
            height: 50px;
            border-radius: 17px;
            background: rgba(0, 255, 213, 0.12);
            color: #00ffd5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 16px;
        }

        .tip-category h3 {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .tip-category ul {
            padding-left: 18px;
            color: #cdd4f7;
            font-size: 13px;
            line-height: 1.8;
        }

        .tip-category li {
            margin-bottom: 8px;
        }

        .routine-card {
            padding: 30px;
        }

        .routine-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: 22px;
        }

        .routine-step {
            padding: 20px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
        }

        .routine-step span {
            display: block;
            font-size: 28px;
            margin-bottom: 14px;
        }

        .routine-step h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .routine-step p {
            color: #aeb7df;
            font-size: 13px;
            line-height: 1.7;
        }

        .analysis-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 18px;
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

        .analysis-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 40px rgba(0, 255, 213, 0.45);
        }

        .support-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 18px;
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

        .support-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 40px rgba(0, 255, 213, 0.45);
        }

        @media (max-width: 1150px) {
            .top-grid,
            .tips-grid {
                grid-template-columns: 1fr;
            }

            .routine-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {
            .recommended-grid {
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

            .routine-grid {
                grid-template-columns: 1fr;
            }

            .tips-card,
            .daily-card,
            .support-card,
            .routine-card,
            .personalized-card {
                padding: 24px;
            }

            .recommended-tip {
                flex-direction: column;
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
            <a href="<?= base_url('/progress') ?>">Progress</a>
            <a href="<?= base_url('/wellness-tips') ?>" class="active">Wellness Tips</a>
            <a href="<?= base_url('/history') ?>">History</a>
            <a href="<?= base_url('/logout') ?>" class="logout-btn">Logout</a>
        </div>
    </nav>

    <main class="content">

        <section class="page-header">
            <div class="badge">
                🌱 Personalized student wellness resource
            </div>

            <h1>
                Wellness Tips for <span>Better Balance.</span>
            </h1>

            <p>
                This page provides wellness guidance based on your latest saved stress analysis record.
                It also includes general student lifestyle tips that you can read anytime.
            </p>
        </section>

        <!-- PERSONALIZED RECOMMENDATION SECTION -->
        <section class="personalized-card">
            <div class="section-title">
                <h2>Recommended For You ✨</h2>

                <?php if (isset($latestRecord) && !empty($latestRecord)): ?>
                    <p>
                        These tips are based on your latest stress analysis record from
                        <?= date('d M Y, h:i A', strtotime($latestRecord['created_at'])) ?>.
                    </p>
                <?php else: ?>
                    <p>
                        Complete your first stress analysis to receive personalized wellness tips.
                    </p>
                <?php endif; ?>
            </div>

            <?php if (isset($latestRecord) && !empty($latestRecord)): ?>
                <div class="latest-record-box">
                    <strong>Latest Record:</strong>
                    Stress Level: <?= esc($latestRecord['stress_level']) ?> |
                    Sleep: <?= esc($latestRecord['sleep_hours']) ?>h |
                    Study: <?= esc($latestRecord['study_hours']) ?>h |
                    Physical Activity: <?= esc($latestRecord['physical_activity_hours']) ?>h |
                    GPA: <?= esc($latestRecord['gpa']) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($focusAreas)): ?>
                <div class="focus-tags" style="margin-top: 20px;">
                    <?php foreach ($focusAreas as $area): ?>
                        <span><?= esc($area) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="recommended-grid">
                <?php foreach ($recommendedTips as $tip): ?>
                    <div class="recommended-tip">
                        <div class="recommended-icon">
                            <?= esc($tip['icon']) ?>
                        </div>

                        <div>
                            <h3><?= esc($tip['title']) ?></h3>
                            <p><?= esc($tip['message']) ?></p>

                            <div class="action-box">
                                <?= esc($tip['action']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (!isset($latestRecord) || empty($latestRecord)): ?>
                <a href="<?= base_url('/my-analysis') ?>" class="analysis-btn">
                    Start My Analysis →
                </a>
            <?php endif; ?>
        </section>

        <!-- DAILY TIP + SUPPORT SECTION -->
        <section class="top-grid">

            <div class="daily-card">
                <h2>Daily Tip for You ☀️</h2>
                <p>
                    A simple reminder to support your day. This tip changes randomly when the page loads.
                </p>

                <div class="daily-quote">
                    “<?= esc($dailyTip) ?>”
                </div>
            </div>

            <div class="support-card">
                <h2>When to Seek Support 💙</h2>
                <p>
                    Wellness tips can help with daily balance, but students should seek support when stress becomes hard to manage.
                </p>

                <div class="support-note">
                    If you feel overwhelmed for many days, consider speaking with a counselor, academic advisor,
                    lecturer, family member, or trusted friend.
                </div>

                <a href="<?= base_url('/support-services') ?>" class="support-btn">
                    View Support Services →
                </a>
            </div>

        </section>

        <!-- GENERAL WELLNESS CATEGORIES -->
        <section class="tips-card">
            <div class="section-title">
                <h2>General Wellness Categories</h2>
                <p>
                    These are general student wellness tips that can support better study-life balance.
                </p>
            </div>

            <div class="tips-grid">

                <div class="tip-category">
                    <div class="tip-icon">😴</div>
                    <h3>Sleep Better</h3>
                    <ul>
                        <li>Try to sleep and wake up at consistent times.</li>
                        <li>Avoid using your phone right before sleep.</li>
                        <li>Prepare your next day plan before bedtime.</li>
                        <li>Take short rest breaks instead of forcing long study hours.</li>
                    </ul>
                </div>

                <div class="tip-category">
                    <div class="tip-icon">📚</div>
                    <h3>Study Smarter</h3>
                    <ul>
                        <li>Use Pomodoro technique: 25 minutes study, 5 minutes break.</li>
                        <li>Focus on one topic at a time.</li>
                        <li>Start with difficult tasks when your energy is highest.</li>
                        <li>Break large assignments into smaller tasks.</li>
                    </ul>
                </div>

                <div class="tip-category">
                    <div class="tip-icon">🧠</div>
                    <h3>Manage Stress</h3>
                    <ul>
                        <li>Write down tasks to reduce mental overload.</li>
                        <li>Use breathing exercises when feeling tense.</li>
                        <li>Do not compare your progress with others too much.</li>
                        <li>Talk to someone when stress feels heavy.</li>
                    </ul>
                </div>

                <div class="tip-category">
                    <div class="tip-icon">🏃</div>
                    <h3>Stay Active</h3>
                    <ul>
                        <li>Take a short walk after long study sessions.</li>
                        <li>Stretch your body every few hours.</li>
                        <li>Choose light exercise if you feel tired.</li>
                        <li>Physical activity can improve energy and mood.</li>
                    </ul>
                </div>

                <div class="tip-category">
                    <div class="tip-icon">🥗</div>
                    <h3>Healthy Routine</h3>
                    <ul>
                        <li>Drink water regularly throughout the day.</li>
                        <li>Do not skip meals during busy study days.</li>
                        <li>Keep your study area clean and comfortable.</li>
                        <li>Plan both study time and rest time.</li>
                    </ul>
                </div>

                <div class="tip-category">
                    <div class="tip-icon">🌿</div>
                    <h3>Mindfulness</h3>
                    <ul>
                        <li>Take 3 deep breaths before starting a task.</li>
                        <li>Spend a few minutes away from screens.</li>
                        <li>Focus on what you can control today.</li>
                        <li>Be kind to yourself when progress is slow.</li>
                    </ul>
                </div>

            </div>
        </section>

        <!-- SIMPLE ROUTINE SECTION -->
        <section class="routine-card">
            <div class="section-title">
                <h2>Simple Daily Wellness Routine</h2>
                <p>
                    A basic routine students can follow to maintain balance.
                </p>
            </div>

            <div class="routine-grid">

                <div class="routine-step">
                    <span>🌅</span>
                    <h3>Morning</h3>
                    <p>Start with a simple plan for your tasks and avoid rushing immediately.</p>
                </div>

                <div class="routine-step">
                    <span>📖</span>
                    <h3>Study Time</h3>
                    <p>Focus on one task, use short breaks, and avoid multitasking too much.</p>
                </div>

                <div class="routine-step">
                    <span>🚶</span>
                    <h3>Break Time</h3>
                    <p>Move your body, drink water, or take a short walk to refresh your mind.</p>
                </div>

                <div class="routine-step">
                    <span>🌙</span>
                    <h3>Night</h3>
                    <p>Reduce screen time, prepare tomorrow’s plan, and allow your body to rest.</p>
                </div>

            </div>
        </section>

    </main>

</div>

</body>
</html>