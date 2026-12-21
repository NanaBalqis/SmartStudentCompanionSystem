<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Printable Stress Summary | Smart Student Companion System</title>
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

        .report-wrapper {
            max-width: 900px;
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

        .result-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 24px;
        }

        .summary-card {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 20px;
            background: #ffffff;
        }

        .summary-card h3 {
            margin: 0 0 10px;
            color: #374151;
            font-size: 15px;
        }

        .big-result {
            font-size: 34px;
            font-weight: bold;
            margin-top: 5px;
        }

        .low {
            color: #0f766e;
        }

        .moderate {
            color: #d97706;
        }

        .high {
            color: #dc2626;
        }

        .confidence {
            font-size: 34px;
            font-weight: bold;
            color: #2563eb;
        }

        .section {
            margin-top: 28px;
        }

        .section h2 {
            font-size: 20px;
            color: #111827;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th,
        td {
            text-align: left;
            padding: 13px 14px;
            border: 1px solid #e5e7eb;
            font-size: 14px;
        }

        th {
            background: #f3f4f6;
            color: #374151;
            width: 40%;
        }

        .advice-box {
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

        .print-actions {
            max-width: 900px;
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
                padding: 25px;
            }

            @page {
                margin: 18mm;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 18px;
            }

            .report-wrapper {
                padding: 25px;
            }

            .result-box,
            .signature-section {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<?php
    $levelClass = 'moderate';

    if ($record['stress_level'] === 'Low') {
        $levelClass = 'low';
    } elseif ($record['stress_level'] === 'High') {
        $levelClass = 'high';
    }
?>

<div class="print-actions">
    <a href="<?= base_url('/history') ?>" class="back-btn">← Back to History</a>
    <button onclick="window.print()" class="print-btn">🖨️ Print / Save PDF</button>
</div>

<div class="report-wrapper">

    <div class="report-header">
        <div class="system-name">Smart Student Companion System</div>
        <h1>Student Stress Analysis Summary</h1>
        <p class="subtitle">
            This summary is generated from the student's lifestyle and academic input. It is intended to support
            self-awareness and further discussion with a counselor, academic advisor, or trusted support person.
        </p>
    </div>

    <div class="student-box">
        <p><strong>Student Name:</strong> <?= esc(session()->get('full_name')) ?></p>
        <p><strong>Email:</strong> <?= esc(session()->get('email')) ?></p>
        <p><strong>Analysis Date:</strong> <?= date('d F Y, h:i A', strtotime($record['created_at'])) ?></p>
        <p><strong>Generated On:</strong> <?= date('d F Y, h:i A') ?></p>
    </div>

    <div class="result-box">
        <div class="summary-card">
            <h3>Predicted Stress Level</h3>
            <div class="big-result <?= $levelClass ?>">
                <?= esc($record['stress_level']) ?>
            </div>
        </div>

        <div class="summary-card">
            <h3>Prediction Confidence</h3>
            <div class="confidence">
                <?= esc($record['confidence']) ?>%
            </div>
        </div>
    </div>

    <div class="section">
        <h2>Submitted Lifestyle and Academic Information</h2>

        <table>
            <tr>
                <th>Study Hours Per Day</th>
                <td><?= esc($record['study_hours']) ?> hour(s)</td>
            </tr>

            <tr>
                <th>Extracurricular Hours Per Day</th>
                <td><?= esc($record['extracurricular_hours']) ?> hour(s)</td>
            </tr>

            <tr>
                <th>Sleep Hours Per Day</th>
                <td><?= esc($record['sleep_hours']) ?> hour(s)</td>
            </tr>

            <tr>
                <th>Social Hours Per Day</th>
                <td><?= esc($record['social_hours']) ?> hour(s)</td>
            </tr>

            <tr>
                <th>Physical Activity Hours Per Day</th>
                <td><?= esc($record['physical_activity_hours']) ?> hour(s)</td>
            </tr>

            <tr>
                <th>GPA</th>
                <td><?= esc($record['gpa']) ?></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h2>System Advice</h2>

        <div class="advice-box">
            <?= esc($record['advice']) ?>
        </div>
    </div>

    <div class="section">
        <h2>Important Note</h2>

        <div class="note-box">
            This summary is not a medical diagnosis and does not replace professional mental health assessment.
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