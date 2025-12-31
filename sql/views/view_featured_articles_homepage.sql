DROP VIEW IF EXISTS view_featured_articles_homepage;

CREATE OR REPLACE VIEW view_featured_articles_homepage AS
SELECT *
FROM view_featured_articles_summary
WHERE is_featured = 1
ORDER BY title ASC
LIMIT 4;