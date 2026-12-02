# Portable project package

`E-Commerce-current-build.zip` is a portable snapshot of the current website, including the current layout, uploaded images, and the live MySQL data export (`database-current.sql`).

## Run it on another XAMPP computer

1. Extract the ZIP into that computer's `xampp/htdocs` folder.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and import `database-current.sql`.
4. Browse to `http://localhost/E-Commerce/` (or use the folder name chosen when extracting).

The included `db.php` is configured for the usual XAMPP local account: MySQL user `root`, no password, database `ecommerce`. Change those values only if the target machine uses different MySQL credentials.

The SQL export contains the current product catalogue and other database changes, so importing it restores the updated version rather than the original static/demo state.
