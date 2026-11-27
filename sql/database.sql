CREATE DATABASE IF NOT EXISTS funaab_department CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE funaab_department;

CREATE TABLE IF NOT EXISTS student_registrations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    matric_number VARCHAR(30) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    programme VARCHAR(150) NOT NULL,
    level VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_matric (matric_number),
    UNIQUE KEY unique_email (email)
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
