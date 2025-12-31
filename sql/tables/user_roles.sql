DROP TABLE IF EXISTS user_roles;

CREATE TABLE IF NOT EXISTS user_roles (
  user_role_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  role_id      INT NOT NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by   INT NOT NULL,
  updated_at   TIMESTAMP NULL,
  updated_by   INT,
  FOREIGN KEY (user_id)     REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (role_id)     REFERENCES roles(role_id) ON DELETE CASCADE,
  FOREIGN KEY (created_by)  REFERENCES users(user_id),
  FOREIGN KEY (updated_by)  REFERENCES users(user_id),
  UNIQUE KEY unique_role (user_id, role_id)
);
