DROP TABLE IF EXISTS volunteers;
CREATE TABLE IF NOT EXISTS volunteers (
  volunteer_id INT AUTO_INCREMENT PRIMARY KEY,
  name                     VARCHAR(255) NOT NULL,
  phone_number             VARCHAR(50),
  email                    VARCHAR(255) NOT NULL UNIQUE,
  availability             VARCHAR(255),
  preferred_contact_method ENUM('Phone', 'Email', 'Text') DEFAULT 'Email',
  comments                 TEXT
  is_active                BOOLEAN   NOT NULL DEFAULT TRUE,
  created_at               TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at               TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  updated_by 			   INT,
  FOREIGN KEY (updated_by) REFERENCES users(user_id)
);