# Book-Management-System
AppDev Prelim Laboratory Activity 3 Group 2

A containerized PHP 8 + MySQL 8 Book Management System built collaboratively using Git, GitHub Issues, Pull Requests, and Docker Compose.

> **Status:** Initial repository setup complete. Full setup instructions, feature screenshots, and Merge Conflict Log will be added during development.

## Merge Conflict Log

### `src/index.php` — Layout & CSS vs. Main Branch Updates
- **Conflict detected:** Merging `feature/ui-layout-css` (PR #11) into `main` produced a merge conflict in `src/index.php`.
  ![Merge conflict banner on PR #11](docs/screenshots/merge-conflict-banner.png)
- **Conflict markers:** `src/index.php` showed conflicting changes (`<<<<<<< feature/ui-layout-css` and `=======`) between the stylesheet/layout markup and the `main` branch changes.
  ![Merge conflict markers in src/index.php](docs/screenshots/merge-conflict-markers.png)
- **Resolution:** Combined the stylesheet link (`assets/css/style.css`), `<header class="navbar">` navigation, and `<main class="container">` layout with the database summary cards (`$dbStatus`, `$totalBooks`, `$totalCategories`), removed all conflict markers, and verified the clean file.
  ![Resolved src/index.php](docs/screenshots/merge-conflict-resolved.png)