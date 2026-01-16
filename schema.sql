-- SQLite schema for checkout task

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS vouchers;

CREATE TABLE products (
  sku         TEXT PRIMARY KEY,
  name        TEXT NOT NULL,
  price_cents INTEGER NOT NULL CHECK (price_cents >= 0)
);

CREATE TABLE vouchers (
  code   TEXT PRIMARY KEY,
  type   TEXT NOT NULL CHECK (type IN ('percent','fixed')),
  amount INTEGER NOT NULL CHECK (amount >= 0),
  active INTEGER NOT NULL DEFAULT 1 CHECK (active IN (0,1))
);

-- Sample data
INSERT INTO products (sku, name, price_cents) VALUES
  ('A', 'Widget', 1000),
  ('B', 'Gadget', 500),
  ('C', 'Premium Thing', 2500);

INSERT INTO vouchers (code, type, amount, active) VALUES
  ('SAVE10', 'percent', 10, 1),
  ('LESS5',  'fixed',   500, 1);
