<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Esports System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top, #1a1a1f, #0e0e10);
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
        }

        .login-card {
            background: #141417;
            border-radius: 16px;
            padding: 35px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.6);
            animation: fadeUp 0.6s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-title {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .login-sub {
            text-align: center;
            font-size: 0.9rem;
            color: #b3b3b3;
            margin-bottom: 25px;
        }

        .form-label {
            color: #cfcfcf;
            font-size: 0.85rem;
        }

        .form-control {
            background-color: #1f1f23;
            border: 1px solid #333;
            color: #fff;
            padding: 12px;
        }

        .form-control:focus {
            background-color: #1f1f23;
            border-color: #e1e0fcff;
            box-shadow: none;
            color: #fff;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #dfdee2ff, #f2f2f3ff);
            border: none;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(108,99,255,0.4);
        }

        .footer-text {
            margin-top: 20px;
            text-align: center;
            font-size: 0.8rem;
            color: #777;
        }

        .glow {
            position: absolute;
            width: 320px;
            height: 320px;
            background: #6c63ff;
            filter: blur(150px);
            opacity: 0.18;
            z-index: -1;
        }
    </style>
</head>
<body>

<div class="glow"></div>

<div class="login-card">
    <h2 class="login-title">ESPORTS SYSTEM</h2>
    <div class="login-sub">Sign in to continue</div>

    <form action="auth.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-login">LOGIN</button>
    </form>

    <div class="footer-text">
        Localhost Esports System
    </div>
</div>

</body>
</html>
