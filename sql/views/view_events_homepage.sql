DROP VIEW IF EXISTS view_events_homepage;

CREATE OR REPLACE VIEW view_events_homepage AS
SELECT *
FROM view_events_summary
WHERE date >= CURDATE()
ORDER BY date ASC, time ASC
LIMIT 4;