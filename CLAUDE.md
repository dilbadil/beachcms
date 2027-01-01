# beachCMS

## Project overview

beachCMS is a lightweight, modular Laravel CMS for corporate, news, and institutional websites. Admins define dynamic modules and custom fields. Editors manage content, pages, categories, tags, and media. Visitors browse the public site through the active theme.

## Sources of truth

Read the relevant files in `docs/` before changing behavior.

- [Project brief](docs/project_brief.md) describes the product goals.
- [PRD](docs/prd.md) defines the feature scope.
- [User flows](docs/user_flows.md) describe proposed interactions and open decisions.
- [Database design](docs/database_design.md) proposes the schema, relationships, and integrity rules.
- [Design system](docs/design_system.md) defines the frontend direction and Sea palette.
- [Docker setup](docs/docker_setup.md) explains the local environment.
- [Project milestones](docs/milestones.md) tracks planned work and verified completion.

Treat proposals and open decisions as unconfirmed until the user decides. If documents conflict or a choice materially affects behavior, ask the user for clarification and keep unrelated work moving. Update relevant documentation when a decision changes.

## Technology and architecture

- Use Laravel with PHP 8.4 and MySQL 8.4 in the Docker development environment. The setup guide targets Laravel 13.
- Use Blade for server-rendered views and reusable components, Tailwind CSS for styling, and Vite for asset builds.
- Keep public theme files under `themes/`. Validate the active theme before switching it.
- Use the Sea palette by default. Its colors are `#131B2B`, `#2F4A63`, `#5B91A3`, and `#CFEAE0`. Maintain readable contrast, visible focus, and responsive layouts.
- Use modules and entries for dynamic content. Store field definitions and values in shared tables so Admins can configure fields without manual schema changes.
- Keep media files in Laravel storage and store their metadata and references in the database.
- Support global and content-specific SEO, header and footer menus, and configurable public URLs.
- Use Editor.js for rich text editing. The proposed storage format is its structured JSON output.

## Implementation guidance

- Follow Laravel conventions for routing, models, validation, authorization, and tests. Keep controllers focused and put shared business rules in reusable application code.
- Enforce permissions on the server for every protected action, including direct URL access. Admins manage system configuration and can publish content. Editors may manage and publish entries and manage categories only in assigned modules. Editors also manage and publish static pages and manage global tags and media.
- Validate custom values against their definitions. Prevent cross-module field assignments and duplicate slugs or paths.
- Use foreign keys, unique indexes, and transactions to protect related records. Review the impact of changing populated fields or deleting referenced media.
- Sanitize rich text before rendering HTML. Validate uploads and custom menu URLs. Never expose secrets in source control.
- Use the proposed schema as a starting point. Resolve open decisions before implementing behavior that depends on them.

## Development workflow

- Follow [Git workflow](docs/git_workflow.md). Use short-lived feature or documentation branches from `main`, stage only scoped changes, and prepare descriptive Conventional Commits. The project owner reviews before merging.

- Read `docs/milestones.md` before starting implementation. Update its checkboxes whenever a task or milestone is completed.
- Mark a task `[x]` only after verifying its result. Leave incomplete or unverified tasks unchecked and record relevant decisions in the related documentation.

- Run commands from the repository root using Docker Compose. The `app` service provides PHP and Composer, `db` provides MySQL, and the `frontend` profile provides Node.js for Vite.
- See `docs/docker_setup.md` for setup. The Laravel application lives in `src/`.
- Once the application exists, use commands such as `docker compose exec app sh -c "cd src && php artisan test"` and `docker compose --profile frontend up -d` for local development.
- Check the test database configuration before running tests. Never run destructive database commands against the development database.
- Do not create or run migrations when the user requests design or documentation only. Obtain explicit authorization before destructive operations such as dropping data or removing volumes.

## Working conventions

- Write project documentation, code identifiers, and user-facing project copy in English unless the user specifies otherwise.
- Keep changes within the requested scope. Preserve existing user changes and inspect the current working tree before editing.
- Add focused tests for implemented behavior and verify relevant checks when the environment permits. Report checks that could not run.
- Keep secrets in ignored environment files. Use `.env.example` for non-secret configuration examples.
- Record assumptions and unresolved decisions clearly. Do not silently promote a proposed default into an approved requirement.
