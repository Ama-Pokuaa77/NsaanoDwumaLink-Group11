# Authentication Strategy

Author: Franca (M1)

## 1. Overview
NsaanoDwumaLink uses PHP sessions to keep people logged in. Each account has one role (customer, worker or admin), and that role decides which pages the person can open. All checks happen on the server. The browser checks only make the forms friendlier.

## 2. Registration and roles
- A new person chooses **customer** or **worker** on the registration form.
- The server accepts only those two values, so nobody can sign up as admin by editing the form.
- Admin accounts are made by hand: register normally, then change `role` to `admin` in the `users` table.
- Each email can be used once. The `users` table has a UNIQUE rule on `email`, and the code also checks before saving.

## 3. Password rules
Every new password must:
- be 8 to 72 characters long (72 is the limit of bcrypt, which PHP uses by default)
- contain at least one letter and one number
- not be on a short list of very common passwords
- not be the same as the person's email

The rules live in one file, `includes/password_rules.php`, so every form uses the same ones. The registration form also shows a message while the person types, but the server checks again.

## 4. How passwords are stored
- Passwords are never saved as typed. `password_hash()` turns the password into a salted hash, and only the hash goes in the `password_hash` column.
- At login, `password_verify()` compares the typed password with the stored hash.
- If the email or the password is wrong, the person sees the same message: "Incorrect email or password." This stops people from finding out which emails are registered.

## 5. Session handling
- **Start:** `includes/auth.php` starts the session with the `HttpOnly` flag (JavaScript cannot read the cookie) and `SameSite=Lax` (the cookie is not sent with most requests coming from other sites).
- **Login:** after the password is verified, `session_regenerate_id(true)` gives the person a new session id. This prevents session fixation, where an attacker plants a known id before login.
- **Stored in the session:** `user_id`, `full_name` and `role`.
- **Logout:** `logout.php` empties the session data, deletes the session cookie and destroys the session. A fresh session then carries the "You have been logged out" message.

## 6. Protected routes
- `requireLogin()` sends anyone who is not logged in to `login.php` with the message "Please log in to continue."
- `requireRole('worker')` (or `'customer'`, or `'admin'`) allows only that role. A logged-in person with the wrong role is sent back to their own dashboard with the message "You do not have permission to open that page."
- Each dashboard calls one of these functions on its first lines, before it outputs anything.
- If a visitor was sent to the login page, the page they asked for is remembered. After login they go straight there. The saved address is only used if it points inside this project, so it cannot be used to send people to another website.

## 7. Other protections
- Every database query uses prepared statements, which protects against SQL injection.
- Text that comes from users is escaped with `e()` before it is printed, which protects against cross-site scripting (XSS).
- If the database cannot be reached, the visitor sees a friendly message. The technical error goes to the server log.
- Real database settings are in `config/config.php`, which Git ignores. Only `config.sample.php` is committed.

## 8. Files
| File | Purpose |
|---|---|
| `register.php` | Sign-up form with role selection |
| `login.php` | Login and redirect to the right page |
| `logout.php` | Ends the session |
| `includes/auth.php` | Sessions, `requireLogin`, `requireRole`, messages |
| `includes/password_rules.php` | Password rules |
| `includes/navbar.php` | Navigation that changes with the role |
| `assets/js/validate.js` | Browser form checks and loading state |
| `sql/users.sql` | The `users` table |

## 9. Known limitations
These are not built yet. They are things to improve if time allows:
- **No lockout after many failed logins.** Someone could keep guessing passwords.
- **No CSRF tokens** on the forms. `SameSite=Lax` gives some protection, but tokens would be stronger.
- **No session timeout.** A session lasts until logout or until the browser clears the cookie.
- **Role is read at login.** If an admin changes someone's role in the database, the change only applies the next time that person logs in.
- **The cookie `Secure` flag is not set**, because the project runs on plain HTTP locally. It should be turned on if the school server uses HTTPS.
