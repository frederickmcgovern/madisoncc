DROP VIEW IF EXISTS view_book_recommendations_summary;

CREATE OR REPLACE VIEW view_book_recommendations_summary AS
SELECT 
  b.recommendation_id,
  b.title,
  b.author,
  b.isbn,
  b.reason,
  CASE WHEN b.is_active = 1 THEN 'Yes' ELSE 'No' END AS active_status,
  b.created_at,
  u1.username AS created_by,
  b.updated_at,
  u2.username AS updated_by
FROM book_recommendations b
LEFT JOIN users u1 ON b.created_by = u1.user_id
LEFT JOIN users u2 ON b.updated_by = u2.user_id
ORDER BY active_status DESC, b.author ASC, b.title ASC;