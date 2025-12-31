DROP VIEW IF EXISTS view_active_book_recommendations;

CREATE OR REPLACE VIEW view_active_book_recommendations AS
SELECT *
FROM view_book_recommendations_summary
WHERE active_status = 'Yes'
ORDER BY author ASC, title ASC;