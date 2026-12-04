CREATE DATABASE IF NOT EXISTS amu_ecsf_learning
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE amu_ecsf_learning;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    student_id VARCHAR(50) NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','student') NOT NULL DEFAULT 'student',
    year_level ENUM('Freshman','2nd Year','3rd Year','4th Year','5th Year') NULL,
    department VARCHAR(150) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE materials (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NULL,
    material_type ENUM(
      'Lecture Notes','PDF Books','Assignments','Past Exams','PowerPoint',
      'Lab Manuals','Reference Materials','Tutorial Videos','Research Papers','Other Documents'
    ) NOT NULL,
    department VARCHAR(150) NOT NULL,
    year_level ENUM('Freshman','2nd Year','3rd Year','4th Year','5th Year') NOT NULL,
    course_code VARCHAR(50) NULL,
    course_name VARCHAR(180) NULL,
    semester ENUM('Semester 1','Semester 2','Both / Not Specified') NOT NULL DEFAULT 'Both / Not Specified',
    original_name VARCHAR(255) NOT NULL,
    stored_name VARCHAR(255) NOT NULL UNIQUE,
    mime_type VARCHAR(120) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL,
    uploaded_by INT UNSIGNED NOT NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    admin_note VARCHAR(500) NULL,
    reviewed_by INT UNSIGNED NULL,
    reviewed_at DATETIME NULL,
    downloads INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_material_uploader FOREIGN KEY (uploaded_by) REFERENCES users(id),
    CONSTRAINT fk_material_reviewer FOREIGN KEY (reviewed_by) REFERENCES users(id),
    INDEX idx_material_browse (status, department, year_level, material_type),
    INDEX idx_material_course (course_code, course_name)
) ENGINE=InnoDB;
