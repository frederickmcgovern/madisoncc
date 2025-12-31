DROP VIEW IF EXISTS view_user_with_role;

CREATE OR REPLACE VIEW view_user_with_role AS
SELECT 
    ur.user_role_id,
    u1.username,
    r.role_name,
    ur.created_at,
    u2.username AS created_by,
    ur.updated_at,
    u3.username AS updated_by
FROM user_roles ur
LEFT JOIN users u1 ON ur.user_id = u1.user_id
LEFT JOIN roles r  ON ur.role_id = r.role_id
LEFT JOIN users u2 ON ur.created_by = u2.user_id
LEFT JOIN users u3 ON ur.updated_by = u3.user_id
ORDER BY u1.username ASC;