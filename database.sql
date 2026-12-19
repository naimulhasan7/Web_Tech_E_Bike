CREATE DATABASE IF NOT EXISTS `E-ride-service` CHARACTER SET utf8mb4;
USE `E-ride-service`;

CREATE TABLE IF NOT EXISTS `users` (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(100) NOT NULL,
    email          VARCHAR(150) NOT NULL UNIQUE,
    password       VARCHAR(255) NOT NULL,
    mobile         VARCHAR(11)  NOT NULL,
    vehicle        ENUM('Bike','Scooter') NOT NULL,
    pickup_area    VARCHAR(150) NOT NULL,
    travel_purpose ENUM('University','Office','Personal') NOT NULL,
    emergency      VARCHAR(11)  NOT NULL,
    terms          TINYINT(1)   NOT NULL DEFAULT 1,
    category       VARCHAR(30)  NOT NULL DEFAULT 'Customer',
    created_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);
