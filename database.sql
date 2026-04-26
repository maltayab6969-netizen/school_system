CREATE DATABASE IF NOT EXISTS school_system;
USE school_system;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    academic_id VARCHAR(20) UNIQUE,
    name VARCHAR(100),
    photo_path VARCHAR(255),
    status ENUM('حاضر', 'غائب') DEFAULT 'غائب',
    attendance_time DATETIME NULL
);
