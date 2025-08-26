-- Student Management System Database Setup

CREATE DATABASE IF NOT EXISTS studentms;
USE studentms;

-- Admin table
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL
);

-- Insert default admin (username: admin, password: admin123)
INSERT INTO admin (username, password) VALUES ('admin', MD5('admin123'))
ON DUPLICATE KEY UPDATE username=username;

-- Students table
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(100),
  age INT,
  gender VARCHAR(10),
  course VARCHAR(100)
);
