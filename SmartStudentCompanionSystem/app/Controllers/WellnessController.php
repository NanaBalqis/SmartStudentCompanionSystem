<?php

namespace App\Controllers;

use App\Models\StressRecordModel;

class WellnessController extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to access Wellness Tips.');
        }

        $stressRecordModel = new StressRecordModel();
        $userId = session()->get('user_id');

        $latestRecord = $stressRecordModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->first();

        $recommendedTips = [];
        $focusAreas = [];

        if ($latestRecord) {
            $study = floatval($latestRecord['study_hours']);
            $extra = floatval($latestRecord['extracurricular_hours']);
            $sleep = floatval($latestRecord['sleep_hours']);
            $social = floatval($latestRecord['social_hours']);
            $physical = floatval($latestRecord['physical_activity_hours']);
            $gpa = floatval($latestRecord['gpa']);
            $stressLevel = $latestRecord['stress_level'];

            if ($sleep < 6) {
                $focusAreas[] = 'Sleep Improvement';
                $recommendedTips[] = [
                    'icon' => '😴',
                    'title' => 'Improve Your Sleep Routine',
                    'message' => 'Your latest record shows low sleep hours. Try sleeping earlier and reduce phone usage before bedtime.',
                    'action' => 'Aim for 7 hours of sleep tonight.'
                ];
            }

            if ($study > 8) {
                $focusAreas[] = 'Study Balance';
                $recommendedTips[] = [
                    'icon' => '📚',
                    'title' => 'Avoid Overstudying',
                    'message' => 'Your study hours are quite high. Long study sessions without breaks may increase stress.',
                    'action' => 'Use 25-minute study blocks with 5-minute breaks.'
                ];
            } elseif ($study < 3) {
                $focusAreas[] = 'Study Consistency';
                $recommendedTips[] = [
                    'icon' => '📝',
                    'title' => 'Build a Small Study Habit',
                    'message' => 'Your study hours are quite low. A small daily target can help you stay consistent.',
                    'action' => 'Start with one focused 30-minute session.'
                ];
            }

            if ($physical < 0.5) {
                $focusAreas[] = 'Physical Activity';
                $recommendedTips[] = [
                    'icon' => '🏃',
                    'title' => 'Add Light Movement',
                    'message' => 'Your physical activity is low. Movement can help improve mood, energy, and stress control.',
                    'action' => 'Try a 15-minute walk or stretching.'
                ];
            }

            if ($social > 5) {
                $focusAreas[] = 'Time Balance';
                $recommendedTips[] = [
                    'icon' => '🫂',
                    'title' => 'Balance Social Time',
                    'message' => 'Your social hours are high. Social time is good, but too much may reduce study or rest time.',
                    'action' => 'Set a fixed study or rest block today.'
                ];
            }

            if ($extra > 4) {
                $focusAreas[] = 'Activity Load';
                $recommendedTips[] = [
                    'icon' => '🎨',
                    'title' => 'Manage Activity Pressure',
                    'message' => 'Your extracurricular hours are quite high. Too many activities may add pressure to your schedule.',
                    'action' => 'Prioritize only important activities this week.'
                ];
            }

            if ($stressLevel === 'High') {
                $focusAreas[] = 'Stress Management';
                $recommendedTips[] = [
                    'icon' => '🧠',
                    'title' => 'Reduce Stress Pressure',
                    'message' => 'Your latest result shows high stress. Focus on rest, simple planning, and support.',
                    'action' => 'Write down your top 3 tasks and complete them one by one.'
                ];
            } elseif ($stressLevel === 'Moderate') {
                $focusAreas[] = 'Routine Improvement';
                $recommendedTips[] = [
                    'icon' => '🌙',
                    'title' => 'Maintain a Better Routine',
                    'message' => 'Your latest result shows moderate stress. This is a good time to improve your daily balance.',
                    'action' => 'Plan your study, rest, and sleep time clearly today.'
                ];
            } elseif ($stressLevel === 'Low') {
                $focusAreas[] = 'Maintenance';
                $recommendedTips[] = [
                    'icon' => '✅',
                    'title' => 'Keep Your Healthy Balance',
                    'message' => 'Your latest result shows low stress. Keep maintaining your current healthy routine.',
                    'action' => 'Continue your good habits consistently.'
                ];
            }
        }

        if (empty($recommendedTips)) {
            $recommendedTips[] = [
                'icon' => '🌱',
                'title' => 'Start With Basic Wellness',
                'message' => 'Complete your first stress analysis to receive more personalized wellness tips.',
                'action' => 'Go to My Analysis and submit your lifestyle details.'
            ];

            $focusAreas[] = 'General Wellness';
        }

        $dailyTips = [
            'Take a 5-minute break after every study session.',
            'Drink enough water while studying.',
            'Sleep is part of productivity, not a waste of time.',
            'Small progress is still progress.',
            'A short walk can help refresh your mind.',
            'Do not study until burnout. Rest helps memory.',
            'Plan your tasks before starting your day.'
        ];

        $dailyTip = $dailyTips[array_rand($dailyTips)];

        return view('wellness_tips', [
            'dailyTip' => $dailyTip,
            'latestRecord' => $latestRecord,
            'recommendedTips' => $recommendedTips,
            'focusAreas' => array_unique($focusAreas)
        ]);
    }
}