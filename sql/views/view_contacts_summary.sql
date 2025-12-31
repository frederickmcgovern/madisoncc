DROP VIEW IF EXISTS view_contacts_summary;

CREATE OR REPLACE VIEW view_contacts_summary AS
SELECT 
  c.contact_id,
  c.contact_category,
  c.name AS contact_name,
  c.address1,
  c.address2,
  c.phone_number,
  c.email,
  c.created_at,
  u1.username AS created_by,
  c.updated_at,
  u2.username AS updated_by
FROM contacts c
LEFT JOIN users u1 ON c.created_by = u1.user_id
LEFT JOIN users u2 ON c.updated_by = u2.user_id
ORDER BY c.contact_category ASC;