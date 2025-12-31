# Madison Community Center Website (madisoncc)

This project is a student-built community center website created for our group project in [INFS 730 DT1 – Web Application Development / Spring 2025)

The site includes modules for:
- Main Page and Admin sections and controls - Frederick McGovern
- Humanitarian Page - Danielli Ekpe-Antoniou
- Library Page - Daniel Werlinger
- Educational Page - Gerald Gridiron


Each module is developed by a separate team member, integrated into one cohesive PHP-based application with a shared layout and backend.  Home, Library and Humanitarian pages all share common style.css

Implementation of database is done by starting XAMPP
1. Click Start Apache
2. Click Start MYSQL
3, Open a browser and type http://localhost/madisoncc/setup/DB_Setup.php.  Output should be as follows

Database 'madisoncc' dropped if it existed.

Database 'madisoncc' created or already exists.

Successfully executed all SQL statements in: create_tables.sql

Successfully executed all SQL statements in: create_views.sql

Successfully executed all SQL statements in: initial_data_loads.sql

-------------------------------------------------------------------------------------------------
## Project Structure
madisoncc/
├── config/               # Database connection file (DB_Connection.php)
├── controller/           # PHP controllers for login handling (e.g., loginController.php)
├── display/              # Display-only components used on the homepage (events, articles)
├── forms/                # All HTML/PHP form interfaces for interacting with the database
│   ├── insert/           # Admin/editor forms for inserting new records
│   ├── public/           # Public-facing forms (e.g., volunteer signup, catalog search)
│   └── update/           # Admin/editor forms for updating existing records
├── handlers/             # PHP scripts to process form submissions and handle updates
├── images/               # Static image assets used across modules and pages
│   ├── education/        # Education-specific images
│   ├── home/             # Homepage images, including carousel graphics
│   │   └── carousel/     # Images used in homepage carousel (index.php)
│   ├── humanitarian/     # Humanitarian-specific images
│   ├── library/          # Library-specific images (book clubs, schedules)
│   └── shared/           # Shared assets like logos and icons
├── includes/             # Shared PHP includes (header, footer, session checking, functions)
├── javascript/           # JavaScript files for client-side validation and interactivity
├── model/                # Database abstraction layer (e.g., DBModel.php)
├── modules/              # Team-specific module code for Education, Humanitarian, Library
│   ├── education/        # Education module logic and displays
│   │   └── forms/        # Forms or handlers specific to education module
│   ├── humanitarian/     # Humanitarian module logic and event displays
│   │   └── display/      # Humanitarian event listings or summaries
│   └── library/          # Library module (catalogs, library events, book clubs)
│       ├── display/      # Read-only views of library content
│       └── forms/        # Forms like library card request and catalog search
├── raw/                  # Archived zip files of original module submissions (not deployed)
│   ├── education/        # Raw zip files for education
│   ├── humanitarian/     # Raw zip files for humanitarian
│   └── library/          # Raw zip files for library
├── setup/                # Database setup scripts for fresh installation
├── sql/                  # Reference SQL files (tables, views, structure)
│   ├── tables/           # CREATE TABLE scripts
│   └── views/            # CREATE VIEW scripts (homepage views, module-specific summaries)
├── styles/               # Centralized CSS styles (merged into style.css)
├── templates/            # PHP templates to guide creation of new insert/update/public forms
├── uploads/              # Temporary folder for admin SQL uploads (upload_sql.php)
└── view/                 # Role-restricted admin/editor interface views
    ├── access/           # SQL upload access pages (e.g., upload_sql.php)
    ├── auth/             # Authentication views (login.php, afterLogin.php)
    └── form_selectors/   # Pages for selecting insert/update/view actions






  







