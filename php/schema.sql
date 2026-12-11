CREATE DATABASE IF NOT EXISTS newswave_db CHARACTER SET utf8mb4;
USE newswave_db;

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL DEFAULT '',
    author VARCHAR(100) NOT NULL,
    published_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    dob DATE NULL,
    interests VARCHAR(255) NOT NULL DEFAULT ''
);

CREATE TABLE subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE
);

INSERT INTO articles (title, category, description, image, author, published_at) VALUES
('Students Build a Solar Powered Weather Station', 'Science', 'A student team has built a small weather station that runs completely on solar power. It records temperature and humidity every few minutes and stores the readings for later study. The team now wants to add a rain sensor and share the data with nearby schools.', 'images/solar.jpg', 'Staff Reporter', '2026-12-05 10:00:00'),
('Phone Makers Turn Attention to Battery Life', 'Gadgets', 'Many buyers say they care more about battery life than a thinner phone. Larger batteries and power saving software can help a phone last through a busy day. Lowering screen brightness is still one of the easiest ways to save charge.', 'images/phone.jpg', 'Staff Reporter', '2026-12-03 10:00:00'),
('Simple Habits That Keep Your Passwords Safe', 'Technology', 'Using the same password everywhere is risky, because one leak can open many accounts. A password manager can create and remember a different password for every website. Turning on two step verification adds one more layer of protection.', 'images/lock.jpg', 'Staff Reporter', '2026-12-01 10:00:00'),
('Line Following Robots Take Over the Lab', 'Technology', 'Beginners often start robotics by making a robot that follows a black line. The robot uses light sensors to find the line and two motors to steer. The project teaches wiring, programming and patient testing.', 'images/robot.jpg', 'Staff Reporter', '2026-11-28 10:00:00'),
('Why Short Screen Breaks Help Your Eyes', 'Health', 'Looking at a screen for a long time can leave your eyes tired and dry. Every twenty minutes, look at something far away for about twenty seconds. Good room lighting and regular blinking also help.', 'images/eye.jpg', 'Staff Reporter', '2026-11-25 10:00:00');
