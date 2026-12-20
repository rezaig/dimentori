# dimentori

Run the site with `php -S 127.0.0.1:8000` from the project root.

Log in to the mockup with `demo@dimentori.com` and password `demo1234`.
Profile changes, uploaded photos, password changes, and course progress are scoped to the current PHP session and reset on logout.

Profile and account forms use PHP's mbstring extension. Photo uploads use GD with JPEG, PNG, and WebP support.
