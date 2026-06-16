# Untrack Runtime Cache Sidecars

## What changed
Added a `.gitignore` entry for `SampleData/*.cache` and removed the three existing cache sidecar
files (`accessories.json.cache`, `beach_cruisers.xml.cache`, `mountain_bikes.json.cache`) from the
git index with `git rm --cached`. The files remain on disk; only their tracked status changed.

## Why
`*Repository.php` (see `Models/AccessoryRepository.php`, `BeachCruiserRepository.php`,
`MountainBikeRepository.php`) writes these `.cache` files via `serialize()` as a side effect of
`getAll()`/`save()`. They are regenerated on every run and were never meant to be committed —
`md/00-overview.md` already noted this data as "runtime data state from exercising the app
locally," not a deliberate code change. Tracking generated files pollutes diffs and risks
committing stale/conflicting cache state.

## Risk / things to verify
- No behavior change: repositories still write to the same paths, they're just no longer tracked.
- Anyone with a prior checkout that has these `.cache` files committed will see them as deleted
  locally after pulling this change; that's expected.
