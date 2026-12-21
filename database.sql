CREATE DATABASE IF NOT EXISTS bookease_db; USE bookease_db;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(100) NOT NULL, email VARCHAR(100) NOT NULL UNIQUE, phone VARCHAR(20), password VARCHAR(255) NOT NULL, role ENUM('admin','customer') DEFAULT 'customer', created_at DATETIME DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE services(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, description TEXT, price DECIMAL(8,2) NOT NULL, duration_minutes INT NOT NULL, is_active TINYINT(1) DEFAULT 1);
CREATE TABLE bookings(id INT AUTO_INCREMENT PRIMARY KEY, booking_code VARCHAR(20) UNIQUE, user_id INT NOT NULL, service_id INT NOT NULL, booking_date DATE NOT NULL, start_time TIME NOT NULL, end_time TIME NOT NULL, vehicle_make VARCHAR(80) NOT NULL, vehicle_model VARCHAR(80) NOT NULL, vehicle_plate VARCHAR(30) NOT NULL, notes TEXT, status ENUM('pending','confirmed','completed','cancelled') DEFAULT 'pending', price_at_booking DECIMAL(8,2) NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP, INDEX idx_booking_day_status (booking_date,status,start_time), FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(service_id) REFERENCES services(id));
CREATE TABLE reviews(id INT AUTO_INCREMENT PRIMARY KEY, booking_id INT NOT NULL UNIQUE, user_id INT NOT NULL, service_id INT NOT NULL, rating TINYINT NOT NULL, comment TEXT, created_at DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(booking_id) REFERENCES bookings(id) ON DELETE CASCADE, FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(service_id) REFERENCES services(id));
CREATE TABLE business_hours(id INT AUTO_INCREMENT PRIMARY KEY, day_of_week TINYINT NOT NULL UNIQUE, open_time TIME NOT NULL, close_time TIME NOT NULL, is_closed TINYINT(1) DEFAULT 0);
INSERT INTO business_hours(day_of_week,open_time,close_time,is_closed) VALUES(0,'09:00','17:00',1),(1,'09:00','18:00',0),(2,'09:00','18:00',0),(3,'09:00','18:00',0),(4,'09:00','18:00',0),(5,'09:00','18:00',0),(6,'10:00','16:00',0);
INSERT INTO services(name,description,price,duration_minutes) VALUES
('Oil Change','Fresh engine oil and filter replacement for smoother performance.',49,30),
('Brake Service','Brake inspection and servicing for confident, reliable stopping.',89,60),
('Tire Rotation','Rotate tires to support even wear and longer tire life.',39,30),
('Engine Diagnostics','Computerized diagnostics to identify engine warning issues.',69,45),
('AC Service','Air conditioning inspection and service to keep the cabin cool.',59,45),
('Full Vehicle Inspection','A comprehensive check of key vehicle systems and components.',99,60);
INSERT INTO users(full_name,email,password,role) VALUES('Admin','admin@bookease.com','$2y$12$yMVCStR7XIAiroCeI0rMDupLG13ILpNWb78sUL9Jvwmpmg5EEu1PC','admin');
