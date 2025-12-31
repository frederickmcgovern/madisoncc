DROP TABLE IF EXISTS library_card_requests;

CREATE TABLE IF NOT EXISTS library_card_requests (
  request_id   INT AUTO_INCREMENT PRIMARY KEY,
  full_name    VARCHAR(255) NOT NULL,
  email        VARCHAR(255) NOT NULL,
  phone_number VARCHAR(50),
  address      VARCHAR(255) NOT NULL,
  is_active    BOOLEAN NOT NULL DEFAULT TRUE,
  card_number  VARCHAR(255),
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by   INT NULL,
  updated_at   TIMESTAMP NULL,
  updated_by   INT,
  FOREIGN KEY (updated_by) REFERENCES users(user_id),
  UNIQUE KEY unique_request (full_name, email, address)
);