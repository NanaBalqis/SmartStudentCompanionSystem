<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Advisor Chat | Smart Student Companion System</title>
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
            z-index: 1;
        }

        .glow-circle,
        .glow-circle-2 {
            position: fixed;
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }

        .glow-circle {
            width: 300px;
            height: 300px;
            background: rgba(0, 255, 213, 0.16);
            filter: blur(90px);
            top: 100px;
            right: 100px;
        }

        .glow-circle-2 {
            width: 280px;
            height: 280px;
            background: rgba(148, 74, 255, 0.20);
            filter: blur(95px);
            bottom: 70px;
            left: 70px;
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

        .nav-links a:hover {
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
            margin-bottom: 28px;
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

        .chat-layout {
            display: grid;
            grid-template-columns: 0.75fr 1.25fr;
            gap: 28px;
            align-items: start;
        }

        .context-card,
        .chat-card {
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.075);
            border: 1px solid rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.35);
        }

        .context-card {
            padding: 28px;
        }

        .context-card h2,
        .chat-card h2 {
            font-size: 24px;
            margin-bottom: 14px;
        }

        .context-item {
            padding: 15px;
            border-radius: 17px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            margin-bottom: 12px;
            font-size: 13px;
            color: #dce3ff;
            line-height: 1.6;
        }

        .context-item strong {
            color: #00ffd5;
        }

        .back-btn,
        .clear-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            margin-top: 14px;
            padding: 13px 18px;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            transition: 0.3s ease;
        }

        .back-btn {
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
        }

        .clear-btn {
            background: rgba(255, 77, 109, 0.12);
            border: 1px solid rgba(255, 77, 109, 0.35);
            color: #ffb3c1;
        }

        .back-btn:hover,
        .clear-btn:hover {
            transform: translateY(-3px);
        }

        .chat-card {
            padding: 28px;
        }

        .chat-box {
            height: 520px;
            overflow-y: auto;
            padding: 18px;
            border-radius: 24px;
            background: rgba(0, 0, 0, 0.20);
            border: 1px solid rgba(255, 255, 255, 0.10);
            margin-bottom: 18px;
        }

        .message-row {
            display: flex;
            margin-bottom: 16px;
        }

        .message-row.user {
            justify-content: flex-end;
        }

        .message-row.assistant {
            justify-content: flex-start;
        }

        .message-bubble {
            max-width: 78%;
            padding: 15px 17px;
            border-radius: 20px;
            font-size: 14px;
            line-height: 1.75;
            white-space: pre-line;
        }

        .message-row.user .message-bubble {
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            font-weight: 600;
            border-bottom-right-radius: 6px;
        }

        .message-row.assistant .message-bubble {
            background: rgba(255, 255, 255, 0.075);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #dce3ff;
            border-bottom-left-radius: 6px;
        }

        .chat-form {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
        }

        .chat-form textarea {
            width: 100%;
            min-height: 60px;
            resize: vertical;
            padding: 16px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.13);
            outline: none;
            background: rgba(255, 255, 255, 0.07);
            color: #ffffff;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
        }

        .chat-form textarea:focus {
            border-color: rgba(0, 255, 213, 0.60);
            box-shadow: 0 0 20px rgba(0, 255, 213, 0.12);
        }

        .send-btn {
            padding: 0 26px;
            border: none;
            border-radius: 18px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 0 30px rgba(0, 255, 213, 0.30);
        }

        .alert-error {
            padding: 14px 16px;
            border-radius: 16px;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.6;
            background: rgba(255, 77, 109, 0.12);
            border: 1px solid rgba(255, 77, 109, 0.35);
            color: #ffb3c1;
        }

        @media (max-width: 1050px) {
            .chat-layout {
                grid-template-columns: 1fr;
            }

            .chat-box {
                height: 460px;
            }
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

            .chat-form {
                grid-template-columns: 1fr;
            }

            .send-btn {
                padding: 16px;
            }

            .message-bubble {
                max-width: 95%;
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
            <a href="<?= base_url('/wellness-tips') ?>">Wellness Tips</a>
            <a href="<?= base_url('/progress') ?>">Progress</a>
            <a href="<?= base_url('/history') ?>">History</a>
            <a href="<?= base_url('/logout') ?>" class="logout-btn">Logout</a>
        </div>
    </nav>

    <main class="content">

        <section class="page-header">
            <div class="badge">
                🤖 AI companion chat
            </div>

            <h1>
                Continue Chat with <span>AI Advisor.</span>
            </h1>

            <p>
                Ask follow-up questions based on your stress result, AI advice, lifestyle input, and study routine.
            </p>
        </section>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <section class="chat-layout">

            <aside class="context-card">
                <h2>Current Context</h2>

                <?php if (!empty($chatContext)): ?>
                    <div class="context-item">
                        <strong>Stress Level:</strong><br>
                        <?= esc($chatContext['result']) ?>
                    </div>

                    <div class="context-item">
                        <strong>Confidence:</strong><br>
                        <?= esc($chatContext['confidence']) ?>%
                    </div>

                    <div class="context-item">
                        <strong>Lifestyle Input:</strong><br>
                        Study: <?= esc($chatContext['study']) ?>h<br>
                        Sleep: <?= esc($chatContext['sleep']) ?>h<br>
                        Social: <?= esc($chatContext['social']) ?>h<br>
                        Physical: <?= esc($chatContext['physical']) ?>h<br>
                        GPA: <?= esc($chatContext['gpa']) ?>
                    </div>

                    <div class="context-item">
                        <strong>Previous AI Advice:</strong><br>
                        <?= nl2br(esc($chatContext['aiAdvice'])) ?>
                    </div>
                <?php else: ?>
                    <div class="context-item">
                        No analysis context found. Go back to My Analysis, generate AI advice, then continue chat.
                    </div>
                <?php endif; ?>

                <a href="<?= base_url('/my-analysis') ?>" class="back-btn">
                    ← Back to My Analysis
                </a>

                <a href="<?= base_url('/ai-advisor/clear') ?>" class="clear-btn">
                    Clear Chat
                </a>
            </aside>

            <section class="chat-card">
                <h2>Chat Conversation</h2>

                <div class="chat-box" id="chatBox">
                    <?php if (!empty($chatHistory)): ?>
                        <?php foreach ($chatHistory as $chat): ?>
                            <div class="message-row <?= esc($chat['role']) ?>">
                                <div class="message-bubble">
                                    <?= nl2br($chat['message']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="message-row assistant">
                            <div class="message-bubble">
                                Hi, I am your AI Advisor. Generate AI advice from My Analysis first, then continue the chat here.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <form action="<?= base_url('/ai-advisor/send') ?>" method="post" class="chat-form">
                    <?= csrf_field() ?>

                    <textarea name="message" placeholder="Ask about your stress, sleep, study plan, or lifestyle balance..." required></textarea>

                    <button type="submit" class="send-btn">
                        Send
                    </button>
                </form>
            </section>

        </section>

    </main>

</div>

<script>
    const chatBox = document.getElementById('chatBox');
    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
</script>

</body>
</html>