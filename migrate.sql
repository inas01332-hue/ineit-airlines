-- Run this to update your existing reservations table with the new columns
-- Run in phpMyAdmin or MySQL CLI against the ineit_airlines database

USE ineit_airlines;

ALTER TABLE reservations
  ADD COLUMN IF NOT EXISTS passenger_name VARCHAR(150) AFTER id,
  ADD COLUMN IF NOT EXISTS email VARCHAR(100) AFTER passenger_name,
  ADD COLUMN IF NOT EXISTS phone VARCHAR(50) AFTER email,
  ADD COLUMN IF NOT EXISTS flight_no VARCHAR(50) AFTER travel_class,
  ADD COLUMN IF NOT EXISTS seats VARCHAR(200) AFTER flight_no,
  ADD COLUMN IF NOT EXISTS total_price DECIMAL(10,2) AFTER seats,
  ADD COLUMN IF NOT EXISTS booking_ref VARCHAR(50) AFTER total_price,
  ADD COLUMN IF NOT EXISTS status VARCHAR(50) DEFAULT 'Confirmed' AFTER booking_ref;
