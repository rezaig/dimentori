# Repository Guidelines

## Design Mockup Stage

The project is currently a UI design mockup. Build and preview pages with the existing PHP templates and static sample data. Keep new features free of database dependencies, SQL queries, migrations, and application frameworks until implementation is explicitly requested. Reuse the existing Bootstrap styles and shared partials.

Do not store mockup feature data on the server, including in PHP sessions, files, or databases. Use static sample data and simulate form actions in the browser without persisting changes.

## Project Structure

Codementory is a PHP site with page templates at the repository root. Start with `home.php` for the landing page, `courses.php` and `courses_by_topic.php` for course listings, and `learn.php` for the learning view. Shared page headers, navigation, footers, and account modals live in `partials/`. Edit those files when a change should apply across pages.

Keep shared styles in `assets/css/main.css`, browser scripts in `assets/js/main.js`, and images in `assets/img/`.

## Local Development and Testing

Run these commands from the repository root with PHP installed.

- `php -S 127.0.0.1:8000` starts the development server. Open `http://127.0.0.1:8000/home.php` to view the landing page. PHP serves the templates and assets directly.
- `find . -name '*.php' -exec php -l {} \;` checks each PHP file for syntax errors.

The project has no configured automated test suite or coverage target. After editing a page, check it in a browser at desktop and mobile widths. For navigation or modal changes, test the interaction from both the home page and a course page. Confirm that images load and check the browser console for script errors.

## Coding Style

Use two spaces for nested template markup. Follow the existing lowercase, underscore-separated names for multiword PHP files, such as `my_learning.php`. Use hyphenated names for custom CSS classes. Reuse existing Bootstrap classes and shared partials before adding page-specific markup.

## Commits and Pull Requests

This checkout has no Git history to establish a commit convention. Use short, imperative subjects such as `Fix course filter spacing`. In pull requests, identify the affected pages, describe the user-visible change, and list the browser checks performed. Include screenshots for layout changes and link a related issue when available.

## Agent Instructions

Use Context7 when requested or when local sources leave library behavior unclear. Check the installed version where applicable and resolve the library ID before querying unless already known. Keep queries focused and exclude credentials and proprietary code.

## NOTE:
DO NOT reference to folder archive/
