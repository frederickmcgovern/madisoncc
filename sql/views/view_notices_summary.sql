DROP VIEW IF EXISTS view_notices_summary;

CREATE OR REPLACE VIEW view_notices_summary AS
SELECT
    n.notice_id,
    n.message,
    n.start_date,
    n.end_date,
    n.created_at,
    u1.username AS created_by,
    n.updated_at,
    u2.username AS updated_by
FROM notices n
LEFT JOIN users u1 ON n.created_by = u1.user_id
LEFT JOIN users u2 ON n.updated_by = u2.user_id
ORDER BY n.start_date ASC, n.end_date ASC;