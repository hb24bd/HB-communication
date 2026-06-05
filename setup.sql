CREATE DATABASE IF NOT EXISTS isp_dashboard;
USE isp_dashboard;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS billing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert sample data
INSERT INTO users (username, password_hash, email) VALUES
('admin', '$2y$10$8fYXYXSr3VxQ7vO9qX8K/.U8QvL0Q8QvL0Q8QvL0Q8QvL0Q8Qv9jG', 'admin@hbcommunication.com'),
('john_doe', '$2y$10$8fYXYXSr3VxQ7vO9qX8K/.U8QvL0Q8QvL0Q8QvL0Q8QvL0Q8Qv9jG', 'john@example.com'),
('jane_smith', '$2y$10$8fYXYXSr3VxQ7vO9qX8K/.U8QvL0Q8QvL0Q8QvL0Q8QvL0Q8Qv9jG', 'jane@example.com');

INSERT INTO billing (user_id, amount, status, due_date) VALUES
(1, 500.00, 'Paid', '2026-07-05'),
(2, 450.00, 'Pending', '2026-06-15'),
(3, 600.00, 'Paid', '2026-06-10');