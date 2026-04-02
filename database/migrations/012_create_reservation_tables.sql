-- Migration to create tables for school borrowing/reservation system

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lrn CHAR(12) UNIQUE NOT NULL,
    first_name VARCHAR(255) NOT NULL,
    middle_name VARCHAR(255),
    last_name VARCHAR(255) NOT NULL,
    department ENUM('Junior High School','Senior High School') NOT NULL,
    grade_level ENUM('7','8','9','10','11','12') NOT NULL,
    strand ENUM('ICT','TECHPRO','AFA','HUMSS','ACADEMIC') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    teacher_level ENUM('Teacher 1','Teacher 2','Teacher 3','Teacher 4','Teacher 5','Master Teacher 1','Master Teacher 2','Master Teacher 3','Master Teacher 4','Master Teacher 5','Principal 1','Principal 2','Principal 3','Administrative Faculty') NOT NULL,
    department ENUM('Senior High School','Junior High School') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    serial_id VARCHAR(255) UNIQUE NULL,
    quantity INT NOT NULL DEFAULT 0,
    available INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_type ENUM('student','faculty') NOT NULL,
    user_id INT NOT NULL,
    item_id INT NOT NULL,
    reserved_date DATE NOT NULL,
    return_by DATE NOT NULL,
    status ENUM('pending','accepted','cancelled','borrowed','returned') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
);
