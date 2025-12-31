DROP VIEW IF EXISTS view_user_with_resource;

CREATE OR REPLACE VIEW view_user_with_resource AS
SELECT 
    ur.user_res_id,
    u.username,
    r.resource_name
FROM user_resources ur
LEFT JOIN users u ON ur.user_id = u.user_id
LEFT JOIN resources r ON ur.resource_id = r.resource_id
ORDER BY u.username ASC;