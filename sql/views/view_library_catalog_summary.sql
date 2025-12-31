DROP VIEW IF EXISTS view_library_catalog_summary;

CREATE OR REPLACE VIEW view_library_catalog_summary AS
SELECT isbn, title, author, category
FROM library_catalog
ORDER BY title;