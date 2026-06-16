# README Rewrite

## What changed
`README.md` was replaced from a two-line placeholder (`# SonataSoftware` / `Sonata software
assignment`) with a full project overview, covering:

- What the app does and what it's built on (PHP 7.4, no autoloading, file-based JSON/XML storage,
  static service locator, jQuery frontend).
- Identified issues: legacy patterns, PHP 8 blockers (`each()`, `create_function()`,
  `FILTER_SANITIZE_STRING`), security gaps (unauthenticated reset endpoint, silent JSON-decode
  failures), maintainability and scalability concerns.
- A target architecture sketch (PSR-4 namespaces, DI container, `RepositoryInterface`,
  `AbstractFileRepository`, `AbstractRentalService`, router/controllers).
- Docker setup instructions (see [[03-docker-setup]]).
- A 4-phase modernization roadmap (stabilization → refactoring → UI modernization → scalability).
- AI usage documentation, including sample prompts used during the analysis.
- Trade-offs made (incremental refactor vs. rewrite, DTOs vs. fixing source data casing,
  custom router/DI vs. a full framework, keeping file storage through Phase 3).
- Future enhancements and local dev commands.

## Why
The previous README gave no information about the app, its architecture, or how to run it.
The rewrite gives anyone picking up this repo (including future AI-assisted sessions) the context
needed to make consistent decisions without re-deriving it from scratch.

## Note
This is a planning/documentation artifact — it describes a target architecture (PSR-4 namespaces
under `App\`, `AbstractFileRepository`, router/DI container) that has **not** been implemented yet.
The structural change actually implemented so far is the simpler `RepositoryInterface` abstraction
described in [[02-repository-interface-abstraction]] and the folder rename in
[[01-project-restructure]]; the README's "Target architecture" section is forward-looking, not a
description of the current code.
