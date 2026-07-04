CREATE DATABASE IF NOT EXISTS clinic_appointment_crm_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE clinic_appointment_crm_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_users_email (email)
);

CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    gender ENUM('Male','Female') NOT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_patients_name (name),
    INDEX idx_patients_email (email)
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,

    appointment_code VARCHAR(30) NOT NULL UNIQUE,

    patient_name VARCHAR(100) NOT NULL,

    patient_email VARCHAR(150) NOT NULL,

    appointment_date DATE NOT NULL,

    status ENUM(
        'Pending',
        'Confirmed',
        'Completed',
        'Cancelled'
    ) NOT NULL DEFAULT 'Pending',

    note TEXT,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_appointment_code (appointment_code),
    INDEX idx_patient_email (patient_email),
    INDEX idx_appointment_date (appointment_date),
    INDEX idx_status (status)
);