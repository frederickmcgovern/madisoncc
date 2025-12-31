DROP VIEW IF EXISTS view_events_summary;

CREATE OR REPLACE VIEW view_events_summary AS
SELECT
  e.event_id,
  e.name AS event_name,
  e.description,
  e.date,
  e.time,
  e.category,
  e.location,
  e.created_at,
  u1.username AS created_by,
  e.updated_at,
  u2.username AS updated_by
FROM events e
LEFT JOIN users u1 ON e.created_by = u1.user_id
LEFT JOIN users u2 ON e.updated_by = u2.user_id
ORDER BY e.date ASC, e.time ASC;