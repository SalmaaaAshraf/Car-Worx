<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Worx - Luxury Auto Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --gold: #d4af37;
            --black: #000;
            --dark-gray: #1a1a1a;
            --light-gray: #9e9898;
            --gold-light: #f1d27e;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Times New Roman', Times, serif;
        }

        body {
            scroll-behavior: smooth;
            background: var(--black);
            color: white;
            background-image: radial-gradient(circle at 10% 20%, rgba(212, 175, 55, 0.1) 0%, rgba(0, 0, 0, 1) 90%);
        }

        .section {
            height: 100vh;
            width: 100%;
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 1s ease-out, transform 1s ease-out;
        }

        .section.visible {
            opacity: 1 !important;
            transform: translateY(0);
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        #welcome {
            background: var(--black);
            display: flex;
            align-items: center;
            position: relative;
        }

        .header-logo {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .header-logo img {
            height: 60px;
        }

        .header-logo span {
            font-size: 24px;
            font-weight: bold;
            color: var(--gold);
        }

        .overlay {
            display: flex;
            justify-content: space-between;
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 20px;
            animation: fadeIn 1s ease-in-out;
        }

        .content {
            margin-left: 60px;
            width: 50%;
        }

        .slogan {
            font-family: 'Times New Roman', Times, serif;
            font-weight: bold;
            font-size: 40px;
            margin-left: 30px;
            margin-top: 120px;
            color: var(--gold);
            animation: fadeIn 1s ease-in-out;
        }

        .brief {
            font-family: 'Times New Roman', Times, serif;
            color: var(--light-gray);
            font-size: 20px;
            margin-left: 30px;
            margin-top: 70px;
            animation: fadeIn 1s ease-in-out;
        }

        .car-trans {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            max-width: 450px;
        }

        .porsche {
            margin-top: 180px;
            margin-right: 0px;
            width: 100%;
            max-width: 450px;
            height: auto;
            opacity: 0;
            transition: opacity 1s ease-out, transform 1s ease-out;
        }

        #welcome.visible .porsche {
            opacity: 1;
            transform: translateX(10%);
            animation: slideInFromRight 1.5s ease-out;
        }

        @keyframes slideInFromRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(10%); opacity: 1; }
        }

        #features {
            background: var(--black);
            position: relative;
        }

        .key-features {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100vh;
            text-align: center;
            padding: 0 5vw;
            animation: fadeIn 1s ease-in-out;
            margin-top: 0;
            padding-top: 100px;
        }

        .features-title {
            text-align: center;
            font-size: 2rem;
            font-family: 'Times New Roman', Times, serif;
            font-weight: bold;
            color: var(--gold);
            margin-bottom: 15px;
            text-decoration: underline;
        }

        .sub-feature-title {
            color: var(--light-gray);
            text-align: center;
            font-size: 1.25rem;
            font-family: 'Times New Roman', Times, serif;
            max-width: 70%;
            line-height: 1.5;
            margin-bottom: 0px;
        }

        .features-grid {
            display: grid;
            gap: 20px;
            justify-content: center;
            margin-top: 30px;
            grid-template-columns: repeat(4, 1fr);
            max-width: 90%;
            margin: auto;
        }

        @media (max-width: 992px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
                padding-top: 50px;
            }
        }

        @media (max-width: 600px) {
            .features-grid {
                grid-template-columns: 1fr;
                padding-top: 50px;
            }
        }

        .feature-card {
            background: rgba(20, 20, 20, 0.8);
            color: var(--light-gray);
            font-size: 13px;
            padding: 20px;
            font-family: 'Times New Roman', Times, serif;
            border-radius: 10px;
            width: 210px;
            text-align: center;
            transition: all 0.3s ease-in-out;
            border: 1px solid var(--gold);
        }

        .feature-card h2 {
            color: var(--gold);
            font-size: 1.1rem;
        }

        .feature-card:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
            background: rgba(212, 175, 55, 0.1);
        }

        #get-started {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 50px;
            background: var(--black);
        }

        #get-started .content {
            margin-top: 45px;
            width: 70%;
            margin-left: 60px;
            position: relative;
        }

        .car5 {
            position: absolute;
            top: -120px;
            right: 130px;
            width: 100%;
            max-width: 550px;
            height: auto;
            opacity: 0;
            transform: translateX(100%);
            transition: opacity 1.5s ease-out, transform 1.5s ease-out;
        }

        #get-started.visible .car5 {
            opacity: 1;
            transform: translateX(0);
        }

        .buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            align-items: center;
            padding-top: 30px;
            padding-bottom: 30px;
            flex-wrap: wrap;
        }

        .log-in,
        .sign-up,
        .service-provider {
            text-decoration: none;
            padding: 14px 30px;
            background: var(--gold);
            color: var(--black);
            font-size: 20px;
            font-weight: bold;
            border-radius: 10px;
            border: 2px none;
            transition: all 0.3s ease-in-out;
            width: 100%;
            max-width: 250px;
            gap: 20px;
            margin-top: 30px;
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 1s ease-out, transform 1s ease-out;
        }

        .log-in:hover,
        .sign-up:hover,
        .service-provider:hover {
            background: var(--gold-light);
            transform: translateY(-3px);
        }

        #get-started.visible .sign-up  {
            opacity: 1;
            transform: translateX(0);
            animation: slideInFromLeft 1.5s ease-out;
        }

        #get-started.visible .log-in {
            opacity: 1;
            transform: translateX(0);
            animation: fadeIn 1.5s ease-out;
        }

        #get-started.visible .service-provider {
            opacity: 1;
            transform: translateX(0);
            animation: slideInFromRight 1.5s ease-out;
        }

        @keyframes slideInFromLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .links {
            color: var(--light-gray);
            margin-top: 20px;
        }

        .links a {
            color: var(--light-gray);
            text-decoration: none;
            font-size: 18px;
            margin-top: 30px;
            animation: fadeIn 1s ease-in-out;
            transition: color 0.3s;
        }

        .links a:hover {
            color: var(--gold);
        }

        @media (max-width: 1200px) {
            .overlay {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .content {
                width: 100%;
                margin-left: 0;
                margin-top: 50px;
                text-align: center;
            }

            .slogan, .brief {
                margin-left: 0;
                text-align: center;
            }

            .car5 {
                position: static;
                margin-top: 30px;
                max-width: 400px;
            }

            #get-started .content {
                width: 100%;
                margin-left: 0;
            }
        }

        @media (max-width: 768px) {
            .slogan {
                font-size: 32px;
                margin-top: 80px;
            }

            .brief {
                font-size: 18px;
                margin-top: 30px;
            }

            .buttons {
                flex-direction: column;
            }

            .car5 {
                max-width: 300px;
            }
            
            .header-logo {
                top: 15px;
                left: 15px;
            }
            
            .header-logo img {
                height: 30px;
            }
            
            .header-logo span {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
  
    <section id="welcome" class="section">
        <div class="header-logo">
            <img src="logogold.png" alt="Car Worx Logo">
            <span>CΛR WORX</span>
        </div>
        <div class="overlay">
            <div class="content">
                <p class="slogan">From Fuel to Fixes <i class="fas fa-wrench"></i><br><span>We've Got You Covered!</span></p>
                <p class="brief">Luxury, precision, and convenience all in one place.<br>
                    <strong>Car Worx</strong> ensures your vehicle gets top-tier service,<br>
                    from instant diagnostics to seamless maintenance.<br>
                    Drive with confidence, knowing your car is in expert hands.</p>
            </div>
            <div class="car-trans">
                <img class="porsche" src="carr2.jpeg">
            </div>
        </div>
    </section>

    <section id="features" class="section">
        <div class="key-features">
            <p class="features-title">Key Features</p>
            <p class="sub-feature-title">We are all about our client's comfort and safety.<br> Explore the features that make us the ultimate solution for car owners.</p>
            <div class="features-grid">
                <div class="feature-card">
                    <h2><i class="fas fa-user"></i> User Dashboard</h2>
                </div>
                <div class="feature-card">
                    <h2><i class="fas fa-tools"></i> Maintenance & Repairs</h2>
                </div>
                <div class="feature-card">
                    <h2><i class="fas fa-gas-pump"></i> Fuel Delivery</h2>
                </div>
                <div class="feature-card">
                    <h2><i class="fas fa-car"></i> On-Demand Car Wash</h2>
                </div>
                <div class="feature-card">
                    <h2><i class="fas fa-road"></i> Roadside Assistance</h2>
                </div>
                <div class="feature-card">
                    <h2><i class="fas fa-shopping-cart"></i> Car Parts Shop</h2>
                </div>
                <div class="feature-card">
                    <h2><i class="fas fa-book"></i> Educational Tools</h2>
                </div>
                <div class="feature-card">
                    <h2><i class="fas fa-crown"></i> Customized car alerts</h2>
                </div>
            </div>
        </div>
    </section>

    <section id="get-started" class="section">
        <div class="content">
            <img class="car5" src="car2.png">
            <p class="slogan">Drive the Future with Confidence</p>
            <p class="brief">Join Car Worx for premium car care at your fingertips.<br>
                Sign up today and elevate your driving experience.</p>
            
            <div class="buttons">
                <a class="sign-up" href="signUp.php" class="btn"><i class="fas fa-user-plus"></i> Sign Up</a>
                <a class="log-in" href="login.php" class="btn"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a class="service-provider" href="login2.php" class="btn"><i class="fas fa-tools"></i> Provider Login</a>
            </div>
            
            <div class="links">
                <a href="about.html"><i class="fas fa-info-circle"></i> About Us</a> &#124;
                <a href="terms.html"><i class="fas fa-file-contract"></i> Terms</a> &#124;
                <a href="privacy.html"><i class="fas fa-lock"></i> Privacy</a>
            </div>
        </div>
    </section>

    <script>
        const sections = document.querySelectorAll('.section');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });
        
        sections.forEach(section => {
            observer.observe(section);
        });
    </script>
</body>
</html>