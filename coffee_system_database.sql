/* ==========================================
   COFFEE SYSTEM FINAL V3
   Iskandar Muda Coffee
========================================== */

DROP DATABASE IF EXISTS coffee_system;
CREATE DATABASE coffee_system;
USE coffee_system;

/* ==========================================
   USERS
========================================== */

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','cashier','kitchen') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users(full_name,email,password,role)
VALUES
('Admin Utama','admin@coffee.com','123456','admin'),
('Cashier 1','cashier@coffee.com','123456','cashier'),
('Kitchen Staff','kitchen@coffee.com','123456','kitchen');

/* ==========================================
   TABLES
========================================== */

CREATE TABLE cafe_tables (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_number INT UNIQUE NOT NULL,
    qr_code VARCHAR(255),
    status ENUM('available','occupied') DEFAULT 'available'
);

INSERT INTO cafe_tables(table_number)
VALUES
(1),(2),(3),(4),(5),(6),(7),(8);

/* ==========================================
   CATEGORIES
========================================== */

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

INSERT INTO categories(category_name)
VALUES
('Coffee'),
('Non Coffee'),
('Food'),
('Dessert');

/* ==========================================
   MENU
========================================== */

CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price INT NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(category_id) REFERENCES categories(id)
);

/* SAMPLE MENU */

INSERT INTO menu(category_id,name,description,price,stock)
VALUES
(1,'Espresso','Strong coffee shot',18000,20),
(1,'Cappuccino','Coffee with milk foam',28000,20),
(1,'Latte','Creamy milk coffee',30000,20),
(2,'Matcha Latte','Japanese green tea',32000,15),
(2,'Chocolate','Premium chocolate drink',25000,15),
(3,'Croissant','Butter pastry',22000,15),
(3,'French Fries','Crispy fries',20000,15),
(4,'Cheesecake','Soft cheese cake',35000,10);

/* ==========================================
   ORDERS
========================================== */

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    total_amount INT DEFAULT 0,
    status ENUM(
        'pending',
        'preparing',
        'ready',
        'completed',
        'cancelled'
    ) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(table_id) REFERENCES cafe_tables(id)
);

/* ==========================================
   ORDER ITEMS
========================================== */

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_id INT NOT NULL,
    quantity INT NOT NULL,
    price INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY(menu_id) REFERENCES menu(id)
);

/* ==========================================
   PAYMENTS
========================================== */

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_method ENUM(
        'cash',
        'qris',
        'transfer'
    ) NOT NULL,
    amount_paid INT NOT NULL,
    payment_status ENUM(
        'unpaid',
        'paid'
    ) DEFAULT 'unpaid',
    paid_at TIMESTAMP NULL,
    FOREIGN KEY(order_id) REFERENCES orders(id)
);

/* ==========================================
   EXPENSES
========================================== */

CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expense_name VARCHAR(100),
    amount INT NOT NULL,
    expense_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

/* ==========================================
   ACTIVITY LOGS
========================================== */

CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    activity TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(user_id) REFERENCES users(id)
);