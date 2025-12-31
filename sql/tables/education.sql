DROP TABLE IF EXISTS education;

CREATE TABLE IF NOT EXISTS education (
  edu_id       INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(255) NOT NULL,
  email        VARCHAR(255) NOT NULL,
  phone_number VARCHAR(50)  NOT NULL,
  address      VARCHAR(255) NOT NULL,
  vendor       VARCHAR(255) NOT NULL,
  comments     TEXT,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by   INT NULL,
  updated_at   TIMESTAMP NULL,
  updated_by   INT,
  FOREIGN KEY (updated_by) REFERENCES users(user_id),
  UNIQUE KEY unique_education_identity (name, email)
);