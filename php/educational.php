<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Worx - Beginner Driver Education</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Times New Roman', Times, serif;
        }

        body {
            background-color: black;
            color: #e0e0e0;
            line-height: 1.6;
            padding-top: 45px ;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* Header Styles */
        .page-header {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        .page-header h1 {
            color: #d4af37;
            font-size: 2.8rem;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .page-header p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            color: #aaa;
        }

        .page-header::after {
            content: "";
            display: block;
            width: 150px;
            height: 3px;
            background: linear-gradient(90deg, #d4af37, transparent);
            margin: 20px auto;
        }

        /* Tip Card Styles */
        .tip-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }

        .tip-card {
            background: rgba(32, 32, 32, 0.8);
            border-radius: 10px;
            padding: 30px;
            border-left: 4px solid #d4af37;
            transition: transform 0.3s ease;
        }

        .tip-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .tip-category {
            color: #d4af37;
            font-size: 1.1rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .tip-category::before {
            content: "•";
            margin-right: 10px;
            font-size: 2rem;
            line-height: 1;
        }

        .tip-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #fff;
        }

        .tip-content {
            margin-bottom: 20px;
            color: #ccc;
        }

        .tip-details {
            color: #888;
            font-size: 0.9rem;
            border-top: 1px dashed #444;
            padding-top: 15px;
        }

        /* Visual Elements */
        .icon {
            color: #d4af37;
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2.2rem;
            }
            
            .tip-grid {
                grid-template-columns: 1fr;
            }
            
            .tip-card {
                padding: 20px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/hom2nav.php') ?>
   <div id="navbar"></div>
    <div class="container">
        <header class="page-header">
            <h1><i class="fas fa-car-side icon"></i>Beginner Driver's Guide</h1>
            <p>25 essential tips to build confidence and safety on the road</p>
        </header>

        <div class="tip-grid">
            <!-- Basic Controls -->
            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-cogs icon"></i>Basic Controls</div>
                <h3>Proper Seating Position</h3>
                <p class="tip-content">Adjust seat so you can fully press pedals with slight knee bend (120° angle). Steering wheel should be at chest height with arms slightly bent.</p>
                <div class="tip-details">
                    <span><i class="fas fa-user icon"></i>Fundamental Setup</span>
                </div>
            </div>

            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-hands icon"></i>Basic Controls</div>
                <h3>Steering Hand Position</h3>
                <p class="tip-content">Use "9 and 3 o'clock" position (not 10 and 2) for better airbag safety and control. Thumbs should rest on the wheel, not wrapped around it.</p>
                <div class="tip-details">
                    <span><i class="fas fa-shield-alt icon"></i>Safety First</span>
                </div>
            </div>

            <!-- Mirror Setup -->
            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-mirror icon"></i>Visibility</div>
                <h3>Mirror Adjustment</h3>
                <p class="tip-content">Side mirrors should barely show your car. When a car passes you, it should move from rearview to side mirror to peripheral vision without blind spots.</p>
                <div class="tip-details">
                    <span><i class="fas fa-eye icon"></i>Blind Spot Elimination</span>
                </div>
            </div>

            <!-- Driving Techniques -->
            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-road icon"></i>Technique</div>
                <h3>The 3-Second Rule</h3>
                <p class="tip-content">Pick a stationary object ahead. When the car in front passes it, count "one-Mississippi, two-Mississippi, three-Mississippi." If you pass it before finishing, you're too close.</p>
                <div class="tip-details">
                    <span><i class="fas fa-ruler icon"></i>Following Distance</span>
                </div>
            </div>

            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-traffic-light icon"></i>Technique</div>
                <h3>Braking Smoothly</h3>
                <p class="tip-content">Apply steady pressure, don't pump brakes (unless on ice in a non-ABS car). Ease off the brake pedal just before stopping to avoid jerking.</p>
                <div class="tip-details">
                    <span><i class="fas fa-stop-circle icon"></i>Smooth Stops</span>
                </div>
            </div>

            <!-- Safety -->
            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-exclamation-triangle icon"></i>Safety</div>
                <h3>Scanning the Road</h3>
                <p class="tip-content">Look 12-15 seconds ahead (about 1 block in city, 1/4 mile on highway). Continuously scan mirrors every 5-8 seconds to maintain awareness.</p>
                <div class="tip-details">
                    <span><i class="fas fa-binoculars icon"></i>Situational Awareness</span>
                </div>
            </div>

            <!-- Night Driving -->
            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-moon icon"></i>Night Driving</div>
                <h3>Headlight Etiquette</h3>
                <p class="tip-content">Dim high beams when within 500 feet of oncoming traffic. If blinded by oncoming lights, focus on the right edge of the road to maintain lane position.</p>
                <div class="tip-details">
                    <span><i class="fas fa-lightbulb icon"></i>Visibility</span>
                </div>
            </div>

            <!-- Weather -->
            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-cloud-rain icon"></i>Weather</div>
                <h3>Wet Road Safety</h3>
                <p class="tip-content">First 30 minutes of rain are most dangerous - oil rises creating slick surfaces. Increase following distance to 4+ seconds and avoid sudden movements.</p>
                <div class="tip-details">
                    <span><i class="fas fa-umbrella icon"></i>Rain Driving</span>
                </div>
            </div>

            <!-- Maintenance -->
            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-car-battery icon"></i>Maintenance</div>
                <h3>Battery Care</h3>
                <p class="tip-content">Clean corrosion from terminals with baking soda/water mix. Most batteries last 3-5 years - replace before winter if older than 3 years.</p>
                <div class="tip-details">
                    <span><i class="fas fa-bolt icon"></i>Electrical System</span>
                </div>
            </div>

            <!-- More Tips Continue... -->
            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-tire icon"></i>Maintenance</div>
                <h3>Tire Pressure</h3>
                <p class="tip-content">Check monthly when tires are cold. Use the PSI listed on driver's door jamb (not tire sidewall). Underinflated tires wear faster and reduce fuel economy.</p>
                <div class="tip-details">
                    <span><i class="fas fa-tachometer-alt icon"></i>Monthly Check</span>
                </div>
            </div>

            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-gas-pump icon"></i>Efficiency</div>
                <h3>Fuel Saving Habits</h3>
                <p class="tip-content">Accelerate smoothly to 45-50 mph quickly, then maintain speed. Use cruise control on highways. Avoid idling beyond 30 seconds.</p>
                <div class="tip-details">
                    <span><i class="fas fa-dollar-sign icon"></i>Saves 15%+ Fuel</span>
                </div>
            </div>

            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-car-crash icon"></i>Safety</div>
                <h3>Accident Procedure</h3>
                <p class="tip-content">1) Move to safety 2) Check for injuries 3) Call 911 4) Exchange info 5) Document scene 6) Notify insurance. Never admit fault at the scene.</p>
                <div class="tip-details">
                    <span><i class="fas fa-ambulance icon"></i>Emergency</span>
                </div>
            </div>

            <!-- Additional tips would continue here... -->
            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-parking icon"></i>Skills</div>
                <h3>Parallel Parking</h3>
                <p class="tip-content">Pull alongside the car ahead, reverse at 45° until your rear seat aligns with their bumper, then turn wheel sharply to straighten out. Practice with cones first.</p>
                <div class="tip-details">
                    <span><i class="fas fa-car-side icon"></i>Urban Driving</span>
                </div>
            </div>

            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-snowflake icon"></i>Winter</div>
                <h3>Cold Weather Starting</h3>
                <p class="tip-content">Modern cars need only 30 seconds to warm up - driving gently warms them faster. Don't rev a cold engine. Use winter-grade oil in cold climates.</p>
                <div class="tip-details">
                    <span><i class="fas fa-temperature-low icon"></i>Seasonal Tip</span>
                </div>
            </div>

            <div class="tip-card">
                <div class="tip-category"><i class="fas fa-baby-carriage icon"></i>Safety</div>
                <h3>Child Safety Seats</h3>
                <p class="tip-content">Rear-facing until at least age 2. Check for proper installation - seat shouldn't move more than 1 inch side-to-side. Never put rear-facing seats in front with airbags.</p>
                <div class="tip-details">
                    <span><i class="fas fa-child icon"></i>Passenger Safety</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>