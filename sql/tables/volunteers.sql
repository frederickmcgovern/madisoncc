DROP TABLE IF EXISTS volunteers;

CREATE TABLE IF NOT EXISTS volunteers (
  volunteer_id             INT AUTO_INCREMENT PRIMARY KEY,
  name                     VARCHAR(255) NOT NULL,
  email                    VARCHAR(255) NOT NULL,
  phone_number             VARCHAR(50),
  availability             VARCHAR(255),
  preferred_contact_method ENUM('Phone', 'Email', 'Text') DEFAULT 'Email',
  comments                 TEXT,
  is_active                BOOLEAN NOT NULL DEFAULT TRUE,
  created_at               TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by               INT NULL,
  updated_at               TIMESTAMP NULL,
  updated_by               INT,
  FOREIGN KEY (updated_by) REFERENCES users(user_id),
  UNIQUE KEY unique_volunteer_identity (name, email)
);