-- Create New Database
CREATE DATABASE IF NOT EXISTS real_estate_db;
USE real_estate_db;

-- Copy Users Table
CREATE TABLE users LIKE food_new_db.users;
INSERT INTO users SELECT * FROM food_new_db.users;

-- Copy Roles Table
CREATE TABLE roles LIKE food_new_db.roles;
INSERT INTO roles SELECT * FROM food_new_db.roles;

-- Copy Settings Table
CREATE TABLE settings LIKE food_new_db.settings;
INSERT INTO settings SELECT * FROM food_new_db.settings;

-- Copy Activity Logs
CREATE TABLE activity_logs LIKE food_new_db.activity_logs;
INSERT INTO activity_logs SELECT * FROM food_new_db.activity_logs;

-- Copy Inquiries (New table we just made)
CREATE TABLE inquiries LIKE food_new_db.inquiries;
INSERT INTO inquiries SELECT * FROM food_new_db.inquiries;

-- Copy and Rename Sample Items -> Properties
CREATE TABLE properties LIKE food_new_db.sample_items;
INSERT INTO properties SELECT * FROM food_new_db.sample_items;

-- Drop Old Database (Optional, but good for cleanup. Commented out for safety)
-- DROP DATABASE food_new_db;
