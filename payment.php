    <script>
        function validateForm() {
            const paymentType = document.getElementById('paymentType').value;
            const paymentMethod = document.getElementById('paymentMethod').value;
            const phoneNumber = document.getElementById('phoneNumber').value;
            const cardNumber = document.getElementById('cardNumber').value;
            const cardName = document.getElementById('cardName').value;
            const expiryDate = document.getElementById('expiryDate').value;
            
            let isValid = true;
            let errorMessage = '';

            // Validate payment type
            if (!paymentType) {
                errorMessage += 'Please select a payment type.\n';
                isValid = false;
            }

            // Validate payment method
            if (!paymentMethod) {
                errorMessage += 'Please select a payment method.\n';
                isValid = false;
            }

            // Validate based on payment method
            if (paymentMethod === 'cash') {
                if (!phoneNumber) {
                    errorMessage += 'Please enter your phone number.\n';
                    isValid = false;
                }
            } else if (paymentMethod === 'online') {
                if (!cardNumber) {
                    errorMessage += 'Please enter your card number.\n';
                    isValid = false;
                }
                if (!cardName) {
                    errorMessage += 'Please enter the cardholder name.\n';
                    isValid = false;
                }
                if (!expiryDate) {
                    errorMessage += 'Please enter the expiry date.\n';
                    isValid = false;
                }
            }

            if (!isValid) {
                alert(errorMessage);
                return false;
            }

            // Generate random verification number
            const verificationNumber = Math.floor(100000 + Math.random() * 900000);
            
            // Show popup with verification number
            const popup = document.createElement('div');
            popup.style.position = 'fixed';
            popup.style.top = '50%';
            popup.style.left = '50%';
            popup.style.transform = 'translate(-50%, -50%)';
            popup.style.backgroundColor = 'white';
            popup.style.padding = '20px';
            popup.style.borderRadius = '5px';
            popup.style.boxShadow = '0 0 10px rgba(0,0,0,0.3)';
            popup.style.zIndex = '1000';
            popup.style.textAlign = 'center';
            
            popup.innerHTML = `
                <h3 style="color: #333; margin-bottom: 15px;">Payment Verification</h3>
                <p style="color: #666; margin-bottom: 15px;">Your verification number is:</p>
                <h2 style="color: #4CAF50; font-size: 24px; margin-bottom: 20px;">${verificationNumber}</h2>
                <p style="color: #666; margin-bottom: 15px;">Please keep this number for your records.</p>
                <button onclick="this.parentElement.remove()" style="background-color: #4CAF50; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Close</button>
            `;
            
            document.body.appendChild(popup);
            
            return true;
        }
    </script> 