<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile | Car Worx</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Raleway:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    :root {
      --gold: #d4af37;
      --dark-gold: #a78b2f;
      --black: #0a0a0a;
      --darker: #070707;
      --light-gray: #9e9898;
      --card-bg: linear-gradient(145deg, #121212, #0d0d0d);
      --danger: #e74c3c;
      --danger-dark: #c0392b;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Raleway', sans-serif;
      background-color: var(--darker);
      color: white;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 45px;
    }

    .dashboard-header {
      text-align: center;
      margin: 2rem 0;
      position: relative;
      width: 90%;
      max-width: 800px;
    }

    .dashboard-header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.8rem;
      color: var(--gold);
      margin: 0;
      
    }

  

    .profile-container {
      width: 90%;
      max-width: 800px;
      margin: 0 auto 3rem;
      padding: 2rem;
      background: var(--card-bg);
      border-radius: 16px;
      border: 1px solid rgba(212, 175, 55, 0.2);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      position: relative;
      overflow: hidden;
    }

 


    .section-title {
      color: var(--gold);
      margin: 1.5rem 0 1rem;
      font-size: 1.4rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.8rem;
    }

    .section-title i {
      font-size: 1.2rem;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
      margin-bottom: 1.5rem;
    }

    .form-group {
      margin-bottom: 1.2rem;
    }

    .form-group.full-width {
      grid-column: span 2;
    }

    label {
      display: block;
      margin-bottom: 0.6rem;
      color: var(--gold);
      font-weight: 600;
      font-size: 0.95rem;
    }

    input, select, textarea {
      width: 100%;
      padding: 0.8rem 1rem;
      background: rgba(30, 30, 30, 0.7);
      border: 1px solid rgba(212, 175, 55, 0.2);
      border-radius: 8px;
      color: white;
      font-family: 'Raleway', sans-serif;
      font-size: 0.95rem;
      transition: all 0.3s ease;
    }

    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: var(--gold);
      box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.2);
    }

    textarea {
      min-height: 100px;
      resize: vertical;
    }

    .action-buttons {
      display: flex;
      justify-content: flex-end;
      gap: 1rem;
      margin-top: 2rem;
    }

    .btn {
      padding: 0.8rem 1.8rem;
      border-radius: 8px;
      cursor: pointer;
      font-family: 'Raleway', sans-serif;
      font-size: 0.95rem;
      font-weight: 600;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 1px;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      border: none;
    }

    .btn-gold {
      background-color: var(--gold);
      color: var(--black);
    }

    .btn-gold:hover {
     
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(212, 175, 55, 0.4);
    }

  
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.7);
      z-index: 1000;
      justify-content: center;
      align-items: center;
      padding: 1rem;
    }

    .modal-content {
      background: var(--card-bg);
      padding: 2rem;
      border-radius: 12px;
      max-width: 500px;
      width: 100%;
      border: 1px solid rgba(212, 175, 55, 0.3);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
      animation: modalFadeIn 0.4s ease;
    }

    @keyframes modalFadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .modal h3 {
      color: var(--gold);
      margin-bottom: 1.5rem;
      font-size: 1.5rem;
      text-align: center;
    }

    .modal p {
      margin-bottom: 1rem;
      color: var(--light-gray);
    }

    .modal-buttons {
      display: flex;
      justify-content: center;
      gap: 1rem;
      margin-top: 2rem;
    }

    .modal:target {
      display: flex;
    }

    @media (max-width: 768px) {
      .dashboard-header h1 {
        font-size: 2.2rem;
      }
      
      .profile-container {
        padding: 1.5rem;
      }
      
      .form-grid {
        grid-template-columns: 1fr;
      }
      
      .form-group.full-width {
        grid-column: span 1;
      }
    }

    @media (max-width: 480px) {
      .dashboard-header h1 {
        font-size: 1.8rem;
      }
      
      .action-buttons {
        flex-direction: column;
      }
      
      .btn {
        justify-content: center;
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div id="navbar"></div>
  
  <div class="dashboard-header">
    <h1><i class="fas fa-user-cog"></i> My Profile</h1>
  </div>

  <div class="profile-container">
    <form id="profileForm">
      <!-- Personal Information Section -->
      <h2 class="section-title"><i class="fas fa-user"></i> Personal Information</h2>
      <div class="form-grid">
        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" value="John Doe" required>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" value="john@example.com" required>
        </div>
        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" value="+1234567890">
        </div>
        <div class="form-group">
          <label for="password">New Password</label>
          <input type="password" id="password" placeholder="Leave blank to keep current">
        </div>
      </div>

      <!-- Address Section -->
      <h2 class="section-title"><i class="fas fa-map-marker-alt"></i> Address</h2>
      <div class="form-grid">
        <div class="form-group">
          <label for="street">Street Address</label>
          <input type="text" id="street" value="123 Main St">
        </div>
        <div class="form-group">
          <label for="city">City</label>
          <input type="text" id="city" value="New York">
        </div>
        <div class="form-group">
          <label for="state">State/Province</label>
          <input type="text" id="state" value="NY">
        </div>
        <div class="form-group">
          <label for="zip">ZIP/Postal Code</label>
          <input type="text" id="zip" value="10001">
        </div>
        <div class="form-group full-width">
          <label for="address-notes">Additional Address Notes</label>
          <textarea id="address-notes">Apartment 4B</textarea>
        </div>
      </div>

      <!-- Vehicle Information Section -->
      <h2 class="section-title"><i class="fas fa-car"></i> Vehicle Information</h2>
      <div class="form-grid">
        <div class="form-group">
          <label for="car-brand">Car Brand</label>
          <select id="car-brand">
            <option value="toyota" selected>Toyota</option>
            <option value="honda">Honda</option>
            <option value="ford">Ford</option>
            <option value="bmw">BMW</option>
            <option value="other">Other</option>
          </select>
        </div>
        <div class="form-group">
          <label for="car-model">Model</label>
          <input type="text" id="car-model" value="Camry">
        </div>
        <div class="form-group">
          <label for="car-year">Year</label>
          <select id="car-year">
            <option value="2023">2023</option>
            <option value="2022">2022</option>
            <option value="2021" selected>2021</option>
            <option value="2020">2020</option>
            <option value="2019">2019</option>
          </select>
        </div>
        <div class="form-group">
          <label for="car-color">Color</label>
          <input type="text" id="car-color" value="Silver">
        </div>
        <div class="form-group full-width">
          <label for="car-notes">Special Notes About Your Vehicle</label>
          <textarea id="car-notes">Needs synthetic oil only</textarea>
        </div>
      </div>

      <div class="action-buttons">
         <button type="submit" class="btn btn-gold">
          <i class="fas fa-save"></i> Edit Information
        </button>
        <button type="submit" class="btn btn-gold">
          <i class="fas fa-save"></i> Save Changes
        </button>
      </div>
    </form>
  </div>

  <!-- Delete Confirmation Modal (CSS-only) -->
  <div id="deleteModal" class="modal">
    <div class="modal-content">
      <h3><i class="fas fa-exclamation-triangle"></i> Confirm Account Deletion</h3>
      <p>This action will permanently remove:</p>
      <ul style="margin: 1rem 0 1rem 2rem; color: var(--light-gray);">
        <li>All your personal information</li>
        <li>Vehicle details and service history</li>
        <li>Appointment records</li>
      </ul>
      <p><strong>This cannot be undone.</strong></p>
      
      <div class="modal-buttons">
        <a href="#" class="btn btn-danger">
          <i class="fas fa-trash"></i> Delete Anyway
        </a>
        <a href="#" class="btn btn-gold">
          <i class="fas fa-times"></i> Cancel
        </a>
      </div>
    </div>
  </div>

  <script>
    
  </script>
</body>
</html>