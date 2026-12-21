<?php

namespace App\Controllers;

use App\Models\StressRecordModel;

class StressController extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to access My Analysis.');
        }

        $userId = session()->get('user_id');

        $earlyWarning = $this->generateEarlyWarning($userId);
        $todayRecord = $this->getTodayRecord($userId);

        $viewData = [
            'earlyWarning' => $earlyWarning,
            'todayRecord' => $todayRecord
        ];

        if ($todayRecord) {
            $viewData['result'] = $todayRecord['stress_level'];
            $viewData['confidence'] = $todayRecord['confidence'];
            $viewData['advice'] = $todayRecord['advice'];

            $viewData['formData'] = [
                'study' => $todayRecord['study_hours'],
                'extra' => $todayRecord['extracurricular_hours'],
                'sleep' => $todayRecord['sleep_hours'],
                'social' => $todayRecord['social_hours'],
                'physical' => $todayRecord['physical_activity_hours'],
                'gpa' => $todayRecord['gpa'],
            ];

            $viewData['insights'] = $this->generateLifestyleInsights(
                $todayRecord['study_hours'],
                $todayRecord['extracurricular_hours'],
                $todayRecord['sleep_hours'],
                $todayRecord['social_hours'],
                $todayRecord['physical_activity_hours'],
                $todayRecord['gpa']
            );
        }

        return view('myanalysis', $viewData);
    }

    public function predict()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to access My Analysis.');
        }

        $userId = session()->get('user_id');

        $todayRecord = $this->getTodayRecord($userId);

        if ($todayRecord) {
            return redirect()->to('/my-analysis')->with('error', 'You have already submitted your stress analysis today. You can submit again tomorrow.');
        }

        $study = $this->request->getPost('study');
        $extra = $this->request->getPost('extra');
        $sleep = $this->request->getPost('sleep');
        $social = $this->request->getPost('social');
        $physical = $this->request->getPost('physical');
        $gpa = $this->request->getPost('gpa');

        $args = [
            escapeshellarg($study),
            escapeshellarg($extra),
            escapeshellarg($sleep),
            escapeshellarg($social),
            escapeshellarg($physical),
            escapeshellarg($gpa),
        ];

        $python = 'python';
        $script = 'C:/laragon/www/SmartStudentCompanionSystem_Python/python_scripts/predict_manual.py';
        $command = $python . ' ' . escapeshellarg($script) . ' ' . implode(' ', $args);

        $output = shell_exec($command);
        $resultData = json_decode($output, true);

        $viewData = [
            'formData' => [
                'study' => $study,
                'extra' => $extra,
                'sleep' => $sleep,
                'social' => $social,
                'physical' => $physical,
                'gpa' => $gpa,
            ]
        ];

        if (!$resultData || isset($resultData['error'])) {
            $viewData['result'] = 'Error';
            $viewData['confidence'] = 0;
            $viewData['advice'] = 'Prediction failed. Please check your input or Python connection.';
            $viewData['raw_output'] = $output;
            $viewData['mascot'] = null;

            return view('myanalysis', $viewData);
        }

        $result = $resultData['predicted_label'] ?? 'Error';
        $confidence = round(($resultData['confidence'] ?? 0) * 100, 2);

        if ($result === "Low") {
            $advice = "You are doing well. Keep maintaining a healthy balance in your daily routine.";
            $mascot = 'assets/low.png';
        } elseif ($result === "Moderate") {
            $advice = "Your stress level is moderate. Try improving your time management, sleep, and rest balance.";
            $mascot = 'assets/moderate.png';
        } elseif ($result === "High") {
            $advice = "You may be experiencing high stress. Consider reducing workload pressure, getting enough sleep, and seeking support when needed.";
            $mascot = 'assets/high.png';
        } else {
            $advice = "Prediction completed, but the result label is not recognized.";
            $mascot = null;
        }

        $viewData['result'] = $result;
        $viewData['confidence'] = $confidence;
        $viewData['advice'] = $advice;
        $viewData['mascot'] = $mascot;

        $viewData['insights'] = $this->generateLifestyleInsights(
            $study,
            $extra,
            $sleep,
            $social,
            $physical,
            $gpa
        );

        $stressRecordModel = new StressRecordModel();

        $stressRecordModel->insert([
            'user_id' => $userId,

            'study_hours' => $study,
            'extracurricular_hours' => $extra,
            'sleep_hours' => $sleep,
            'social_hours' => $social,
            'physical_activity_hours' => $physical,
            'gpa' => $gpa,

            'stress_level' => $result,
            'confidence' => $confidence,
            'advice' => $advice
        ]);

        $viewData['earlyWarning'] = $this->generateEarlyWarning(session()->get('user_id'));

        return view('myanalysis', $viewData);
    }

    public function askAI()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to access My Analysis.');
        }

        $result = $this->request->getPost('result');
        $confidence = $this->request->getPost('confidence');

        $study = $this->request->getPost('study');
        $extra = $this->request->getPost('extra');
        $sleep = $this->request->getPost('sleep');
        $social = $this->request->getPost('social');
        $physical = $this->request->getPost('physical');
        $gpa = $this->request->getPost('gpa');
        $existingStudyPlan = $this->request->getPost('existing_study_plan');

        $mascot = null;
        $advice = null;

        if ($result === "Low") {
            $mascot = 'assets/low.png';
            $advice = "You are doing well. Keep maintaining a healthy balance in your daily routine.";
        } elseif ($result === "Moderate") {
            $mascot = 'assets/moderate.png';
            $advice = "Your stress level is moderate. Try improving your time management, sleep, and rest balance.";
        } elseif ($result === "High") {
            $mascot = 'assets/high.png';
            $advice = "You may be experiencing high stress. Consider reducing workload pressure, getting enough sleep, and seeking support when needed.";
        }

        $prompt = "
        A university student has {$result} stress level.

        Lifestyle details:
        - Study Hours Per Day: {$study}
        - Extracurricular Hours: {$extra}
        - Sleep Hours Per Day: {$sleep}
        - Social Hours Per Day: {$social}
        - Physical Activity Hours: {$physical}
        - GPA: {$gpa}

        Give supportive, non-clinical, student-friendly advice.

        Format the response like this:
        Introduction:
        Write 1 short supportive paragraph.

        Highlighted Tips:
        - Tip 1: explain clearly
        - Tip 2: explain clearly
        - Tip 3: explain clearly

        Closing:
        Write 1 short encouraging sentence.

        Rules:
        - Use simple English
        - Be detailed but clear
        - Do not diagnose mental illness
        - Focus on study routine, sleep, daily balance, and stress management
        ";

        $apiKey = getenv('GEMINI_API_KEY');

        $viewData = [
            'result' => $result,
            'confidence' => $confidence,
            'advice' => $advice,
            'mascot' => $mascot,
            'studyPlan' => $existingStudyPlan,
            'formData' => [
                'study' => $study,
                'extra' => $extra,
                'sleep' => $sleep,
                'social' => $social,
                'physical' => $physical,
                'gpa' => $gpa,
            ]
        ];

        $viewData['insights'] = $this->generateLifestyleInsights(
            $study,
            $extra,
            $sleep,
            $social,
            $physical,
            $gpa
        );

        $viewData['earlyWarning'] = $this->generateEarlyWarning(session()->get('user_id'));

        if (!$apiKey) {
            $viewData['aiAdvice'] = 'Gemini API key not found in .env file.';
            return view('myanalysis', $viewData);
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

        $data = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $prompt]
                    ]
                ]
            ],
            "generationConfig" => [
                "temperature" => 0.7,
                "maxOutputTokens" => 500,
                "thinkingConfig" => [
                    "thinkingBudget" => 0
                ]
            ]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        $resultData = json_decode($response, true);

        if ($curlError) {
            $aiAdvice = "cURL error: " . $curlError;
        } elseif (isset($resultData['error'])) {
            $aiAdvice = "API error: " . ($resultData['error']['message'] ?? 'Unknown error');
        } else {
            $aiAdvice = "No response from Gemini.";

            if (!empty($resultData['candidates'])) {
                $texts = [];

                foreach ($resultData['candidates'] as $candidate) {
                    if (isset($candidate['content']['parts']) && is_array($candidate['content']['parts'])) {
                        foreach ($candidate['content']['parts'] as $part) {
                            if (isset($part['text']) && trim($part['text']) !== '') {
                                $texts[] = $part['text'];
                            }
                        }
                    }
                }

                if (!empty($texts)) {
                    $aiAdvice = trim(implode("", $texts));

                    $aiAdvice = str_replace("Introduction:", "💙 Introduction:", $aiAdvice);
                    $aiAdvice = str_replace("Highlighted Tips:", "\n✨ Highlighted Tips:", $aiAdvice);
                    $aiAdvice = str_replace("Closing:", "\n🌷 Closing:", $aiAdvice);

                    $aiAdvice = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $aiAdvice);
                    $aiAdvice = preg_replace("/\n\s*\n\s*\n+/", "\n\n", $aiAdvice);
                }
            }
        }

        $viewData['aiAdvice'] = $aiAdvice;

        return view('myanalysis', $viewData);
    }

    private function generateLifestyleInsights($study, $extra, $sleep, $social, $physical, $gpa)
    {
        $insights = [];

        // Sleep insight
        if ($sleep < 6) {
            $insights[] = [
                'type' => 'warning',
                'icon' => '😴',
                'title' => 'Low Sleep Hours',
                'message' => 'Your sleep hours are below the recommended range. Lack of sleep can increase stress and reduce focus.',
                'suggestion' => 'Try to get at least 7 hours of sleep if possible.'
            ];
        } elseif ($sleep >= 6 && $sleep < 7) {
            $insights[] = [
                'type' => 'moderate',
                'icon' => '🌙',
                'title' => 'Sleep Can Be Improved',
                'message' => 'Your sleep is acceptable, but still slightly below the ideal range for students.',
                'suggestion' => 'Try sleeping earlier and reduce screen time before bed.'
            ];
        } else {
            $insights[] = [
                'type' => 'good',
                'icon' => '✅',
                'title' => 'Good Sleep Balance',
                'message' => 'Your sleep hours are within a healthier range.',
                'suggestion' => 'Keep maintaining a consistent sleep schedule.'
            ];
        }

        // Study insight
        if ($study > 8) {
            $insights[] = [
                'type' => 'warning',
                'icon' => '📚',
                'title' => 'High Study Load',
                'message' => 'Your study hours are quite high. Long study sessions without enough rest may increase stress.',
                'suggestion' => 'Use short breaks or Pomodoro technique to avoid burnout.'
            ];
        } elseif ($study >= 4 && $study <= 8) {
            $insights[] = [
                'type' => 'good',
                'icon' => '📖',
                'title' => 'Balanced Study Hours',
                'message' => 'Your study hours look balanced for daily academic routine.',
                'suggestion' => 'Keep your study schedule consistent and organized.'
            ];
        } else {
            $insights[] = [
                'type' => 'moderate',
                'icon' => '📝',
                'title' => 'Low Study Hours',
                'message' => 'Your study hours are quite low. This may affect academic preparation if continued.',
                'suggestion' => 'Try setting a small daily study target.'
            ];
        }

        // Physical activity insight
        if ($physical < 0.5) {
            $insights[] = [
                'type' => 'warning',
                'icon' => '🏃',
                'title' => 'Low Physical Activity',
                'message' => 'Your physical activity is quite low. Lack of movement can affect mood, energy, and stress management.',
                'suggestion' => 'Try a short walk, stretching, or light exercise for 15–30 minutes.'
            ];
        } elseif ($physical >= 0.5 && $physical <= 2) {
            $insights[] = [
                'type' => 'good',
                'icon' => '💪',
                'title' => 'Healthy Activity Level',
                'message' => 'Your physical activity is within a good range for daily wellness.',
                'suggestion' => 'Keep moving regularly to support your mental and physical health.'
            ];
        } else {
            $insights[] = [
                'type' => 'moderate',
                'icon' => '⚖️',
                'title' => 'High Physical Activity',
                'message' => 'Your physical activity is high. This is good, but make sure it does not reduce your rest time.',
                'suggestion' => 'Balance exercise with proper sleep and recovery.'
            ];
        }

        // Social hours insight
        if ($social > 5) {
            $insights[] = [
                'type' => 'moderate',
                'icon' => '🫂',
                'title' => 'High Social Time',
                'message' => 'Your social hours are high. Social interaction is good, but too much may reduce study or rest time.',
                'suggestion' => 'Try balancing social time with academic and sleep needs.'
            ];
        } elseif ($social >= 1 && $social <= 5) {
            $insights[] = [
                'type' => 'good',
                'icon' => '😊',
                'title' => 'Balanced Social Time',
                'message' => 'Your social time looks balanced and may support emotional well-being.',
                'suggestion' => 'Keep maintaining healthy social connections.'
            ];
        } else {
            $insights[] = [
                'type' => 'moderate',
                'icon' => '🤝',
                'title' => 'Low Social Interaction',
                'message' => 'Your social time is quite low. Too little social support may affect emotional wellness.',
                'suggestion' => 'Try spending some time with friends, classmates, or family.'
            ];
        }

        // Extracurricular insight
        if ($extra > 4) {
            $insights[] = [
                'type' => 'warning',
                'icon' => '🎨',
                'title' => 'High Extracurricular Load',
                'message' => 'Your extracurricular hours are quite high. This may add extra pressure to your daily schedule.',
                'suggestion' => 'Prioritize important activities and leave enough time for rest.'
            ];
        } elseif ($extra >= 1 && $extra <= 4) {
            $insights[] = [
                'type' => 'good',
                'icon' => '🌟',
                'title' => 'Good Activity Balance',
                'message' => 'Your extracurricular involvement looks balanced.',
                'suggestion' => 'Continue joining activities that support your growth without overwhelming yourself.'
            ];
        } else {
            $insights[] = [
                'type' => 'moderate',
                'icon' => '✨',
                'title' => 'Low Extracurricular Activity',
                'message' => 'Your extracurricular activity is low. This is not necessarily bad, but involvement can support social and personal growth.',
                'suggestion' => 'Consider joining light activities if your schedule allows.'
            ];
        }

        // GPA insight
        if ($gpa >= 3.5) {
            $insights[] = [
                'type' => 'good',
                'icon' => '🎓',
                'title' => 'Strong Academic Performance',
                'message' => 'Your GPA is strong. However, maintaining high performance may also bring pressure.',
                'suggestion' => 'Keep balancing achievement with rest and self-care.'
            ];
        } elseif ($gpa >= 2.5 && $gpa < 3.5) {
            $insights[] = [
                'type' => 'moderate',
                'icon' => '📘',
                'title' => 'Stable Academic Performance',
                'message' => 'Your GPA is within a stable range. Consistent study habits can help you improve further.',
                'suggestion' => 'Use a weekly study plan to manage academic workload.'
            ];
        } else {
            $insights[] = [
                'type' => 'warning',
                'icon' => '⚠️',
                'title' => 'Academic Support Needed',
                'message' => 'Your GPA is quite low. Academic difficulty may contribute to stress.',
                'suggestion' => 'Consider asking for help from lecturers, classmates, or academic advisors.'
            ];
        }

        return $insights;
    }

    public function generateStudyPlan()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to generate a study plan.');
        }

        $result = $this->request->getPost('result');
        $confidence = $this->request->getPost('confidence');

        $study = $this->request->getPost('study');
        $extra = $this->request->getPost('extra');
        $sleep = $this->request->getPost('sleep');
        $social = $this->request->getPost('social');
        $physical = $this->request->getPost('physical');
        $gpa = $this->request->getPost('gpa');

        $existingAiAdvice = $this->request->getPost('existing_ai_advice');

        $advice = null;
        $mascot = null;

        if ($result === "Low") {
            $mascot = 'assets/low.png';
            $advice = "You are doing well. Keep maintaining a healthy balance in your daily routine.";
        } elseif ($result === "Moderate") {
            $mascot = 'assets/moderate.png';
            $advice = "Your stress level is moderate. Try improving your time management, sleep, and rest balance.";
        } elseif ($result === "High") {
            $mascot = 'assets/high.png';
            $advice = "You may be experiencing high stress. Consider reducing workload pressure, getting enough sleep, and seeking support when needed.";
        }

        $viewData = [
            'result' => $result,
            'confidence' => $confidence,
            'advice' => $advice,
            'mascot' => $mascot,
            'aiAdvice' => $existingAiAdvice,
            'formData' => [
                'study' => $study,
                'extra' => $extra,
                'sleep' => $sleep,
                'social' => $social,
                'physical' => $physical,
                'gpa' => $gpa,
            ]
        ];

        $viewData['insights'] = $this->generateLifestyleInsights(
            $study,
            $extra,
            $sleep,
            $social,
            $physical,
            $gpa
        );

        $viewData['earlyWarning'] = $this->generateEarlyWarning(session()->get('user_id'));

        $apiKey = getenv('GEMINI_API_KEY');

        if (!$apiKey) {
            $viewData['studyPlan'] = 'Gemini API key not found in .env file.';
            return view('myanalysis', $viewData);
        }

        $prompt = "
        You are an AI study planner for university students.

        Student stress result:
        - Stress Level: {$result}
        - Confidence: {$confidence}%

        Student lifestyle details:
        - Study Hours Per Day: {$study}
        - Extracurricular Hours: {$extra}
        - Sleep Hours Per Day: {$sleep}
        - Social Hours Per Day: {$social}
        - Physical Activity Hours: {$physical}
        - GPA: {$gpa}

        Create a simple 7-day study and wellness plan.

        Format exactly like this:

        Weekly Study Plan:

        Day 1:
        - Study Focus:
        - Wellness Action:
        - Reminder:

        Day 2:
        - Study Focus:
        - Wellness Action:
        - Reminder:

        Day 3:
        - Study Focus:
        - Wellness Action:
        - Reminder:

        Day 4:
        - Study Focus:
        - Wellness Action:
        - Reminder:

        Day 5:
        - Study Focus:
        - Wellness Action:
        - Reminder:

        Day 6:
        - Study Focus:
        - Wellness Action:
        - Reminder:

        Day 7:
        - Study Focus:
        - Wellness Action:
        - Reminder:

        Rules:
        - Use simple English
        - Make it realistic for a student
        - If stress is high, include lighter study load and more rest
        - If sleep is low, include sleep improvement
        - If physical activity is low, include short movement
        - Do not diagnose mental illness
        - Keep it clear and supportive
        ";

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

        $data = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $prompt]
                    ]
                ]
            ],
            "generationConfig" => [
                "temperature" => 0.7,
                "maxOutputTokens" => 700,
                "thinkingConfig" => [
                    "thinkingBudget" => 0
                ]
            ]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        $resultData = json_decode($response, true);

        if ($curlError) {
            $studyPlan = "cURL error: " . $curlError;
        } elseif (isset($resultData['error'])) {
            $studyPlan = "API error: " . ($resultData['error']['message'] ?? 'Unknown error');
        } else {
            $studyPlan = "No response from Gemini.";

            if (!empty($resultData['candidates'])) {
                $texts = [];

                foreach ($resultData['candidates'] as $candidate) {
                    if (isset($candidate['content']['parts']) && is_array($candidate['content']['parts'])) {
                        foreach ($candidate['content']['parts'] as $part) {
                            if (isset($part['text']) && trim($part['text']) !== '') {
                                $texts[] = $part['text'];
                            }
                        }
                    }
                }

                if (!empty($texts)) {
                    $studyPlan = trim(implode("", $texts));

                    $studyPlan = str_replace("Weekly Study Plan:", "📅 Weekly Study Plan:", $studyPlan);
                    $studyPlan = str_replace("Day 1:", "\n🌱 Day 1:", $studyPlan);
                    $studyPlan = str_replace("Day 2:", "\n🌱 Day 2:", $studyPlan);
                    $studyPlan = str_replace("Day 3:", "\n🌱 Day 3:", $studyPlan);
                    $studyPlan = str_replace("Day 4:", "\n🌱 Day 4:", $studyPlan);
                    $studyPlan = str_replace("Day 5:", "\n🌱 Day 5:", $studyPlan);
                    $studyPlan = str_replace("Day 6:", "\n🌱 Day 6:", $studyPlan);
                    $studyPlan = str_replace("Day 7:", "\n🌱 Day 7:", $studyPlan);

                    $studyPlan = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $studyPlan);
                    $studyPlan = preg_replace("/\n\s*\n\s*\n+/", "\n\n", $studyPlan);
                }
            }
        }

        $viewData['studyPlan'] = $studyPlan;

        return view('myanalysis', $viewData);
    }

    private function generateEarlyWarning($userId)
    {
        $stressRecordModel = new StressRecordModel();

        $recentRecords = $stressRecordModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        if (empty($recentRecords)) {
            return null;
        }

        $highCount = 0;
        $moderateCount = 0;

        foreach ($recentRecords as $record) {
            if ($record['stress_level'] === 'High') {
                $highCount++;
            }

            if ($record['stress_level'] === 'Moderate') {
                $moderateCount++;
            }
        }

        if ($highCount >= 3) {
            return [
                'level' => 'danger',
                'icon' => '🚨',
                'title' => 'Repeated High Stress Detected',
                'message' => 'Your recent records show high stress multiple times. This may indicate that your current routine needs attention.',
                'suggestion' => 'Try improving sleep, reducing workload pressure, taking short breaks, and speaking with a counselor, advisor, or someone you trust.'
            ];
        }

        if ($highCount >= 2) {
            return [
                'level' => 'warning',
                'icon' => '⚠️',
                'title' => 'High Stress Pattern Detected',
                'message' => 'Your recent analysis shows high stress more than once. It may be helpful to review your lifestyle balance.',
                'suggestion' => 'Focus on rest, time management, and reducing unnecessary pressure.'
            ];
        }

        if ($moderateCount >= 3) {
            return [
                'level' => 'moderate',
                'icon' => '🌙',
                'title' => 'Moderate Stress Pattern Detected',
                'message' => 'Your recent records show moderate stress several times. This is not critical, but it is a good time to improve your routine.',
                'suggestion' => 'Try maintaining consistent sleep, balanced study sessions, and regular physical activity.'
            ];
        }

        return [
            'level' => 'good',
            'icon' => '✅',
            'title' => 'No Serious Stress Pattern Detected',
            'message' => 'Your recent stress records do not show a repeated high-stress pattern.',
            'suggestion' => 'Keep monitoring your lifestyle and maintain healthy daily habits.'
        ];
    }
    
    private function getTodayRecord($userId)
    {
        $stressRecordModel = new StressRecordModel();

        $start = date('Y-m-d 00:00:00');
        $end   = date('Y-m-d 23:59:59');

        return $stressRecordModel
            ->where('user_id', $userId)
            ->where('created_at >=', $start)
            ->where('created_at <=', $end)
            ->get()
            ->getRowArray();
    }
}