CREATE DATABASE todo_app;
USE todo_app;
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  priority ENUM('low','medium','high') DEFAULT 'medium',
  done TINYINT(1) DEFAULT 0
);
