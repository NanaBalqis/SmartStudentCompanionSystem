<?php

namespace App\Controllers;

use App\Models\StressRecordModel;

class HistoryController extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to view your history.');
        }

        $stressRecordModel = new StressRecordModel();
        $userId = session()->get('user_id');

        $records = $stressRecordModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('history', [
            'records' => $records
        ]);
    }

    public function printRecord($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to print your record.');
        }

        $stressRecordModel = new StressRecordModel();
        $userId = session()->get('user_id');

        $record = $stressRecordModel
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$record) {
            return redirect()->to('/history')->with('error', 'Record not found.');
        }

        return view('print_record', [
            'record' => $record
        ]);
    }

    public function printAllRecords()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to print your records.');
        }

        $stressRecordModel = new StressRecordModel();
        $userId = session()->get('user_id');

        $records = $stressRecordModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        if (empty($records)) {
            return redirect()->to('/history')->with('error', 'No records available to print.');
        }

        $totalRecords = count($records);
        $totalConfidence = 0;

        $lowCount = 0;
        $moderateCount = 0;
        $highCount = 0;

        $totalStudy = 0;
        $totalExtra = 0;
        $totalSleep = 0;
        $totalSocial = 0;
        $totalPhysical = 0;
        $totalGpa = 0;

        foreach ($records as $record) {
            $totalConfidence += floatval($record['confidence']);

            $totalStudy += floatval($record['study_hours']);
            $totalExtra += floatval($record['extracurricular_hours']);
            $totalSleep += floatval($record['sleep_hours']);
            $totalSocial += floatval($record['social_hours']);
            $totalPhysical += floatval($record['physical_activity_hours']);
            $totalGpa += floatval($record['gpa']);

            if ($record['stress_level'] === 'Low') {
                $lowCount++;
            } elseif ($record['stress_level'] === 'Moderate') {
                $moderateCount++;
            } elseif ($record['stress_level'] === 'High') {
                $highCount++;
            }
        }

        $stressCounts = [
            'Low' => $lowCount,
            'Moderate' => $moderateCount,
            'High' => $highCount
        ];

        arsort($stressCounts);
        $mostCommonStress = array_key_first($stressCounts);

        return view('print_all_records', [
            'records' => $records,
            'totalRecords' => $totalRecords,
            'averageConfidence' => round($totalConfidence / $totalRecords, 2),
            'lowCount' => $lowCount,
            'moderateCount' => $moderateCount,
            'highCount' => $highCount,
            'mostCommonStress' => $mostCommonStress,

            'averageStudy' => round($totalStudy / $totalRecords, 2),
            'averageExtra' => round($totalExtra / $totalRecords, 2),
            'averageSleep' => round($totalSleep / $totalRecords, 2),
            'averageSocial' => round($totalSocial / $totalRecords, 2),
            'averagePhysical' => round($totalPhysical / $totalRecords, 2),
            'averageGpa' => round($totalGpa / $totalRecords, 2),
        ]);
    }
}