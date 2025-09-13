USE mockdb;

CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(255) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL, -- Storing hashed passwords
email VARCHAR(255) NOT NULL UNIQUE,
user_type ENUM('client', 'freelancer') NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);