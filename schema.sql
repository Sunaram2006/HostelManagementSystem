-- Create the database
CREATE DATABASE IF NOT EXISTS hms_db;
USE hms_db;

-- 1. Table for the Warden's Login
CREATE TABLE IF NOT EXISTS wardens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table for Uploaded Student Data (From the College Admin)
CREATE TABLE IF NOT EXISTS college_students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_number VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    father_name VARCHAR(100) NOT NULL,
    mother_name VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    blood_group VARCHAR(5) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    course VARCHAR(50) NOT NULL,
    admission_year YEAR NOT NULL,
    is_claimed BOOLEAN DEFAULT 0,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Table for the Student's Registration Form
CREATE TABLE IF NOT EXISTS hostel_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_roll_number VARCHAR(20) NOT NULL,
    name VARCHAR(100) NOT NULL,
    personal_phone VARCHAR(15) NOT NULL,
    parent_phone VARCHAR(15) NOT NULL,
    local_guardian_name VARCHAR(100) DEFAULT NULL,
    blood_group VARCHAR(5) NOT NULL,
    aadhar_number VARCHAR(12) NOT NULL UNIQUE,
    city VARCHAR(50) NOT NULL,
    state VARCHAR(50) NOT NULL,
    present_address TEXT NOT NULL,
    permanent_address TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    room_number VARCHAR(10) DEFAULT NULL,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Foreign Key: Links this form strictly to the uploaded college data
    FOREIGN KEY (student_roll_number) REFERENCES college_students(roll_number) ON DELETE CASCADE
);

-- Insert a default warden account to get started (Password is 'admin123')
INSERT INTO wardens (username, password_hash) 
VALUES ('admin', '$2y$10$e.w3197l.8L/.2.2/o8o3.L3.z1.1.1.1.1.1.1.1.1.1.1.1.1');

--Changes made afterwards in hostel_resistrations table -
ALTER TABLE hostel_registrations 
ADD COLUMN guardian_phone VARCHAR(15) NULL AFTER local_guardian_name;

---changes made hostel_resistrations table 
ALTER TABLE hostel_registrations 
MODIFY student_photo LONGTEXT CHARACTER SET latin1,
MODIFY guardian_photo LONGTEXT CHARACTER SET latin1,
MODIFY fee_receipt LONGTEXT CHARACTER SET latin1;