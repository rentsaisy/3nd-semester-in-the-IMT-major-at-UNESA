# Authentication, Authorization, Session, and RBAC

This project contains two layers:
- **Practicum implementation:** follows Practicum 1–9 in the supplied module.
- **Development assignment:** extends the practicum into a simple Academic Information System.

## Requirements
- XAMPP or Laragon
- PHP 8.x with PDO MySQL enabled
- MySQL / MariaDB
- Visual Studio Code and a web browser

## Installation
1. Copy the `praktikum_auth` folder into `htdocs` (XAMPP) or the Laragon web root.
2. Start Apache and MySQL.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql`.
5. Check database credentials in `config/database.php` (default XAMPP: user `root`, empty password).
6. Open `http://localhost/praktikum_auth/auth/register.php` and register accounts.
7. To create an administrator and lecturer, run the following SQL in phpMyAdmin, replacing the email addresses with the accounts you registered:

```sql
USE db_akademik;
UPDATE users SET role='admin' WHERE email='admin@example.com';
UPDATE users SET role='dosen' WHERE email='dosen@example.com';
```

New registrations receive the `mahasiswa` role by default. Register a third account for student testing.
8. Log in at `http://localhost/praktikum_auth/auth/login.php`.

## Practicum file mapping
| Module task | Project file |
|---|---|
| Practicum 1: Database and users table | `database.sql` |
| Practicum 2: Project structure | Project directories |
| Practicum 3: Database connection | `config/database.php` |
| Practicum 4: Registration | `auth/register.php` |
| Practicum 5: Login | `auth/login.php` |
| Practicum 6: Authentication and authorization middleware | `middleware/auth.php` |
| Practicum 7: Role dashboards | `admin/dashboard.php`, `dosen/dashboard.php`, `mahasiswa/dashboard.php` |
| Practicum 8: Dashboard redirection | `index.php` |
| Practicum 9: Logout | `auth/logout.php` |

The module uses relative redirect paths in its examples. This project uses absolute `/praktikum_auth/...` paths in the shared header and middleware, so keep the folder name `praktikum_auth` unless you update those paths.

## Development assignment features
- Admin: list, create, update, and delete users; assign roles.
- Lecturer: list student profiles and create/delete grade records.
- Student: view and update their own academic profile; view only their own grades.
- Security: password hashing, prepared statements, input validation, output escaping, CSRF tokens on POST forms, session ID regeneration, logout cleanup, role checks, and a basic five-failed-attempts-per-five-minutes login limit.

## Suggested test accounts
Register three accounts with different email addresses. Use the SQL above to assign the admin and lecturer roles. Keep the passwords you chose for each account.

## Important notes
- This is a learning project for local practicum use, not a production-ready deployment.
- The login rate limit is session-based; production systems should also use server-side or database-backed rate limiting.
- The lecturer grade form expects student profiles to exist. A student must first log in and complete `mahasiswa/profile.php`.
- The admin account should be created and assigned manually in phpMyAdmin. Public registration cannot choose privileged roles.
