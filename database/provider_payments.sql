CREATE TABLE IF NOT EXISTS provider_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    provider_id INT NOT NULL,
    payment_type ENUM('fixed', 'percentage') NOT NULL,
    payment_method ENUM('cash', 'online') NOT NULL,
    phone_number VARCHAR(20),
    card_number VARCHAR(4),
    card_name VARCHAR(100),
    expiry_date VARCHAR(5),
    created_at DATETIME NOT NULL,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (provider_id) REFERENCES providers(id) ON DELETE CASCADE
); 