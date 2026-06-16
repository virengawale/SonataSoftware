# Changes vs. `develop`

This folder documents every change on `feature/pedalpal_bike_rentals` relative to the `develop`
branch, one topic per file:

1. [01-project-restructure.md](01-project-restructure.md) — `handlers/`, `data/`, `services/`,
   loose HTML files reorganized into `Controllers/`, `Models/`, `Service/`, `Views/`.
2. [02-repository-interface-abstraction.md](02-repository-interface-abstraction.md) — added
   `RepositoryInterface` so services depend on a contract instead of concrete file-based
   repositories, paving the way for a future MySQL-backed implementation.
3. [03-docker-setup.md](03-docker-setup.md) — added `Dockerfile` and `docker-compose.yml` for a
   one-command local environment.
4. [04-readme-documentation.md](04-readme-documentation.md) — replaced the placeholder README with
   a full architecture overview, roadmap, and AI-usage documentation.
5. [05-gitignore-cache-files.md](05-gitignore-cache-files.md) — added `.gitignore` for
   `SampleData/*.cache` and untracked the existing cache sidecar files.
6. [06-laravel-migration-checklist.md](06-laravel-migration-checklist.md) — checklist of what's
   needed to turn this into an actual Laravel app (routing, container, Eloquent, Blade), not yet
   implemented.

## Not separately documented
- `SampleData/*.json` and `SampleData/*.xml` differ from `develop` only in stock counts /
  availability flags — this is runtime data state from exercising the app locally (renting bikes,
  placing orders), not a deliberate code change.
