<?php

namespace App\Controllers;

class ChatController extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to access AI Advisor Chat.');
        }

        $chatContext = session()->get('chat_context');
        $chatHistory = session()->get('chat_history') ?? [];

        return view('ai_chatbox', [
            'chatContext' => $chatContext,
            'chatHistory' => $chatHistory
        ]);
    }

    public function start()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to continue chat.');
        }

        $result = $this->request->getPost('result');
        $confidence = $this->request->getPost('confidence');
        $aiAdvice = $this->request->getPost('aiAdvice');

        $study = $this->request->getPost('study');
        $extra = $this->request->getPost('extra');
        $sleep = $this->request->getPost('sleep');
        $social = $this->request->getPost('social');
        $physical = $this->request->getPost('physical');
        $gpa = $this->request->getPost('gpa');

        $chatContext = [
            'result' => $result,
            'confidence' => $confidence,
            'aiAdvice' => $aiAdvice,
            'study' => $study,
            'extra' => $extra,
            'sleep' => $sleep,
            'social' => $social,
            'physical' => $physical,
            'gpa' => $gpa
        ];

        session()->set('chat_context', $chatContext);

        session()->set('chat_history', [
            [
                'role' => 'assistant',
                'message' => "Hi " . session()->get('full_name') . ", I can continue from your latest stress analysis. You can ask me about your stress result, study routine, sleep, time management, or wellness plan."
            ]
        ]);

        return redirect()->to('/ai-advisor');
    }

    public function send()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first to use AI Advisor Chat.');
        }

        $userMessage = trim($this->request->getPost('message'));

        if ($userMessage === '') {
            return redirect()->to('/ai-advisor')->with('error', 'Please type a message first.');
        }

        $chatContext = session()->get('chat_context');
        $chatHistory = session()->get('chat_history') ?? [];

        $chatHistory[] = [
            'role' => 'user',
            'message' => $userMessage
        ];

        $apiKey = getenv('GEMINI_API_KEY');

        if (!$apiKey) {
            $chatHistory[] = [
                'role' => 'assistant',
                'message' => 'Gemini API key not found in .env file.'
            ];

            session()->set('chat_history', $chatHistory);
            return redirect()->to('/ai-advisor');
        }

        $contextText = "No previous analysis context available.";

        if ($chatContext) {
            $contextText = "
            Student latest stress analysis:
            - Stress Level: {$chatContext['result']}
            - Confidence: {$chatContext['confidence']}%
            - Study Hours Per Day: {$chatContext['study']}
            - Extracurricular Hours: {$chatContext['extra']}
            - Sleep Hours Per Day: {$chatContext['sleep']}
            - Social Hours Per Day: {$chatContext['social']}
            - Physical Activity Hours: {$chatContext['physical']}
            - GPA: {$chatContext['gpa']}

            Previous AI Advice:
            {$chatContext['aiAdvice']}
            ";
        }

        $previousConversation = "";

        foreach ($chatHistory as $chat) {
            $role = $chat['role'] === 'user' ? 'Student' : 'AI Advisor';
            $previousConversation .= "{$role}: {$chat['message']}\n";
        }

        $prompt = "
        You are an AI wellness advisor for university students.

        Use the student's previous stress analysis context to continue the conversation.

        {$contextText}

        Conversation so far:
        {$previousConversation}

        Student's latest message:
        {$userMessage}

        Response rules:
        - Use simple English
        - Be supportive and student-friendly
        - Do not diagnose mental illness
        - Do not claim to be a doctor or counselor
        - Give practical advice about study routine, sleep, stress management, time management, and lifestyle balance
        - If the student sounds unsafe or overwhelmed, encourage them to contact a counselor, trusted person, or emergency service
        - Keep the answer clear and not too long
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
            $reply = "cURL error: " . $curlError;
        } elseif (isset($resultData['error'])) {
            $reply = "API error: " . ($resultData['error']['message'] ?? 'Unknown error');
        } else {
            $reply = "Sorry, I could not generate a response.";

            if (!empty($resultData['candidates'][0]['content']['parts'])) {
                $texts = [];

                foreach ($resultData['candidates'][0]['content']['parts'] as $part) {
                    if (isset($part['text'])) {
                        $texts[] = $part['text'];
                    }
                }

                if (!empty($texts)) {
                    $reply = trim(implode("", $texts));
                    $reply = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $reply);
                }
            }
        }

        $chatHistory[] = [
            'role' => 'assistant',
            'message' => $reply
        ];

        session()->set('chat_history', $chatHistory);

        return redirect()->to('/ai-advisor');
    }

    public function clear()
    {
        session()->remove('chat_history');
        session()->remove('chat_context');

        return redirect()->to('/my-analysis')->with('success', 'AI chat has been cleared.');
    }
}