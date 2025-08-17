CREATE DATABASE IF NOT EXISTS bahuda_yatra;

USE bahuda_yatra;

CREATE TABLE IF NOT EXISTS volunteers(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT,
    register_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
);