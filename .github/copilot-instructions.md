# Copilot / AI agent instructions for scrum-pfa

This project is a small, framework-free PHP web app with a lightweight MVC organization. Use these notes to be productive quickly.

1) Big picture
- App layout: `controllers/` are entrypoint scripts (HTTP handlers), `models/` contain DB models, `views/` contains UI templates and `views/layout/` holds shared partials (header/footer/sidebar).
- DB: `models/Database.php` wraps MySQL access; schema and seeds are in `sql/database.sql` and `sql/sample_data.sql`.
- Static assets live under `assets/` (CSS/JS/img) and uploaded files under `assets/uploads/attachments` and `assets/uploads/avatars`.

2) Key files to inspect
- Router / entry: `index.php` (project root) — application entry when served from Apache/XAMPP.
- Config and environment: `config.php` (project root).
- Auth and guards: `includes/auth_check.php` is included by controllers to enforce authentication.
- Shared utilities: `includes/functions.php`, `includes/upload.php`.
- Example controller: `controllers/dashboard.php` and view `views/dashboard/index.php`.

3) Project-specific conventions and patterns
- Procedural controllers: controllers are PHP scripts (no framework controllers). Treat each `controllers/*.php` as a request handler that sets up data and includes a `views/*` template.
- Views are plain PHP templates. Shared layout partials are in `views/layout/` — modify header/footer there to affect all pages.
- Models follow a simple class-per-entity pattern: `models/Project.php`, `models/Task.php` etc. Look for simple CRUD helpers on `models/Database.php`.
- Authentication: `includes/auth_check.php` expects session-based auth. Use `controllers/auth.php` and `views/auth/*` for login/register flows.

4) Local dev and debug notes
- This project expects to run under XAMPP/Apache on Windows. Place the repo in XAMPP's `htdocs` (this workspace path is already under `c:\xampp\htdocs\scrum-pfa`).
- DB connection: update `config.php` for DB credentials and import `sql/database.sql` into MySQL. Use `test_connexion.php` to verify connection.
- To preview in browser: open `http://localhost/scrum-pfa/` after Apache + MySQL are running.

5) Safety & assumptions for code edits
- Avoid introducing framework-specific structures or routing — keep changes consistent with current procedural flow.
- When changing uploads, verify `assets/uploads/*` permissions and that `includes/upload.php` enforces allowed types/sizes.

6) Helpful examples (where to change common things)
- Change site chrome (nav/sidebar): [views/layout/header.php](views/layout/header.php) and [views/layout/sidebar.php](views/layout/sidebar.php).
- Add a new page: create `controllers/myfeature.php`, `views/myfeature/index.php`, and add nav link in header.
- DB migrations: edit or re-import `sql/database.sql` (no migration tooling present).

7) What I could not discover automatically
- Exact DB connection variable names live in `config.php` (inspect before editing). Some files may include runtime-generated content — run the site to confirm dynamic behavior.

If anything here is unclear or you want the guidance tuned (more examples, stricter guardrails, or unit/test instructions), tell me which areas to expand.
