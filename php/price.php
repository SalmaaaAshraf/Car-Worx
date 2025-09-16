<?php
require '../vendor/autoload.php';
$y=new \App\database();
$y->connect();
$y->check();
$e=new \App\subscribe();
$e->auth();
$z=new \App\provider();
$z->price();



if (isset($_SESSION['alert_message'])) {
    echo 'Some services were already inserted before .';
    unset($_SESSION['alert_message']); 
}







$carBrands = [
    "Toyota", "Honda", "Nissan", "Hyundai", "Kia", "Ford", 
    "Chevrolet", "Volkswagen", "Mazda", "Subaru", "Mercedes-Benz",
    "BMW", "Audi", "Lexus", "Jaguar", "Volvo", "Cadillac", "Genesis",
    "Porsche", "Acura", "Ferrari", "Lamborghini", "McLaren", "Aston Martin",
    "Bugatti", "Koenigsegg", "Pagani", "Tesla", "Rivian", "Lucid",
    "Polestar", "BYD", "NIO", "Jeep", "Land Rover", "GMC", "Ram"
];

$carModels = [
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
  "Mercedes-Benz" => ["A-Class", "C-Class", "E-Class", "S-Class"],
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

$services = [
    "Oil Change" => ["Engine Oil", "Filter Change", "Air Filter"],
    "Fluids" => ["Brake Fluid", "Coolant", "Transmission Fluid", "Brake Disc Replacement"],
    "Tire Service" => ["Tire Replacement", "Tire Pressure", "Tire Rotation", "Wheel Alignment"],
    "Electrical" => ["Motor Repairs", "Lighting Fixes", "Battery Replacement"],
    "Climate" => ["AC Services"],
    "Maintenance" => ["10K", "20K", "30K", "50K"],
    "Road Side Assistance" => ["Flat Tire Change", "Towing", "Lockout Assistance", "Jump-Start"],
    "Car Wash" => ["Basic Wash", "premium Wash", "Ultimate Wash"]
    

];



?>

<!DOCTYPE html>
<html>
<head>
    <title>Service Pricing | Car Worx</title>
    <link rel="stylesheet" href="../assets/css/pricing.css">
 
    
</head>
<body>
<?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/providernav.php') ?>
    <div class="container">
        <h1>Service Pricing Setup</h1>
        
        <form method="POST" class="selection-form">
            <div class="form-group">
                <label for="brand-select">Select Car Brand</label>
                <select id="brand-select" name="brand" required onchange="this.form.submit()">
                    <option value="">-- Select Brand --</option>
                    <?php foreach($carBrands as $brand): ?>
                        <option value="<?= htmlspecialchars($brand) ?>" <?= ($_SESSION['brand'] ?? '') === $brand ? 'selected' : '' ?>>
                            <?= htmlspecialchars($brand) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <?php if(!empty($_SESSION['brand'])): ?>
            <div class="form-group">
                <label for="model-select">Select Car Model</label>
                <select id="model-select" name="model" required onchange="this.form.submit()">
                    <option value="">-- Select Model --</option>
                    <?php if(isset($carModels[$_SESSION['brand']])): ?>
                        <?php foreach($carModels[$_SESSION['brand']] as $model): ?>
                            <option value="<?= htmlspecialchars($model) ?>" <?= ($_SESSION['model'] ?? '') === $model ? 'selected' : '' ?>>
                                <?= htmlspecialchars($model) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <?php endif; ?>
            
            <?php if(!empty($_SESSION['brand']) && !empty($_SESSION['model'])): ?>
                <div class="services-container">
                    <?php foreach($services as $service => $items): ?>
                    <div class="service-card">
                        <h3 class="service-title"><?= htmlspecialchars($service) ?></h3>
                        <?php foreach($items as $item): ?>
                        <div class="service-item">
                            <label><?= htmlspecialchars($item) ?></label>
                            <div class="price-input">
                                <span>EGP</span>
                                <input type="number" name="prices[<?= htmlspecialchars($service) ?>][<?= htmlspecialchars($item) ?>]" 
                                       value="<?= htmlspecialchars($_SESSION['prices'][$service][$item] ?? '') ?>" 
                                       placeholder="Enter price"  >
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <button type="submit" class="submit-btn">Save All Prices</button>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>