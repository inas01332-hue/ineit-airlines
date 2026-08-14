CREATE DATABASE IF NOT EXISTS ineit_airlines;
USE ineit_airlines;

-- Table for user registrations / reservations
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    passenger_name VARCHAR(150),
    email VARCHAR(100),
    phone VARCHAR(50),
    departure_city VARCHAR(100),
    destination_city VARCHAR(100),
    departure_date DATE,
    return_date DATE,
    passengers INT,
    travel_class VARCHAR(50),
    flight_no VARCHAR(50),
    seats VARCHAR(200),
    total_price DECIMAL(10,2),
    booking_ref VARCHAR(50),
    status VARCHAR(50) DEFAULT 'Confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for admin users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role VARCHAR(50) DEFAULT 'user'
);

-- Insert default admin user if not exists
INSERT IGNORE INTO users (email, password, role) VALUES ('admin@ineit.com', 'admin123', 'admin');

-- Table for flights management
CREATE TABLE IF NOT EXISTS flights (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flight_no VARCHAR(50),
    departure VARCHAR(100),
    destination VARCHAR(100),
    date DATE,
    price DECIMAL(10,2)
);

-- Table for viewing bookings (Note: Might be separate from reservations)
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    passenger_name VARCHAR(150),
    email VARCHAR(100),
    flight_number VARCHAR(50),
    departure VARCHAR(100),
    arrival VARCHAR(100),
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'Confirmed'
);
