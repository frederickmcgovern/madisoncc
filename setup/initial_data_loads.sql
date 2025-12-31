INSERT INTO users (username, email, password_hash, created_at, created_by)
VALUES 
('admin', 'admin@madisoncc', '$2y$10$AvxW/quPtYPmRQ7wWVqLoumWasyB8qHQWUSPvZUWZU.Uui.6hQ2z.', CURRENT_TIMESTAMP, NULL),
('fmcgover', 'frederick.mcgovern@trojans.dsu.edu', '$2y$10$AvxW/quPtYPmRQ7wWVqLoumWasyB8qHQWUSPvZUWZU.Uui.6hQ2z.', CURRENT_TIMESTAMP, 1),
('dekpeant', 'danielli.ekpe-antoniou@trojans.dsu.edu', '$2y$10$AvxW/quPtYPmRQ7wWVqLoumWasyB8qHQWUSPvZUWZU.Uui.6hQ2z.', CURRENT_TIMESTAMP, 1),
('dwerling', 'daniel.werlinger@trojans.dsu.edu', '$2y$10$AvxW/quPtYPmRQ7wWVqLoumWasyB8qHQWUSPvZUWZU.Uui.6hQ2z.', CURRENT_TIMESTAMP, 1),
('ggridiro', 'gerald.gridiron@trojans.dsu.edu', '$2y$10$AvxW/quPtYPmRQ7wWVqLoumWasyB8qHQWUSPvZUWZU.Uui.6hQ2z.', CURRENT_TIMESTAMP, 1),
('aragorn', 'aragorn.ranger@middleearth.net', '$2y$10$AvxW/quPtYPmRQ7wWVqLoumWasyB8qHQWUSPvZUWZU.Uui.6hQ2z.', CURRENT_TIMESTAMP, 1)
ON DUPLICATE KEY UPDATE
  email = VALUES(email),
  password_hash = VALUES(password_hash),
  created_at = CURRENT_TIMESTAMP,
  created_by = VALUES(created_by);

UPDATE users SET created_by = 1 WHERE user_id = 1;

SET @admin_id = (SELECT user_id FROM users WHERE username = 'admin');
SET @dwerling_id = (SELECT user_id FROM users WHERE username = 'dwerling');
 
INSERT IGNORE INTO roles (role_name, created_by)
VALUES 
('Admin', @admin_id),
('Editor', @admin_id),
('Volunteer', @admin_id);

INSERT IGNORE INTO user_roles (user_id, role_id, created_by)
SELECT u.user_id, r.role_id, @admin_id
FROM users u
JOIN roles r ON r.role_name = 'Admin'
WHERE u.username = 'admin';

INSERT IGNORE INTO user_roles (user_id, role_id, created_by)
SELECT u.user_id, r.role_id, @admin_id
FROM users u
JOIN roles r ON r.role_name = 'Editor'
WHERE u.username NOT IN ('admin', 'aragorn');

INSERT IGNORE INTO user_roles (user_id, role_id, created_by)
SELECT u.user_id, r.role_id, @admin_id
FROM users u
JOIN roles r ON r.role_name = 'Volunteer'
WHERE u.username = 'aragorn';

INSERT IGNORE INTO resources (resource_name, created_by)
VALUES 
('Homepage', @admin_id),
('Humanitarian', @admin_id),
('Library', @admin_id),
('Education', @admin_id);

INSERT IGNORE INTO user_resources (user_id, resource_id, created_by)
SELECT u.user_id, r.resource_id, @admin_id
FROM users u
JOIN resources r
WHERE u.username = 'admin';

INSERT IGNORE INTO user_resources (user_id, resource_id, created_by)
SELECT u.user_id, r.resource_id, @admin_id
FROM users u
JOIN resources r ON r.resource_name = 'Homepage'
WHERE u.username = 'fmcgover';

INSERT IGNORE INTO user_resources (user_id, resource_id, created_by)
SELECT u.user_id, r.resource_id, @admin_id
FROM users u
JOIN resources r ON r.resource_name = 'Humanitarian'
WHERE u.username = 'dekpeant';

INSERT IGNORE INTO user_resources (user_id, resource_id, created_by)
SELECT u.user_id, r.resource_id, @admin_id
FROM users u
JOIN resources r ON r.resource_name = 'Library'
WHERE u.username = 'dwerling';

INSERT IGNORE INTO user_resources (user_id, resource_id, created_by)
SELECT u.user_id, r.resource_id, @admin_id
FROM users u
JOIN resources r ON r.resource_name = 'Education'
WHERE u.username = 'ggridiro';

INSERT IGNORE INTO user_resources (user_id, resource_id, created_by)
SELECT u.user_id, r.resource_id, @admin_id
FROM users u
JOIN resources r ON r.resource_name = 'Homepage'
WHERE u.username = 'aragorn';

INSERT IGNORE INTO user_resources (user_id, resource_id, created_by)
SELECT u.user_id, r.resource_id, @admin_id
FROM users u
JOIN resources r ON r.resource_name = 'Humanitarian'
WHERE u.username = 'aragorn';

INSERT IGNORE INTO contacts (contact_category, name, address1, address2, phone_number, email, created_by)
VALUES 
('Homepage', 'City of Madison', '503 S Highland Ave', 'Madison, SD 57042', '605-256-7500', '', @admin_id),
('Library', 'Madison Public Library', '209 E Center Street', 'Madison SD 57042', '605-256-7525', 'madisonpubliclibrary@gmail.com', @admin_id),
('Humanitarian', 'Madison Community Center', '500 11th St NE', 'Madison, SD 57042', '605-256-5837', '', @admin_id),
('Education', 'Madison Central School District', '800 NE 9th Street', 'Madison, SD 57042', '605-256-7525', '', @admin_id);

INSERT IGNORE INTO events (name, description, date, time, category, location, phone_number, created_by, updated_by)
VALUES
('CSL Plasma', 'Save a life, donate blood!', '2025-05-03', '15:00:00', 'Humanitarian', '1555 Haines Ave, Rapid City, SD 57701', NULL, @admin_id, NULL),
('Vitalant Blood Donation', 'Save a life, donate blood!', '2025-05-18', '17:00:00', 'Humanitarian', '2209 W Omaha St, Rapid City, SD 57702', NULL, @admin_id, NULL),
('Grifols Biomat USA', 'Save a life, donate blood!', '2025-05-30', '12:00:00', 'Humanitarian', '71 22nd Ave S, Brookings, SD 57006', NULL, @admin_id, NULL),
('Lego Club', NULL, '2025-04-30', '16:00:00', 'Library', '209 E Center St Madison, SD 57042', '605-256-7525', @admin_id, NULL),
('Mingo!', NULL, '2025-05-01', '18:30:00', 'Library', '209 E Center St Madison, SD 57042', '605-256-7525', @admin_id, NULL),
('ELL Storytime', NULL, '2025-05-06', '09:00:00', 'Library', '209 E Center St Madison, SD 57042', '605-256-7525', @admin_id, NULL),
('Chess Club', NULL, '2025-05-06', '18:00:00', 'Library', '209 E Center St Madison, SD 57042', '605-256-7525', @admin_id, NULL),
('ELL Storytime', NULL, '2025-05-08', '10:00:00', 'Library', '209 E Center St Madison, SD 57042', '605-256-7525', @admin_id, NULL),
('Madison High School Graduation', NULL, '2025-05-18', '14:00:00', 'Education', '800 NE 9th Street, Madison, SD 57042', '605-256-7706', @admin_id, NULL),
('Spring Concert', 'Madison High School Band and Choir - Spring Concert', '2025-04-24', '18:30:00', 'Education', 'Madison High School Auditorium', NULL, @admin_id, NULL),
('Alumni Basketball Tournament', NULL, '2025-04-19', '09:00:00', 'Education', 'Madison High School and Middle School Gyms', NULL, @admin_id, NULL),
('Spring Play', NULL, '2025-05-01', '19:00:00', 'Education', 'Madison High School Auditorium', NULL, @admin_id, NULL),
('Spring Play', NULL, '2025-05-02', '19:00:00', 'Education', 'Madison High School Auditorium', NULL, @admin_id, NULL),
('Spring Play', NULL, '2025-05-03', '14:00:00', 'Education', 'Madison High School Auditorium', NULL, @admin_id, NULL),
('Country Line Dance', 'Wednesdays at 5:30 PM', '2025-04-30', '17:30:00', 'Homepage', 'Interlakes Senior Center, 822 SW 10th Street, Madison, SD', NULL, @admin_id, NULL),
('Casting For Kids', 'May 17th 10:30 AM- 12 PM', '2025-05-17', '10:30:00', 'Homepage', 'Lake Herman State Park', NULL, @admin_id, NULL),
('Book Mobile', 'Bringing the library to you', '2025-05-05', '11:00:00', 'Library', 'Winfred Post Office', '', @admin_id, NULL),
('Book Mobile', 'Bringing the library to you', '2025-05-05', '13:00:00', 'Library', 'Colman Area School', '', @admin_id, NULL),
('Book Mobile', 'Bringing the library to you', '2025-05-05', '10:00:00', 'Library', 'Sinai Post Office', '', @admin_id, NULL),
('Book Mobile', 'Bringing the library to you', '2025-05-05', '10:00:00', 'Library', 'Arlington High School', '', @admin_id, NULL),
('Book Mobile', 'Bringing the library to you', '2025-05-05', '11:00:00', 'Library', 'Montrose Elementary', '', @admin_id, NULL),
('Book Mobile', 'Bringing the library to you', '2025-05-05', '14:00:00', 'Library', 'Salem City Hall', '', @admin_id, NULL),
('Book Mobile', 'Bringing the library to you', '2025-05-05', '10:00:00', 'Library', 'Howard Senior High', '', @admin_id, NULL),
('Book Mobile', 'Bringing the library to you', '2025-05-05', '11:00:00', 'Library', 'Carthage City Hall', '', @admin_id, NULL),
('Book Mobile', 'Bringing the library to you', '2025-05-07', '10:00:00', 'Library', 'Wentworth Post Office', '', @admin_id, NULL);


INSERT IGNORE INTO featured_articles (title, content_url, category, is_featured, created_by) VALUES
('Madison Schedules City-Wide Cleanup for May 2025', 'https://www.cityofmadisonsd.com/CivicAlerts.aspx?AID=256', 'Community', 1, @admin_id),
('Madison South Dakota displays a tapestry of seasonal community events', 'https://www.madisonsdhomes.com/blog/madison-south-dakota-displays-a-tapestry-of-seasonal-community-events/',
 'Community', 1, @admin_id),
('Governor Rhoden tours DSU as part of “Open for Opportunity” trip', 'https://www.kotatv.com/2025/04/18/governor-rhoden-tours-dsu-part-open-opportunity-trip/', 'Education', 1, @admin_id),
('MAAC hosts second MHS art reception', 'https://www.madisondailyleader.com/news/local/article_2dcb0f93-80cc-4597-bfe7-a003621e18bf.html', 'Education', 1, @admin_id);

INSERT IGNORE INTO notices (message, start_date, end_date, created_by) VALUES 
('School is closed on April 20th', '2025-04-19', '2025-04-20', @admin_id),
('School has Early Release on May 6th', '2025-04-24', '2025-05-06', @admin_id),
('Memorial Day Offices/Library Closed', '2025-05-21', '2025-05-26', @admin_id);

INSERT IGNORE INTO library_card_requests (full_name, email, phone_number, address, created_by) VALUES 
('Gandalf the Grey', 'gandalf@middleearth.net', '555-987-6543', 'Middle-earth Archives, Minas Tirith Tower, Gondor', @admin_id);

UPDATE library_card_requests
SET card_number = CONCAT(LOWER(LEFT(full_name, 1)), LOWER(SUBSTRING_INDEX(full_name, ' ', -1)), request_id);

INSERT IGNORE INTO book_recommendations (title, author, isbn, reason, created_by) VALUES 
('The Fellowship of the Ring', 'J.R.R. Tolkien', '9780547928210', 'In ancient times the Rings of Power were crafted by the Elven-smiths, and Sauron, the Dark Lord, forged the One Ring, filling it with his own power so that he could rule all others. But the One Ring was taken from him, and though he sought it throughout Middle-earth, it remained lost to him. After many ages it fell into the hands of Bilbo Baggins, as told in The Hobbit. In a sleepy village in the Shire, young Frodo Baggins finds himself faced with an immense task, as his elderly cousin Bilbo entrusts the Ring to his care. Frodo must leave his home and make a perilous journey across Middle-earth to the Cracks of Doom, there to destroy the Ring and foil the Dark Lord in his evil purpose.', @dwerling_id);

INSERT INTO library_catalog (isbn, title, author, category, location, phys_desc, created_by) VALUES
('9780307389', '38 Nooses', 'Scott W. Berg', 'Non-Fiction', '1 AAF', '300 pgs paperback', @admin_id),
('9780385495', 'The Code Book', 'Simon Singh', 'Non-Fiction', '1 AAG', '256 pgs paperback', @admin_id),
('9780135367889', 'CompTIA Network+ N10-009', 'Anthony Sequeira', 'Technology', '1 AAF', '851 pgs hardcover', @admin_id),
('9780525522386', 'Leadership in War', 'Andrew Roberts', 'Non-Fiction', '1 AAG', '291 pgs paperback', @admin_id),
('9780525541257', 'The Infinite Game', 'Simon Sinek', 'Self-Help', '1 AAH', '357 pgs paperback', @admin_id),
('9780812996838', 'Call Sign Chaos', 'Jim Mattis', 'Autobiography', '1 AAH', '400 pgs paperback', @admin_id),
('9780878393190', 'Abercrombie Trail', 'Candace Simar', 'History', '1 AAI', '170 pgs paperback', @admin_id),
('9780961469696', 'George C Marshall', 'Mark A Stoler', 'Non-Fiction', '1 AAI', '290 pgs paperback', @admin_id),
('9781401323257', 'The Last Lecture', 'Randy Pausch', 'Autobiography', '1 AAI', '400 pgs hardcover', @admin_id),
('9781591846444', 'Start With Why', 'Simon Sinek', 'Self-Help', '1 AAJ', '306 pgs paperback', @admin_id),
('9781591848011', 'Leaders Eat Last', 'Simon Sinek', 'Self-Help', '1 AAK', '387 pgs paperback', @admin_id),
('9781641057349', 'Armies of Enabler', 'Amos N Guiora', 'Non-Fiction', '1 AAF', '290 pgs paperback', @admin_id);


INSERT IGNORE INTO volunteers (name, email, phone_number, availability, preferred_contact_method, comments, is_active) VALUES (
'Arwen Undómiel', 'arwen@rivendell.net', '555-123-4567',  'Weekends and Evenings', 'Email', 'Willing to assist with youth programs and community outreach.',  TRUE);

INSERT IGNORE INTO education (name, email, phone_number, address, vendor, comments) VALUES 
('Arwen Undómiel', 'arwen@rivendell.net', '555-123-4567', 'House of Elrond, Rivendell, Eriador', 'Valley Strong', 'Requesting materials and program details for Elvish language instruction.');

