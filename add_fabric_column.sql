-- Run this ONCE in phpMyAdmin > clothing_system > SQL.
ALTER TABLE custom_orders ADD COLUMN fabric VARCHAR(100) DEFAULT NULL AFTER size;
