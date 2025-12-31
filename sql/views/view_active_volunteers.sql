DROP VIEW IF EXISTS view_active_volunteers;

CREATE OR REPLACE VIEW view_active_volunteers AS
SELECT *
FROM view_volunteers_summary
WHERE active_status = 'Yes'
ORDER BY name ASC;