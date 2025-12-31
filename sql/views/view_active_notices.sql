DROP VIEW IF EXISTS view_active_notices;

CREATE OR REPLACE VIEW view_active_notices AS
SELECT *
FROM view_notices_summary
WHERE CURDATE() BETWEEN start_date AND end_date;