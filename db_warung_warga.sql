CREATE DATABASE db_warung_warga;

USE db_warung_warga;

-- Tabel Produk
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(50),
    buy_price DECIMAL(10, 2),
    sell_price DECIMAL(10, 2),
    stock INT DEFAULT 0
);

-- Tabel Transaksi (Header)
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2),
    total_profit DECIMAL(10, 2)
);

-- Tabel Detail Transaksi (Item dalam satu transaksi)
CREATE TABLE transaction_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT,
    product_name VARCHAR(255),
    qty INT,
    price DECIMAL(10, 2),
    buy_price DECIMAL(10, 2),
    FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE
);