# Book Management System — Project Plan

## Task Distribution Plan

| Member name | Role | Assigned tasks / features | Branch name(s) | Target date |
| --- | --- | --- | --- | --- |
| DE MATTA, KING JAMES E. | Project Lead / Repo Maintainer | Repository setup (`.gitignore`, `.env.example`, `PLAN.md`), main entry point (`src/index.php`), Git workflow & PR merge coordination | `feature/repo-setup`, `feature/dashboard-home` | TBD |
| DATOY, SAM C. | Database Engineer / DevOps / Docker Engineer | Docker & container orchestration (`Dockerfile`, `docker-compose.yml`), database schema & seed script (`database/init.sql`), DB connection (`src/config/db.php`) | `feature/docker-setup`, `feature/database-schema` | TBD |
| DE MESA, MATTHEW | Backend Developer | Books CRUD (`src/books/list.php`, `add.php`, `edit.php`, `delete.php`), Categories CRUD (`src/categories/list.php`, `add.php`, `edit.php`, `delete.php`), search & filtering | `feature/books-crud`, `feature/categories-crud` | TBD |
| DEDICATORIA, DONOVANNE | Frontend / UI Developer | Responsive UI styling (`src/assets/css/style.css`), client-side validation & interactivity (`src/assets/js/app.js`), layout & navigation polish | `feature/ui-styling`, `feature/frontend-interactivity` | TBD |
| DAVID, MYCHE GERALD | QA / Documentation | End-to-end testing of Book & Category CRUD flows, bug verification, project documentation (`README.md`) | `feature/documentation`, `fix/qa-bugfixes` | TBD |

---

## Team Agreements

- **Branch naming:** `feature/<short-name>`, `fix/<short-name>` (example: `feature/add-book`)
- **Commit message format:** short verb-first message (example: `Add search by author on book list`)
- **Review rule:** every Pull Request needs at least 1 approval from another member before merging
- **Main branch protection:** No one pushes directly to `main`

### Pull Request Review Rotation

| Reviewer | Reviews PRs From |
| --- | --- |
| DE MATTA, KING JAMES E. | DAVID, MYCHE GERALD |
| DEDICATORIA, DONOVANNE | DE MESA, MATTHEW |
| DE MESA, MATTHEW | DATOY, SAM C. |
| DATOY, SAM C. | DEDICATORIA, DONOVANNE |
| DAVID, MYCHE GERALD | DE MATTA, KING JAMES E. |
