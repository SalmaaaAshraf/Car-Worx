<?php
require "../vendor/autoload.php";
$y=new \App\database();
$y->connect();
$y->check();
$r=new \App\subscribe();
$r->brand();
$h = new \App\subscribe();

$h->logout();

// Car data
$carData = [
    "Toyota" => ["Corolla", "Camry", "RAV4", "Highlander", "Hilux", "Land Cruiser"],
    "Honda" => ["Civic", "Accord", "CR-V", "Pilot"],
    "Nissan" => ["Sentra", "Sunny", "Rogue", "Pathfinder", "Altima"],
    "Hyundai" => ["Elantra", "Sonata", "Tucson", "Santa Fe"],
    "Kia" => ["Cerato", "Sportage", "Soul", "Sorento", "Telluride"],
    "Ford" => ["Fiesta", "Focus", "Mustang", "Explorer", "Ranger", "Raptor"],
    "Chevrolet" => ["Spark", "Malibu", "Equinox", "Tahoe"],
    "Volkswagen" => ["Jetta", "Passat", "Tiguan", "Atlas"],
    "Mazda" => ["Mazda3", "Mazda6", "CX-5", "CX-9"],
    "Subaru" => ["Impreza", "Legacy", "Outback", "Forester"],
    "Mercedes-Benz" => ["A-Class", "C-Class", "E-Class", "S-Class", "G-Class"],
    "BMW" => ["3 Series", "5 Series", "X3", "X5"],
    "Audi" => ["A3", "A4", "Q5", "Q7"],
    "Lexus" => ["IS", "ES", "RX", "GX"],
    "Jaguar" => ["XE", "XF", "F-PACE", "I-PACE"],
    "Volvo" => ["S60", "XC40", "XC60", "XC90"],
    "Cadillac" => ["ATS", "CTS", "Escalade", "XT5"],
    "Genesis" => ["G70", "G80", "GV80"],
    "Porsche" => ["911", "Cayenne", "Macan", "Panamera"],
    "Acura" => ["ILX", "TLX", "RDX", "MDX"],
    "Ferrari" => ["488", "Roma", "F8", "SF90"],
    "Lamborghini" => ["Huracan", "Aventador", "Urus"],
    "McLaren" => ["570S", "720S", "Artura"],
    "Aston Martin" => ["Vantage", "DB11", "DBX"],
    "Bugatti" => ["Chiron", "Divo"],
    "Koenigsegg" => ["Jesko", "Regera"],
    "Pagani" => ["Huayra", "Zonda"],
    "Tesla" => ["Model S", "Model 3", "Model X", "Model Y"],
    "Rivian" => ["R1T", "R1S"],
    "Lucid" => ["Air", "Gravity"],
    "Polestar" => ["Polestar 2", "Polestar 3"],
    "BYD" => ["Han", "Tang"],
    "NIO" => ["ES6", "ET7"],
    "Jeep" => ["Wrangler", "Cherokee", "Grand Cherokee"],
    "Land Rover" => ["Defender", "Discovery", "Range Rover"],
    "GMC" => ["Sierra", "Yukon"],
    "Ram" => ["1500", "2500", "3500"]
];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_car_profile'])) {
    $brand = $_POST['car_brand'] ?? '';
    $model = $_POST['car_model'] ?? '';
    $year = $_POST['car_year'] ?? '';
    $color = $_POST['color'] ?? '';
    $licenseplate = $_POST['licenseplate'] ?? '';
    
    // Validate inputs
if (!empty($brand) && !empty($model) && !empty($year) && !empty($color) && !empty($licenseplate)) {
    // Store in session
    $_SESSION['selectedbrand'] = $brand;
    $_SESSION['selectedmodel'] = $model;
    $_SESSION['selectedyear'] = $year;
    $_SESSION['selectedcolor'] = $color;
    $_SESSION['selectedlicense'] = $licenseplate;

    // Check servicetype correctly
    if (isset($_GET['servicetype'])) {
        if ($_GET['servicetype'] === 'roadside') {
            header('Location: oils.php?servicetype=roadside');
            exit(); // Terminate script after redirect
        } elseif ($_GET['servicetype'] === 'carwash') {
            header('Location: oils.php?servicetype=carwash');
            exit(); // Terminate script after redirect
        }
    }

    $success_message = "Car profile saved successfully!";}
 else {
    $error_message = "Please fill in all fields";
}
}
// Get selected brand for model selection
$selectedBrand = $_POST['car_brand'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🚀 CAR WORX | Premium Car Setup</title>
  <link rel="stylesheet" href="../assets/css/customerselect.css">
 
  <link href="https://fonts.cdnfonts.com/css/audi-type" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="cyber-dashboard">
    <div class="holographic-panel">
      <div class="panel-header">
        <h1>Car Profile</h1>
      </div>
      
      <?php if (!empty($success_message)): ?>
        <div class="message success"><?php echo htmlspecialchars($success_message); ?></div>
      <?php endif; ?>
      
      <?php if (!empty($error_message)): ?>
        <div class="message error"><?php echo htmlspecialchars($error_message); ?></div>
      <?php endif; ?>
      
      <form method="post" action="">
        <div class="cyber-form-grid">
          <!-- Car Brand -->
          <div class="cyber-input-card">
            <label><i class="fas fa-tag"></i> CAR BRAND</label>
            <select id="carBrand" name="car_brand" required onchange="this.form.submit()">
              <option value="">Select brand</option>
              <?php foreach ($carData as $brand => $models): ?>
                <option value="<?php echo htmlspecialchars($brand); ?>" 
                  <?php echo ($selectedBrand === $brand) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($brand); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <!-- Car Model -->
          <div class="cyber-input-card">
            <label><i class="fas fa-car-side"></i> MODEL</label>
            <select id="carModel" name="car_model" required <?php echo empty($selectedBrand) ? 'disabled' : ''; ?>>
              <option value="">Select model</option>
              <?php if (!empty($selectedBrand) && isset($carData[$selectedBrand])): ?>
                <?php foreach ($carData[$selectedBrand] as $model): ?>
                  <option value="<?php echo htmlspecialchars($model); ?>"
                    <?php echo (($_POST['car_model'] ?? '') === $model ? 'selected' : ''); ?>>
                    <?php echo htmlspecialchars($model); ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          
          <!-- Year -->
          <div class="cyber-input-card">
            <label><i class="fas fa-calendar-alt"></i> YEAR</label>
            <input type="number" id="carYear" name="car_year" min="1990" max="<?php echo date('Y'); ?>" required 
                   placeholder="e.g. <?php echo date('Y'); ?>" value="<?php echo $_POST['car_year'] ?? ''; ?>">
          </div>
          
          <!-- Color -->
          <div class="cyber-input-card">
            <label><i class="fas fa-palette"></i> COLOR</label>
            <input type="text" id="carColor" name="color" required 
                   placeholder="e.g. Silver" value="<?php echo $_POST['color'] ?? ''; ?>">
          </div>
          
          <!-- License Plate -->
          <div class="cyber-input-card">
            <label><i class="fas fa-id-card"></i> LICENSE PLATE</label>
            <input type="text" id="carLicense" name="plate" required 
                   placeholder="e.g. ABC-1234" value="<?php echo $_POST['plate'] ?? ''; ?>">
          </div>
          
          
          
          <div class="activate-btn">
            <button type="submit" name="submit_car_profile" class="cyber-button">
              <i class="fas fa-save"></i> SAVE CAR PROFILE
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  
</body>
</html>