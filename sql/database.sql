-- =====================================================================
--  MONEY TRACKER 2.0  -  database.sql  (everything in one file)
--  Run it on an empty server:  mysql -u root -p < sql/database.sql
--  Test accounts (password for both: Test1234)
--      salma@test.ma     youssef@test.ma
-- =====================================================================

-- ==================== 1. DATABASE + APP USER ====================

-- Create the database only if it does not already exist
CREATE DATABASE IF NOT EXISTS moneytracker;
-- Select this database so all next queries run inside it
USE moneytracker;
-- Show the name of the database currently in use (to verify)
SELECT DATABASE();

-- User used by config/database.php (money_user / 123)
CREATE USER IF NOT EXISTS 'money_user'@'localhost' IDENTIFIED BY '123';
GRANT SELECT, INSERT, UPDATE, DELETE ON moneytracker.* TO 'money_user'@'localhost';
FLUSH PRIVILEGES;

-- ==================== 2. TABLES ====================

-- Table users: one row per account (the password is stored hashed)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,        -- unique id, generated automatically
    name VARCHAR(50) NOT NULL,                -- first name
    nickname VARCHAR(50) NOT NULL,            -- nick name
    date_create DATETIME NOT NULL,            -- registration date
    email VARCHAR(150) NOT NULL UNIQUE,       -- used to log in, no duplicates
    password VARCHAR(255) NOT NULL            -- password_hash() result, never the real password
);

-- Table categories: groups transactions (Food, Transport, ...)
-- user_id NULL = common category (visible to everyone, cannot be edited)
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,        -- unique id, generated automatically
    name VARCHAR(50) NOT NULL,                -- required
    descriptions VARCHAR(255),                -- optional (can be NULL)
    user_id INT NULL,                         -- owner of the category (NULL = common)
    CONSTRAINT fk_categories_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    UNIQUE KEY uq_categories_name_user (name, user_id)  -- two users can both have "Sport"
);

-- Table transictions: each row = one money operation of one user
CREATE TABLE IF NOT EXISTS transictions (
    id INT AUTO_INCREMENT PRIMARY KEY,                  -- unique id, generated automatically
    amount DECIMAL(8, 2) NOT NULL CHECK (amount > 0),   -- required, must be greater than 0
    descriptions VARCHAR(255) NOT NULL,                 -- required text
    type ENUM('income', 'expense') NOT NULL,            -- only these 2 values are accepted
    transiction_date DATE NOT NULL,                     -- date of the operation
    category_id INT NOT NULL,                           -- which category it belongs to
    user_id INT NOT NULL,                               -- who owns the row
    CONSTRAINT fk_transictions_category
        FOREIGN KEY (category_id) REFERENCES categories (id),
    CONSTRAINT fk_transictions_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

-- ==================== 3. INSERT DATA ====================

-- 2 test accounts (password: Test1234)
INSERT INTO users (name, nickname, date_create, email, password) VALUES
('Salma', 'Benali', NOW(), 'salma@test.ma', '$2y$10$DOHnrQHoJElkoA5vh1dGpe./QUoFWuYbT80RG6U3A02IooHvvMOjK'),
('Youssef', 'Alaoui', NOW(), 'youssef@test.ma', '$2y$10$IKhAF5W4iLSUUrNgN2ENwOWFycWgTjel/csMX8GK9xNb70ksONBGW');

-- 6 common categories (ids 1 to 6, user_id NULL)
INSERT INTO categories (name, descriptions) VALUES
('Salary', 'job salary'),
('Food', 'Food expense'),
('Factories', 'Factories expense'),
('Inviste', 'inviste income'),
('Transport', 'transport expense'),
('Health', 'health expense');

-- Personal categories (ids 7 to 9)
INSERT INTO categories (name, user_id) VALUES
('Sport', 1),
('Freelance', 1),
('Gift', 2);

-- Transactions of Salma (user 1): (amount, description, type, date, category_id, user_id)
INSERT INTO transictions (amount, descriptions, type, transiction_date, category_id, user_id) VALUES
-- category 1 = Salary (income)
(300, 'Salaire septembre', 'income', '2026-09-01', 1, 1),
(500, 'Salaire octobre', 'income', '2026-10-01', 1, 1),
(200, 'Salaire novembre', 'income', '2026-11-01', 1, 1),
(400, 'Salaire decembre', 'income', '2026-12-01', 1, 1),
-- category 4 = Inviste (income)
(800, 'Dividendes actions', 'income', '2026-09-15', 4, 1),
(1200, 'Profit vente crypto', 'income', '2026-10-18', 4, 1),
(450, 'Interets livret epargne', 'income', '2026-11-20', 4, 1),
(950, 'Gain investissement immobilier', 'income', '2026-12-10', 4, 1),
-- category 2 = Food (expense)
(320, 'Courses Marjane', 'expense', '2026-09-04', 2, 1),
(85, 'Cafe et croissants', 'expense', '2026-09-12', 2, 1),
(410, 'Courses du mois', 'expense', '2026-09-22', 2, 1),
(180, 'Restaurant avec amis', 'expense', '2026-10-11', 2, 1),
(350, 'Courses Carrefour', 'expense', '2026-10-17', 2, 1),
(120, 'Sandwich et jus', 'expense', '2026-11-05', 2, 1),
(220, 'Courses marche', 'expense', '2026-12-05', 2, 1),
-- category 3 = Factories (expense)
(275, 'Facture electricite septembre', 'expense', '2026-09-08', 3, 1),
(140, 'Facture eau', 'expense', '2026-10-05', 3, 1),
(300, 'Facture internet', 'expense', '2026-10-20', 3, 1),
(290, 'Facture electricite novembre', 'expense', '2026-11-08', 3, 1),
(160, 'Facture gaz', 'expense', '2026-12-03', 3, 1),
-- category 5 = Transport (expense)
(150, 'Abonnement bus mensuel', 'expense', '2026-09-06', 5, 1),
(120, 'Taxi aeroport', 'expense', '2026-10-08', 5, 1),
(200, 'Essence voiture', 'expense', '2026-10-24', 5, 1),
(600, 'Reparation voiture', 'expense', '2026-11-09', 5, 1),
(130, 'Recharge carte transport', 'expense', '2026-12-08', 5, 1),
(400, 'Coffre', 'expense', '2026-12-10', 5, 1),
-- category 6 = Health (expense)
(250, 'Consultation medecin', 'expense', '2026-09-14', 6, 1),
(95, 'Pharmacie', 'expense', '2026-10-13', 6, 1),
(750, 'Soins dentaires', 'expense', '2026-11-19', 6, 1),
(500, 'Cleaners', 'expense', '2026-10-10', 6, 1),
-- personal categories of Salma
(120, 'Abonnement salle de sport', 'expense', '2026-12-04', 7, 1),
(1500, 'Mission freelance', 'income', '2026-12-15', 8, 1);

-- Transactions of Youssef (user 2): used to test that each user sees only his own data
INSERT INTO transictions (amount, descriptions, type, transiction_date, category_id, user_id) VALUES
(3500, 'Salaire decembre', 'income', '2026-12-01', 1, 2),
(900, 'Loyer decembre', 'expense', '2026-12-02', 3, 2),
(250, 'Courses marche', 'expense', '2026-12-05', 2, 2),
(80, 'Cadeau anniversaire', 'expense', '2026-12-10', 9, 2),
(120, 'Taxi aeroport', 'expense', '2026-12-12', 5, 2);

-- ==================== 4. UPDATE AND DELETE ====================

-- Change the amount of the transaction with id 4 to 99
UPDATE transictions SET amount = 99 WHERE id = 4;
-- Delete the transaction with id 1
DELETE FROM transictions WHERE id = 1;

-- ==================== 5. SEARCH AND FILTER ====================

-- Show all transactions
SELECT * FROM transictions;
-- Show only expenses
SELECT * FROM transictions WHERE type = 'expense';
-- Show only incomes
SELECT * FROM transictions WHERE type = 'income';
-- Show transactions with an amount greater than 500
SELECT * FROM transictions WHERE amount > 500;
-- Show transactions between two dates (both dates included)
SELECT * FROM transictions WHERE transiction_date BETWEEN '2026-10-01' AND '2026-10-31';
-- Show transactions of one category (1 = Salary)
SELECT * FROM transictions WHERE category_id = 1;
-- Show transactions whose description contains the word "octobre"
SELECT * FROM transictions WHERE descriptions LIKE '%octobre%';
-- Sort by date, oldest first
SELECT * FROM transictions ORDER BY transiction_date;
-- Sort by date, newest first
SELECT * FROM transictions ORDER BY transiction_date DESC;
-- Sort by amount, smallest first
SELECT * FROM transictions ORDER BY amount;
-- Sort by amount, biggest first
SELECT * FROM transictions ORDER BY amount DESC;
-- The 5 transactions with the highest amounts
SELECT * FROM transictions ORDER BY amount DESC LIMIT 5;
-- The last 10 recorded transactions (highest ids)
SELECT * FROM transictions ORDER BY id DESC LIMIT 10;

-- ==================== 6. STATISTICS ====================

-- Total of all incomes
SELECT SUM(amount) FROM transictions WHERE type = 'income';
-- Total of all expenses
SELECT SUM(amount) FROM transictions WHERE type = 'expense';
-- Current balance = total incomes - total expenses
-- (COALESCE gives 0 instead of NULL if there is no data)
SELECT
    (SELECT COALESCE(SUM(amount), 0) FROM transictions WHERE type = 'income') -
    (SELECT COALESCE(SUM(amount), 0) FROM transictions WHERE type = 'expense') AS solde;
-- Total number of transactions
SELECT COUNT(*) FROM transictions;
-- Average amount of expenses
SELECT AVG(amount) FROM transictions WHERE type = 'expense';
-- Highest expense
SELECT MAX(amount) FROM transictions WHERE type = 'expense';
-- Lowest expense
SELECT MIN(amount) FROM transictions WHERE type = 'expense';
-- Total expenses of month 11 (November)
SELECT SUM(amount) FROM transictions WHERE MONTH(transiction_date) = 11 AND type = 'expense';
-- Total incomes of month 11 (November)
SELECT SUM(amount) FROM transictions WHERE MONTH(transiction_date) = 11 AND type = 'income';

