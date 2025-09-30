-- NTU Food Portal schema
CREATE DATABASE IF NOT EXISTS ntu_food_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ntu_food_portal;

CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  order_date DATETIME NOT NULL,
  order_type ENUM('Pickup','Delivery') NOT NULL,
  address VARCHAR(200) NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'Received',
  total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  FOREIGN KEY (customer_id) REFERENCES customers(id)
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  item_name VARCHAR(100) NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id)
);

CREATE TABLE IF NOT EXISTS feedback (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL,
  rating INT NOT NULL,
  comments VARCHAR(500) NOT NULL,
  submitted_at DATETIME NOT NULL
);
