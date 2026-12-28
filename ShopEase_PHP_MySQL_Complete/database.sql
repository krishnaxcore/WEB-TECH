CREATE DATABASE IF NOT EXISTS shopease_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopease_db;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  category VARCHAR(80) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  tag VARCHAR(60) DEFAULT '',
  image TEXT,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(30) DEFAULT '',
  subject VARCHAR(180) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS newsletter_subscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(160) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

INSERT INTO products (name, category, price, tag, image, description) VALUES
('Everyday Headphones','Electronics',1899,'BESTSELLER','https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=85','Comfortable headphones for music, study sessions and everyday listening.'),
('Classic Canvas Tote','Accessories',699,'EVERYDAY PICK','https://images.unsplash.com/photo-1590870880695-2e2d4f1b8b0f?auto=format&fit=crop&w=800&q=85','A simple, roomy tote to carry your daily essentials.'),
('Minimal Wrist Watch','Accessories',1499,'TIMELESS','https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=85','A clean, minimal watch that goes with almost anything.'),
('Soft Cotton Hoodie','Clothing',1299,'SOFT & EASY','https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=800&q=85','An easy layer for cool evenings and relaxed weekends.'),
('Desk Buddy Lamp','Home',999,'DESK FAVOURITE','https://images.unsplash.com/photo-1509423350716-97f9360b4e09?auto=format&fit=crop&w=800&q=85','A warm little lamp for your study table or bedside.'),
('Wireless Mini Speaker','Electronics',1599,'GOOD SOUND','https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=800&q=85','Compact sound for your room, desk or small get-togethers.'),
('Daily Water Bottle','Home',499,'DAILY ESSENTIAL','https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=85','A reusable bottle to keep close through your busy day.'),
('Comfy Everyday Sneakers','Clothing',2199,'ON THE GO','https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=85','Versatile sneakers made for everyday plans and walks.');

-- Admin user is created automatically on first visit to admin/setup_admin.php.
