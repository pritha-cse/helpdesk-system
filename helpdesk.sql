-- ================================
-- DATABASE: helpdesk
-- ================================

DROP DATABASE IF EXISTS helpdesk;
CREATE DATABASE helpdesk;
USE helpdesk;

-- ================================
-- USERS
-- ================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','agent','user') DEFAULT 'user',
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name,email,password,role) VALUES
('Admin','admin@helpdesk.com',MD5('admin123'),'admin'),
('Agent','agent@helpdesk.com',MD5('agent123'),'agent'),
('User','user@helpdesk.com',MD5('user123'),'user');

-- ================================
-- DEPARTMENTS
-- ================================
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100)
);

INSERT INTO departments (name) VALUES
('Technical'),
('Testing'),
('Design'),
('Security');

-- ================================
-- TICKETS (CORE)
-- ================================
CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_code VARCHAR(20),
    user_id INT,
    subject VARCHAR(255),
    message TEXT,
    department_id INT,
    priority ENUM('High','Medium','Low') DEFAULT 'Medium',
    status ENUM('Open','In Progress','Resolved','Closed') DEFAULT 'Open',
    assigned_to INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================================
-- TICKET REPLIES
-- ================================
CREATE TABLE ticket_replies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT,
    user_id INT,
    reply TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================================
-- ATTACHMENTS
-- ================================
CREATE TABLE attachments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT,
    file_name VARCHAR(255),
    file_path VARCHAR(255),
    uploaded_by INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================================
-- NOTIFICATIONS
-- ================================
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT,
    is_read TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================================
-- SLA (BASIC)
-- ================================
CREATE TABLE sla (
    priority ENUM('High','Medium','Low') PRIMARY KEY,
    hours INT
);

INSERT INTO sla VALUES
('High',4),
('Medium',8),
('Low',24);

-- ================================
-- KNOWLEDGE BASE
-- ================================
CREATE TABLE knowledge_base (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    content TEXT,
    visibility ENUM('public','internal') DEFAULT 'public',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================================
-- REPORT VIEW (OPTIONAL)
-- ================================
CREATE VIEW ticket_report AS
SELECT status, COUNT(*) total FROM tickets GROUP BY status;
