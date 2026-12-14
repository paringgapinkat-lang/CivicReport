CREATE DATABASE IF NOT EXISTS civicreport_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE civicreport_db;
CREATE TABLE users(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('citizen','admin') NOT NULL DEFAULT 'citizen',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE reports(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id INT UNSIGNED NOT NULL,report_code VARCHAR(30) NOT NULL UNIQUE,category ENUM('Road Damage','Streetlight','Drainage','Public Facility','Other') NOT NULL,location VARCHAR(255) NOT NULL,description TEXT NOT NULL,status ENUM('Pending','Verified','In Progress','Resolved','Rejected') NOT NULL DEFAULT 'Pending',admin_note VARCHAR(1000) NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB;
-- Register an account first, then promote it to admin with:
-- UPDATE users SET role='admin' WHERE email='your-email@example.com';
