DROP VIEW IF EXISTS view_users_summary;

CREATE OR REPLACE VIEW view_users_summary AS
SELECT
    u.user_id,
    u.username,
    u.email,
    u.created_at,
    u1.username AS created_by,
    u.updated_at,
    u2.username AS updated_by
FROM users u
LEFT JOIN users u1 ON u.created_by = u1.user_id
LEFT JOIN users u2 ON u.updated_by = u2.user_id
ORDER BY u.username ASC;