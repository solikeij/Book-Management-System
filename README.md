# Book-Management-System

AppDev Prelim Laboratory Activity 3 Group 2

A containerized PHP 8 + MySQL 8 Book Management System
built collaboratively using Git, GitHub Issues,
Pull Requests, and Docker Compose.

> **Status:** All planned features are merged into `main`.
> QA testing results and screenshots are listed below.

---

## Project Overview

The Book Management System is a web-based application
for managing books and their categories. Records are stored
in MySQL and the app runs in Docker containers.

---

## Team Members

| Member | Role |
|--------|------|
| King James De Matta | Project Lead |
| Sam Datoy | Database / DevOps |
| Matthew De Mesa | Backend Developer |
| Donovanne Dedicatoria | Frontend Developer |
| Myche Gerald David | QA / Documentation |

---

## Technologies Used

- PHP 8.2 (Apache) with MySQLi
- MySQL 8.0
- phpMyAdmin
- HTML, CSS, JavaScript
- Docker and Docker Compose
- Git and GitHub

---

## Features

### Book Management

- Add Book (with server-side validation)
- View Books
- Search by title or author, and filter by category
- Edit Book
- Delete Book with confirmation prompt

### Category Management

- Add Category
- View Categories
- Edit Category
- Delete Category with confirmation prompt (books are kept as "Uncategorized")

---

## Installation and Setup

1. Install Git and Docker Desktop, then open Docker Desktop.
2. Clone the repository:
   ```
   git clone https://github.com/solikeij/Book-Management-System.git
   cd Book-Management-System
   ```
3. Create your environment file from the example:
   ```
   cp .env.example .env
   ```
   On Windows Command Prompt, use `copy .env.example .env`.
4. Build and start the containers:
   ```
   docker compose up -d --build
   ```
5. Open the app at http://localhost:8080
6. Open phpMyAdmin at http://localhost:8081
   (server: `db`, user: `root`, password: the `DB_ROOT_PASSWORD` in your `.env`)
7. To stop the app:
   ```
   docker compose down
   ```
8. To reset the database to the sample data:
   ```
   docker compose down -v
   docker compose up -d --build
   ```

The sample data from `database/init.sql` has 3 books and 4 categories.

---

## Security Check

- Only `.env.example` is tracked in the repository. The real `.env` is listed in `.gitignore`.
- `.env.example` contains placeholder values only (`changeme`).
- `src/config/db.php` reads credentials from environment variables.
- No `.env` file appears in the Git history.

---

## Quality Assurance Testing

Test environment: Docker Desktop on Windows, app at http://localhost:8080.

Change the Status column to **Passed** or **Failed** after running each test.

### Book Management Testing

| Test Case | Expected Result | Status |
|-----------|----------------|--------|
| View Books | The 3 sample books are listed | Pending |
| Add Book (valid data) | Book is saved and shown in the list | Pending |
| Add Book (empty form) | Error messages are shown and nothing is saved | Pending |
| Add Book (invalid ISBN) | "ISBN must be 10 or 13 digits." is shown | Pending |
| Search by title or author | Matching books are displayed | Pending |
| Search with no match | "No books found." is shown | Pending |
| Filter by category | Only books in that category are shown | Pending |
| Edit Book | Updated information is saved | Pending |
| Delete Book | Confirmation prompt appears before deletion | Pending |
| Delete Cancel | Book remains unchanged | Pending |

### Category Management Testing

| Test Case | Expected Result | Status |
|-----------|----------------|--------|
| View Categories | The 4 sample categories are listed | Pending |
| Add Category | Category is saved | Pending |
| Edit Category | Category is updated | Pending |
| Delete Category | Confirmation appears, then the category is removed | Pending |
| Delete Category with books | Its books remain and show as "Uncategorized" | Pending |

### General Testing

| Test Case | Expected Result | Status |
|-----------|----------------|--------|
| Docker startup | `docker compose up -d --build` runs web, db and phpMyAdmin | Pending |
| Home page totals | Shows 3 books and 4 categories | Pending |
| Navigation links | Home, Books, Add Book and Categories open the right pages | Pending |
| Page styling | Pages are styled by `assets/css/style.css` | Pending |

---

## Screenshots

Images are stored in `docs/screenshots/`.

### Dashboard
![Dashboard](docs/screenshots/dashboard.png)

### Book List and Search
![Book List](docs/screenshots/book-list.png)

### Add Book
![Add Book](docs/screenshots/add-book.png)

### Edit Book
![Edit Book](docs/screenshots/edit-book.png)

### Delete Book Confirmation
![Delete Book Confirmation](docs/screenshots/delete-confirm.png)

### Categories
![Categories](docs/screenshots/categories.png)

### Docker Containers Running
![Docker Running](docs/screenshots/docker-running.png)

---

## Bug Reports

Bugs found during QA are filed as GitHub Issues.

| Bug ID | Description | Status |
|--------|-------------|--------|
| BUG-01 | Wrong stylesheet path in `index.php` (`assets/style.css` instead of `assets/css/style.css`) | Fixed in `main` |
| BUG-02 | Home page showed "Connected" without a database connection | Likely resolved: `db.php` now stops with an error when the connection fails (to verify) |
| BUG-03 | `src/assets/css/style.css` is empty on `main`, so pages are unstyled | Open (to verify in the browser) |
| BUG-04 | `assets/js/app.js` is not included in any page, so client-side validation does not run | Open (to verify in the browser) |

---

## Merge Conflict Log

| Date | Branch | File | Conflict | Resolution |
|------|--------|------|----------|------------|
| 2026-12-17 | `feature/ui-layout-css` (PR #11) into `main` | `src/index.php` | The stylesheet and layout changes conflicted with the database summary changes from `main`. | Combined both: kept the stylesheet link (`assets/css/style.css`), the navbar and container layout, and the summary cards, then removed all conflict markers. |

![Merge conflict log issue](docs/screenshots/Merge%20Conflict%20Log%20Issue%20%239.png)
![Conflict markers](docs/screenshots/Merge%20Conflict_Conflict%20Markers.png)
![Conflict resolved](docs/screenshots/Merge%20Conflict_Conflict%20Resolved.png)

---

## Git Workflow

1. Clone the repository.
2. Create a feature branch.
3. Implement assigned tasks.
4. Commit changes.
5. Push the feature branch.
6. Create a Pull Request.
7. Request code review.
8. Merge after approval.