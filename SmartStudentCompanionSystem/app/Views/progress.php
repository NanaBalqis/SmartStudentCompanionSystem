<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Progress | Smart Student Companion System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
            max-width: 780px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card,
        .chart-card,
        .table-card,
        .empty-card {
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.075);
            border: 1px solid rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.35);
        }

        .stat-card {
            padding: 24px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 17px;
            background: rgba(0, 255, 213, 0.12);
            color: #00ffd5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 18px;
        }

        .stat-label {
            color: #aeb7df;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 30px;
            font-weight: 800;
        }

        .low-text {
            color: #00ffd5;
        }

        .moderate-text {
            color: #ffcc70;
        }

        .high-text {
            color: #ff6b8a;
        }

        .chart-layout {
            display: grid;
            grid-template-columns: 1.4fr 0.8fr;
            gap: 24px;
            margin-bottom: 30px;
        }

        .chart-card {
            padding: 28px;
        }

        .card-title {
            margin-bottom: 22px;
        }

        .card-title h2 {
            font-size: 24px;
            margin-bottom: 7px;
        }

        .card-title p {
            color: #aeb7df;
            font-size: 13px;
            line-height: 1.7;
        }

        .chart-box {
            height: 330px;
        }

        .distribution-list {
            display: grid;
            gap: 16px;
        }

        .dist-item {
            padding: 16px;
            border-radius: 19px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
        }

        .dist-top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .dist-bar {
            width: 100%;
            height: 11px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
            overflow: hidden;
        }

        .dist-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #00ffd5, #8a5cff);
        }

        .table-card {
            padding: 28px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            text-align: left;
            color: #00ffd5;
            font-size: 13px;
            font-weight: 700;
            padding: 14px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        td {
            color: #dce3ff;
            font-size: 13px;
            padding: 15px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .level-badge {
            display: inline-flex;
            padding: 7px 12px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 12px;
        }

        .level-low {
            background: rgba(0, 255, 213, 0.12);
            color: #00ffd5;
            border: 1px solid rgba(0, 255, 213, 0.25);
        }

        .level-moderate {
            background: rgba(255, 204, 112, 0.12);
            color: #ffcc70;
            border: 1px solid rgba(255, 204, 112, 0.25);
        }

        .level-high {
            background: rgba(255, 107, 138, 0.12);
            color: #ff6b8a;
            border: 1px solid rgba(255, 107, 138, 0.25);
        }

        .empty-card {
            padding: 50px;
            text-align: center;
        }

        .empty-card h2 {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .empty-card p {
            color: #aeb7df;
            line-height: 1.8;
            margin-bottom: 24px;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 15px 24px;
            border-radius: 16px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            text-decoration: none;
            font-weight: 800;
            font-size: 14px;
            box-shadow: 0 0 35px rgba(0, 255, 213, 0.35);
            transition: 0.3s ease;
        }

        .primary-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 0 45px rgba(0, 255, 213, 0.50);
        }

        @media (max-width: 1150px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .chart-layout {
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

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 34px;
            }

            .chart-box {
                height: 280px;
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
            <a href="<?= base_url('/my-analysis') ?>">My Analysis</a>
            <a href="<?= base_url('/progress') ?>" class="active">Progress</a>
            <a href="<?= base_url('/wellness-tips') ?>">Wellness Tips</a>
            <a href="<?= base_url('/history') ?>">History</a>
            <a href="<?= base_url('/logout') ?>" class="logout-btn">Logout</a>
        </div>
    </nav>

    <main class="content">

        <section class="page-header">
            <div class="badge">
                📈 Student wellness progress
            </div>

            <h1>
                Your <span>Stress Progress</span> Overview.
            </h1>

            <p>
                This page shows your previous stress analysis records and helps you monitor your wellness trend over time.
            </p>
        </section>

        <?php if ($totalRecords == 0): ?>

            <div class="empty-card">
                <h2>No progress data yet</h2>
                <p>
                    You have not completed any stress analysis yet. Start your first analysis to generate your progress chart.
                </p>

                <a href="<?= base_url('/my-analysis') ?>" class="primary-btn">
                    Start My Analysis →
                </a>
            </div>

        <?php else: ?>

            <!-- STATS CARDS -->
            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">🧠</div>
                    <div class="stat-label">Latest Stress Level</div>

                    <?php
                        $latestClass = 'moderate-text';

                        if ($latestRecord['stress_level'] === 'Low') {
                            $latestClass = 'low-text';
                        } elseif ($latestRecord['stress_level'] === 'High') {
                            $latestClass = 'high-text';
                        }
                    ?>

                    <div class="stat-value <?= $latestClass ?>">
                        <?= esc($latestRecord['stress_level']) ?>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-label">Total Analysis</div>
                    <div class="stat-value">
                        <?= esc($totalRecords) ?>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🎯</div>
                    <div class="stat-label">Average Confidence</div>
                    <div class="stat-value">
                        <?= esc($averageConfidence) ?>%
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🔁</div>
                    <div class="stat-label">Most Common Level</div>

                    <?php
                        $commonClass = 'moderate-text';

                        if ($mostCommonStress === 'Low') {
                            $commonClass = 'low-text';
                        } elseif ($mostCommonStress === 'High') {
                            $commonClass = 'high-text';
                        }
                    ?>

                    <div class="stat-value <?= $commonClass ?>">
                        <?= esc($mostCommonStress) ?>
                    </div>
                </div>

            </section>

            <!-- CHART SECTION -->
            <section class="chart-layout">

                <div class="chart-card">
                    <div class="card-title">
                        <h2>Stress Trend Chart</h2>
                        <p>
                            Low = 1, Moderate = 2, High = 3. This chart shows how your stress level changes across analyses.
                        </p>
                    </div>

                    <div class="chart-box">
                        <canvas id="stressTrendChart"></canvas>
                    </div>
                </div>

                <div class="chart-card">
                    <div class="card-title">
                        <h2>Stress Distribution</h2>
                        <p>
                            Summary of your recorded stress levels.
                        </p>
                    </div>

                    <?php
                        $lowPercent = $totalRecords > 0 ? ($lowCount / $totalRecords) * 100 : 0;
                        $moderatePercent = $totalRecords > 0 ? ($moderateCount / $totalRecords) * 100 : 0;
                        $highPercent = $totalRecords > 0 ? ($highCount / $totalRecords) * 100 : 0;
                    ?>

                    <div class="distribution-list">

                        <div class="dist-item">
                            <div class="dist-top">
                                <span class="low-text">Low</span>
                                <span><?= esc($lowCount) ?> record(s)</span>
                            </div>
                            <div class="dist-bar">
                                <div class="dist-fill" style="width: <?= esc($lowPercent) ?>%;"></div>
                            </div>
                        </div>

                        <div class="dist-item">
                            <div class="dist-top">
                                <span class="moderate-text">Moderate</span>
                                <span><?= esc($moderateCount) ?> record(s)</span>
                            </div>
                            <div class="dist-bar">
                                <div class="dist-fill" style="width: <?= esc($moderatePercent) ?>%;"></div>
                            </div>
                        </div>

                        <div class="dist-item">
                            <div class="dist-top">
                                <span class="high-text">High</span>
                                <span><?= esc($highCount) ?> record(s)</span>
                            </div>
                            <div class="dist-bar">
                                <div class="dist-fill" style="width: <?= esc($highPercent) ?>%;"></div>
                            </div>
                        </div>

                    </div>
                </div>

            </section>

            <!-- RECENT RECORDS -->
            <section class="table-card">

                <div class="card-title">
                    <h2>Recent Analysis Records</h2>
                    <p>
                        Your latest saved stress prediction results.
                    </p>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Study</th>
                            <th>Sleep</th>
                            <th>Social</th>
                            <th>Physical</th>
                            <th>GPA</th>
                            <th>Stress Level</th>
                            <th>Confidence</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($records as $record): ?>

                            <?php
                                $badgeClass = 'level-moderate';

                                if ($record['stress_level'] === 'Low') {
                                    $badgeClass = 'level-low';
                                } elseif ($record['stress_level'] === 'High') {
                                    $badgeClass = 'level-high';
                                }
                            ?>

                            <tr>
                                <td><?= date('d M Y, h:i A', strtotime($record['created_at'])) ?></td>
                                <td><?= esc($record['study_hours']) ?>h</td>
                                <td><?= esc($record['sleep_hours']) ?>h</td>
                                <td><?= esc($record['social_hours']) ?>h</td>
                                <td><?= esc($record['physical_activity_hours']) ?>h</td>
                                <td><?= esc($record['gpa']) ?></td>
                                <td>
                                    <span class="level-badge <?= $badgeClass ?>">
                                        <?= esc($record['stress_level']) ?>
                                    </span>
                                </td>
                                <td><?= esc($record['confidence']) ?>%</td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>

            </section>

        <?php endif; ?>

    </main>

</div>

<?php if ($totalRecords > 0): ?>

<script>
    const chartLabels = <?= json_encode($chartLabels) ?>;
    const chartValues = <?= json_encode($chartValues) ?>;
    const chartStressLabels = <?= json_encode($chartStressLabels) ?>;

    const ctx = document.getElementById('stressTrendChart');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Stress Level',
                data: chartValues,
                tension: 0.4,
                fill: true,
                borderWidth: 3,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    labels: {
                        color: '#dce3ff'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const index = context.dataIndex;
                            return 'Stress Level: ' + chartStressLabels[index];
                        }
                    }
                }
            },

            scales: {
                y: {
                    min: 0,
                    max: 3,
                    ticks: {
                        stepSize: 1,
                        color: '#dce3ff',
                        callback: function(value) {
                            if (value === 1) return 'Low';
                            if (value === 2) return 'Moderate';
                            if (value === 3) return 'High';
                            return '';
                        }
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.08)'
                    }
                },
                x: {
                    ticks: {
                        color: '#dce3ff'
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.08)'
                    }
                }
            }
        }
    });
</script>

<?php endif; ?>

</body>
</html>