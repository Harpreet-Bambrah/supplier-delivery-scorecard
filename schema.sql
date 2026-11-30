CREATE DATABASE IF NOT EXISTS supplier_scorecard CHARACTER SET utf8mb4;
USE supplier_scorecard;
CREATE TABLE IF NOT EXISTS purchase_orders (
  reference VARCHAR(20) PRIMARY KEY,
  supplier VARCHAR(100) NOT NULL,
  promised_on DATE NOT NULL,
  delivered_on DATE NULL,
  INDEX (promised_on)
);
