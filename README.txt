BOOKEASE AUTO CARE — PROFESSIONAL EDITION
===========================================

REQUIREMENTS
- PHP 8.1+ with mysqli enabled
- MySQL 8+ or MariaDB
- Apache (XAMPP is suitable)
- Internet access for Bootstrap, Bootstrap Icons, Google Fonts and Unsplash photos

INSTALLATION (XAMPP)
1. Extract the ZIP into C:\xampp\htdocs\bookease
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin
4. For a fresh install, import bookease/database.sql. This creates bookease_db and starter services.
   If you already installed the previous BookEase ZIP, run upgrade_existing_database.sql instead.
5. Visit http://localhost/bookease

ADMIN ACCOUNT
Email: admin@bookease.com
Password: <change after first login - see database.sql>

CUSTOMER ACCOUNT
Use Sign up to create a customer account.

FEATURES
- Responsive automotive service website
- Customer registration and login
- Service catalogue and admin service management
- Appointment booking with vehicle make, model, registration and notes
- Availability checks against configured business hours
- Customer booking history, cancellation and rescheduling
- Booking receipt and print view
- Admin dashboard, filters and booking status management
- Customer service reviews
- Light/dark theme toggle

IMPORTANT
- Database settings are in config.php (default XAMPP: localhost / root / blank password).
- Set the PHP/server timezone to the garage's local timezone so appointment times match your location.
- Change the admin password immediately after first login.
- Set a MySQL password and update config.php before any public deployment.
- Enable HTTPS, backups and a least-privilege database user before hosting publicly.
- This starter project is intended for local development/demo use. Add CSRF protection,
  rate limiting, transactional email and production logging before public deployment.
- Starter catalogue prices are sample USD values; update them for your business.
- Images, fonts and Bootstrap assets load from external providers and need internet access.
