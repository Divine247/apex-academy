# Apex College Project — Login Page & Auth

This adds a simple login page and minimal PHP authentication backend (PDO + prepared statements).

Included files:
- `login.php` — Bootstrap login form (frontend)
- `auth/login.php` — Authentication handler (POST)
- `auth/logout.php` — Logout script
- `config/db.php` — PDO database connection (configure before use)
- `models/User.php` — Small user model used by the auth handler
- `sql/schema.sql` — Database schema (roles, users)
- `scripts/create_admin.php` — CLI helper to create initial admin user

Quick setup (XAMPP):
1. Copy this project folder into XAMPP `htdocs` (for example `C:\xampp\htdocs\Apex College Project`).
2. Start Apache and MySQL using the XAMPP control panel.
3. Open `http://localhost/phpmyadmin`, create or import the SQL in `sql/schema.sql`.
4. Edit `config/db.php` if your MySQL username/password differs (default `root` with no password).
5. Create the first admin user:

```bash
cd "C:\xampp\htdocs\Apex College Project\scripts"
php create_admin.php
```

6. Open `http://localhost/Apex/login.php` in your browser and sign in using:
   - Email: `admin@school.test`
   - Password: `admin123`

Security notes:
- Passwords are hashed with `password_hash()` and verified with `password_verify()`.
- All database queries use prepared statements to avoid SQL injection.

Next steps:
- Implement role-based dashboards and protect pages with session checks.
- Expand the schema (classes, subjects, materials, assignments, grades, news).
