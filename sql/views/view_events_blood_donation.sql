DROP VIEW IF EXISTS view_events_blood_donation;

CREATE OR REPLACE VIEW view_events_blood_donation AS
SELECT *
FROM view_events_summary
WHERE category='Humanitarian' 
AND description = 'Save a life, donate blood!'
AND date >= CURDATE()
ORDER BY date ASC, time ASC
LIMIT 4;