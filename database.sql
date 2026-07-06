-- ============================================
-- BARANGAY HEALTH CARE SYSTEM DATABASE
-- FINAL VERSION
-- ============================================

CREATE DATABASE IF NOT EXISTS health_system_db;
USE health_system_db;

-- ============================================
-- USER ACCOUNT TABLE
-- ============================================

CREATE TABLE user_account (

    user_id INT AUTO_INCREMENT PRIMARY KEY,

    username VARCHAR(50) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    role ENUM('administrator','health_worker','patient') NOT NULL

);

-- ============================================
-- PATIENT TABLE
-- ============================================

CREATE TABLE patient (

    patient_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NULL,

    fullname VARCHAR(100) NOT NULL,

    birthdate DATE NOT NULL,

    gender ENUM('Male','Female') NOT NULL,

    address VARCHAR(255) NOT NULL,

    FOREIGN KEY (user_id)

    REFERENCES user_account(user_id)

);

-- ============================================
-- CONSULTATION TABLE
-- ============================================

CREATE TABLE consultation (

    consultation_id INT AUTO_INCREMENT PRIMARY KEY,

    patient_id INT NOT NULL,

    consult_id VARCHAR(50) NOT NULL,

    diagnosis VARCHAR(255) NOT NULL,

    address VARCHAR(255) NOT NULL,

    notes TEXT NOT NULL,

    FOREIGN KEY (patient_id)

    REFERENCES patient(patient_id)

);

-- ============================================
-- PRESCRIPTION TABLE
-- ============================================

CREATE TABLE prescription (

    prescription_id INT AUTO_INCREMENT PRIMARY KEY,

    consultation_id INT NOT NULL,

    medicine VARCHAR(100) NOT NULL,

    dosage VARCHAR(100) NOT NULL,

    FOREIGN KEY (consultation_id)

    REFERENCES consultation(consultation_id)

);

-- ============================================
-- IMMUNIZATION TABLE
-- ============================================

CREATE TABLE immunization (

    immunization_id INT AUTO_INCREMENT PRIMARY KEY,

    patient_id INT NOT NULL,

    vaccine_name VARCHAR(100) NOT NULL,

    dose_number INT NOT NULL,

    date_given DATE NOT NULL,

    FOREIGN KEY (patient_id)

    REFERENCES patient(patient_id)

);

-- ============================================
-- MEDICAL HISTORY TABLE
-- ============================================

CREATE TABLE medical_history (

    history_id INT AUTO_INCREMENT PRIMARY KEY,

    patient_id INT NOT NULL,

    illness VARCHAR(100) NOT NULL,

    description TEXT NOT NULL,

    FOREIGN KEY (patient_id)

    REFERENCES patient(patient_id)

);

-- ============================================
-- HOUSEHOLD TABLE
-- ============================================

CREATE TABLE household (

    household_id INT AUTO_INCREMENT PRIMARY KEY,

    patient_id INT NOT NULL,

    household_address VARCHAR(255) NOT NULL,

    FOREIGN KEY (patient_id)

    REFERENCES patient(patient_id)

);