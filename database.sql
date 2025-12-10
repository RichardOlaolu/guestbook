-- Database setup for Guestbook application
-- This script creates the necessary table to store guest names

-- For MySQL
CREATE TABLE IF NOT EXISTS guests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create an index on name for faster lookups
CREATE INDEX idx_name ON guests(name);

-- Optional: Create a sample data insertion
-- INSERT INTO guests (name, email, message) VALUES 
-- ('Alice Johnson', 'alice@example.com', 'Happy to be here'),
-- ('Bob Smith', 'bob@example.com', 'Great event'),
-- ('Charlie Oconnor', 'charlie@example.com', NULL);
