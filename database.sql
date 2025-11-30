
-- Database: daily_log
CREATE DATABASE IF NOT EXISTS daily_log DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE daily_log;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(191) NOT NULL,
  email VARCHAR(191) NOT NULL UNIQUE,
  password VARCHAR(191) NOT NULL,
  role ENUM('admin','employee') NOT NULL DEFAULT 'employee',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS tasks;
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  date DATE NOT NULL,
  time_slot VARCHAR(50) NOT NULL,
  task_details TEXT,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin (password stored as SHA256). Password: admin123
INSERT INTO users (name,email,password,role) VALUES
('Administrator','admin@example.com',SHA2('admin123',256),'admin');
