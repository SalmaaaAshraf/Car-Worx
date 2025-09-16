function togglePassword(id) {
  let input = document.getElementById(id);
  if (input.type === "password") {
      input.type = "text";
  } else {
      input.type = "password";
  }
}

document.addEventListener("DOMContentLoaded", function () {
  document.getElementById("confirm-password").addEventListener("input", function () {
      let password = document.getElementById("password").value;
      let confirmPassword = this.value;
      let feedback = document.getElementById("password-feedback");

      if (confirmPassword === "") {
          feedback.textContent = "";
      } else if (confirmPassword !== password) {
          feedback.textContent = "Passwords do not match!";
          feedback.style.color = "red";
      } else {
          feedback.textContent = "Passwords match ✅";
          feedback.style.color = "green";
       
      }
  });
});


async function validateEmail(email) {
  const apiKey = "3964170f727344c084dbd88f0b432461";  
  const url = `https://emailvalidation.abstractapi.com/v1/?api_key=${apiKey}&email=${email}`;

  let emailError = document.getElementById("email-error");

  try {
      const response = await fetch(url);
      const data = await response.json();

      if (data.deliverability === "DELIVERABLE") {
          emailError.textContent = "✅ Email is valid!";
          emailError.className = "success";
          return true;
      } else {
          emailError.textContent = "❌ Invalid or non-existent email!";
          emailError.className = "error";
          return false;
      }
  } catch (error) {
      console.error("Error checking email:", error);
      emailError.textContent = "❌ Error verifying email!";
      emailError.className = "error";
      return false;
  }
}

// Attach event listener for real-time validation
document.getElementById("email").addEventListener("blur", async function () {
  let email = this.value;
  if (email) {
      document.getElementById("email-error").textContent = "Checking...";
      document.getElementById("email-error").className = "loading";
      await validateEmail(email);
  }
});

// Prevent form submission if email is invalid
document.getElementById("signup-form").addEventListener("submit", async function (event) {
  event.preventDefault(); // Stop default form submission

  let email = document.getElementById("email").value;
  let isValid = await validateEmail(email);

  if (isValid) {
      alert("✅ Sign-up successful!");
      // Here, you can proceed with submitting the form (e.g., send to your backend)
  } else {
      alert("❌ Please enter a valid email.");
  }
});

function togglePassword(fieldId, iconElement) {
  let passwordField = document.getElementById(fieldId);

  if (passwordField.type === "password") {
      passwordField.type = "text";
      iconElement.classList.remove("fa-eye-slash");
      iconElement.classList.add("fa-eye"); 
  } else {
      passwordField.type = "password";
      iconElement.classList.remove("fa-eye");
      iconElement.classList.add("fa-eye-slash"); 
  }
}



function showCriteria() {
    document.getElementById("password-rules").style.display = "block";
}

function validatePassword() {
    let passwordField = document.getElementById("password");
    if (!passwordField) return; // Ensure the input field exists

    let password = passwordField.value;
    let feedback = document.getElementById("password-feedback");

    // Password rules
    let minLength = 8;
    let maxLength = 12;
    let hasUpperCase = /[A-Z]/.test(password);
    let hasLowerCase = /[a-z]/.test(password);
    let hasNumber = /[0-9]/.test(password);
    let hasSpecialChar = /[@#$%&*!]/.test(password);
    let isLengthValid = password.length >= minLength && password.length <= maxLength;

    // Debugging console log
    console.log(`Length: ${password.length}, Uppercase: ${hasUpperCase}, Lowercase: ${hasLowerCase}, Number: ${hasNumber}, Special: ${hasSpecialChar}`);

    // ✅ Fix: First, Check If All Conditions Are Valid
    let allValid = isLengthValid && hasUpperCase && hasLowerCase && hasNumber && hasSpecialChar;

    // ✅ Fix: Update UI Without Overriding Other Valid Checks
    updateRule("rule-uppercase", hasUpperCase);
    updateRule("rule-lowercase", hasLowerCase);
    updateRule("rule-number", hasNumber);
    updateRule("rule-special", hasSpecialChar);
    updateRule("rule-length", isLengthValid);

    // ✅ Fix: Ensure Rules Stay Visible & Correctly Updated
    if (allValid) {
        feedback.innerHTML = "&#x2713;	 Strong password!";
        feedback.className = "success-message";
    } else {
        feedback.innerHTML = "❌ Password does not meet requirements.";
        
        feedback.className = "error-message";
        

        
    }

    return allValid;
}



// Confirm Password Match **ONLY IF PASSWORD IS VALID**
function checkPasswordMatch() {
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm-password").value;
    let confirmFeedback = document.getElementById("confirm-password-feedback");

    // Check if password is valid before checking match
    if (!validatePassword()) {
        confirmFeedback.innerHTML = "Password must meet the required criteria first.";
        confirmFeedback.className = "error-message";
        return false;
    }

    if (password !== confirmPassword) {
        confirmFeedback.innerHTML = "❌ Passwords do not match.";
        confirmFeedback.className = "error-message";
        return false;
    }

    confirmFeedback.innerHTML = "&#x2713;	Passwords match!";
    confirmFeedback.className = "success-message";
    return true;
}

// Update Criteria List
function updateRule(ruleId, isValid) {
    let rule = document.getElementById(ruleId);
    if (isValid) {
        rule.classList.add("valid");
        rule.innerHTML = rule.innerHTML.replace("▫️", "&#x2713;	");
    } else {
        rule.classList.remove("valid");
        rule.innerHTML = rule.innerHTML.replace("&#x2713;	", "▫️");
    }
}

// Toggle Password Visibility
function togglePassword(fieldId, iconElement) {
    let passwordField = document.getElementById(fieldId);
    if (passwordField.type === "password") {
        passwordField.type = "text";
        iconElement.classList.remove("fa-eye-slash");
        iconElement.classList.add("fa-eye");
    } else {
        passwordField.type = "password";
        iconElement.classList.remove("fa-eye");
        iconElement.classList.add("fa-eye-slash");
    }
}


//GOOGLE LOGIN:
function handleCredentialResponse(response) {
    // Decode JWT token from Google
    const responsePayload = parseJwt(response.credential);

    console.log("Google User:", responsePayload);
    
    // Example: Send user data to your backend
    fetch('/login-google', {
        method: 'POST',
        body: JSON.stringify({ email: responsePayload.email, name: responsePayload.name }),
        headers: { 'Content-Type': 'application/json' }
    })
    .then(res => res.json())
    .then(data => console.log(data));
}

// Helper function to decode Google JWT token
function parseJwt(token) {
    var base64Url = token.split('.')[1];
    var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
    var jsonPayload = decodeURIComponent(atob(base64).split('').map(function(c) {
        return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
    }).join(''));

    return JSON.parse(jsonPayload);
}



//FACEBOOK LOGIN:
function checkLoginState() {
    FB.getLoginStatus(function(response) {
        if (response.status === 'connected') {
            FB.api('/me', {fields: 'name,email,picture'}, function(userData) {
                console.log("Facebook User:", userData);
                
                // Example: Send user data to backend
                fetch('/login-facebook', {
                    method: 'POST',
                    body: JSON.stringify({ email: userData.email, name: userData.name }),
                    headers: { 'Content-Type': 'application/json' }
                })
                .then(res => res.json())
                .then(data => console.log(data));
            });
        }
    });
}



////TERMS AND CONDITIONS:
// Open Terms Modal
// Ensure modal is hidden on page load
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("terms-modal").style.display = "none";
});

// Open Terms Modal
function openTermsModal() {
    let modal = document.getElementById("terms-modal");
    if (modal) {
        modal.style.display = "flex"; // Use flex to center it properly
    }
}

// Close Terms Modal
function closeTermsModal() {
    let modal = document.getElementById("terms-modal");
    if (modal) {
        modal.style.display = "none";
    }
}

// Prevent Sign Up Without Agreement
function submitSignup() {
    let checkbox = document.getElementById("terms-checkbox");

    if (!checkbox.checked) {
        alert("You must agree to the Terms and Conditions before signing up.");
        return false;
    }

    // Proceed with signup
    alert("Signup successful!");
    return true;
}
