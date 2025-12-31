DROP TABLE IF EXISTS events;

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