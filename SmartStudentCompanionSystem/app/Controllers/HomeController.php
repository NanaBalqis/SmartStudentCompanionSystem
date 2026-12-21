<?php

namespace App\Controllers;

use App\Models\StressRecordModel;

class HomeController extends BaseController
{
    public function index()
    {
        $stressRecordModel = new StressRecordModel();

        $records = $stressRecordModel->findAll();

        $totalRecords = count($records);
        $wellnessScore = 0;
        $stressLabel = 'Moderate';
        $liveStatus = 'System Preview';

        $lowCount = 0;
        $moderateCount = 0;
        $highCount = 0;
        $totalScore = 0;

        if ($totalRecords > 0) {
            foreach ($records as $record) {
                if ($record['stress_level'] === 'Low') {
                    $lowCount++;
                    $totalScore += 85;
                } elseif ($record['stress_level'] === 'Moderate') {
                    $moderateCount++;
                    $totalScore += 65;
                } elseif ($record['stress_level'] === 'High') {
                    $highCount++;
                    $totalScore += 40;
                }
            }

            $wellnessScore = round($totalScore / $totalRecords);

            $stressCounts = [
                'Low' => $lowCount,
                'Moderate' => $moderateCount,
                'High' => $highCount
            ];

            arsort($stressCounts);
            $stressLabel = array_key_first($stressCounts);

            $liveStatus = 'Based on ' . $totalRecords . ' record(s)';
        }

        return view('homepage', [
            'wellnessScore' => $wellnessScore,
            'stressLabel' => $stressLabel,
            'liveStatus' => $liveStatus,
            'totalRecords' => $totalRecords
        ]);
    }
}