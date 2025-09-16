<?php
require "../vendor/autoload.php";
$y=new \App\database();
$y->connect();
$y->check();
$z=new \App\subscribe();
$z->sp();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Service Provider Registration | Car Worx</title>
  <link rel="stylesheet" href="../assets/css/providerform.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style> /* Custom Checkbox Styling */
   /* Days Container */
.days-container {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 15px;
  background: rgba(15, 15, 15, 0.7);
  border: 1px solid rgba(212, 175, 55, 0.3);
  border-radius: 8px;
  padding: 12px;
}

/* Individual Day Options */
.day-option {
  position: relative;
}

.day-checkbox {
  position: absolute;
  opacity: 0;
}

.day-label {
  display: inline-block;
  padding: 8px 12px;
  background: rgba(0, 0, 0, 0.5);
  border: 1px solid var(--gold);
  border-radius: 4px;
  color: white;
  cursor: pointer;
  transition: all 0.3s ease;
  min-width: 50px;
  text-align: center;
}

.day-checkbox:checked + .day-label {
  background: var(--gold);
  color: black;
  font-weight: bold;
}

.day-checkbox:focus + .day-label {
  box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.5);
}

.day-label:hover {
  background: rgba(212, 175, 55, 0.2);
}
 </style>
</head>
<body>
<?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/navbar.php') ?>

  <div id="navbar"></div>
  <div class="registration-container">
    <div class="form-header">
      <h1><i class="fas fa-user-cog"></i> Service Provider Registration</h1>
      <p>Complete your profile to start receiving service requests</p>
    </div>

   
       <form method="post" enctype="multipart/form-data">
      <div class="form-section">
        <h2 class="section-title"><i class="fas fa-store"></i> Business Type</h2>
        <div class="form-group">
          <label for="businessType">Select your business type:</label>
          <select id="businessType" name="businessType" required>
            <option value="">-- Select One --</option>
            <option value="dealership" name="businessType">Dealership</option>
            <option value="mechanic" name="businessType">Independent Mechanic</option>
            <option value="service_center" name="businessType">Private Car Service Center</option>
            <option value="tire_electrical" name="businessType">Tire & Electrical Shop</option>
             <option value="station" name="businessType">Station</option>
          </select>
        </div>
      </div>

      <!-- Business Details Section -->
      <div class="form-section">
        <h2 class="section-title"><i class="fas fa-building"></i> Business Details</h2>
        <div class="form-grid">
          <div class="form-group">
            <label for="storeName">Store/Business Name</label>
            <input type="text" id="storeName" name="storeName" required>
          </div>
       <div class="form-group">
  <label for="city">Select City/District</label>
  <select id="city" name="city" class="form-control city-select">
    <option value="">-- Select Your City --</option>
      <option value="downtown">Downtown Cairo (Wust El-Balad)</option>
      <option value="garden-city">Garden City</option>
      <option value="zamalek">Zamalek</option>
      <option value="dokki">Dokki</option>
      <option value="agouza">Agouza</option>
      <option value="mohandessin">Mohandessin</option>
      <option value="imbaba">Imbaba</option>
      <option value="bulaq">Bulaq</option>
      <option value="sayeda-zeinab">Sayeda Zeinab</option>
      <option value="old-cairo">Old Cairo (Masr Al-Qadima)</option>
      <option value="manial">Manial</option>
      <option value="rod-el-farag">Rod El Farag</option>
      <option value="nasr-city">Nasr City</option>
      <option value="heliopolis">Heliopolis</option>
      <option value="abbassia">Abbassia</option>
      <option value="ain-shams">Ain Shams</option>
      <option value="el-marg">El Marg</option>
      <option value="matareya">Matareya</option>
      <option value="musturud">Musturud</option>
      <option value="el-salam">El Salam</option>
      <option value="badr-city">Badr City</option>
      <option value="el-rehab">El Rehab</option>
      <option value="madinty">Madinty</option>
      <option value="new-cairo">New Cairo</option>
      <option value="tagammu5">El Tagammu El-Khamis (5th Settlement)</option>
      <option value="katameya">Katameya</option>
      <option value="el-sherouk">El Sherouk</option>
      <option value="giza">Giza</option>
      <option value="haram">Haram</option>
      <option value="faisal">Faisal</option>
      <option value="omraneya">Omraneya</option>
      <option value="6-october">6th of October City</option>
      <option value="sheikh-zayed">Sheikh Zayed City</option>
      <option value="sphinx">Sphinx (Hada'iq El Ahram)</option>
      <option value="beverly-hills">Beverly Hills (6 October)</option>
      <option value="dreamland">Dreamland</option>
      <option value="maadi">Maadi</option>
      <option value="hadayek-el-maadi">Hadayek El Maadi</option>
      <option value="tora">Tora</option>
      <option value="helwan">Helwan</option>
      <option value="15-may">15th May City</option>
      <option value="el-basatin">El Basatin</option>
      <option value="dar-el-salam">Dar El Salam</option>
      <option value="shubra">Shubra</option>
      <option value="el-sahel">El Sahel</option>
      <option value="el-zaytoun">El Zaytoun</option>
      <option value="el-zawya-el-hamra">El Zawya El Hamra</option>
      <option value="hadayek-el-kobba">Hadayek El Kobba</option>
      <option value="el-sharrabeya">El Sharrabeya</option>
      <option value="new-administrative-capital">New Administrative Capital</option>
      <option value="new-heliopolis">New Heliopolis (El Obour)</option>
      <option value="badr-city">Badr City</option>
      <option value="el-mostakbal">El Mostakbal City</option>
   
  </select>
</div>

           <div class="form-group">
            <label for="location">Location Details</label>
            <input type="text" id="location-details" name="location-details" required>
          </div>
          <div class="form-group">
            <label for="locationUrl">Google Maps URL (optional)</label>
            <input type="url" id="locationUrl" name="locationUrl">
          </div>
          <div class="form-group">
            <label for="serviceArea">Service Area Range (km)</label>
            <input type="number" id="serviceArea" name="serviceArea" min="1" required>
          </div>
   
  
          <div class="form-group">
            <label for="phone">Contact Number</label>
            <input type="tel" id="phone" name="phone" required>
          </div>
          <div class="form-group">
            <label for="Center Email">Center Email</label>
            <input type="email" id="experience" name="email"  required>
          </div>
          <div class="form-group">
            <label for="website">Website (optional)</label>
            <input type="text" id="website" name="website">
          </div>
          <div class="form-group">
            <label for="workHoursStart">Work Hours Start</label>
            <input type="time" id="workHoursStart" name="workHoursStart" required>
          </div>
          <div class="form-group">
            <label for="workHoursEnd">Work Hours End</label>
            <input type="time" id="workHoursEnd" name="workHoursEnd" required>
          </div>
          <div class="form-group">
            <label for="taxNumber">Tax Registration Number</label>
            <input type="text" id="taxNumber" name="taxNumber" required>
          </div>
          <div class="form-group">
            <label for="tradelicense"> Trade License</label>
             <input type="file"  id="tradeLicense"  accept=".pdf,.jpg,.png" name="trade_license" required>
          </div>
          <div class="form-group">
            <label for="nationalid"> National ID </label>
             <input type="file" id="id"  accept=".pdf,.jpg,.png" name="id" required>
             
          </div>
           <div class="form-group">
  <label class="section-title">
    <i class="fas fa-calendar-alt"></i> Working Days
  </label>
          <div class="days-container">
    <?php
    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    foreach ($days as $day) {
      echo '
      <div class="day-option">
        <input type="checkbox" 
               id="day_' . strtolower($day) . '" 
               name="working_days[]" 
               value="' . $day . '" 
               
               class="day-checkbox">
        <label for="day_' . strtolower($day) . '" class="day-label">
          ' . substr($day, 0, 3) . '
        </label>
      </div>';
    }
    ?>
  </div>
</div>
          
         
          
          
          
        </div>
      </div>

      <div class="submit-btn">
        <button type="submit" class="btn-gold" name="submitbtn">
          <i class="fas fa-save"></i> Complete Registration
        </button>
      </div>
    </form>
  </div>
</body>
</html