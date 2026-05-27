CREATE DATABASE IF NOT EXISTS elderly_helping_system;

USE elderly_helping_system;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  phone_number VARCHAR(20),
  age INT,
  address TEXT,
  medical_condition TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE emergency_contacts (
  contact_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  contact_name VARCHAR(100),
  relationship VARCHAR(50),
  phone_number VARCHAR(20),
  email VARCHAR(100),
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE help_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  request_type VARCHAR(100),
  description TEXT,
  status VARCHAR(50) DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);