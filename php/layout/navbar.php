<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Worx</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(32, 32, 32, 0.9);
            display: flex;
            justify-content: space-between;
            border-radius: 30px;
            margin-top: 10px;
            align-items: center;
            padding: 0px 50px;
            height: 57px;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logogold {
            width: 80px;
            height: auto;
            padding: 0px;
        }

        .logo {
            font-weight: bold;
            font-family: 'Times New Roman', Times, serif;
            color: #d4af37;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        .nav-links li {
            display: inline;
        }

        .nav-links a {
            text-decoration: none;
            color: #d4af37;
            font-size: 18px;
            font-weight: 500;
            transition: 0.3s ease;
            font-family: 'Times New Roman', Times, serif;
            cursor: pointer;
        }

        .nav-links a:hover {
            text-decoration: underline;
            color: white;
        }
 

        .hamburger {
            display: none;
            font-size: 30px;
            cursor: pointer;
            color: white;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 60px;
                left: 0;
                width: 100%;
                background: black;
                padding: 20px;
                text-align: center;
            }

            .nav-links.show {
                display: flex;
            }

            .hamburger {
                display: block;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="brand">
            <img class="logogold" src="logogold.png" alt="logo">
            <span class="logo">CΛr Worx</span>
        </div>
        <ul class="nav-links">
            <li><a class="active" href="orderss2.php">View pending Orders</a></li>
            <li><a href="confirmorders.php">View confirmed Orders</a></li>
            <li><a href="history.php"> History orders</a></li>
            <li><a href="cancelled.php"> cancelled orders</a></li>
             <li><a href="carshopyview.php"> carshop orders</a></li>
             <li><a href="roadview.php"> Roadside orders</a></li>

            <li><a href="prov_profile.php">Profile</a></li>
          
        </ul>
        <div class="hamburger">☰</div>
    </nav>
 
</body>
</html>