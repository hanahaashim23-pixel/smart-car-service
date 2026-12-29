CREATE DATABASE IF NOT EXISTS smart_car_service CHARACTER SET utf8mb4;
USE smart_car_service;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer'
);

CREATE TABLE IF NOT EXISTS cars (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  plate VARCHAR(20) NOT NULL,
  make VARCHAR(50) NOT NULL,
  model VARCHAR(50) NOT NULL,
  year SMALLINT NOT NULL,
  mileage INT NOT NULL,
  last_service_mileage INT NOT NULL DEFAULT 0,
  last_service_date DATE NULL,
  driving_style ENUM('city','highway','mixed') NOT NULL DEFAULT 'mixed',
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
);

INSERT IGNORE INTO services (name) VALUES
  ('Oil change'), ('Tire rotation'), ('Brake inspection'), ('Full engine check-up');

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  car_id INT NOT NULL,
  service_id INT NOT NULL,
  slot_date DATE NOT NULL,
  slot_time TIME NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Booked',
  UNIQUE KEY one_booking_per_slot (slot_date, slot_time),
  FOREIGN KEY (car_id) REFERENCES cars(id),
  FOREIGN KEY (service_id) REFERENCES services(id)
);
