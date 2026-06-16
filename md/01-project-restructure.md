# Project Restructure: Layered Folder Layout

## What changed
Flat, mixed-purpose folders were reorganized into a conventional layered structure:

| Before | After | Purpose |
|---|---|---|
| `handlers/accessory-handler.php` | `Controllers/AccessoryController.php` | HTTP entry point / controller |
| `handlers/bike-handler.php` | `Controllers/BikeController.php` | HTTP entry point / controller |
| `data/AccessoryRepository.php` | `Models/AccessoryRepository.php` | Data access |
| `data/BeachCruiserRepository.php` | `Models/BeachCruiserRepository.php` | Data access |
| `data/MountainBikeRepository.php` | `Models/MountainBikeRepository.php` | Data access |
| `services/AccessoryService.php` | `Service/AccessoryService.php` | Business logic |
| `services/BeachCruiserService.php` | `Service/BeachCruiserService.php` | Business logic |
| `services/MountainBikeService.php` | `Service/MountainBikeService.php` | Business logic |
| `services/ApplicationServices.php` | `Service/ApplicationServices.php` | Service locator |
| `beach-cruisers.html` | `Views/beach-cruisers.html` | View |
| `mountain-bikes.html` | `Views/mountain-bikes.html` | View |

Repositories (`*Repository.php`, data access) and Services (`*Service.php`, business logic) were
previously going to be merged into one `Models/` folder, but were split so that data access and
business logic stay in separate folders as the app grows.

## Why
The original `handlers/`, `data/`, `services/` naming didn't map to a recognizable pattern.
Renaming to `Controllers/`, `Models/`, `Service/`, `Views/` makes the responsibility of each file
obvious from its path alone, without changing any runtime behavior.

## Follow-up changes required
All `require_once` paths and frontend asset references that pointed at the old folder names were
updated to match:
- `Controllers/AccessoryController.php`, `Controllers/BikeController.php` — updated `require_once`
  paths for repositories (`../Models/...`) and services (`../Service/...`).
- `Service/ApplicationServices.php` — updated `require_once` paths for repositories (`../Models/...`).
- `index.html` — updated links from `beach-cruisers.html` / `mountain-bikes.html` to
  `Views/beach-cruisers.html` / `Views/mountain-bikes.html`, and the reset AJAX call from
  `/handlers/bike-handler.php?action=reset` to `/Controllers/BikeController.php?action=reset`.

## Risk / things to verify
- No PHP linter was available in this environment (`php` not on PATH) — paths were verified by
  reading file contents, not by executing the app. Worth a manual smoke test of all endpoints
  (`Controllers/BikeController.php?action=beach|mountain|rent|reset`,
  `Controllers/AccessoryController.php`) before merging.
