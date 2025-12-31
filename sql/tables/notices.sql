DROP TABLE IF EXISTS notices;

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