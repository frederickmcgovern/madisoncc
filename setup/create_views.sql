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

CREATE OR REPLACE VIEW view_roles_summary AS
SELECT 
    r.role_id,
    r.role_name,
    r.created_at,
    u1.username AS created_by,
    r.updated_at,
    u2.username AS updated_by
FROM roles r
LEFT JOIN users u1 ON r.created_by = u1.user_id
LEFT JOIN users u2 ON r.updated_by = u2.user_id
ORDER BY r.role_name ASC;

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

CREATE OR REPLACE VIEW view_user_with_resource AS
SELECT 
    ur.user_res_id,
    u.username,
    r.resource_name
FROM user_resources ur
LEFT JOIN users u ON ur.user_id = u.user_id
LEFT JOIN resources r ON ur.resource_id = r.resource_id
ORDER BY u.username ASC;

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

CREATE OR REPLACE VIEW view_active_events AS
SELECT *
FROM view_events_summary
WHERE date >= CURDATE()
ORDER BY date ASC, time ASC;

CREATE OR REPLACE VIEW view_events_homepage AS
SELECT *
FROM view_events_summary
WHERE date >= CURDATE()
ORDER BY date ASC, time ASC
LIMIT 4;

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


CREATE OR REPLACE VIEW view_active_volunteers AS
SELECT *
FROM view_volunteers_summary
WHERE active_status = 'Yes'
ORDER BY name ASC;

CREATE OR REPLACE VIEW view_featured_articles_summary AS
SELECT
  f.article_id,
  f.title,
  f.content_url,
  f.category,
  CASE WHEN f.is_featured = 1 THEN 'Yes' ELSE 'No' END AS featured_status,
  f.created_at,
  u1.username AS created_by,
  f.updated_at,
  u2.username AS updated_by
FROM featured_articles f
LEFT JOIN users u1 ON f.created_by = u1.user_id
LEFT JOIN users u2 ON f.updated_by = u2.user_id
ORDER BY featured_status DESC, f.title ASC;

CREATE OR REPLACE VIEW view_active_featured_articles AS
SELECT *
FROM view_featured_articles_summary
WHERE featured_status = 'Yes'
ORDER BY title ASC;

CREATE OR REPLACE VIEW view_featured_articles_homepage AS
SELECT *
FROM view_featured_articles_summary
WHERE featured_status = 'Yes'
ORDER BY title ASC
LIMIT 4;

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

CREATE OR REPLACE VIEW view_active_notices AS
SELECT *
FROM view_notices_summary
WHERE CURDATE() BETWEEN start_date AND end_date;

CREATE OR REPLACE VIEW view_notices_homepage AS
SELECT *
FROM view_notices_summary
WHERE CURDATE() BETWEEN start_date AND end_date
LIMIT 1;

CREATE OR REPLACE VIEW view_book_recommendations_summary AS
SELECT 
  b.recommendation_id,
  b.title,
  b.author,
  b.isbn,
  b.reason,
  CASE WHEN b.is_active = 1 THEN 'Yes' ELSE 'No' END AS active_status,
  b.created_at,
  u1.username AS created_by,
  b.updated_at,
  u2.username AS updated_by
FROM book_recommendations b
LEFT JOIN users u1 ON b.created_by = u1.user_id
LEFT JOIN users u2 ON b.updated_by = u2.user_id
ORDER BY active_status DESC, b.author ASC, b.title ASC;

CREATE OR REPLACE VIEW view_active_book_recommendations AS
SELECT *
FROM view_book_recommendations_summary
WHERE active_status = 'Yes'
ORDER BY author ASC, title ASC;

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

CREATE OR REPLACE VIEW view_active_library_card_requests AS
SELECT *
FROM view_library_card_requests_summary
WHERE active_status = 'Yes'
ORDER BY full_name ASC;

CREATE OR REPLACE VIEW view_library_catalog_summary AS
SELECT 
  c.catalog_id,
  c.isbn,
  c.title,
  c.author,
  c.category,
  c.location,
  c.phys_desc,
  c.created_at,
  COALESCE(u1.username, 'Public User') AS created_by,
  c.updated_at,
  u2.username AS updated_by
FROM library_catalog c
LEFT JOIN users u1 ON c.created_by = u1.user_id
LEFT JOIN users u2 ON c.updated_by = u2.user_id
ORDER BY c.title ASC, c.author ASC;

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

CREATE OR REPLACE VIEW view_events_library AS
SELECT *
FROM view_events_summary
WHERE category='Library' AND date >= CURDATE()
ORDER BY date ASC, time ASC
LIMIT 4;

CREATE OR REPLACE VIEW view_events_bookmobile AS
SELECT *
FROM view_events_summary
WHERE category='Library' 
AND event_name = 'Book Mobile'
AND date >= CURDATE()
ORDER BY date ASC, time ASC
LIMIT 4;

CREATE OR REPLACE VIEW view_events_blood_donation AS
SELECT *
FROM view_events_summary
WHERE category='Humanitarian' 
AND description = 'Save a life, donate blood!'
AND date >= CURDATE()
ORDER BY date ASC, time ASC
LIMIT 4;
