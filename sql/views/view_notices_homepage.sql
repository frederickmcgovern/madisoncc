DROP VIEW IF EXISTS view_notices_homepage;

CREATE OR REPLACE VIEW view_notices_homepage AS
SELECT *
FROM view_notices_summary
WHERE CURDATE() BETWEEN start_date AND end_date
LIMIT 1;