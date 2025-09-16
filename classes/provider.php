<?php
namespace App;

class provider {
    private $db;

    public function __construct() {
        $this->db = new database();
    }

    public function pay() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submitbtn'])) {
            $paymentType = $_POST['paymentType'] ?? '';
            $paymentMethod = $_POST['paymentMethod'] ?? '';
            
            // Get the provider ID from session
            session_start();
            $providerId = $_SESSION['provider_id'] ?? null;
            
            if (!$providerId) {
                return false;
            }

            // Prepare the payment data
            $paymentData = [
                'provider_id' => $providerId,
                'payment_type' => $paymentType,
                'payment_method' => $paymentMethod,
                'created_at' => date('Y-m-d H:i:s')
            ];

            // Add payment method specific data
            if ($paymentMethod === 'cash') {
                $paymentData['phone_number'] = $_POST['phoneNumber'] ?? '';
            } elseif ($paymentMethod === 'online') {
                $paymentData['card_number'] = substr($_POST['cardNumber'] ?? '', -4); // Store only last 4 digits
                $paymentData['card_name'] = $_POST['cardName'] ?? '';
                $paymentData['expiry_date'] = $_POST['expiryDate'] ?? '';
            }

            // Insert into database
            $sql = "INSERT INTO provider_payments (provider_id, payment_type, payment_method, phone_number, card_number, card_name, expiry_date, created_at) 
                    VALUES (:provider_id, :payment_type, :payment_method, :phone_number, :card_number, :card_name, :expiry_date, :created_at)";
            
            try {
                $stmt = $this->db->getConnection()->prepare($sql);
                $result = $stmt->execute($paymentData);
                
                if ($result) {
                    $_SESSION['payment_setup_complete'] = true;
                    return true;
                }
                return false;
            } catch (\PDOException $e) {
                error_log("Payment setup error: " . $e->getMessage());
                return false;
            }
        }
        return false;
    }
} 