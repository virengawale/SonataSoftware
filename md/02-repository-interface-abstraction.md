# Repository Interface Abstraction

## What changed
Added `Models/RepositoryInterface.php`, defining the contract every repository must satisfy:

```php
interface RepositoryInterface {
    public function getAll();
    public function save($items);
}
```

- `AccessoryRepository`, `BeachCruiserRepository`, `MountainBikeRepository` now
  `implements RepositoryInterface`. No internal logic changed — they're still backed by
  JSON/XML files with a `serialize()` cache sidecar.
- `AccessoryService`, `BeachCruiserService`, `MountainBikeService` constructors were changed to
  type-hint `RepositoryInterface` instead of the concrete repository class
  (e.g. `__construct(RepositoryInterface $repo)` instead of `__construct(AccessoryRepository $repo)`).
- `require_once` for `RepositoryInterface.php` was added to `Service/ApplicationServices.php`,
  `Controllers/AccessoryController.php`, and `Controllers/BikeController.php`, ahead of the
  repository requires.

## Why
All three repositories already shared the exact same surface (`getAll()` / `save($items)`).
Extracting that shape into an interface means the service layer depends on a contract, not a
specific storage implementation. This is groundwork for moving off file-based storage (JSON/XML)
to MySQL or another database later.

## How to add a new backend (e.g. MySQL) later
1. Write a new class, e.g. `Models/MySqlAccessoryRepository.php`, implementing `RepositoryInterface`.
2. In `Service/ApplicationServices::initialize()`, change the instantiation line for that entity:
   ```php
   // before
   $accessoryRepo = new AccessoryRepository($dataFolder);
   // after
   $accessoryRepo = new MySqlAccessoryRepository($pdo);
   ```
3. No changes needed anywhere else — services, controllers, and views are unaffected because they
   only ever depend on `RepositoryInterface`.

## Risk / things to verify
- No PHP linter was available in this environment to confirm the interface implementations are
  syntactically valid — verified by manual read-through only. Run `php -l` on the changed files
  (and a manual smoke test of the endpoints) once a PHP binary is available.
