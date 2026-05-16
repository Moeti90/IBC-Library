# IBC Library Management System — PHP + MySQL Port

A plain PHP + MySQL port of the original TanStack Start (React) + Supabase app.

## Stack
- PHP 8.1+ (uses PDO, bcrypt, sessions)
- MySQL 8.0+ (or MariaDB 10.5+)
- No framework, no external dependencies

## Setup

1. **Create the database**
   ```bash
   mysql -u root -p < sql/schema.sql
   ```

2. **Configure DB credentials** — edit `includes/config.php` or set env vars:
   ```
   DB_HOST=localhost
   DB_NAME=ibc_library
   DB_USER=root
   DB_PASS=yourpass
   ```

3. **Point your webserver document root to `public/`**
   - Apache: enable mod_rewrite, `.htaccess` is included
   - Nginx: route `/api/*` to `../api/*.php`
   - Local dev: `php -S localhost:8000 -t public`

4. **Visit** `http://localhost:8000`

## Default Admin
The schema seeds `admin@ibc.local` — set a real bcrypt hash:
```sql
UPDATE users SET password_hash = '<output of password_hash() in PHP>' WHERE email='admin@ibc.local';
INSERT INTO user_roles (id, user_id, role) SELECT UUID(), id, 'super_admin' FROM users WHERE email='admin@ibc.local';
```

## Structure
```
sql/schema.sql       MySQL schema (books, borrowings, members, roles, etc.)
includes/            db.php, auth.php, config.php, json.php
api/                 JSON endpoints (auth, books, borrowings, members)
public/              Web pages (index, login, signup, catalog, dashboard)
```

## What's Ported
- Database schema (all 7 tables: users/profiles, user_roles, books, borrowings, reservations, branches, categories)
- Auth: signup/login/logout with bcrypt + PHP sessions (no JWT — server-side sessions are simpler & safer for server-rendered PHP)
- Role-based access (super_admin / librarian / member) enforced in PHP (replaces Postgres RLS)
- REST-ish JSON API endpoints
- Server-rendered pages for: home, login, signup, catalog, dashboard

## What's Not Ported (rebuild as needed)
- The full React UI — only minimal PHP pages are scaffolded. Port the React routes
  one by one into PHP templates, or keep the React frontend and only use this
  PHP layer as a backend (point fetch calls at `/api/*`).
- Realtime subscriptions (Supabase Realtime → would need WebSockets or polling)
- Email confirmation flows (use PHPMailer or a transactional email service)
- File storage (use local disk or S3)

## Security Notes
- All queries use prepared statements (SQL-injection safe)
- Passwords hashed with bcrypt (`password_hash` / `password_verify`)
- Sessions: HttpOnly, SameSite=Lax cookies; regenerate on login
- **Before production**: enforce HTTPS, set `secure` cookie flag, set strong `JWT_SECRET`/session settings, add CSRF tokens to forms, add rate limiting on `/api/auth.php`.
