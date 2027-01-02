# Project Milestones

## Tracking rules

- Update this checklist whenever a task or milestone is completed. Mark completed tasks with `[x]` after verifying the result.
- Leave partial or unverified tasks as `[ ]`. A milestone is complete when all its tasks are checked.
- Record relevant verification results and decisions in the related documentation. Add new tasks here when the agreed scope changes.

## Milestone 1: Project setup and foundation

- [x] Document the product scope, user flows, design system, and proposed database schema.
- [x] Configure Docker Compose services for PHP, MySQL, and Node.js.
- [x] Add the PHP Dockerfile and Compose environment example.
- [x] Build the PHP image with `docker compose build app` (reported successful by the project owner).
- [x] Scaffold the Laravel application in `src/`.
- [x] Configure the Laravel environment, application key, and MySQL connection.
- [x] Verify the app and database start successfully in Docker.
- [x] Configure Blade, Tailwind CSS, and Vite; add the Sea palette tokens.
- [x] Verify asset builds and Vite hot reload in Docker.
- [x] Establish the automated test setup with an isolated test database.

Verification used `db:show` against MySQL, HTTP checks for Laravel and Vite, a Vite WebSocket update, and the PHPUnit suite with SQLite in memory. Feature migrations remain scheduled for later milestones.

## Milestone 2: Authentication and access control

- [x] Create or adapt the `users` migration for roles and authentication; review Laravel's existing migrations for required infrastructure tables.
- [x] Implement the approved user schema and bootstrap an initial Admin securely.
- [x] Build login and logout using Blade.
- [x] Protect CMS routes and enforce Admin and Editor authorization.
- [x] Create user management for Admins, including role assignment.
- [x] Test sign-in, sign-out, and role restrictions.

Verification included the MySQL migration status, 13 passing automated tests, and a local Admin sign-in and sign-out. Module-specific access is scheduled for Milestone 4.

## Milestone 3: CMS layout and reusable components

- [x] Build the responsive CMS layout with navbar, sidebar, and role-aware navigation.
- [x] Add reusable Blade components for forms, buttons, tables, alerts, and validation errors.
- [x] Apply Sea palette tokens and verify keyboard focus and readable contrast.
- [x] Add dashboard and empty states for Admin and Editor.
- [x] Verify layout behavior on desktop and mobile.

Verification included Chrome desktop and 400px responsive layouts, visible keyboard focus, and contrast checks for the primary text and navigation color pairs. The production asset build and all 16 automated tests passed. Editor content remains an empty state until modules and entries are implemented.

## Milestone 4: Dynamic modules and custom fields

- [x] Create migrations for `modules` and `field_definitions`, including foreign keys and unique field keys.
- [x] Create the `module_user` assignment migration with a composite primary key.
- [x] Create the initial `public_routes` migration for module paths. Extend it for pages in Milestone 7.
- [x] Review the proposed schema and implement module and field-definition storage.
- [x] Add Editor module assignments and enforce them on the server, including direct URL access.
- [x] Add the public path registry for module prefixes and future static pages.
- [x] Build Admin screens to create and edit modules and their public URL prefixes.
- [x] Build the field builder for text, textarea, image, and select fields.
- [x] Validate field keys, options, ordering, and supported rules.
- [ ] Define and implement safe handling of changes to fields with existing values.
- [x] Test module assignments, field validation, and URL conflicts.

Verified on 2027-01-02: 33 PHPUnit tests passed on PHP 8.4 with SQLite in memory; migrate, rollback, and migrate again passed on an isolated MySQL 8.0 database; and the module and field screens were checked in Chrome at 1280px and 400px. A run on the MySQL 8.4 Docker service is still recommended.

The path registry holds module prefixes only and is extended for static pages in Milestone 7. While a field has stored values, option labels and order may change and options may be added. Removing or renaming an option value, changing the type, required status, or validation rules, and deleting the field are rejected. This is tested against a stand-in `field_values` table, so re-verify it when Milestone 6 adds the real one.

## Milestone 5: Media library

- [ ] Create the `media` migration with metadata columns and a unique storage location index.
- [ ] Configure Laravel storage and media metadata records.
- [ ] Build upload, preview, metadata editing, and media picker flows.
- [ ] Validate file types and sizes and use safe generated storage paths.
- [ ] Track media references and prevent deletion while an asset is in use.
- [ ] Test upload failures, authorization, and referenced media deletion.

## Milestone 6: Entries and rich text

- [ ] Create migrations for `entries`, `field_values`, and `entry_media`, including SEO references, composite foreign keys, and listing indexes.
- [ ] Implement entry and custom field value storage with module integrity checks.
- [ ] Build entry lists and create/edit forms from module field definitions.
- [ ] Integrate Editor.js and validate and safely render its block content.
- [ ] Integrate the media picker with image fields and rich text.
- [ ] Implement draft and publishing behavior for Admins and assigned Editors after confirming detailed state rules.
- [ ] Add per-entry SEO fields and validation.
- [ ] Test entry validation, publication visibility, and module access.

## Milestone 7: Pages and taxonomies

- [ ] Create migrations for `pages` and `page_media`. Extend `public_routes` with the page foreign key and update its owner constraint.
- [ ] Create migrations for module-scoped `categories`, global `tags`, `entry_category`, and `entry_tag` with unique keys and foreign keys that prevent cross-module category assignments.
- [ ] Build static page management with Editor.js and media selection.
- [ ] Support page publishing and page-specific SEO for authorized users.
- [ ] Build module-scoped category and global tag management and entry associations, enforcing Editor module access for categories.
- [ ] Confirm category hierarchy and page taxonomy requirements, and handle deletion of terms in use.
- [ ] Test page access, slug conflicts, and taxonomy associations.

## Milestone 8: Public routing and themes

- [ ] Resolve public requests through the path registry and verify route conflict checks for modules and pages.
- [ ] Resolve published entries under their module URLs and return not-found responses for unavailable content.
- [ ] Create the default Blade theme under `themes/` with Tailwind styling.
- [ ] Build public module lists, entry views, and static page views.
- [ ] Implement theme discovery, validation, and activation in the Admin interface.
- [ ] Verify theme switching and public visibility with automated tests.

## Milestone 9: Menus, settings, and SEO

- [ ] Create migrations for `menus`, `menu_items`, and `site_settings`, including target and SEO references.
- [ ] Build Header and Footer menu management with ordering and validated link targets.
- [ ] Render menus in the active theme.
- [ ] Build site settings and global SEO defaults.
- [ ] Apply content-specific SEO and the agreed fallback rules in public views.
- [ ] Test menu links, settings authorization, and SEO output.

## Milestone 10: Integration and release readiness

- [ ] Verify the full migration sequence and rollback behavior on an isolated test database.
- [ ] Run end-to-end checks for the Admin, Editor, and Visitor flows.
- [ ] Review authorization, upload security, rich text rendering, and route conflicts.
- [ ] Verify database integrity, media reference handling, and common listing queries.
- [ ] Run the automated test suite and asset production build.
- [ ] Update setup, operations, and product documentation with verified behavior.
- [ ] Review remaining open decisions and document any deferred work.

## Decisions to resolve during planning

- Confirm detailed publishing states, scheduling, and unpublishing behavior before implementing those transitions.
- Confirm category hierarchy and taxonomy support for pages before implementing those behaviors.
- Decide how to handle populated field changes and removed select options before allowing those operations.
- Confirm URL redirects, homepage behavior, SEO fallback, and account recovery before implementing the affected features.
