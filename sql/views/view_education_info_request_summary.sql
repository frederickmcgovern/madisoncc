DROP VIEW IF EXISTS view_education_info_request_summary;

CREATE OR REPLACE VIEW view_education_info_request_summary AS
SELECT 
  e.edu_id,
  e.name,
  e.email,
  e.phone_number,
  e.address,
  e.vendor,
  e.comments,
  e.created_at,
  COALESCE(u1.username, 'Public User') AS created_by,
  e.updated_at,
  u2.username AS updated_by
FROM education e
LEFT JOIN users u1 ON e.created_by = u1.user_id
LEFT JOIN users u2 ON e.updated_by = u2.user_id
ORDER BY e.name ASC, e.created_at ASC;