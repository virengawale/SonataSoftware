# Path to Laravel Compatibility

## What this is
A checklist of what currently exists vs. what needs to change to turn this project into a
Laravel application, rather than a Laravel-shaped folder structure. The `Controllers/`, `Models/`,
`Service/`, `Views/` rename ([01-project-restructure.md](01-project-restructure.md)) was naming
only — none of it is wired into Laravel's actual conventions yet.

## 1. Bootstrap & dependency management
- No `composer.json` exists. Need `composer require laravel/laravel` (or `laravel new`) and bring
  this code into the generated skeleton (`app/`, `bootstrap/`, `config/`, `routes/`, `public/`).
- Autoloading is currently `require_once` per file (see top of `Controllers/BikeController.php`,
  `Controllers/AccessoryController.php`). Laravel relies on PSR-4 autoloading via Composer —
  every class needs a namespace (`App\Http\Controllers`, `App\Models`, `App\Services`) matching its
  path, and the manual `require_once` chains get deleted entirely.

## 2. Routing
- There is no router. `Controllers/BikeController.php` is hit directly as a file and dispatches on
  `$_GET['action']` with a `switch` (lines 56-167); `Controllers/AccessoryController.php` dispatches
  on `$_SERVER['REQUEST_METHOD']`. Both need to become real routes in `routes/api.php`:
  - `GET /api/bikes/beach`, `GET /api/bikes/mountain`, `POST /api/bikes/rent`,
    `POST /api/bikes/reset`, `GET /api/accessories`, `POST /api/accessories/order`.
- `action=reset` and `action=rent` query/body dispatching goes away — each becomes its own
  controller method bound to its own route.

## 3. Controllers
- `BikeController` and `AccessoryController` currently mix routing, validation, response shaping,
  and JSON header management in one file. In Laravel these become thin: inject the service via the
  constructor, call one method, return `response()->json(...)`. Manual
  `header('Content-Type: application/json')` calls (`Controllers/AccessoryController.php:32-35`)
  are unnecessary — `response()->json()` sets them.
- `error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE)` at the top of both controllers should be
  removed; Laravel's error handling and logging (`bootstrap/app.php` / `App\Exceptions\Handler`)
  replaces this.

## 4. Models / persistence
- `RepositoryInterface` (`Models/RepositoryInterface.php`) maps cleanly onto a Laravel repository
  pattern — keep the contract, but the concrete `AccessoryRepository`, `BeachCruiserRepository`,
  `MountainBikeRepository` currently read/write JSON and XML files by hand with `file_get_contents`
  / `json_decode` / `serialize()` caching (see `Models/AccessoryRepository.php`). To be "Laravel
  compatible" this either:
  - stays as-is behind `RepositoryInterface` for the file-backed sample data (fine for a demo), or
  - gets replaced with real Eloquent models + migrations once there's a database, per the
    "future MySQL-backed implementation" already flagged in
    [02-repository-interface-abstraction.md](02-repository-interface-abstraction.md).
- Either way, the hand-rolled `.cache` serialize() sidecar files
  ([05-gitignore-cache-files.md](05-gitignore-cache-files.md)) should be replaced with Laravel's
  `Cache` facade if the file-backed approach is kept.

## 5. Services
- `Service/ApplicationServices.php` is a static service locator (its own docblock calls this an
  anti-pattern). Laravel's service container replaces it entirely: bind
  `BeachCruiserService`, `MountainBikeService`, `AccessoryService` in a `ServiceProvider`'s
  `register()` method and type-hint them in controller constructors. `ApplicationServices::initialize()`
  being called at the top of every request (`Controllers/BikeController.php:39`,
  `Controllers/AccessoryController.php:30`) goes away — the container resolves dependencies lazily.

## 6. Views / frontend
- `index.html`, `Views/beach-cruisers.html`, `Views/mountain-bikes.html` are static HTML served
  directly, with jQuery AJAX calls hardcoded to PHP file paths (e.g.
  `index.html:209` → `/Controllers/BikeController.php?action=reset`). These become Blade views
  under `resources/views/`, and the AJAX URLs change to the new route names (e.g.
  `route('bikes.reset')` or a fixed `/api/bikes/reset`).
- jQuery 1.12.4 from a CDN (`index.html:8`) is unrelated to the Laravel migration itself but worth
  revisiting at the same time if the views are being touched anyway.

## 7. Validation & responses
- JSON body parsing currently uses `@json_decode($body, true)` with manual null checks
  (`Controllers/BikeController.php:116-122`, `Controllers/AccessoryController.php:74-86`). Laravel
  `Request` objects parse JSON automatically; replace manual validation with Form Request classes
  or `$request->validate([...])`.
- Manual `htmlspecialchars()` escaping on every output field (e.g.
  `Controllers/AccessoryController.php:57-59`) is redundant once responses go through
  `response()->json()` — JSON encoding doesn't need HTML escaping, and Blade auto-escapes anything
  rendered into views.

## 8. Docker
- `Dockerfile` / `docker-compose.yml` ([03-docker-setup.md](03-docker-setup.md)) currently target a
  plain Apache+PHP setup with no Laravel-specific PHP extensions (e.g. `pdo_mysql`, `bcmath`),
  no `composer install` step, and no `php artisan serve` / queue worker services. These need
  updating once `composer.json` exists.

## Suggested order
1. Scaffold a fresh Laravel app, copy `Models/`, `Service/`, `Controllers/` logic in with
   namespaces, no behavior changes yet.
2. Wire routes + controllers (sections 2-3).
3. Replace `ApplicationServices` with the service container (section 5).
4. Convert views (section 6).
5. Revisit persistence (section 4) only if/when a real database is introduced.
