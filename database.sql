-- Aj's Todo List - MySQL Database Setup
-- Import this file into phpMyAdmin or run via CLI

CREATE DATABASE IF NOT EXISTS ajtodolist;
USE ajtodolist;

CREATE TABLE IF NOT EXISTS tasks (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  status ENUM('todo', 'inprogress', 'completed', 'overdue') DEFAULT 'todo',
  date DATE,
  time TIME,
  tags JSON,
  assignee VARCHAR(50),
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_date (date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Sample data (optional)
INSERT INTO tasks (title, status, date, time, tags, assignee, description) VALUES
('Plan onboarding flow', 'todo', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:00', '["design", "ux"]', 'AJ', 'Sketch screens for new users.'),
('Fix login bug', 'inprogress', CURDATE(), '14:00', '["bug", "backend"]', 'MK', 'Investigate token refresh issue.'),
('Email campaign', 'completed', DATE_SUB(CURDATE(), INTERVAL 3 DAY), '09:00', '["marketing"]', 'LD', 'Send holiday promo emails.'),
('Prepare invoice', 'overdue', DATE_SUB(CURDATE(), INTERVAL 1 DAY), '12:00', '["finance"]', 'AJ', 'Invoice for client X was missed.');
