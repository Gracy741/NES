CREATE DATABASE IF NOT EXISTS strong_commerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE strong_commerce;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(200) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE,
  description TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(200) NOT NULL,
  short_desc VARCHAR(255) NOT NULL,
  long_desc TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock_count INT NOT NULL DEFAULT 50,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

ALTER TABLE products ADD COLUMN IF NOT EXISTS stock_count INT NOT NULL DEFAULT 50;

CREATE TABLE IF NOT EXISTS reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  reviewer VARCHAR(120) NOT NULL,
  rating TINYINT NOT NULL,
  comment TEXT NOT NULL,
  video_url VARCHAR(255) NULL,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(150) NOT NULL,
  address TEXT NOT NULL,
  phone VARCHAR(50) NOT NULL,
  parcel_route VARCHAR(80) NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  order_status VARCHAR(50) NOT NULL DEFAULT 'Processing',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE orders ADD COLUMN IF NOT EXISTS order_status VARCHAR(50) NOT NULL DEFAULT 'Processing';

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(200) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS coupons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  discount_percent TINYINT NOT NULL,
  expiry_date DATE NOT NULL
);

INSERT INTO categories (name, slug, description) VALUES
('Women','women','Trending fashion for women, from classic to modern styles.'),
('Men','men','Premium men clothing and accessories for every look.'),
('Electronics','electronics','Smart devices and gadgets for the home and office.'),
('Home','home','Home essentials, decor, and comfort products.');

INSERT INTO products (category_id, name, short_desc, long_desc, price, stock_count) VALUES
(1, 'Floral Summer Dress', 'Elegant summer dress in lightweight fabric.', 'A comfortable and stylish floral dress for daily wear and special outings.', 1499.00, 12),
(1, 'Leather Handbag', 'Classic leather handbag with modern lining.', 'Durable handbag with multiple pockets and chic style for every day.', 2499.00, 8),
(2, 'Slim Fit Shirt', 'Classic slim fit shirt for corporate and casual.', 'Oxford cloth shirt designed to provide a sharp, polished look with comfort.', 999.00, 15),
(2, 'Sports Sneakers', 'Comfortable sneakers for all-day wear.', 'Modern sneakers with breathable mesh and sturdy soles for active days.', 1799.00, 10),
(3, 'Wireless Earbuds', 'Noise-cancelling wireless earbuds.', 'High-quality sound, long battery, and compact charging case for daily use.', 3499.00, 20),
(3, 'Smart Watch', 'Fitness smartwatch with health tracking.', 'Track your steps, monitor your heart rate, and receive notifications on the go.', 3999.00, 7),
(4, 'Accent Cushion Set', 'Set of decorative cushions for living room.', 'Add comfort and color to your sofa with this premium cushion set.', 799.00, 18),
(4, 'Desk Lamp', 'Minimalist LED desk lamp with adjustable brightness.', 'A sleek desk lamp offering eye-friendly lighting and modern design.', 1199.00, 14);

INSERT INTO reviews (product_id, reviewer, rating, comment) VALUES
(1, 'Anjali Sharma', 5, 'The dress fits beautifully and feels light. Great purchase!'),
(3, 'Rahul Verma', 4, 'Nice shirt quality and very comfortable for office wear.'),
(5, 'Priya Singh', 5, 'Sound quality is excellent and battery lasts long.');

INSERT INTO coupons (code, discount_percent, expiry_date) VALUES
('NES10', 10, '2030-12-31'),
('NES25', 25, '2030-12-31');
