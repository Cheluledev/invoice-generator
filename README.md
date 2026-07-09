# Invoice Generator

A small, dependency-free PHP invoice generator: MySQL + PDO, session-based
login, dynamic line-item invoices, and print-to-PDF export.

## Quick start

```bash
mysql -u root -p -e "CREATE DATABASE invoice_generator"
mysql -u root -p invoice_generator < database/schema.sql

export DB_HOST=127.0.0.1
export DB_NAME=invoice_generator
export DB_USER=root
export DB_PASS=yourpassword

php bin/create_admin.php admin yourpassword
php -S localhost:8000 -t public
```

Then visit `http://localhost:8000`.

## Learn how it's built

See [`docs/LEARNING_GUIDE.md`](docs/LEARNING_GUIDE.md) for a full walkthrough
of the routing, autoloading, database, auth, and view layers.
