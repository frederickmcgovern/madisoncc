DROP VIEW IF EXISTS view_active_library_card_requests;

CREATE OR REPLACE VIEW view_active_library_card_requests AS
SELECT *
FROM view_library_card_requests_summary
WHERE active_status = 'Yes'
ORDER BY full_name ASC;