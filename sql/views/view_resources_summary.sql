DROP VIEW IF EXISTS view_resources_summary;

CREATE OR REPLACE VIEW view_resources_summary AS
SELECT 
    r.resource_id,
    r.resource_name,
    r.created_at,
    u1.username AS created_by,
    r.updated_at,
    u2.username AS updated_by
FROM resources r
LEFT JOIN users u1 ON r.created_by = u1.user_id
LEFT JOIN users u2 ON r.updated_by = u2.user_id
ORDER BY r.resource_name ASC;