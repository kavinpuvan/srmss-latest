CREATE DATABASE IF NOT EXISTS srmss;
USE srmss;

-- Drop tables if they exist (ordered to respect foreign key constraints)
DROP TABLE IF EXISTS maintenance_logs;
DROP TABLE IF EXISTS fuel_logs;
DROP TABLE IF EXISTS schedules;
DROP TABLE IF EXISTS routes;
DROP TABLE IF EXISTS drivers;
DROP TABLE IF EXISTS buses;
DROP TABLE IF EXISTS users;

-- 1. Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    role ENUM('admin', 'dispatcher', 'driver') NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Buses Table
CREATE TABLE buses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bus_no VARCHAR(20) UNIQUE NOT NULL,
    capacity INT NOT NULL,
    model VARCHAR(50) NOT NULL,
    status ENUM('active', 'maintenance', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Drivers Table
CREATE TABLE drivers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    license_no VARCHAR(50) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    status ENUM('active', 'on_leave', 'suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Routes Table
CREATE TABLE routes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    route_name VARCHAR(100) UNIQUE NOT NULL,
    start_location VARCHAR(100) NOT NULL,
    start_lat DECIMAL(10,8) NULL,
    start_lng DECIMAL(11,8) NULL,
    end_location VARCHAR(100) NOT NULL,
    end_lat DECIMAL(10,8) NULL,
    end_lng DECIMAL(11,8) NULL,
    distance_km DECIMAL(6,2) NOT NULL,
    duration_minutes INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Schedules Table
CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    route_id INT NOT NULL,
    bus_id INT NOT NULL,
    driver_id INT NOT NULL,
    departure_time DATETIME NOT NULL,
    arrival_time DATETIME NOT NULL,
    status ENUM('scheduled', 'active', 'completed', 'cancelled') NOT NULL DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE,
    FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE,
    FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Fuel Logs Table
CREATE TABLE fuel_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bus_id INT NOT NULL,
    fuel_amount_litres DECIMAL(6,2) NOT NULL,
    cost DECIMAL(8,2) NOT NULL,
    log_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Maintenance Logs Table
CREATE TABLE maintenance_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bus_id INT NOT NULL,
    description TEXT NOT NULL,
    cost DECIMAL(8,2) NOT NULL,
    log_date DATE NOT NULL,
    status ENUM('pending', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- INSERT SEED DATA
-- ==========================================

-- Seed Users (Passwords: admin is '1234', dispatcher1 and driver1 are 'admin123')
-- Hash for '1234': $2y$10$/keEPHs4xR9XKVWSi4ZG..opPyqq1GVDcpn5sV2DTIV01S8tH3ALa
-- Hash for 'admin123': $2y$10$R9h/l5yG3YlE/7n8Q.mF4.n8sL0bW2rM/g673D4L7U9pD6hS6oZ3i
INSERT INTO users (username, password, fullname, role) VALUES 
('admin', '$2y$10$/keEPHs4xR9XKVWSi4ZG..opPyqq1GVDcpn5sV2DTIV01S8tH3ALa', 'Chief Administrator', 'admin'),
('dispatcher1', '$2y$10$R9h/l5yG3YlE/7n8Q.mF4.n8sL0bW2rM/g673D4L7U9pD6hS6oZ3i', 'John Doe (Dispatcher)', 'dispatcher'),
('driver1', '$2y$10$R9h/l5yG3YlE/7n8Q.mF4.n8sL0bW2rM/g673D4L7U9pD6hS6oZ3i', 'Robert Smith (Driver)', 'driver');

-- Seed Buses
INSERT INTO buses (bus_no, capacity, model, status) VALUES
('BUS-101', 45, 'Volvo B11R', 'active'),
('BUS-102', 50, 'Scania K360', 'active'),
('BUS-103', 45, 'Mercedes-Benz OC500', 'maintenance'),
('BUS-104', 30, 'Toyota Coaster', 'active'),
('BUS-105', 55, 'MAN Lion\'s Coach', 'inactive');

-- Seed Drivers
INSERT INTO drivers (name, license_no, phone, status) VALUES
('Robert Smith', 'DL-987654321', '+1234567890', 'active'),
('Michael Johnson', 'DL-123456789', '+1234567891', 'active'),
('David Williams', 'DL-555666777', '+1234567892', 'on_leave'),
('James Brown', 'DL-888999000', '+1234567893', 'active');

-- Seed Routes
INSERT INTO routes (route_name, start_location, start_lat, start_lng, end_location, end_lat, end_lng, distance_km, duration_minutes) VALUES
('Route Alpha (Central Express)', 'Colombo Central', 6.9271, 79.8612, 'Kandy Terminal', 7.2906, 80.6337, 115.50, 180),
('Route Beta (Coast Link)', 'Kandy Terminal', 7.2906, 80.6337, 'Galle Coastal Station', 6.0535, 80.2210, 225.00, 300),
('Route Gamma (Suburban Route)', 'Colombo Central', 6.9271, 79.8612, 'Negombo Hub', 7.1804, 79.8833, 38.20, 60),
('Route Delta (Airport Shuttle)', 'Colombo Fort', 6.9344, 79.8428, 'Bandaranaike Intl Airport', 7.1804, 79.8833, 30.00, 50);

-- Seed Schedules
-- Dates are offset to be current / upcoming relative to 2026-05-20
INSERT INTO schedules (route_id, bus_id, driver_id, departure_time, arrival_time, status) VALUES
(1, 1, 1, '2026-05-20 08:00:00', '2026-05-20 08:45:00', 'completed'),
(2, 2, 2, '2026-05-20 10:00:00', '2026-05-20 11:15:00', 'completed'),
(3, 4, 4, '2026-05-20 14:30:00', '2026-05-20 15:05:00', 'active'),
(4, 1, 1, '2026-05-20 16:00:00', '2026-05-20 16:50:00', 'scheduled'),
(1, 2, 2, '2026-05-21 09:00:00', '2026-05-21 09:45:00', 'scheduled');

-- Seed Fuel Logs
INSERT INTO fuel_logs (bus_id, fuel_amount_litres, cost, log_date) VALUES
(1, 120.50, 180.75, '2026-05-18'),
(2, 140.00, 210.00, '2026-05-18'),
(4, 80.25, 120.38, '2026-05-19'),
(1, 115.00, 172.50, '2026-05-20');

-- Seed Maintenance Logs
INSERT INTO maintenance_logs (bus_id, description, cost, log_date, status) VALUES
(3, 'Engine oil change and brake pad replacement', 350.00, '2026-05-19', 'pending'),
(5, 'Air conditioning service and tire rotation', 480.00, '2026-05-15', 'completed'),
(1, 'Windshield wiper replacement', 45.00, '2026-05-12', 'completed');
