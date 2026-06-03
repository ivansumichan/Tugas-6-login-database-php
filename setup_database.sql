CREATE DATABASE IF NOT EXISTS modul6;
USE modul6;

CREATE TABLE IF NOT EXISTS users (
    id INT(20) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(20) NOT NULL,
    password VARCHAR(32) NOT NULL  
);

INSERT INTO users (username, password) VALUES 
('admin', MD5('admin123'));
 
 SELECT MD5('admin123');
 