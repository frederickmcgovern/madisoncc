DROP VIEW IF EXISTS view_active_events;

CREATE OR REPLACE VIEW view_active_events AS
SELECT *
FROM view_events_summary
WHERE date >= CURDATE()
ORDER BY date ASC, time ASC;