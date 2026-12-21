<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\StressRecordModel;

class ReminderController extends BaseController
{
    public function sendDailyReminders()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first.');
        }

        if (session()->get('email') !== getenv('ADMIN_EMAIL')) {
            return redirect()->to('/my-analysis')->with('error', 'You are not allowed to send reminder emails.');
        }

        $userModel = new UserModel();
        $stressRecordModel = new StressRecordModel();

        $users = $userModel->findAll();

        $todayStart = date('Y-m-d 00:00:00');
        $tomorrowStart = date('Y-m-d 00:00:00', strtotime('+1 day'));

        $sentCount = 0;
        $skippedCount = 0;
        $failedCount = 0;

        foreach ($users as $user) {

            $todayRecord = $stressRecordModel
                ->where('user_id', $user['id'])
                ->where('created_at >=', $todayStart)
                ->where('created_at <', $tomorrowStart)
                ->first();

            if ($todayRecord) {
                $skippedCount++;
                continue;
            }

            $email = \Config\Services::email();

            $email->setFrom(getenv('email.fromEmail'), getenv('email.fromName'));
            $email->setTo($user['email']);
            $email->setSubject('Daily Stress Analysis Reminder');

            $message = "
                <div style='font-family: Arial, sans-serif; color: #222; line-height: 1.6;'>
                    <h2 style='color:#14b8a6;'>Daily Stress Analysis Reminder</h2>

                    <p>Hi <strong>{$user['full_name']}</strong>,</p>

                    <p>
                        This is a friendly reminder to submit your daily stress analysis in the 
                        <strong>Smart Student Companion System</strong>.
                    </p>

                    <p>
                        Your daily record helps you track your stress pattern, lifestyle balance, and wellness progress over time.
                    </p>

                    <p>
                        <a href='" . base_url('/my-analysis') . "' 
                           style='display:inline-block; padding:12px 18px; background:#14b8a6; color:white; text-decoration:none; border-radius:8px; font-weight:bold;'>
                            Submit Today's Analysis
                        </a>
                    </p>

                    <p style='font-size:13px; color:#666;'>
                        This reminder is part of the student wellness monitoring feature.
                    </p>

                    <p>
                        Thank you,<br>
                        Smart Student Companion System
                    </p>
                </div>
            ";

            $email->setMessage($message);
            $email->setMailType('html');

            if ($email->send()) {
                $sentCount++;
            } else {
                $failedCount++;
            }
        }

        return redirect()->to('/my-analysis')->with(
            'success',
            'Reminder process completed. Sent: ' . $sentCount . ', skipped submitted today: ' . $skippedCount . ', failed: ' . $failedCount
        );
    }
}