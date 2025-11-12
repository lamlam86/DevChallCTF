CREATE DATABASE IF NOT EXISTS ctfd_chall;
USE ctfd_chall;

DROP TABLE IF EXISTS purchases;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS coins;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(64) NOT NULL UNIQUE,
  fullname VARCHAR(32),
  password VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE coins (
  uid INT PRIMARY KEY,
  coin INT NOT NULL DEFAULT 0,
  FOREIGN KEY (uid) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(64) NOT NULL,
  price INT NOT NULL,
  is_flag TINYINT(1) NOT NULL DEFAULT 0,
  flag TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE purchases(
  id INT AUTO_INCREMENT PRIMARY KEY,
  uid INT NOT NULL,
  item_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Halloween items
INSERT INTO items(name, price) VALUES
('Pumpkin Potion', 10),
('Magic Candy', 5),
('T1 Jersey', 50),
('KT Jersey', 50);

-- Flag item (1000 coins)
INSERT INTO items(name, price, is_flag, flag)
VALUES ('Flag', 1000, 1, 'PIS{Fake_flag}');
