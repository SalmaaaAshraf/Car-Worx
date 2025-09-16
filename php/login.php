<?php
require "../vendor/autoload.php";
$z=new \App\subscribe();
$z->alertlogin();
$z->login();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | Car Worx</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <link rel="stylesheet" href="../assets/css/login.css">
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
        
        
        
        <button type="submit" name="logbtn" class="login-btn">Sign In</button>
        
        <div class="divider">or</div>
        
        <p class="signup-text">
            New to Car Worx? <a href="signUp.php" class="signup-link">Create an account</a>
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