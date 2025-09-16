<?php

require "../vendor/autoload.php";
$z=new \App\subscribe();
$z->alertlogin();
$z->providerlogin();




if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$success_message = $_SESSION['success_message'] ?? '';
unset($_SESSION['success_message']);
?>
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$success_message = $_SESSION['success_message'] ?? '';
unset($_SESSION['success_message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | Car Worx</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <style>
        :root {
            --gold: #d4af37;
            --dark-gold: #a78b2f;
            --black: #000;
            --dark-gray: #1a1a1a;
            --light-gray: #9e9898;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Times New Roman', Times, serif;
        }
        
        body {
            background: var(--black);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(212, 175, 55, 0.1) 0%, rgba(0, 0, 0, 1) 90%),
                linear-gradient(to bottom, rgba(0,0,0,0.9), rgba(0,0,0,0.7));
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            max-width: 500px;
            padding: 40px;
            background: rgba(15, 15, 15, 0.8);
            border: 1px solid var(--gold);
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.3);
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.8s ease-out;
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
            z-index: -1;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        
        .login-title {
            color: var(--gold);
            font-size: 2rem;
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: 1px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .login-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }
        
        .success-message {
            color: #4CAF50;
            text-align: center;
            margin-bottom: 20px;
            padding: 10px;
            background: rgba(76, 175, 80, 0.1);
            border: 1px solid #4CAF50;
            border-radius: 4px;
            font-weight: bold;
        }
        
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }
        
        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gold);
            font-size: 18px;
        }
        
        .input-field {
            width: 100%;
            padding: 15px 15px 15px 45px;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: white;
            font-size: 16px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
        }
        
        .input-field::placeholder {
            color: var(--light-gray);
            transition: all 0.3s ease;
        }
        
        .input-field:focus::placeholder {
            transform: translateY(-15px);
            font-size: 12px;
            opacity: 0.7;
        }
        
        .password-container {
            position: relative;
            
        }
        
        .toggle-password {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--light-gray);
    cursor: pointer;
    transition: color 0.3s ease;
    background: transparent;
    border: none;
    font-size: 18px;
}
        
        .toggle-password:hover {
            color: var(--gold);
        }
        
        .forgot-pass {
            display: block;
            text-align: right;
            color: var(--light-gray);
            font-size: 14px;
            margin-bottom: 25px;
            transition: color 0.3s ease;
            text-decoration: none;
        }
        
        .forgot-pass:hover {
            color: var(--gold);
            text-decoration: underline;
        }
        
        .login-btn {
            width: 100%;
            padding: 15px;
            background:  var(--gold);
            color: black;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
        }
        
        .signup-text {
            text-align: center;
            color: var(--light-gray);
            font-size: 15px;
        }
        
        .signup-link {
            color: var(--gold);
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
            border-bottom: 1px dotted var(--gold);
            padding-bottom: 2px;
        }
        
        .signup-link:hover {
            color: white;
            border-bottom-color: white;
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
            color: var(--light-gray);
            font-size: 14px;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .divider::before {
            margin-right: 15px;
        }
        
        .divider::after {
            margin-left: 15px;
        }
        
        @media (max-width: 576px) {
            .login-container {
                padding: 30px 20px;
            }
            
            .login-title {
                font-size: 1.5rem;
            }
            
            .input-field {
                padding: 12px 12px 12px 40px;
            }
        }
    </style>
</head>
<body>
    <form method="post" class="login-container">
        <?php if (!empty($success_message)): ?>
            <div class="success-message"><?= htmlspecialchars($success_message) ?></div>
        <?php endif; ?>
        
        <h1 class="login-title">Welcome to CΛR WORX</h1>
        
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="mail" class="input-field" placeholder="Enter your email" required>
        </div>
        
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <div class="password-container">
                <input type="password" name="pass" id="password" class="input-field" placeholder="Enter your password" required>
                <button type="button" class="toggle-password">
                    <i class="fas fa-eye-slash"></i>
                </button>
            </div>
        </div>
        
        <a href="#" class="forgot-pass">Forgot password?</a>
        
        <button type="submit" name="logbtn" class="login-btn">Sign In</button>
        
        <div class="divider">or</div>
        
        <p class="signup-text">
            New to Car Worx? <a href="signup.php" class="signup-link">Create an account</a>
        </p>
    </form>

    <script>
        document.querySelector('.toggle-password').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordField.type === "password") {
                passwordField.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                passwordField.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        });
        
       
        document.querySelectorAll('.input-field').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('i').style.color = '#d4af37';
                this.style.paddingLeft = '50px';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.querySelector('i').style.color = '#d4af37';
                if (!this.value) this.style.paddingLeft = '45px';
            });
        });
    </script>
</body>
</html>