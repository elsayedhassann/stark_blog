# Stark Blog

A small multi-user blog built with **PHP (OOP) + MySQL/MariaDB + Bootstrap**.
Subscribers can register, publish posts with an image, comment, and change their profile picture. Admins can list and delete accounts.

## Features
- Registration / login with role-based access (`subscriber`, `admin`)
- Posts with image upload, comments, profile picture
- Admin dashboard to manage users
- OOP structure: `User` (abstract) -> `Subscriber`, `Admin`

## Run locally
1. Install XAMPP (or any PHP 8+ and MariaDB/MySQL stack) and copy the project into `htdocs`.
2. Create a database named `blog` and import `blog.sql` (structure only).
3. Adjust the credentials in `config.php` if needed (use a dedicated DB user outside local testing).
4. Open `http://localhost/stark_blog/`, register an account, then promote it to admin:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'you@example.com';
   ```

## Security notes
This project was reviewed and hardened as a secure-coding exercise. What was found and fixed:

| Issue | Risk | Fix |
|---|---|---|
| SQL built by string concatenation | SQL injection (e.g. login bypass) | Prepared statements with bound parameters for every query |
| Unsalted MD5 password hashes | Fast offline cracking | `password_hash()` / `password_verify()`; old MD5 accounts are upgraded automatically on next login |
| Unescaped database output in pages | Stored XSS in posts/comments/names | `htmlspecialchars()` through an `e()` helper on every output |
| Unrestricted file upload using the client file name | Web shell upload, file overwrite | Size limit, real image check with `getimagesize()`, random server-side file name |
| Admin action reachable without role check | Privilege escalation, any user could delete accounts | Server-side `Admin` role check, POST only, admin cannot delete self |
| Redirect to the `Referer` header | Open redirect | Redirect only to a whitelist of known pages |
| Session not regenerated on login | Session fixation | `session_regenerate_id(true)` after login |
| `unserialize()` on session data | Object injection | `allowed_classes` restricted |
| Database dump with user data committed | Personal data exposure | `blog.sql` now contains structure only |

Still to do for production use: CSRF tokens on forms, login rate limiting, HTTPS-only session cookies, and a non-root database user.
