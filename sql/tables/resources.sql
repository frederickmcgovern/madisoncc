DROP TABLE IF EXISTS resources;

CREATE TABLE IF NOT EXISTS resources (
  resource_id   INT AUTO_INCREMENT PRIMARY KEY,
  resource_name VARCHAR(100) NOT NULL UNIQUE,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by    INT NOT NULL,
  updated_at    TIMESTAMP NULL,
  updated_by    INT,
  FOREIGN KEY (created_by) REFERENCES users(user_id),
  FOREIGN KEY (updated_by) REFERENCES users(user_id)
);