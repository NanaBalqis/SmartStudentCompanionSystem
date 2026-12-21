<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Wellness Summary Report</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6fb;
            color: #1f2937;
            margin: 0;
            padding: 30px;
        }

        .print-actions {
            max-width: 1100px;
            margin: 0 auto 18px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .print-btn,
        .back-btn {
            border: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .print-btn {
            background: #14b8a6;
            color: white;
        }

        .back-btn {
            background: #e5e7eb;
            color: #111827;
        }

        .report-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.08);
        }

        .report-header {
            border-bottom: 3px solid #14b8a6;
            padding-bottom: 20px;
            margin-bottom: 28px;
        }

        .system-name {
            font-size: 14px;
            font-weight: bold;
            color: #14b8a6;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        h1 {
            font-size: 30px;
            margin: 0 0 10px;
            color: #111827;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }

        .student-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            padding: 18px;
            border-radius: 14px;
            margin-bottom: 24px;
        }

        .student-box p {
            margin: 6px 0;
            font-size: 14px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 28px;
        }

        .summary-card {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px;
            background: #ffffff;
        }

        .summary-card h3 {
            margin: 0 0 10px;
            color: #374151;
            font-size: 13px;
        }

        .summary-card .value {
            font-size: 26px;
            font-weight: bold;
            color: #111827;
        }

        .low {
            color: #0f766e !important;
        }

        .moderate {
            color: #d97706 !important;
        }

        .high {
            color: #dc2626 !important;
        }

        .section {
            margin-top: 30px;
        }

        .section h2 {
            font-size: 20px;
            color: #111827;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        .analysis-box {
            background: #f0fdfa;
            border-left: 5px solid #14b8a6;
            padding: 18px;
            border-radius: 12px;
            color: #374151;
            font-size: 14px;
            line-height: 1.7;
        }

        .note-box {
            background: #fff7ed;
            border-left: 5px solid #f97316;
            padding: 18px;
            border-radius: 12px;
            color: #374151;
            font-size: 14px;
            line-height: 1.7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th,
        td {
            text-align: left;
            padding: 11px 10px;
            border: 1px solid #e5e7eb;
            font-size: 12px;
        }

        th {
            background: #f3f4f6;
            color: #374151;
        }

        .level-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 999px;
            font-weight: bold;
            font-size: 11px;
        }

        .level-low {
            background: #ccfbf1;
            color: #0f766e;
        }

        .level-moderate {
            background: #fef3c7;
            color: #b45309;
        }

        .level-high {
            background: #fee2e2;
            color: #b91c1c;
        }

        .average-table th {
            width: 45%;
        }

        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 45px;
        }

        .signature-box {
            padding-top: 55px;
            border-top: 1px solid #9ca3af;
            font-size: 13px;
            color: #4b5563;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .print-actions {
                display: none;
            }

            .report-wrapper {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
                padding: 20px;
            }

            @page {
                margin: 12mm;
            }
        }

        @media (max-width: 900px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 18px;
            }

            .report-wrapper {
                padding: 25px;
            }

            .summary-grid,
            .signature-section {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<?php
    $commonClass = 'moderate';

    if ($mostCommonStress === 'Low') {
        $commonClass = 'low';
    } elseif ($mostCommonStress === 'High') {
        $commonClass = 'high';
    }
?>

<div class="print-actions">
    <a href="<?= base_url('/history') ?>" class="back-btn">← Back to History</a>
    <button onclick="window.print()" class="print-btn">🖨️ Print / Save PDF</button>
</div>

<div class="report-wrapper">

    <div class="report-header">
        <div class="system-name">Smart Student Companion System</div>
        <h1>Student Wellness Summary Report</h1>
        <p class="subtitle">
            This report summarizes the student's saved stress analysis records. It is intended to support
            self-awareness and further discussion with a counselor, academic advisor, or trusted support person.
        </p>
    </div>

    <div class="student-box">
        <p><strong>Student Name:</strong> <?= esc(session()->get('full_name')) ?></p>
        <p><strong>Email:</strong> <?= esc(session()->get('email')) ?></p>
        <p><strong>Total Records:</strong> <?= esc($totalRecords) ?></p>
        <p><strong>Generated On:</strong> <?= date('d F Y, h:i A') ?></p>
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <h3>Total Analysis</h3>
            <div class="value"><?= esc($totalRecords) ?></div>
        </div>

        <div class="summary-card">
            <h3>Average Confidence</h3>
            <div class="value"><?= esc($averageConfidence) ?>%</div>
        </div>

        <div class="summary-card">
            <h3>Most Common Stress Level</h3>
            <div class="value <?= $commonClass ?>"><?= esc($mostCommonStress) ?></div>
        </div>

        <div class="summary-card">
            <h3>Latest Stress Level</h3>

            <?php
                $latestLevel = $records[0]['stress_level'];
                $latestClass = 'moderate';

                if ($latestLevel === 'Low') {
                    $latestClass = 'low';
                } elseif ($latestLevel === 'High') {
                    $latestClass = 'high';
                }
            ?>

            <div class="value <?= $latestClass ?>"><?= esc($latestLevel) ?></div>
        </div>
    </div>

    <div class="section">
        <h2>Stress Level Distribution</h2>

        <table>
            <tr>
                <th>Low Stress Records</th>
                <td><?= esc($lowCount) ?></td>
            </tr>

            <tr>
                <th>Moderate Stress Records</th>
                <td><?= esc($moderateCount) ?></td>
            </tr>

            <tr>
                <th>High Stress Records</th>
                <td><?= esc($highCount) ?></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h2>Average Lifestyle Summary</h2>

        <table class="average-table">
            <tr>
                <th>Average Study Hours Per Day</th>
                <td><?= esc($averageStudy) ?> hour(s)</td>
            </tr>

            <tr>
                <th>Average Extracurricular Hours Per Day</th>
                <td><?= esc($averageExtra) ?> hour(s)</td>
            </tr>

            <tr>
                <th>Average Sleep Hours Per Day</th>
                <td><?= esc($averageSleep) ?> hour(s)</td>
            </tr>

            <tr>
                <th>Average Social Hours Per Day</th>
                <td><?= esc($averageSocial) ?> hour(s)</td>
            </tr>

            <tr>
                <th>Average Physical Activity Hours Per Day</th>
                <td><?= esc($averagePhysical) ?> hour(s)</td>
            </tr>

            <tr>
                <th>Average GPA</th>
                <td><?= esc($averageGpa) ?></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h2>Overall System Interpretation</h2>

        <div class="analysis-box">
            Based on the saved analysis records, the student's most common predicted stress level is
            <strong><?= esc($mostCommonStress) ?></strong>. The average prediction confidence is
            <strong><?= esc($averageConfidence) ?>%</strong>. This summary can help the student reflect on their
            study routine, sleep pattern, physical activity, social time, and overall lifestyle balance.
        </div>
    </div>

    <div class="section">
        <h2>Detailed Stress Analysis Records</h2>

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
                    <th>Stress</th>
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
                    </tr>

                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Important Note</h2>

        <div class="note-box">
            This report is not a medical diagnosis and does not replace professional mental health assessment.
            It is generated by a student wellness support system based on submitted lifestyle data and prediction output.
            Students who feel overwhelmed are encouraged to speak with a counselor, academic advisor, family member,
            or trusted support person.
        </div>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            Student Signature / Acknowledgement
        </div>

        <div class="signature-box">
            Counselor / Advisor Notes
        </div>
    </div>

</div>

</body>
</html>