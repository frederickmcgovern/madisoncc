DROP TABLE IF EXISTS featured_articles;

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