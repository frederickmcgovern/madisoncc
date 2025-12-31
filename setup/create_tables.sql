CREATE TABLE IF NOT EXISTS users (
  user_id       INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(255) NOT NULL UNIQUE,
  email         VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by    INT NOT NULL,
  updated_at    TIMESTAMP NULL,
  updated_by    INT
);

CREATE TABLE IF NOT EXISTS book_recommendations (
  recommendation_id INT AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(255) NOT NULL,
  author     VARCHAR(255) NOT NULL,
  isbn       VARCHAR(20) NOT NULL,
  reason     TEXT NOT NULL,
  is_active  BOOLEAN NOT NULL DEFAULT TRUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by INT NOT NULL,
  updated_at TIMESTAMP NULL,
  updated_by INT,
  FOREIGN KEY (created_by) REFERENCES users(user_id),
  FOREIGN KEY (updated_by) REFERENCES users(user_id),
  UNIQUE KEY unique_book (title, author)
);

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

CREATE TABLE IF NOT EXISTS events (
  event_id     INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(255) NOT NULL,
  description  TEXT,
  date         DATE NOT NULL,
  time         TIME NOT NULL,
  category     ENUM('Homepage', 'Humanitarian', 'Library', 'Education') NOT NULL,
  location 	   VARCHAR(255) NOT NULL,
  phone_number VARCHAR(50),
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by   INT NOT NULL,
  updated_at   TIMESTAMP NULL,
  updated_by   INT,
  FOREIGN KEY (created_by) REFERENCES users(user_id),
  FOREIGN KEY (updated_by) REFERENCES users(user_id),
  UNIQUE KEY unique_event (name, date, time, location)
);

CREATE TABLE IF NOT EXISTS featured_articles (
  article_id  INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(255) NOT NULL,
  content_url VARCHAR(500) NOT NULL UNIQUE,
  category    ENUM('Library', 'Education', 'Health', 'Community'),
  is_featured BOOLEAN NOT NULL DEFAULT FALSE,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by  INT NOT NULL,
  updated_at  TIMESTAMP NULL,
  updated_by  INT,
  FOREIGN KEY (created_by) REFERENCES users(user_id),
  FOREIGN KEY (updated_by) REFERENCES users(user_id)
);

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

CREATE TABLE IF NOT EXISTS notices (
  notice_id  INT AUTO_INCREMENT PRIMARY KEY,
  message    TEXT NOT NULL,
  start_date DATE NOT NULL,
  end_date   DATE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by INT NOT NULL,
  updated_at TIMESTAMP NULL,
  updated_by INT,
  FOREIGN KEY (created_by) REFERENCES users(user_id),
  FOREIGN KEY (updated_by) REFERENCES users(user_id),
  UNIQUE KEY unique_notice (message(255), start_date, end_date)
);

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

CREATE TABLE IF NOT EXISTS roles (
  role_id    INT AUTO_INCREMENT PRIMARY KEY,
  role_name  VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by INT NOT NULL,
  updated_at TIMESTAMP NULL,
  updated_by INT,
  FOREIGN KEY (created_by) REFERENCES users(user_id),
  FOREIGN KEY (updated_by) REFERENCES users(user_id)
);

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

CREATE TABLE IF NOT EXISTS user_resources (
  user_res_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  resource_id INT NOT NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by   INT NOT NULL,
  updated_at   TIMESTAMP NULL,
  updated_by   INT,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (resource_id) REFERENCES resources(resource_id) ON DELETE CASCADE,
  FOREIGN KEY (created_by)  REFERENCES users(user_id),
  FOREIGN KEY (updated_by)  REFERENCES users(user_id),
  UNIQUE KEY unique_resource (user_id, resource_id)
);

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

CREATE TABLE IF NOT EXISTS library_catalog (
  catalog_id INT AUTO_INCREMENT PRIMARY KEY,
  isbn       VARCHAR(13) NOT NULL UNIQUE,
  title      VARCHAR(50) NOT NULL,
  author     VARCHAR(50) NOT NULL,
  category   VARCHAR(50) NOT NULL,
  location	 VARCHAR(50) NOT NULL,
  phys_desc	 VARCHAR(50) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by INT NULL,
  updated_at TIMESTAMP NULL,
  updated_by INT,
  FOREIGN KEY (updated_by) REFERENCES users(user_id)
);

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