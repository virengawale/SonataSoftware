# Docker Setup

## What changed
Added two new files at the project root:

- **`Dockerfile`** — `php:7.4-apache` base image, installs `mysqli`/`pdo_mysql` extensions,
  enables `mod_rewrite`, copies the project into `/var/www/html`, sets ownership to `www-data`.
- **`docker-compose.yml`** — builds the image from the local `Dockerfile`, maps host port `8080`
  to container port `80`, and bind-mounts the entire project directory into `/var/www/html` for
  live editing during development.

## Why
The app had no containerized way to run it. This gives a one-command local environment
(`docker-compose up --build`) that matches the PHP 7.4 target the codebase is written against,
and pre-installs the MySQL extensions (`mysqli`, `pdo_mysql`) needed for a future move off
file-based storage (see [[02-repository-interface-abstraction]]).

## How to use
```bash
docker-compose up --build   # build and start
# app available at http://localhost:8080
docker-compose down         # stop
```

## Known limitation
The bind mount (`.:/var/www/html`) means the entire source tree — including `SampleData/` —
is mounted into the container. This is fine for local development but should be narrowed to
mount only the data directory once data files are relocated out of the source tree, so the
application image stays immutable and deployable as a built artifact.
