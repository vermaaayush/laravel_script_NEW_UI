<?php
    function generateCaptcha($length = 5) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $captcha = '';
        for ($i = 0; $i < $length; $i++) {
            $captcha .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $captcha;
    }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $bankName }} - Security Verification</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="images/favicon.ico" />
    <!-- Typography -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #4F46E5;
            --primary-hover: #4338CA;
            --secondary: #0F172A;
            --accent: #38BDF8;
            --surface: rgba(255, 255, 255, 0.05);
            --surface-border: rgba(255, 255, 255, 0.1);
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(-45deg, #0f172a, #1e1b4b, #312e81, #0f172a);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Abstract Background Elements */
        .bg-shapes {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .shape {
            position: absolute;
            filter: blur(80px);
            opacity: 0.5;
            animation: float 10s infinite ease-in-out alternate;
        }
        .shape-1 {
            width: 400px; height: 400px;
            background: var(--primary);
            top: -10%; left: -10%;
        }
        .shape-2 {
            width: 300px; height: 300px;
            background: var(--accent);
            bottom: -10%; right: -10%;
            animation-delay: -5s;
        }

        @keyframes float {
            0% { transform: translateY(0) scale(1); }
            100% { transform: translateY(50px) scale(1.1); }
        }

        /* Glassmorphism Card */
        .captcha-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 480px;
            padding: 20px;
        }

        .captcha-card {
            background: var(--surface);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--surface-border);
            border-radius: 24px;
            padding: 40px 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            text-align: center;
            transform: translateY(0);
            transition: all 0.4s ease;
        }

        .captcha-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.6);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .logo-container img {
            max-height: 50px;
            margin-bottom: 25px;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));
            transition: transform 0.3s;
        }

        .logo-container img:hover {
            transform: scale(1.05);
        }

        h3 {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 10px 0;
            background: linear-gradient(to right, #ffffff, #a5b4fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .instruction-text {
            font-size: 15px;
            color: #94a3b8;
            line-height: 1.6;
            margin-bottom: 30px;
            padding: 15px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            border-left: 4px solid var(--primary);
        }

        /* Captcha Display */
        .captcha-display {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }
        
        .captcha-display::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 50%; height: 100%;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.05), transparent);
            transform: skewX(-20deg);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            100% { left: 200%; }
        }

        #captcha {
            font-family: monospace;
            font-size: 36px;
            font-weight: 700;
            letter-spacing: 24px;
            color: #e0e7ff;
            text-shadow: 0 0 20px rgba(79, 70, 229, 0.5);
            user-select: none;
            margin-left: 24px; /* compensate for letter spacing */
        }

        /* Form Controls */
        .form-group {
            position: relative;
            margin-bottom: 25px;
        }

        .form-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            transition: color 0.3s;
        }

        .form-control {
            width: 100%;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 16px 16px 16px 45px;
            color: #fff;
            font-size: 16px;
            font-family: 'Outfit', sans-serif;
            transition: all 0.3s ease;
            box-sizing: border-box;
            outline: none;
        }

        .form-control::placeholder {
            color: #64748b;
        }

        .form-control:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
        }

        .form-control:focus + i {
            color: var(--primary);
        }

        /* Button */
        .btn-verify {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), #6366f1);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-verify::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(255,255,255,0.2) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn-verify:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px var(--primary);
        }

        .btn-verify:hover::after {
            opacity: 1;
        }

        .btn-verify:active {
            transform: translateY(0);
        }

        /* Error Animation */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .shake {
            animation: shake 0.5s ease-in-out;
        }
    </style>
</head>
<body>

    <!-- Animated Background Shapes -->
    <div class="bg-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
    </div>

    <div class="captcha-wrapper">
        <div class="captcha-card" id="captchaCard">
            <div class="logo-container">
                <img src="//{{ $bank_url }}/admin/uploads/{{ $logo }}" alt="{{ $bankName }} Logo">
            </div>
            
            <h3>Security Check</h3>
            
            <div class="instruction-text">
                Please confirm you are not a robot by verifying the auto-generated code below. This secures your access to {{ $bankName }} Online Asset channels.
            </div>
            
            <div class="captcha-display">
                <span id="captcha"><?php echo generateCaptcha(); ?></span>
            </div>
            
            <form id="captchaForm" onsubmit="return validateForm(event);">
                <div class="form-group">
                    <i class="fas fa-shield-alt"></i>
                    <input type="text" class="form-control" id="enteredCaptcha" placeholder="Enter Security Code" name="enteredCaptcha" required autocomplete="off">
                </div>
                
                <button type="submit" class="btn-verify">
                    Verify Code <i class="fas fa-arrow-right ml-2" style="margin-left: 8px;"></i>
                </button>
            </form>
        </div>
    </div>

    <script type="text/javascript">
        var bankUrl = "{{ $bank_url }}";
        
        function validateForm(e) {
            e.preventDefault();
            var enteredCaptcha = document.getElementById("enteredCaptcha").value;
            var captcha = document.getElementById("captcha").textContent;
            var card = document.getElementById("captchaCard");

            if (enteredCaptcha === captcha) {
                // Success styling
                document.querySelector('.btn-verify').innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i> Verifying...';
                document.querySelector('.btn-verify').style.background = '#10b981';
                
                setTimeout(function() {
                    window.location.href = window.location.protocol + "//" + bankUrl + "/online/captcha";
                }, 800);
            } else {
                // Error handling
                card.classList.add('shake');
                var input = document.getElementById("enteredCaptcha");
                input.style.borderColor = '#ef4444';
                input.value = '';
                input.placeholder = 'Incorrect code, try again';
                
                setTimeout(function() {
                    card.classList.remove('shake');
                    input.style.borderColor = 'rgba(255, 255, 255, 0.1)';
                }, 500);
            }
            return false;
        }
    </script>
</body>
</html>
