# Stage 1 Deployment & Setup Guide
Australian Citizenship Test Practice — citizenshiptestpractice.com.au

This covers everything needed to get Stage 1 (question bank, practice engine,
mock test engine, results) running on a real PHP/MySQL host. It assumes
standard shared hosting (cPanel-style) with PHP 8.1+ and MySQL 5.7+ / 8.0
or MariaDB 10.x — nothing exotic.

---

## 1. What Stage 1 includes

- Full question bank (112 practice questions across the 4 official test
  categories, weighted correctly for the mandatory Australian Values pool)
- Practice engine: pick a category or mix, answer with instant feedback
- Mock test engine: 20 questions, 5 of them always Australian Values,
  45-minute timer, official pass rule (≥75% overall AND 5/5 values)
- Results pages for both, with category breakdown and full answer review
- Clean URLs (`/practice`, `/mock-test`, no `.php` visible anywhere)
- Basic responsive layout

Stage 1 does **not** include accounts, login, Stripe payment, or the admin
panel — those are Stage 2/3 by design. Nav links to pages like `/pricing`,
`/blog`, `/login` will currently 404 (gracefully, with the site's real 404
page) since those pages don't exist yet.

---

## 2. Database setup

### 2.1 Create the database and a dedicated app user

Never run the application against a MySQL root account. Create a
least-privilege user scoped to just this database:

```sql
CREATE DATABASE citizenship_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'citizenship_app'@'localhost' IDENTIFIED BY 'CHOOSE_A_REAL_PASSWORD_HERE';
GRANT ALL PRIVILEGES ON citizenship_test.* TO 'citizenship_app'@'localhost';
FLUSH PRIVILEGES;
```

On shared hosting (e.g. cPanel), you'll typically do this through the
"MySQL Databases" panel instead of raw SQL — the effect is the same.

### 2.2 Load the schema and seed data, IN THIS ORDER

```bash
mysql --default-character-set=utf8mb4 -u citizenship_app -p citizenship_test < database/schema.sql
mysql --default-character-set=utf8mb4 -u citizenship_app -p citizenship_test < database/seed_categories.sql
mysql --default-character-set=utf8mb4 -u citizenship_app -p citizenship_test < database/seed_questions.sql
```

**⚠️ The `--default-character-set=utf8mb4` flag is not optional.** During
development, loading the seed data without it caused every em-dash (—) in
the question bank to silently corrupt into garbled multi-byte sequences —
the `mysql` client misread the UTF-8 file bytes as Latin-1 and re-encoded
them. It's a one-line fix but easy to lose if you ever reload this data by
hand, so it's called out here and in the seed file's own header comment.
If you ever see `â€"` or similar garbage in place of a dash anywhere in the
question bank after a fresh load, this is the cause — reload with the flag.

This is purely a CLI-loading concern. The live application (PHP/PDO) is
unaffected — its database connection already specifies `charset=utf8mb4` on
every connection (see `config/database.php`), so anything written through
the app itself (e.g. a future admin panel) is safe by default.

### 2.3 Verify the load

```sql
SELECT COUNT(*) FROM questions;              -- should be 112
SELECT correct_answer, COUNT(*) FROM questions GROUP BY correct_answer;
-- should show a roughly even spread across a/b/c/d (20-35 each), not
-- skewed heavily toward one letter
```

---

## 3. Application configuration

### 3.1 Environment file

Copy `.env.example` to `.env` and fill in real values:

```bash
cp .env.example .env
```

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=citizenship_test
DB_USER=citizenship_app
DB_PASS=<the real password you set in step 2.1>
APP_ENV=production
APP_URL=https://citizenshiptestpractice.com.au
```

Setting `APP_ENV=production` matters: it makes session cookies require
HTTPS (`secure` flag). Leave it as `development` only for local testing
over plain `http://`.

**`.env` must never be committed to version control or placed anywhere web-
accessible.** Ideally it sits one directory above the public web root. If
your host only lets you serve from a fixed `public_html`-style directory,
the `.htaccess` included in this project already blocks direct browser
access to `.env` as a defense-in-depth measure — but keeping it outside the
web root entirely is the safer default when your host allows it.

### 3.2 File permissions

The `logs/` directory must be writable by the web server's user (commonly
`www-data`, `apache`, or your hosting account's assigned user — check with
your host if unsure):

```bash
chmod 755 logs/
```

If this is wrong, the site will still work, but errors won't be logged
anywhere — you'll just see the generic "something went wrong" page with no
way to diagnose it. Worth checking once after first deploy by triggering a
deliberate error and confirming a line appears in `logs/app-error.log`.

### 3.3 Apache configuration

This project relies on `.htaccess` for clean URLs, so `mod_rewrite` and
`AllowOverride All` (or at least `AllowOverride FileInfo`) must be enabled
on your host. This is standard on virtually all shared PHP hosting and
cPanel by default — nothing extra to configure there in most cases.

If your host uses Nginx instead of Apache, the `.htaccess` rules will not
apply and equivalent rewrite rules need to be translated into your Nginx
server block. Flag this if it applies to you and it can be handled as part
of Stage 4 deployment work.

---

## 4. Verifying the deployment

A quick manual smoke test after deploying:

1. Visit the homepage — should load with the live question count in the
   trust-badge near the top.
2. Visit `/practice`, pick "All Topics", start a session — answer a
   question, confirm instant feedback (correct/incorrect + explanation)
   appears.
3. Visit `/mock-test`, start a test — confirm the timer counts down, the
   question grid lets you jump between questions, and no feedback is shown
   until you submit.
4. Complete a mock test and confirm the results page shows your score, the
   pass/fail badge, and the 5-dot values gate.
5. Visit a nonsense URL like `/this-does-not-exist` — should show the
   site's own 404 page, not a raw server error.

If anything fails at step 2 or 3, the most common cause on a fresh deploy
is either the database credentials in `.env` being wrong, or `mod_rewrite`
not being enabled — check `logs/php-error.log` and `logs/app-error.log`
first.

---

## 5. What's next (Stage 2+)

Not part of this deployment, but the schema already has empty tables ready
for it: `users`, `email_verifications`, `password_resets`, `mistakes`,
`bookmarks`, `user_progress` (Stage 2), and `payments` (Stage 3). No schema
changes should be needed to begin Stage 2 — those tables are already in
place and unused.
