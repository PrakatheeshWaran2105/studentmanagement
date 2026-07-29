CREATE DATABASE IF NOT EXISTS workshop_student_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE workshop_student_db;

CREATE TABLE users(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'student') DEFAULT 'admin',
  profile_image VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE students(
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_code VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  profile_image VARCHAR(255) NULL,
  phone VARCHAR(15) NOT NULL,
  department VARCHAR(100) NOT NULL,
  college_name VARCHAR(200),
  workshop_name VARCHAR(150) NOT NULL,
  workshop_date DATE,
  status ENUM('pending','active','completed') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);