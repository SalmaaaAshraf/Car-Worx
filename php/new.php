<?php
require "../vendor/autoload.php";
$y = new \App\database();
$y->connect();
$y->check();
$h = new \App\subscribe();
$h->custauth();
$h->logout();


// Car data for dropdowns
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

// Process car selection if submitted
$selectedBrand = $_POST['car_brand'] ?? '';
$selectedModel = $_POST['car_model'] ?? '';
$priceSort = $_POST['priceSort'] ?? '';
$selectedService = $_GET['servicetype'] ?? '';
$selectedname = $_GET['servicename'] ?? '';
$selectedLocation = $_POST['location'] ?? '';

// Get services with provider information
$sql = "SELECT 
            price, 
            service_name,
            storename,
            buisenesstype,
            workhoursstart,
            workhoursend,
            centerphone,
            serviceprovider.city,
            locationdetails,
            carbrand,
            carmodel,
            service_type,
            services.sid,
            services.provider_id
        FROM services 
        INNER JOIN serviceprovider ON services.provider_id = serviceprovider.mem_id 
        INNER JOIN providerservices ON services.sid = providerservices.sid AND services.provider_id = providerservices.mem_id";

// Add conditions based on filters
$whereConditions = [];

// Service type filter
if (!empty($selectedService)) {
    switch ($selectedService) {
        case 'tireservices':
            $whereConditions[] = "service_type = 'Tire Service'";
            break;
        case 'oilservices':
            $whereConditions[] = "service_type = 'Oil Change'";
            break;
        case 'electrical':
            $whereConditions[] = "service_type = 'Electrical'";
            break;
        case 'maintenance':
            $whereConditions[] = "service_type = 'Maintenance'";
            break;
        case 'fluids':
            $whereConditions[] = "service_type = 'Fluids'";
            break;
        case 'climate':
            $whereConditions[] = "service_type = 'Climate'";
            break;
        case 'carwash':
            $whereConditions[] = "service_type = 'Car Wash'";
            if (!empty($selectedname)) {
                switch ($selectedname) {
                    case 'premium':
                        $whereConditions[] = "service_name = 'Premium Wash'";
                        break;
                    case 'basic':
                        $whereConditions[] = "service_name = 'Basic Wash'";
                        break;
                    case 'ultimate':
                        $whereConditions[] = "service_name = 'Ultimate Wash'";
                        break;
                }
            }
            break;
    }
}

// Car brand and model filter
if (!empty($selectedBrand)) {
    $whereConditions[] = "carbrand = '" . \App\database::$con->real_escape_string($selectedBrand) . "'";
    
    if (!empty($selectedModel)) {
        $whereConditions[] = "carmodel = '" . \App\database::$con->real_escape_string($selectedModel) . "'";
    }
}    

if (!empty($_POST['category'])) {
    $categoryConditions = [];
    foreach ($_POST['category'] as $category) {
        $escapedCategory = \App\database::$con->real_escape_string($category);
        $categoryConditions[] = "service_name = '" . $escapedCategory . "'";
    }
    $whereConditions[] = "(" . implode(" OR ", $categoryConditions) . ")";
}

// Add location filter if selected
if (!empty($selectedLocation)) {
    
    $whereConditions[] = "serviceprovider.city = '" . \App\database::$con->real_escape_string($selectedLocation) . "'";
}

// Combine all conditions
if (!empty($whereConditions)) {
    $sql .= " WHERE " . implode(" AND ", $whereConditions);
}

$result = \App\database::$con->query($sql);

// Debug query if needed
if (!$result) {
    die("Query failed: " . \App\database::$con->error);
}

// Get all services as an array
$services = [];
while ($row = $result->fetch_assoc()) {
    $services[] = $row;
}

// Apply price sorting if requested
if (!empty($priceSort)) {
    usort($services, function($a, $b) use ($priceSort) {
        if ($priceSort === 'low') {
            return $a['price'] <=> $b['price'];
        } else {
            return $b['price'] <=> $a['price'];
        }
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="../assets/css/new.css">
  
  <title>Results Page</title>
 
  
</head>
<body>
   <div id="navbar">
  <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/hom2nav.php') ?>
 </div>

  <div class="page-container">
    <div class="sidebar">
      <h3 style="color: #d4af37; border-bottom: 1px solid #333; padding-bottom: 10px; margin-top: 0;">Filters</h3>

      <form method="post" id="filter-form">
        <?php if (!empty($selectedService)): ?>
            <input type="hidden" name="servicetype" value="<?= htmlspecialchars($selectedService) ?>">
        <?php endif; ?>
        <?php if (!empty($selectedname)): ?>
            <input type="hidden" name="servicename" value="<?= htmlspecialchars($selectedname) ?>">
        <?php endif; ?>
        
        <div class="car-selection">
          <div class="car-select-group">
            <label for="car_brand">Car Brand</label>
            <select id="car_brand" name="car_brand">
              <option value="">Select Brand</option>
              <?php foreach (array_keys($carModels) as $brand): ?>
                <option value="<?= htmlspecialchars($brand) ?>" <?= ($selectedBrand === $brand) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($brand) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <?php if (!empty($selectedBrand)): ?>
          <div class="car-select-group">
            <label for="car_model">Car Model</label>
            <select id="car_model" name="car_model">
              <option value="">Select Model</option>
              <?php if (isset($carModels[$selectedBrand])): ?>
                <?php foreach ($carModels[$selectedBrand] as $model): ?>
                  <option value="<?= htmlspecialchars($model) ?>" <?= ($selectedModel === $model) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($model) ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <?php endif; ?>
        </div> 

        <div class="filter-group">
          <label for="locationSelect">Location</label>
          <select id="locationSelect" name="location">
              <option value="">All Locations</option>
             <option value="Nasr City" <?= ($selectedLocation === 'Nasr City') ? 'selected' : '' ?>>Nasr City</option>
              <option value="heliopolis" <?= ($selectedLocation === 'heliopolis') ? 'selected' : '' ?>>Heliopolis</option>
              <option value="new-cairo" <?= ($selectedLocation === 'new-cairo') ? 'selected' : '' ?>>New Cairo</option>
              <option value="maadi" <?= ($selectedLocation === 'maadi') ? 'selected' : '' ?>>Maadi</option>
              <option value="zamalek" <?= ($selectedLocation === 'zamalek') ? 'selected' : '' ?>>Zamalek</option>
          </select>
        </div>

        <div class="filter-group">
          <label>Category</label>
          <div class="checkbox-group">
          <?php
          $categoryQuery = "SELECT DISTINCT service_name FROM services";
          $categoryResult = \App\database::$con->query($categoryQuery);
          
          if ($categoryResult && $categoryResult->num_rows > 0) {
              while ($categoryRow = $categoryResult->fetch_assoc()) {
                  $categoryName = $categoryRow['service_name'];
                  echo '<label><input type="checkbox" name="category[]" value="' . htmlspecialchars($categoryName) . '"';
                  if (isset($_POST['category']) && in_array($categoryName, $_POST['category'])) {
                      echo ' checked';
                  }
                  echo '> ' . htmlspecialchars($categoryName) . '</label>';
              }
          } else {
              echo '<p style="color: #ccc;">No categories found</p>';
          }
          ?>
          </div>
        </div>

        <div class="filter-group">
          <label>Sort by Price</label>
          <div class="radio-group">
            <label><input type="radio" name="priceSort" value="low" <?= ($priceSort === 'low') ? 'checked' : '' ?>> Low to High</label>
            <label><input type="radio" name="priceSort" value="high" <?= ($priceSort === 'high') ? 'checked' : '' ?>> High to Low</label>
            <label><input type="radio" name="priceSort" value="" <?= empty($priceSort) ? 'checked' : '' ?>> None</label>
          </div>
        </div>

        <button type="submit" class="apply-filters">Apply Filters</button>
      </form>
    </div>
    
    <div class="main-content">
      <?php if (!empty($selectedBrand) && !empty($selectedModel)): ?>
        <h2 style="color: #d4af37;">Services for <?= htmlspecialchars($selectedBrand) ?> <?= htmlspecialchars($selectedModel) ?></h2>
      <?php endif; ?>
      
      <div class="provider-grid" id="providers-list">
      <?php
        if (!empty($services)) {
            foreach ($services as $row) {
                echo '<div class="provider-card">';
                echo '<input type="hidden" name="provider_id" value="' . $row['provider_id'] . '">';
                echo '<input type="hidden" name="service_id" value="' . $row['sid'] . '">';
                
                echo '<div class="store-name">' . htmlspecialchars($row["storename"]) . '</div>';
                echo '<div class="business-type">' . htmlspecialchars($row["buisenesstype"]) . '</div>';
                
                echo '<h3>' . htmlspecialchars($row["service_name"]) . '</h3>';
                echo '<p>💰 ' . htmlspecialchars($row["price"]) . ' EGP</p>';
                
                echo '<div class="provider-info">';
                echo '<p><i class="fas fa-map-marker-alt"></i> ' . htmlspecialchars($row["city"]) . ', ' . htmlspecialchars($row["locationdetails"]) . '</p>';
                echo '<p><i class="fas fa-clock"></i> ' . htmlspecialchars($row["workhoursstart"]) . " " . 'AM - ' . htmlspecialchars($row["workhoursend"]) . " " . 'PM'. '</p>';
                echo '<p><i class="fas fa-phone"></i> ' . htmlspecialchars($row["centerphone"]) . '</p>';
                echo '</div>';
                
                echo '<div class="action-buttons">';
              
                echo '<a href="oilscart.php?addtocart&provider_id=' . $row['provider_id'] . '&sid=' . $row['sid'] . '" class="add-to-cart-btn">';
                echo '<i class="fas fa-shopping-cart"></i> Add to Cart';
                echo '</a>';
                echo '</div>';
                
                echo '</div>';
            }
        } else {
            echo '<div class="no-services-found">';
            echo '<i class="fas fa-exclamation-circle"></i>';
            echo '<p>No services found' . 
                 (!empty($selectedBrand) && !empty($selectedModel) ? ' for this vehicle' : '') . 
                 '</p>';
            echo '</div>';
        }
        \App\database::$con->close();
      ?>
      </div>
    </div>
  </div>

  <script>
    // Auto-submit form when filters change
    document.getElementById('car_brand').addEventListener('change', function() {
        document.getElementById('filter-form').submit();
    });
    
    document.getElementById('car_model').addEventListener('change', function() {
        document.getElementById('filter-form').submit();
    });
    
    document.getElementById('locationSelect').addEventListener('change', function() {
        document.getElementById('filter-form').submit();
    });
    
    // Maintain scroll position after form submission
    document.addEventListener('DOMContentLoaded', function() {
        if (sessionStorage.getItem('scrollPosition')) {
            window.scrollTo(0, sessionStorage.getItem('scrollPosition'));
            sessionStorage.removeItem('scrollPosition');
        }
    });
    
    document.getElementById('filter-form').addEventListener('submit', function() {
        sessionStorage.setItem('scrollPosition', window.pageYOffset);
    });
  </script>
</body>
</html>