<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>History | Smart Student Companion System</title>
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
            max-width: 850px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 16px;
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .alert-error {
            background: rgba(255, 77, 109, 0.12);
            border: 1px solid rgba(255, 77, 109, 0.35);
            color: #ffb3c1;
        }

        .history-card,
        .empty-card {
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.075);
            border: 1px solid rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.35);
        }

        .history-card {
            padding: 28px;
            overflow-x: auto;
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

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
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
            padding: 16px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            vertical-align: middle;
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

        .print-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 13px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            text-decoration: none;
            font-weight: 800;
            font-size: 12px;
            box-shadow: 0 0 25px rgba(0, 255, 213, 0.25);
            transition: 0.3s ease;
            white-space: nowrap;
        }

        .print-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 35px rgba(0, 255, 213, 0.45);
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

        .history-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .print-all-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 18px;
            border-radius: 15px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            box-shadow: 0 0 30px rgba(0, 255, 213, 0.30);
            transition: 0.3s ease;
            white-space: nowrap;
        }

        .print-all-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 40px rgba(0, 255, 213, 0.45);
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

            .history-card {
                padding: 22px;
            }

            .history-title-row {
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

    <nav class="navbar">
        <div class="logo">
            <div class="logo-icon">✦</div>
            <span>Smart Student Companion</span>
        </div>

        <div class="nav-links">
            <a href="<?= base_url('/') ?>">Home</a>
            <a href="<?= base_url('/my-analysis') ?>">My Analysis</a>
            <a href="<?= base_url('/progress') ?>">Progress</a>
            <a href="<?= base_url('/wellness-tips') ?>">Wellness Tips</a>
            <a href="<?= base_url('/history') ?>" class="active">History</a>
            <a href="<?= base_url('/logout') ?>" class="logout-btn">Logout</a>
        </div>
    </nav>

    <main class="content">

        <section class="page-header">
            <div class="badge">
                🗂️ Saved wellness records
            </div>

            <h1>
                Your <span>Stress Analysis</span> History.
            </h1>

            <p>
                This page stores your previous stress prediction results. You can print a selected record as a student wellness summary
                to support further discussion with a counselor, advisor, or trusted support person.
            </p>
        </section>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (empty($records)): ?>

            <div class="empty-card">
                <h2>No history records yet</h2>
                <p>
                    You have not completed any stress analysis yet. Start your first analysis to generate your history record.
                </p>

                <a href="<?= base_url('/my-analysis') ?>" class="primary-btn">
                    Start My Analysis →
                </a>
            </div>

        <?php else: ?>

            <section class="history-card">

                <div class="card-title history-title-row">
                    <div>
                        <h2>Saved Analysis Records</h2>
                        <p>
                            Print all saved records as a complete student wellness summary report.
                        </p>
                    </div>

                    <a href="<?= base_url('/history/print-all') ?>" target="_blank" class="print-all-btn">
                        🖨️ Print All Records
                    </a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Study</th>
                            <th>Extra</th>
                            <th>Sleep</th>
                            <th>Social</th>
                            <th>Physical</th>
                            <th>GPA</th>
                            <th>Stress Level</th>
                            <th>Confidence</th>
                            <th>Action</th>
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
                                <td><?= esc($record['extracurricular_hours']) ?>h</td>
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
                                <td>
                                    <a href="<?= base_url('/history/print/' . $record['id']) ?>" target="_blank" class="print-btn">
                                        🖨️ Print Summary
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>

            </section>

        <?php endif; ?>

    </main>

</div>

</body>
</html>