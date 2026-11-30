# Uniclub
https://uniclub.42web.io/?i=1

A university clubs website where students can browse clubs, join them, post inside the clubs they joined, and see upcoming events.

Built with HTML, CSS, JavaScript, PHP and MySQL.

## Features
- Register and login (username + password, hashed with `password_hash`)
- Browse clubs loaded from MySQL, each with its own page
- Join / leave a club with one click (JavaScript `fetch`, no page reload)
- Member-only posts, with delete for the author and the club creator
- Create a new club with a picture upload (type and size checked)
- Events page, where club members can add events
- Responsive layout (desktop and phone)

## Security
- Prepared statements (PDO) against SQL injection
- Output escaped with `htmlspecialchars` against XSS
- Passwords hashed, session id regenerated at login
- Permission checks done on the server, not only in the interface

## How to run
1. Install [XAMPP](https://www.apachefriends.org) and start Apache and MySQL.
2. Copy this folder into `htdocs`.
3. In phpMyAdmin, create a database named `uniclub` and import `database.sql`.
4. Check the connection settings in `includes/db.php` (default XAMPP: user `root`, empty password).
5. Open `http://localhost/<folder-name>/index.php`.

## Database
Tables: `users`, `clubs`, `memberships`, `posts`, `events`.

## Author
Mohammed Ameen alaqnam S
