CREATE DATABASE agri_business;
USE agri_business;

-- USERS TABLE
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  phone VARCHAR(15),
  password VARCHAR(255),
  role ENUM('admin','associate','user') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- FARMER / FRAME DETAILS
CREATE TABLE farmers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  name VARCHAR(100),
  phone VARCHAR(15),
  address TEXT,
  city VARCHAR(50),
  directions TEXT,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- EQUIPMENT
CREATE TABLE equipment (
  id INT AUTO_INCREMENT PRIMARY KEY,
  farmer_id INT,
  equipment_name VARCHAR(100),
  tracker_no VARCHAR(50),
  status ENUM('available','busy') DEFAULT 'available',
  FOREIGN KEY (farmer_id) REFERENCES farmers(id)
);

-- DOCUMENTS
CREATE TABLE documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  farmer_id INT,
  aadhar VARCHAR(255),
  pan VARCHAR(255),
  bank_details TEXT,
  FOREIGN KEY (farmer_id) REFERENCES farmers(id)
);

-- ASSOCIATE STAFF
CREATE TABLE associate_staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    associate_id INT,
    name VARCHAR(100),
    phone VARCHAR(15),
    role VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- FARMER VERIFICATION
ALTER TABLE farmers
ADD verification_status ENUM('pending','verified','rejected') DEFAULT 'pending',
ADD verified_by INT,
ADD verified_at DATETIME;


CREATE TABLE farmer_partner_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE,
    full_name VARCHAR(100),
    mobile VARCHAR(15),
    address TEXT,
    city VARCHAR(50),
    directions TEXT,

    aadhar_file VARCHAR(255),
    pan_file VARCHAR(255),
    bank_details TEXT,

    profile_status ENUM('pending','associate_approved','admin_approved','rejected')
        DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE farmer_partner_equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    equipment_name VARCHAR(100),
    equipment_photo VARCHAR(255),
    rent_rate DECIMAL(10,2),
    status ENUM('pending','approved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
