<?php

namespace App\Controllers;

use App\Models\StressRecordModel;

class ProgressController extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to view your progress.');
        }

        $stressRecordModel = new StressRecordModel();
        $userId = session()->get('user_id');

        $records = $stressRecordModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $totalRecords = count($records);

        $latestRecord = null;
        $averageConfidence = 0;
        $mostCommonStress = 'No Data';

        $lowCount = 0;
        $moderateCount = 0;
        $highCount = 0;

        if ($totalRecords > 0) {
            $latestRecord = $records[0];

            $totalConfidence = 0;
            $stressCounts = [
                'Low' => 0,
                'Moderate' => 0,
                'High' => 0
            ];

            foreach ($records as $record) {
                $totalConfidence += floatval($record['confidence']);

                if ($record['stress_level'] === 'Low') {
                    $lowCount++;
                    $stressCounts['Low']++;
                } elseif ($record['stress_level'] === 'Moderate') {
                    $moderateCount++;
                    $stressCounts['Moderate']++;
                } elseif ($record['stress_level'] === 'High') {
                    $highCount++;
                    $stressCounts['High']++;
                }
            }

            $averageConfidence = round($totalConfidence / $totalRecords, 2);

            arsort($stressCounts);
            $mostCommonStress = array_key_first($stressCounts);
        }

        // Prepare chart data from oldest to newest
        $chartRecords = array_reverse($records);

        $chartLabels = [];
        $chartValues = [];
        $chartStressLabels = [];

        foreach ($chartRecords as $record) {
            $chartLabels[] = date('d M', strtotime($record['created_at']));
            $chartStressLabels[] = $record['stress_level'];

            if ($record['stress_level'] === 'Low') {
                $chartValues[] = 1;
            } elseif ($record['stress_level'] === 'Moderate') {
                $chartValues[] = 2;
            } elseif ($record['stress_level'] === 'High') {
                $chartValues[] = 3;
            } else {
                $chartValues[] = 0;
            }
        }

        return view('progress', [
            'records' => $records,
            'latestRecord' => $latestRecord,
            'totalRecords' => $totalRecords,
            'averageConfidence' => $averageConfidence,
            'mostCommonStress' => $mostCommonStress,
            'lowCount' => $lowCount,
            'moderateCount' => $moderateCount,
            'highCount' => $highCount,
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
            'chartStressLabels' => $chartStressLabels
        ]);
    }
}