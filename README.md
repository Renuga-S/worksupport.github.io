
# Daily Activity Log System

Simple Daily Activity Log Web Application using PHP (PDO), MySQL, HTML, CSS and JavaScript.

## Structure
{
/daily-log-system/
    /assets/
        /css/
        /js/
        /images/
    /employee/
    /admin/
    /includes/
    index.php
    logout.php
    database.sql
    README.md
}

## Setup
1. Copy the `daily-log-system` folder into your web server document root (eg. `/var/www/html/`).
2. Create a MySQL database and import `database.sql`.
   - Example:
     - `mysql -u root -p < database.sql`
   - The SQL creates a database `daily_log` and a default admin user.

3. Update DB credentials in `includes/db.php` if necessary.

4. Default admin login:
   - Email: `admin@example.com`
   - Password: `admin123`
   (The password in the SQL is stored as SHA256 — change it after first login.)

5. Access:
   - `http://localhost/daily-log-system/index.php`

## Notes & Features
- Login system with sessions and role-based redirect.
- Employee can add/edit tasks per time slot (9:00–18:00).
- Employee view shows today's tasks; date selector available.
- Admin can manage employees, view any employee logs and export CSV.
- Simple responsive blue/white UI.
- Passwords for employees are stored using SHA256 in `manage_employees.php` upon creation.

## Security
This is a simple demo. For production:
- Use `password_hash` / `password_verify` (bcrypt) instead of SHA256.
- Use HTTPS and secure cookies.
- Harden inputs & permissions.

