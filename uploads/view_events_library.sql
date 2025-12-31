DROP VIEW IF EXISTS view_events_library;

CREATE OR REPLACE VIEW view_events_library AS
SELECT *
FROM view_events_summary
WHERE category='Library' AND date >= CURDATE()
ORDER BY date ASC, time ASC
LIMIT 4;