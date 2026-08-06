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
  image_url VARCHAR(500) NULL,
  badge_tag VARCHAR(50) DEFAULT 'Popular',
  rating DECIMAL(3,1) DEFAULT 4.8,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

ALTER TABLE products ADD COLUMN IF NOT EXISTS image_url VARCHAR(500) NULL;
ALTER TABLE products ADD COLUMN IF NOT EXISTS badge_tag VARCHAR(50) DEFAULT 'Popular';
ALTER TABLE products ADD COLUMN IF NOT EXISTS rating DECIMAL(3,1) DEFAULT 4.8;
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

TRUNCATE TABLE categories;
TRUNCATE TABLE products;
TRUNCATE TABLE reviews;

INSERT INTO categories (id, name, slug, description) VALUES
(1, 'Women', 'women', 'Trending fashion for women, from classic to modern styles.'),
(2, 'Men', 'men', 'Premium men clothing and accessories for every look.'),
(3, 'Electronics', 'electronics', 'Smart devices and gadgets for the home and office.'),
(4, 'Home', 'home', 'Home essentials, decor, and comfort products.');

INSERT INTO products (id, category_id, name, short_desc, long_desc, price, stock_count, image_url, badge_tag, rating) VALUES
(1, 1, 'Floral Summer Dress', 'Elegant summer dress in lightweight fabric.', 'A comfortable and stylish floral dress for daily wear and special outings.', 1499.00, 12, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=600&q=80', 'Popular', 4.9),
(2, 1, 'Leather Handbag', 'Classic leather handbag with modern lining.', 'Durable handbag with multiple pockets and chic style for every day.', 2499.00, 8, 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80', 'Top Rated', 4.8),
(3, 2, 'Slim Fit Shirt', 'Classic slim fit shirt for corporate and casual.', 'Oxford cloth shirt designed to provide a sharp, polished look with comfort.', 999.00, 15, 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=600&q=80', 'Popular', 4.7),
(4, 2, 'Sports Sneakers', 'Comfortable sneakers for all-day wear.', 'Modern sneakers with breathable mesh and sturdy soles for active days.', 1799.00, 10, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80', 'Newest', 4.9),
(5, 3, 'Wireless Earbuds', 'Noise-cancelling wireless earbuds.', 'High-quality sound, long battery, and compact charging case for daily use.', 3499.00, 20, 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=600&q=80', 'Top Rated', 4.9),
(6, 3, 'Smart Watch', 'Fitness smartwatch with health tracking.', 'Track your steps, monitor your heart rate, and receive notifications on the go.', 3999.00, 7, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80', 'Newest', 4.8),
(7, 4, 'Accent Cushion Set', 'Set of decorative cushions for living room.', 'Add comfort and color to your sofa with this premium cushion set.', 799.00, 18, 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=600&q=80', 'Popular', 4.6),
(8, 4, 'Desk Lamp', 'Minimalist LED desk lamp with adjustable brightness.', 'A sleek desk lamp offering eye-friendly lighting and modern design.', 1199.00, 14, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=600&q=80', 'Top Rated', 4.7);

INSERT INTO reviews (product_id, reviewer, rating, comment) VALUES
(1, 'Anjali Sharma', 5, 'The dress fits beautifully and feels light. Great purchase!'),
(3, 'Rahul Verma', 4, 'Nice shirt quality and very comfortable for office wear.'),
(5, 'Priya Singh', 5, 'Sound quality is excellent and battery lasts long.');

INSERT INTO coupons (code, discount_percent, expiry_date) VALUES
('NES10', 10, '2030-12-31'),
('NES25', 25, '2030-12-31');
