DROP VIEW IF EXISTS view_featured_articles_summary;

CREATE OR REPLACE VIEW view_featured_articles_summary AS
SELECT
  f.article_id,
  f.title,
  f.content_url,
  f.category,
  CASE WHEN f.is_featured = 1 THEN 'Yes' ELSE 'No' END AS featured_status,
  f.created_at,
  u1.username AS created_by,
  f.updated_at,
  u2.username AS updated_by
FROM featured_articles f
LEFT JOIN users u1 ON f.created_by = u1.user_id
LEFT JOIN users u2 ON f.updated_by = u2.user_id
ORDER BY featured_status DESC, f.title ASC;