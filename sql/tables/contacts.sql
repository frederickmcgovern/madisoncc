DROP TABLE IF EXISTS contacts;

CREATE TABLE IF NOT EXISTS contacts (
  contact_id       INT AUTO_INCREMENT PRIMARY KEY,
  contact_category ENUM('Homepage', 'Humanitarian', 'Library', 'Education') NOT NULL,
  name             VARCHAR(255) NOT NULL,
  address1         VARCHAR(255) NOT NULL,
  address2         VARCHAR(255) NOT NULL,
  phone_number     VARCHAR(50),
  email            VARCHAR(255),
  created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by       INT NOT NULL,
  updated_at       TIMESTAMP NULL,
  updated_by       INT,
  FOREIGN KEY (created_by) REFERENCES users(user_id),
  FOREIGN KEY (updated_by) REFERENCES users(user_id),
  UNIQUE KEY unique_contact (contact_category, name)
);