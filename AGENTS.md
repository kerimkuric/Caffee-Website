# Kod Kere — AI assistant context

Kod Kere is an individual university web-programming project: a coffee shop SPA in Sarajevo with a FlightPHP REST backend and MySQL.

## Technology stack

- Frontend: HTML, CSS, JavaScript only (jQuery, Bootstrap 4, DataTables, toastr). Koppee Bootstrap 4 template, customized. No mixing of PHP into the frontend.
- Backend: pure PHP, FlightPHP for the REST API, PDO with prepared statements.
- Database: MySQL, at least 5 entities with CRUD.
- Auth: JWT (`firebase/php-jwt`, HS256), sent as `Authorization: Bearer <token>`. Roles: `admin` and `customer`.
- Docs: OpenAPI / Swagger at `backend/public/v1/docs/`.
- External API: OpenStreetMap Nominatim (optional LocationIQ key) on `GET /api/location`, shown on the Contact page.

## Architecture rules

- Keep frontend and backend separate. Views must not call the database.
- `frontend/js/rest-client.js` is the only file that calls the API. Page scripts use `RestClient.get/post/put/delete`. No scripts or `onclick` inside HTML views.
- Every page script in `frontend/js/pages/` follows the same pattern: `init` (attach handlers) → `load` → render → `save` / `remove` → `load` again.
- Every value from the server goes through `Utils.esc()` (or `.text()`) before it is put into HTML.
- Hiding elements by role (`admin-only`, `customer-only`, `user-only`, `guest-only` in `spa.css`) is only UX. Every rule must also exist in the backend.
- Backend layers: routes → services → DAO. Services are the only layer that calls DAO.
- SQL lives only in DAO classes. Do not write queries in routes or services.
- Every entity DAO extends `BaseDao` and inherits the PDO connection plus `getAll`, `getById`, `insert`, `update`, `delete`.
- Always use prepared statements for values. Table/column names are never taken from user input.
- Validation and constraints live in services. Throw `AppException(message, status)`, never write error JSON in a route.
- Ownership: customers only reach their own rows. Use `checkOwner()` / `getAllFor()` from `BaseService`. The user id comes from the token (`current_user()`), never from the body.
- Middleware lives in `backend/middleware/` and is registered in `index.php` or with `addMiddleware()`. Do not copy that logic into routes:
  - `RequestLogMiddleware` (global): every request to `info.log`
  - `ErrorMiddleware` (global): every exception to JSON, details only to `error.log`
  - `AuthMiddleware`: verifies the JWT, 401
  - `RoleMiddleware('admin')`: checks the role, 403
- New private route files go inside the `Flight::group` in `index.php`. Every new route needs a decision: who may call it?
- Secrets live in `backend/config/config.php`. Commit `config.example.php` only.
- Write info logs to `backend/logs/info.log` and errors to `backend/logs/error.log` with `Logger`. Never log passwords or tokens.
- Do not merge `milestone*` branches into `main`. The course reviewer merges after the PR.

## Folder structure

```
backend/routes, services, dao, middleware, config, logs, public/v1/docs
database/     kod_kere.sql
frontend/css, js, js/pages, views, img, lib
docs/          ERD, AI_LOG.md
AGENTS.md
README.md
```

## Naming

- PHP classes: `UserDao`, `UserService`, `AuthMiddleware`.
- Frontend page objects: `ProductsPage` in `frontend/js/pages/products-page.js`.
- Tables: lowercase plural (`users`, `products`, `order_items`).
- Frontend views: `frontend/views/*.html`.
- Hash routes: `#/home`, `#/login`, `#/products`, …
- API routes: `/api/users`, `/api/products`, `/api/location`, …

## Milestone 4 scope (current)

Registration and login with JWT, role and ownership checks, request logging and error middleware, and a frontend fully connected to the API.

## Course reviewer

GitHub user `ibu-web-programming2001` must be collaborator and PR reviewer. One branch per milestone: `milestone1` … `milestone5`.
