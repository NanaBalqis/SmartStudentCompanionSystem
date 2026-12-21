<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Smart Student Companion System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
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
                radial-gradient(circle at top left, rgba(0, 255, 213, 0.18), transparent 35%),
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
            display: flex;
            flex-direction: column;
        }

        .glow-circle {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(0, 255, 213, 0.18);
            filter: blur(90px);
            top: 110px;
            right: 110px;
            z-index: 0;
        }

        .glow-circle-2 {
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(148, 74, 255, 0.20);
            filter: blur(95px);
            bottom: 70px;
            left: 70px;
            z-index: 0;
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
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.3px;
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
            gap: 24px;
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

        .auth-container {
            position: relative;
            z-index: 3;
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
            padding: 55px 0 30px;
        }

        .auth-left {
            max-width: 620px;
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
            margin-bottom: 24px;
            box-shadow: 0 0 25px rgba(0, 255, 213, 0.10);
        }

        .auth-left h1 {
            font-size: clamp(36px, 5vw, 64px);
            line-height: 1.08;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .auth-left h1 span {
            background: linear-gradient(90deg, #00ffd5, #a477ff, #ffcc70);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .auth-left p {
            color: #b9c1e6;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .benefit-list {
            display: grid;
            gap: 15px;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 18px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            color: #dce3ff;
            font-size: 14px;
        }

        .benefit-icon {
            width: 38px;
            height: 38px;
            border-radius: 13px;
            background: rgba(0, 255, 213, 0.12);
            color: #00ffd5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .register-card {
            width: 100%;
            max-width: 500px;
            margin-left: auto;
            padding: 34px;
            border-radius: 32px;
            background: rgba(255, 255, 255, 0.075);
            border: 1px solid rgba(255, 255, 255, 0.13);
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.50);
        }

        .register-card h2 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .register-card .subtitle {
            color: #aeb7df;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 15px;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .alert-error {
            background: rgba(255, 77, 109, 0.12);
            border: 1px solid rgba(255, 77, 109, 0.35);
            color: #ffb3c1;
        }

        .alert-success {
            background: rgba(0, 255, 170, 0.12);
            border: 1px solid rgba(0, 255, 170, 0.35);
            color: #aaffdf;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #dce3ff;
            margin-bottom: 8px;
        }

        .input-box {
            position: relative;
        }

        .input-box input {
            width: 100%;
            padding: 15px 16px 15px 46px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.13);
            outline: none;
            background: rgba(255, 255, 255, 0.07);
            color: #ffffff;
            font-size: 14px;
            transition: 0.3s ease;
        }

        .input-box input::placeholder {
            color: #8994c4;
        }

        .input-box input:focus {
            border-color: rgba(0, 255, 213, 0.60);
            box-shadow: 0 0 20px rgba(0, 255, 213, 0.12);
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #00ffd5;
            font-size: 16px;
        }

        .register-btn {
            width: 100%;
            margin-top: 8px;
            padding: 16px 20px;
            border: none;
            border-radius: 17px;
            background: linear-gradient(135deg, #00ffd5, #8a5cff);
            color: #071018;
            font-weight: 800;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 0 35px rgba(0, 255, 213, 0.35);
            transition: 0.3s ease;
        }

        .register-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 0 45px rgba(0, 255, 213, 0.50);
        }

        .login-text {
            text-align: center;
            color: #aeb7df;
            font-size: 14px;
            margin-top: 22px;
        }

        .login-text a {
            color: #00ffd5;
            text-decoration: none;
            font-weight: 700;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .small-note {
            margin-top: 18px;
            padding: 14px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.09);
            color: #9fa9d4;
            font-size: 12px;
            line-height: 1.7;
        }

        @media (max-width: 1050px) {
            .auth-container {
                grid-template-columns: 1fr;
            }

            .register-card {
                margin-left: 0;
                max-width: 100%;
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

            .register-card {
                padding: 26px;
            }

            .auth-container {
                padding-top: 40px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="glow-circle"></div>
    <div class="glow-circle-2"></div>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">
            <div class="logo-icon">✦</div>
            <span>Smart Student Companion</span>
        </div>

        <div class="nav-links">
            <a href="<?= base_url('/') ?>">Home</a>
            <a href="<?= base_url('/login') ?>">Login</a>
            <a href="<?= base_url('/register') ?>">Register</a>
        </div>
    </nav>

    <!-- REGISTER SECTION -->
    <section class="auth-container">

        <!-- LEFT CONTENT -->
        <div class="auth-left">
            <div class="badge">
                🌱 Create your student wellness account
            </div>

            <h1>
                Start Tracking Your <span>Stress & Wellness</span> Journey.
            </h1>

            <p>
                Register to access your personal stress analysis, AI wellness advice, prediction history,
                and future progress tracking features.
            </p>

            <div class="benefit-list">
                <div class="benefit-item">
                    <div class="benefit-icon">🧠</div>
                    <span>Save your stress prediction result under your own student account.</span>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">📊</div>
                    <span>View your stress history and monitor changes over time.</span>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">🤖</div>
                    <span>Receive supportive AI-based wellness advice after analysis.</span>
                </div>
            </div>
        </div>

        <!-- REGISTER CARD -->
        <div class="register-card">
            <h2>Create Account</h2>
            <p class="subtitle">
                Fill in your details to create your Smart Student Companion account.
            </p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/register') ?>" method="post">

                <?= csrf_field() ?>

                <div class="form-group">
                    <label>Full Name</label>
                    <div class="input-box">
                        <span class="input-icon">👤</span>
                        <input 
                            type="text" 
                            name="full_name" 
                            placeholder="Enter your full name"
                            value="<?= old('full_name') ?>"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <div class="input-box">
                        <span class="input-icon">✉️</span>
                        <input 
                            type="email" 
                            name="email" 
                            placeholder="Enter your email address"
                            value="<?= old('email') ?>"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-box">
                        <span class="input-icon">🔒</span>
                        <input 
                            type="password" 
                            name="password" 
                            placeholder="Create a password"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <div class="input-box">
                        <span class="input-icon">✅</span>
                        <input 
                            type="password" 
                            name="confirm_password" 
                            placeholder="Confirm your password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="register-btn">
                    Register Now →
                </button>

            </form>

            <p class="login-text">
                Already have an account?
                <a href="<?= base_url('/login') ?>">Login here</a>
            </p>

            <div class="small-note">
                This system provides non-clinical wellness support for students. It does not replace professional mental health advice.
            </div>
        </div>

    </section>

</div>

</body>
</html>