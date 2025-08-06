
DROP DATABASE IF EXISTS doctor_app;
CREATE DATABASE doctor_app;
USE doctor_app;

CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(100),
    subscription_end DATE
);

CREATE TABLE doctor_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT,
    day VARCHAR(20),
    start_time TIME,
    end_time TIME
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT,
    date DATE,
    time TIME,
    patient_name VARCHAR(100),
    phone VARCHAR(20),
    issue TEXT
);
