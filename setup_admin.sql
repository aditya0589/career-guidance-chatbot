-- Database setup for CMS Portal

-- 1. Ensure users table has role column
-- If this fails, the 'role' column likely already exists.
ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'user';

-- 2. Create the predefined admin user
-- Password is 'adminPassword123' hashed with BCRYPT
INSERT INTO users (username, email, password, role) 
VALUES ('admin', 'admin@example.com', '$2y$10$U/1pMhV6f.N9R9pP0I5.Oe1zXoX1Y3C5Z1f5G7R9T1X.W2E3R4T5Y', 'admin')
ON DUPLICATE KEY UPDATE role = 'admin';

-- 3. Ensure updates table exists
CREATE TABLE IF NOT EXISTS updates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    posted_on DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Note: Alumni table is assumed to exist based on alumni.php
