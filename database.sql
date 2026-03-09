CREATE DATABASE IF NOT EXISTS smart_parking;
USE smart_parking;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS parking_areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    price_per_hour DECIMAL(10,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS parking_bays (
    id INT AUTO_INCREMENT PRIMARY KEY,
    area_id INT,
    bay_number VARCHAR(50) NOT NULL,
    status VARCHAR(50) DEFAULT 'Available',
    FOREIGN KEY (area_id) REFERENCES parking_areas(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    bay_id INT,
    booking_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    duration INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_status VARCHAR(50) DEFAULT 'Pending',
    transaction_id VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (bay_id) REFERENCES parking_bays(id) ON DELETE CASCADE
);

-- Admin password is: admin123
INSERT INTO users (name, email, phone, password, role) VALUES 
('Admin', 'admin@admin.com', '1234567890', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO parking_areas (name, location, price_per_hour) VALUES 
('Downtown Parking', '123 Main St', 5.00),
('Uptown Parking', '456 High St', 4.00);

INSERT INTO parking_bays (area_id, bay_number, status) VALUES 
(1, 'A1', 'Available'),
(1, 'A2', 'Available'),
(1, 'A3', 'Occupied'),
(2, 'B1', 'Available'),
(2, 'B2', 'Available');
