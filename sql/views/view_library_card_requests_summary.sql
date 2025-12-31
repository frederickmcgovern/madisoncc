DROP VIEW IF EXISTS view_library_card_requests_summary;

CREATE OR REPLACE VIEW view_library_card_requests_summary AS
SELECT 
  r.request_id,
  r.full_name,
  r.email,
  r.phone_number,
  r.address,
  CASE WHEN r.is_active = 1 THEN 'Yes' ELSE 'No' END AS active_status,
  r.card_number,
  r.created_at,
  COALESCE(u1.username, 'Public User') AS created_by,
  r.updated_at,
  u2.username AS updated_by
FROM library_card_requests r
LEFT JOIN users u1 ON r.created_by = u1.user_id
LEFT JOIN users u2 ON r.updated_by = u2.user_id
ORDER BY active_status DESC, r.full_name ASC;