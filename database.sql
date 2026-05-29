-- Run this in phpMyAdmin or MySQL CLI to set up the database

CREATE DATABASE IF NOT EXISTS employee_db;
USE employee_db;

CREATE TABLE IF NOT EXISTS employees (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL,
    email       VARCHAR(100)    NOT NULL UNIQUE,
    department  VARCHAR(100)    NOT NULL,
    position    VARCHAR(100)    NOT NULL,
    salary      DECIMAL(10, 2)  NOT NULL,
    hired_at    DATE            NOT NULL,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
);

-- Sample data
INSERT INTO employees (name, email, department, position, salary, hired_at) VALUES
('Juan dela Cruz',   'juan@company.com',   'Engineering',  'Software Engineer',  55000.00, '2022-03-15'),
('Maria Santos',     'maria@company.com',  'HR',           'HR Manager',         48000.00, '2021-07-01'),
('Pedro Reyes',      'pedro@company.com',  'Finance',      'Accountant',         45000.00, '2023-01-10');
