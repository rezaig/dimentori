# dimentori

Run the site with `php -S 127.0.0.1:8001` from the project root.

Profile and account settings use PHP's PDO SQLite, mbstring, and GD extensions. GD needs JPEG, PNG, and WebP support.
The SQLite database is created in a private directory beside the project. To use a different location, set
`DIMENTORI_ACCOUNT_STORAGE` to a writable directory outside the web root.
