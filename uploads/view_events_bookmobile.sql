DROP VIEW IF EXISTS view_events_bookmobile;

CREATE OR REPLACE VIEW view_events_bookmobile AS
SELECT *
FROM view_events_summary
WHERE category='Library' 
AND event_name = 'Book Mobile'
AND date >= CURDATE()
ORDER BY date ASC, time ASC
LIMIT 4;