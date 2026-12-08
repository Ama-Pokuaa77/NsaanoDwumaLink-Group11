# Authentication and Account Roles

## Overview
The application uses PHP sessions and a MySQL `users` table. Roles are `customer`, `worker`, and `admin`; server-side guards protect role-specific dashboards and actions.

## Registration
Public registration permits customer and worker roles only. Admin accounts must be promoted manually by a trusted developer in phpMyAdmin. Email is unique. Passwords are checked by `includes/password_rules.php`: minimum 8 characters, maximum 72 bytes, at least one letter and one number, common-password rejection, and cannot equal the email.

## Password storage
Registration uses `password_hash()` and login uses `password_verify()`. Plaintext passwords are not stored.

## Sessions and protection
- Login regenerates the session ID.
- Session cookies are HttpOnly, SameSite=Lax, and Secure when HTTPS is active.
- Forms that change data include CSRF tokens checked server-side.
- SQL statements use PDO prepared statements.
- User-provided output is escaped with `e()`.
- Role guards run server-side before protected pages/actions.

## Local admin
Register normally, then run in phpMyAdmin (replace the email):

```sql
UPDATE users SET role='admin' WHERE email='your-email@example.com';
```

Log out and log back in to refresh the session role.

## Relevant files
- `register.php` — account creation and password rules
- `login.php` — credential verification and role redirect
- `logout.php` — session logout
- `includes/auth.php` — sessions, role guards, CSRF and notifications
- `includes/password_rules.php` — password policy
- `config/config.php` — local MySQL connection and project base URL
- `sql/schema.sql` — complete 15-table database schema

## Remaining security considerations
This is a student project prototype. Add login rate limiting, password reset, email verification, audit logging, and production HTTPS configuration before public deployment.
