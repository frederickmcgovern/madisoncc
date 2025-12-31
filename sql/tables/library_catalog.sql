DROP TABLE IF EXISTS library_catalog;

CREATE TABLE IF NOT EXISTS library_catalog (
  catalog_id INT AUTO_INCREMENT PRIMARY KEY,
  isbn       VARCHAR(13) NOT NULL UNIQUE,
  title      VARCHAR(50) NOT NULL,
  author     VARCHAR(50) NOT NULL,
  category   VARCHAR(50) NOT NULL,
  location	 VARCHAR(50) NOT NULL,
  phys_desc	 VARCHAR(50) NOT NULL
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by INT NULL,
  updated_at TIMESTAMP NULL,
  updated_by INT,
  FOREIGN KEY (updated_by) REFERENCES users(user_id)
);