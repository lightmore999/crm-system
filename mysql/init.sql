CREATE DATABASE IF NOT EXISTS crm_database 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE crm_database;

CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    status ENUM('new', 'active', 'inactive') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Тестовые данные
INSERT INTO clients (name, email, phone, status) VALUES
('Иван Иванов', 'ivan@mail.ru', '+79991112233', 'active'),
('Мария Петрова', 'maria@mail.ru', '+79994445566', 'new'),
('Алексей Сидоров', 'alex@mail.ru', '+79997778899', 'inactive');