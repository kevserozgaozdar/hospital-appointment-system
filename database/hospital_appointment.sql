CREATE DATABASE IF NOT EXISTS hospital_appointment
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hospital_appointment;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    phone VARCHAR(40) NULL,
    birth_date DATE NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('patient', 'admin') NOT NULL DEFAULT 'patient',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NULL,
    phone VARCHAR(40) NULL,
    photo VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_doctors_department
        FOREIGN KEY (department_id) REFERENCES departments(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_id INT NULL,
    appointment_at DATETIME NOT NULL,
    status ENUM('pending', 'approved', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_appointments_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_appointments_doctor
        FOREIGN KEY (doctor_id) REFERENCES doctors(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    INDEX idx_appointments_doctor_time (doctor_id, appointment_at),
    INDEX idx_appointments_user (user_id)
) ENGINE=InnoDB;

INSERT IGNORE INTO departments (name) VALUES
('Kardiyoloji'),
('Dahiliye'),
('Ortopedi'),
('Goz Hastaliklari'),
('Cocuk Sagligi');

INSERT INTO doctors (department_id, name, email, phone)
SELECT id, 'Dr. Ayse Demir', 'ayse.demir@hospital.test', '0212 000 10 01'
FROM departments
WHERE name = 'Kardiyoloji'
  AND NOT EXISTS (SELECT 1 FROM doctors WHERE email = 'ayse.demir@hospital.test');

INSERT INTO doctors (department_id, name, email, phone)
SELECT id, 'Dr. Mehmet Kaya', 'mehmet.kaya@hospital.test', '0212 000 10 02'
FROM departments
WHERE name = 'Dahiliye'
  AND NOT EXISTS (SELECT 1 FROM doctors WHERE email = 'mehmet.kaya@hospital.test');

INSERT INTO doctors (department_id, name, email, phone)
SELECT id, 'Dr. Elif Arslan', 'elif.arslan@hospital.test', '0212 000 10 03'
FROM departments
WHERE name = 'Ortopedi'
  AND NOT EXISTS (SELECT 1 FROM doctors WHERE email = 'elif.arslan@hospital.test');

INSERT INTO doctors (department_id, name, email, phone)
SELECT id, 'Dr. Can Yilmaz', 'can.yilmaz@hospital.test', '0212 000 10 04'
FROM departments
WHERE name = 'Goz Hastaliklari'
  AND NOT EXISTS (SELECT 1 FROM doctors WHERE email = 'can.yilmaz@hospital.test');

INSERT INTO doctors (department_id, name, email, phone)
SELECT id, 'Dr. Zeynep Celik', 'zeynep.celik@hospital.test', '0212 000 10 05'
FROM departments
WHERE name = 'Cocuk Sagligi'
  AND NOT EXISTS (SELECT 1 FROM doctors WHERE email = 'zeynep.celik@hospital.test');

-- Demo admin kullanicisi:
-- E-posta: admin@hospital.test
-- Sifre: admin123
-- Ilk giriste PHP tarafinda guvenli hash ile otomatik guncellenir.
INSERT IGNORE INTO users (name, email, password_hash, role) VALUES
('Admin Kullanici', 'admin@hospital.test', 'admin123', 'admin');
