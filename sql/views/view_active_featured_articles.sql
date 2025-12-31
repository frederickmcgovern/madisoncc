DROP VIEW IF EXISTS view_active_featured_articles;

CREATE OR REPLACE VIEW view_active_featured_articles AS
SELECT *
FROM view_featured_articles_summary
WHERE featured_status = 'Yes'
ORDER BY title ASC;