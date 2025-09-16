<?php 
require "../vendor/autoload.php";
$y = new \App\database();
$y->connect();
$y->check();
$e = new \App\subscribe();
$e->signup();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sign Up | Car Worx</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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
        
        .signup-container {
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
        
        .signup-container::before {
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
        
        .header-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
        }
        
        .logogold {
            width: 90px;
            height: auto;
            transition: all 0.3s ease;
        }
        
        .logogold:hover {
            transform: scale(1.1);
            filter: drop-shadow(0 0 8px rgba(212, 175, 55, 0.6));
        }
        
        .signup-title {
            color: var(--gold);
            font-size: 2rem;
            letter-spacing: 1px;
            margin: 0;
            padding: 0;
        }
        
        .name-group {
            display: flex;
            gap: 15px;
            margin-bottom: 5px;
        }
        
        .input-group {
            position: relative;
            margin-bottom: 25px;
            flex: 1;
        }
        
        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gold);
            font-size: 18px;
            transition: all 0.3s ease;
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
            padding-left: 50px;
        }
        
        .input-field:focus + i {
            left: 20px;
            color: var(--dark-gold);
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
            background: transparent;
            border: none;
            font-size: 18px;
            transition: color 0.3s ease;
        }
        
        .toggle-password:hover {
            color: var(--gold);
        }
        
        .role-selection {
            margin: 25px 0;
            text-align: center;
        }
        
        .role-title {
            color: var(--gold);
            margin-bottom: 15px;
            font-size: 1rem;
        }
        
        .role-options {
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        
        .role-option {
            position: relative;
            padding: 10px 20px;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1;
        }
        
        .role-option.selected {
            background: var(--gold);
            color: black;
            font-weight: bold;
        }
        
        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .terms-checkbox {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            font-size: 14px;
        }
        
        .terms-checkbox input {
            margin-right: 10px;
            accent-color: var(--gold);
        }
        
        .terms-link {
            color: var(--gold);
            text-decoration: underline;
            cursor: pointer;
            transition: all 0.3s;
            margin-left: 5px;
            background: none;
            border: none;
            padding: 0;
            font: inherit;
        }
        
        .terms-link:hover {
            color: var(--dark-gold);
        }
        
        .signup-btn {
            width: 100%;
            padding: 15px;
            background: var(--gold);
            color: black;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 25px;
            text-transform: uppercase;
        }
        
        .signup-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
        }
        
        .login-text {
            text-align: center;
            color: var(--light-gray);
            font-size: 15px;
        }
        
        .login-link {
            color: var(--gold);
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }
        
        .modal-content {
            background: rgba(15, 15, 15, 0.95);
            border: 1px solid var(--gold);
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            padding: 30px;
            position: relative;
        }
        
        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            color: var(--gold);
            font-size: 24px;
            cursor: pointer;
            transition: all 0.3s;
            background: transparent;
            border: none;
        }
        
        .close-modal:hover {
            transform: rotate(90deg);
        }
        
        .modal-terms-content h3 {
            color: var(--gold);
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--dark-gray);
            padding-bottom: 10px;
        }
        
        .modal-terms-content ol {
            padding-left: 20px;
        }
        
        .modal-terms-content li {
            margin-bottom: 10px;
            line-height: 1.6;
        }
        
        #password-rules {
            background: #000000;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            border-left: 3px solid var(--gold);
            display: none;
        }
        
        #password-rules ul {
            list-style: none;
            padding-left: 5px;
        }
        
        #password-rules li {
            margin-bottom: 5px;
            font-size: 13px;
        }
        
        #password-rules li.valid {
            color: #4CAF50;
        }
        
        @media (max-width: 576px) {
            .signup-container {
                padding: 30px 20px;
            }
            
            .header-container {
                flex-direction: column;
                gap: 10px;
            }
            
            .name-group, .role-options {
                flex-direction: column;
            }
            
            .signup-title {
                font-size: 1.8rem;
            }
            
            .modal-content {
                padding: 20px 15px;
            }
        }

        .input-group i.fa-lock {
            position: absolute;
            left: 15px;
            top: 25px;
            z-index: 2;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <form class="signup-container" id="signup-form" method="post">
        <input type="hidden" name="role" id="roleInput" value="user">
        
        <div class="header-container">
            <img class="logogold" src="logogold.png" alt="Car Worx">
            <h1 class="signup-title">JOIN CΛR WORX</h1>
        </div>
        
        <div class="name-group">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="firstName" class="input-field" placeholder="First name" required>
            </div>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="lastName" class="input-field" placeholder="Last name" required>
            </div>
        </div>
        
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" id="email" class="input-field" placeholder="Email address" required>
        </div>
        
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <div class="password-container">
                <input type="password" name="password" id="password" class="input-field" placeholder="Create password" onfocus="showCriteria()" required>
                <button type="button" onclick="togglePasswordVisibility('password')" class="toggle-password">
                    <i class="fas fa-eye-slash"></i>
                </button>
            </div>
        </div>
        <div id="password-rules">
            <p>Password must contain:</p>
            <ul>
                <li id="rule-uppercase">▫️ 1 uppercase letter</li>
                <li id="rule-lowercase">▫️ 1 lowercase letter</li>
                <li id="rule-number">▫️ 1 number</li>
                <li id="rule-special">▫️ 1 special character (@#$%&*!)</li>
                <li id="rule-length">▫️ 8-12 characters long</li>
            </ul>
        </div>
        
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <div class="password-container">
                <input type="password" name="confirmPassword" id="confirm-password" class="input-field" placeholder="Confirm password" required>
                <button type="button" onclick="togglePasswordVisibility('confirm-password')" class="toggle-password">
                    <i class="fas fa-eye-slash"></i>
                </button>
            </div>
        </div>
        
        <div class="input-group">
            <i class="fas fa-phone"></i>
            <input type="tel" name="phone" class="input-field" placeholder="Phone number (11 digits)" pattern="[0-9]{11}" maxlength="11" required>
        </div>
        
        <div class="role-selection">
            <p class="role-title">I'm signing up as a:</p>
            <div class="role-options">
                <label class="role-option selected">
                    <input type="radio" name="role" value="user" checked onchange="setRole('user')">
                    Vehicle Owner
                </label>
                <label class="role-option">
                    <input type="radio" name="role" value="provider" onchange="setRole('provider')">
                    Service Provider
                </label>
            </div>
        </div>
        
        <div class="terms-checkbox">
            <input type="checkbox" id="terms" name="terms" required>
            <label for="terms">I agree to the 
                <button type="button" onclick="showTerms()" class="terms-link">Terms and Conditions</button>
            </label>
        </div>
        
        <button type="submit" class="signup-btn" name="signbtn">Create Account</button>
        
        <p class="login-text">
           Already have an  <a href="login.php" class="login-link">User account? </a>
        </p>
          <p class="login-text">
          Already have an <a href="login2.php" class="login-link">provider account?</a>
        </p>
    </form>
 
    <div class="modal" id="termsModal">
        <div class="modal-content">
            <button type="button" onclick="hideTerms()" class="close-modal">&times;</button>
            <div class="modal-terms-content" id="modalTermsContent">
                <h3>VEHICLE OWNER TERMS AND CONDITIONS</h3>
                <ol>
                    <li><strong>Accurate Information:</strong> You must provide complete and accurate information about your vehicle.</li>
                    <li><strong>Payment Terms:</strong> All payments are processed securely.</li>
                    <li><strong>Cancellation Policy:</strong> 24 hours notice required for cancellations.</li>
                    <li><strong>Vehicle Access:</strong> Ensure your vehicle is accessible for services.</li>
                    <li><strong>Feedback:</strong> You may be asked to provide service feedback.</li>
                </ol>
            </div>
            <button type="button" onclick="hideTerms()" class="signup-btn">Close</button>
        </div>
    </div>

    <script>
        // Terms content for both roles
        const termsContent = {
            user: `
                <h3>VEHICLE OWNER TERMS AND CONDITIONS</h3>
                <ol>
                    <li><strong>Accurate Information:</strong> You must provide complete and accurate information about your vehicle.</li>
                    <li><strong>Payment Terms:</strong> All payments are processed securely.</li>
                    <li><strong>Cancellation Policy:</strong> 24 hours notice required for cancellations.</li>
                    <li><strong>Vehicle Access:</strong> Ensure your vehicle is accessible for services.</li>
                    <li><strong>Feedback:</strong> You may be asked to provide service feedback.</li>
                </ol>
            `,
            provider: `
                <h3>SERVICE PROVIDER TERMS AND CONDITIONS</h3>
                <ol>
                    <li><strong>Qualifications:</strong> Maintain all required licenses and certifications.</li>
                    <li><strong>Commission:</strong> 15% commission on all services.</li>
                    <li><strong>Appointments:</strong> Honor all confirmed appointments.</li>
                    <li><strong>Insurance:</strong> Maintain valid liability insurance.</li>
                    <li><strong>Equipment:</strong> Provide all necessary tools.</li>
                </ol>
            `
        };

        // Set user role and update terms
        function setRole(role) {
            document.getElementById('roleInput').value = role;
            
            // Update radio button styles
            document.querySelectorAll('.role-option').forEach(option => {
                option.classList.remove('selected');
                if (option.querySelector('input').value === role) {
                    option.classList.add('selected');
                }
            });
        }

        // Toggle password visibility
        function togglePasswordVisibility(field) {
            const input = document.getElementById(field === 'password' ? 'password' : 'confirm-password');
            const icon = document.querySelector(`button[onclick="togglePasswordVisibility('${field}')"] i`);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        // Show terms modal with role-specific content
        function showTerms() {
            const role = document.getElementById('roleInput').value;
            document.getElementById('modalTermsContent').innerHTML = termsContent[role];
            document.getElementById('termsModal').style.display = 'flex';
        }

        // Hide terms modal
        function hideTerms() {
            document.getElementById('termsModal').style.display = 'none';
        }
        
        function showCriteria() {
            document.getElementById("password-rules").style.display = "block";
        }
    </script>
</body>
</html>