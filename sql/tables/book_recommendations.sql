DROP TABLE IF EXISTS book_recommendations;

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