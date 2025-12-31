DROP VIEW IF EXISTS view_volunteers_summary;

CREATE OR REPLACE VIEW view_volunteers_summary AS
SELECT
  v.volunteer_id,
  v.name,
  v.email,
  v.phone_number,
  v.availability,
  v.preferred_contact_method,
  v.comments,
  CASE WHEN v.is_active = 1 THEN 'Yes' ELSE 'No' END AS active_status,
  v.created_at,
  COALESCE(u1.username, 'Public User') AS created_by,
  v.updated_at,
  u2.username AS updated_by
FROM volunteers v
LEFT JOIN users u1 ON v.created_by = u1.user_id
LEFT JOIN users u2 ON v.updated_by = u2.user_id
ORDER BY active_status DESC, v.name ASC;