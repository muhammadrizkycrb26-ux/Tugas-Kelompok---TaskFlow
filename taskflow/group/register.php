<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit;
}

$num1 = rand(1, 10);
$num2 = rand(1, 10);

$_SESSION['captcha'] = $num1 + $num2;

$error = "";
if(isset($_SESSION['error'])){
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TaskFlow Group</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 450px;
        }

        .card {
            background: white;
            border-radius: 32px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo h1 {
            font-size: 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .logo p {
            color: #64748b;
            font-size: 14px;
        }

        .title {
            text-align: center;
            margin-bottom: 32px;
        }

        .title h2 {
            font-size: 28px;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .title p {
            color: #64748b;
            font-size: 14px;
        }

        .error-box {
            background: #fee2e2;
            color: #dc2626;
            padding: 14px 20px;
            border-radius: 16px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid #dc2626;
        }

        .success-box {
            background: #dcfce7;
            color: #15803d;
            padding: 14px 20px;
            border-radius: 16px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid #15803d;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #0f172a;
            font-size: 14px;
        }

        .input-group label span {
            color: #ef4444;
        }

        .input-icon {
            position: relative;
        }

        .input-icon .icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
        }

        .input-icon input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .input-icon input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        .password-strength {
            margin-top: 8px;
            font-size: 12px;
        }

        .strength-bar {
            height: 4px;
            background: #e2e8f0;
            border-radius: 4px;
            margin-top: 8px;
            overflow: hidden;
        }

        .strength-bar-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s;
        }

        .strength-text {
            margin-top: 6px;
            color: #64748b;
        }

        .captcha-box {
            background: #f8fafc;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 24px;
            border: 1px solid #e2e8f0;
        }

        .captcha-question {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .captcha-question .math {
            font-size: 20px;
            font-weight: 600;
            color: #0f172a;
            background: white;
            padding: 8px 16px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .captcha-question .emoji {
            font-size: 24px;
        }

        .captcha-box input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
        }

        .captcha-box input:focus {
            outline: none;
            border-color: #667eea;
        }

        .terms {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #64748b;
        }

        .terms input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .terms a {
            color: #667eea;
            text-decoration: none;
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 20px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(102,126,234,0.4);
        }

        .btn-register:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .login-link {
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-home a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .back-home a:hover {
            color: #667eea;
        }

        .features {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #94a3b8;
        }

        @media (max-width: 480px) {
            .card {
                padding: 32px 24px;
            }
            .title h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="logo">
                <h1>TaskFlow</h1>
                <p>Group Todo Collaboration</p>
            </div>

            <div class="title">
                <h2>Buat Akun Baru! 🚀</h2>
                <p>Bergabunglah dan kelola tugas tim Anda</p>
            </div>

            <?php if($error != ""): ?>
                <div class="error-box">
                    <span>⚠️</span>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="process/register_process.php" method="POST" id="registerForm">
                <div class="input-group">
                    <label>Username <span>*</span></label>
                    <div class="input-icon">
                        <span class="icon">👤</span>
                        <input type="text" name="username" id="username" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>

                <div class="input-group">
                    <label>Password <span>*</span></label>
                    <div class="input-icon">
                        <span class="icon">🔒</span>
                        <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                    </div>
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-bar-fill" id="strengthFill"></div>
                        </div>
                        <div class="strength-text" id="strengthText">Ketik password untuk melihat kekuatan</div>
                    </div>
                </div>

                <div class="captcha-box">
                    <div class="captcha-question">
                        <span class="emoji">🤖</span>
                        <span class="math"><?php echo "$num1 + $num2 = ?"; ?></span>
                        <span style="color:#64748b;">Verifikasi keamanan</span>
                    </div>
                    <input type="number" name="captcha" placeholder="Masukkan jawaban captcha" required>
                </div>

                <div class="terms">
                    <input type="checkbox" id="termsCheckbox" required>
                    <label for="termsCheckbox">
                        Saya menyetujui <a href="#">Syarat & Ketentuan</a> dan <a href="#">Kebijakan Privasi</a>
                    </label>
                </div>

                <button type="submit" class="btn-register" id="registerBtn">Daftar Sekarang →</button>

                <div class="login-link">
                    Sudah punya akun? <a href="login.php">Masuk Sekarang</a>
                </div>

                <div class="back-home">
                    <a href="../index.php">← Kembali ke Halaman Utama</a>
                </div>
            </form>
        </div>

        <div class="features">
            <div class="feature">✅ Gratis Selamanya</div>
            <div class="feature">👥 Unlimited Member</div>
            <div class="feature">📊 Analytics</div>
        </div>
    </div>

    <script>
        // Password Strength Checker
        const passwordInput = document.getElementById('password');
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 6) strength += 1;
            if (password.length >= 10) strength += 1;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 1;
            if (/[0-9]/.test(password)) strength += 1;
            if (/[^a-zA-Z0-9]/.test(password)) strength += 1;
            
            const percentage = (strength / 5) * 100;
            strengthFill.style.width = percentage + '%';
            
            let color = '#e2e8f0';
            let text = '';
            
            if (password.length === 0) {
                text = 'Ketik password untuk melihat kekuatan';
                color = '#e2e8f0';
            } else if (strength <= 2) {
                text = '❌ Lemah - Gunakan minimal 6 karakter';
                color = '#ef4444';
            } else if (strength <= 3) {
                text = '⚠️ Sedang - Tambahkan angka dan simbol';
                color = '#f59e0b';
            } else if (strength <= 4) {
                text = '✅ Kuat - Password bagus!';
                color = '#10b981';
            } else {
                text = '💪 Sangat Kuat - Password sangat aman!';
                color = '#059669';
            }
            
            strengthFill.style.backgroundColor = color;
            strengthText.textContent = text;
            strengthText.style.color = color;
        });

        // Form validation with terms checkbox
        const termsCheckbox = document.getElementById('termsCheckbox');
        const registerBtn = document.getElementById('registerBtn');
        
        termsCheckbox.addEventListener('change', function() {
            registerBtn.disabled = !this.checked;
        });
    </script>
</body>
</html>