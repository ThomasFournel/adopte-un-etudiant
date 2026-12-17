USE `database`;

CREATE TABLE `professional` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    last_name VARCHAR(127) NOT NULL,
    first_name VARCHAR(127) NOT NULL,
    email VARCHAR(127) NOT NULL,
    password VARCHAR(255) NOT NULL,
    saved_students VARCHAR(255) NOT NULL DEFAULT ""
) ENGINE=InnoDB;

CREATE TABLE `student` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    last_name VARCHAR(127) NOT NULL,
    first_name VARCHAR(127) NOT NULL,
    email VARCHAR(127) NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_picture VARCHAR(31) NOT NULL DEFAULT "",
    wants_stage BOOLEAN NOT NULL DEFAULT 0,
    wants_alternance BOOLEAN NOT NULL DEFAULT 0,
    -- wanted ENUM('alternance', 'stage') NOT NULL DEFAULT `alternance`,
    spe ENUM('dev', 'crea', 'market') NULL DEFAULT NULL,
    grade TINYINT(1) NOT NULL DEFAULT 0
    -- grade INT NOT NULL DEFAULT 0 CHECK (grade between 1 and 5)
) ENGINE=InnoDB;

CREATE TABLE `student_page` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    skills VARCHAR(1023) NOT NULL,
    experiences VARCHAR(1023) NOT NULL,
    tools VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    projects_order VARCHAR(255) NULL,
    CONSTRAINT `fk_student_id` FOREIGN KEY (`student_id`) REFERENCES `student`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE `student_project` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(15) NULL,
    project_date DATE NOT NULL,
    created_at DATE NOT NULL DEFAULT (CURRENT_DATE)
)

CREATE TABLE `admin` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(127) NOT NULl,
    password VARCHAR(255) NOT NULL
)