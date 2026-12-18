# Book Management System — Project Plan

**Course / Activity:** AppDev Prelim Laboratory Activity 3 — Group 2  
**Tech Stack:** PHP 8.2 (Apache + MySQLi prepared statements), MySQL 8.0, Docker + Docker Compose, phpMyAdmin  
**Collaboration Tools:** Git, GitHub (Repository, Issues, Projects Board, Pull Requests)

---

## Task Distribution Plan

| Member Name | Role | Assigned Tasks / Features | Branch Name(s) | Target Date |
| :--- | :--- | :--- | :--- | :--- |
| DE MATTA, KING JAMES E. | Project Lead / Repo Maintainer | Repository setup (`.gitignore`, `.env.example`, `PLAN.md`, folder skeleton), GitHub Issues & Projects board setup, main entry point & dashboard live counts (`src/index.php`), merge conflict coordination & resolution, PR review & merge coordination | `feature/home-navigation`, `feature/update-plan` | 2026-12-18 |
| DATOY, SAM C. | Database Engineer / DevOps / Docker Engineer | Docker & container orchestration (`Dockerfile`, `docker-compose.yml`, `.env.example`), database schema & sample seed data (`database/init.sql`), MySQLi DB connection via Docker `db` host (`src/config/db.php`), PR reviews | `feature/docker-setup`, `feature/database-init` | 2026-12-18 |
| DE MESA, MATTHEW | Backend Developer | Books CRUD (`src/books/add.php`, `list.php`, `edit.php`, `delete.php`), title/author search & category filter, Categories CRUD (`src/categories/add.php`, `list.php`, `edit.php`, `delete.php`), homepage recent books listing (`src/index.php`) with MySQLi prepared statements | `feature/add-book`, `feature/edit-book`, `feature/delete-book`, `feature/list-search-books`, `feature/categories-add`, `feature/categories-edit`, `feature/categories-delete`, `feature/categories-list` | 2026-12-18 |
| DEDICATORIA, DONOVANNE | Frontend / UI Developer | Responsive UI layout & Library Catalog stylesheet (`src/assets/css/style.css`), client-side form validation (`src/assets/js/app.js`), Merge Conflict Exercise in `src/index.php` & Merge Conflict Log screenshots (`README.md`, `docs/screenshots/`) | `feature/ui-layout-css`, `feature/form-validation-ui`, `docs/merge-conflict-log` | 2026-12-18 |
| DAVID, MYCHE GERALD | QA / Documentation | End-to-end QA testing of Books & Categories CRUD flows, bug verification & QA fixes, final project documentation (`README.md` with Docker setup steps, feature screenshots, Merge Conflict Log, and member roles) | `feature/documentation`, `fix/qa-bugfixes` | 2026-12-18 |

---

## Development Phases & Progress

| Phase | Scope | Owners | Status |
| :--- | :--- | :--- | :--- |
| **Phase 1: Repository Setup & Planning** | GitHub repo, `.gitignore`, `.env.example`, folder skeleton, `PLAN.md`, Issues (`#1`–`#10`), Projects board (`To Do`, `In Progress`, `In Review`, `Done`), branch protection | King James + All Members | Completed |
| **Phase 2: Docker & Database Foundation** | `Dockerfile` (`php:8.2-apache` + `pdo`, `pdo_mysql`, `mysqli`), `docker-compose.yml` (`web:8080`, `db:mysql:8.0`, `phpmyadmin:8081`), `database/init.sql`, `src/config/db.php` (PRs `#15`, `#16`) | Sam | Completed |
| **Phase 3: Parallel Feature Development** | Homepage dashboard (`#12`), Books CRUD & search/filter (`#17`–`#20`), Categories CRUD (`#21`–`#25`), JS validation (`#13`), responsive UI CSS (`#26`) | King James, Matthew, Donovanne, Sam | Completed |
| **Phase 4: Required Merge Conflict Exercise** | Intentional conflict in `src/index.php` between `feature/ui-layout-css` and `main`, resolved cleanly with merge commit (`b7ab226`, PR `#26`) and documented in `README.md` with screenshots (PR `#14`) | Donovanne & King James | Completed |
| **Phase 5: QA Testing, Bug Fixes & README** | End-to-end CRUD testing, verification of prepared statements & `.env` hygiene, final `README.md` (setup steps, screenshots, verified Merge Conflict Log, member roles) | Myche Gerald + Feature Owners | Completed |
| **Phase 6: Pre-Demo Freeze & Live Checking** | Clean-clone `docker compose up -d --build` verification, branch cleanup, Projects board audit, and 5-minute live demo rehearsal | Entire Team | Completed |

---

## Team Agreements

- **Branch naming:** `feature/<short-name>`, `fix/<short-name>`, or `docs/<short-name>` (example: `feature/add-book`)
- **Commit message format:** Short verb-first message describing the change (example: `Add search by author on book list`)
- **Review rule:** Every Pull Request requires at least **1 review comment and 1 approval** from another teammate before merging
- **Main branch protection:** No one pushes directly to `main`; all changes go through Pull Requests linked to GitHub Issues (`Closes #<issue-number>`)
- **Security & environment rule:** Use PDO or MySQLi prepared statements for all database queries; commit `.env.example` only and keep `.env` in `.gitignore` (never commit real passwords)
- **Communication:** Coordinate task handoffs, PR reviews, and blockers via the team group chat and GitHub Issues / Projects board

### Pull Request Review Rotation

| Reviewer | Reviews PRs From |
| :--- | :--- |
| DE MATTA, KING JAMES E. | DAVID, MYCHE GERALD |
| DEDICATORIA, DONOVANNE | DE MESA, MATTHEW |
| DE MESA, MATTHEW | DATOY, SAM C. |
| DATOY, SAM C. | DEDICATORIA, DONOVANNE |
| DAVID, MYCHE GERALD | DE MATTA, KING JAMES E. |
