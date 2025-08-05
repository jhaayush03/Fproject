-- EduConnect Database Setup Script
-- Run this script in your MySQL database to set up the required table

-- Create database (if it doesn't exist)
CREATE DATABASE IF NOT EXISTS educonnect_db;

-- Use the database
USE educonnect_db;

-- Create contact_submissions table
CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(255) NOT NULL,
    student_email VARCHAR(255) NOT NULL,
    student_phone VARCHAR(50) NOT NULL,
    parents_phone VARCHAR(50) NOT NULL,
    address TEXT NOT NULL,
    class VARCHAR(100) NOT NULL,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (student_email),
    INDEX idx_date (submission_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create admin users table (for future use)
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (username: admin123, password: 12Admin@3)
-- Note: In production, use password_hash() function for better security
INSERT INTO admin_users (username, password_hash, email) VALUES 
('admin123', '12Admin@3', 'admin@educonnect.ae')
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);

-- Create indexes for better performance
CREATE INDEX idx_student_name ON contact_submissions(student_name);
CREATE INDEX idx_class ON contact_submissions(class);

-- Show table structure
DESCRIBE contact_submissions;
DESCRIBE admin_users;

-- Show sample data (will be empty initially)
SELECT 'Contact Submissions Table:' as info;
SELECT COUNT(*) as total_submissions FROM contact_submissions;

SELECT 'Admin Users Table:' as info;
SELECT username, email, created_at FROM admin_users;

-- Grant permissions (adjust as needed for your setup)
-- GRANT ALL PRIVILEGES ON educonnect_db.* TO 'your_username'@'localhost';
-- FLUSH PRIVILEGES;

SELECT 'Database setup completed successfully!' as status; 