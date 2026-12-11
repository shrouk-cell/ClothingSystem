-- Run this ONCE in phpMyAdmin > clothing_system > SQL.
-- The fabric column was added in the previous update. Do not add it again.
ALTER TABLE custom_orders
  ADD COLUMN customer_name VARCHAR(100) DEFAULT NULL,
  ADD COLUMN customer_email VARCHAR(150) DEFAULT NULL,
  ADD COLUMN customer_phone VARCHAR(20) DEFAULT NULL,
  ADD COLUMN shipping_address TEXT DEFAULT NULL,
  ADD COLUMN customer_city VARCHAR(100) DEFAULT NULL,
  ADD COLUMN payment_method VARCHAR(50) DEFAULT NULL,
  ADD COLUMN final_price DECIMAL(10,2) DEFAULT NULL;
