# beachCMS Database Design

## Purpose and status

This is a proposed logical schema for MySQL 8.4 and Laravel. It covers the features in the [PRD](prd.md) and [user flows](user_flows.md). The design is ready for review before implementation. No Laravel migrations are defined or run by this document.

## Design decisions

- A module defines a content type, such as Teacher or Article. Entries belong to a module and share a common set of core fields.
- Custom field definitions and values are stored in shared tables. Creating a module or field does not require a database schema change.
- Static pages have their own table. Each category belongs to one module. Tags remain shared across entries.
- Media files live in Laravel storage. The database stores file locations, metadata, and references.
- Blade and Tailwind affect presentation. Theme files live in `themes/`, while the active theme identifier is stored in site settings.
- The design uses one site and two fixed user roles. Editors manage and publish entries only in assigned modules. Admins can manage and publish across modules.
- Draft/published states and storing Editor.js output as JSON are proposed implementation details.

## Entity relationships

```mermaid
erDiagram
    USERS ||--o{ ENTRIES : creates
    USERS ||--o{ PAGES : creates
    USERS ||--o{ MODULE_USER : assigned_to
    MODULES ||--o{ MODULE_USER : has_editors
    MODULES ||--o{ ENTRIES : contains
    MODULES ||--o{ FIELD_DEFINITIONS : defines
    MODULES ||--o{ CATEGORIES : owns
    ENTRIES ||--o{ FIELD_VALUES : has
    FIELD_DEFINITIONS ||--o{ FIELD_VALUES : supplies
    MEDIA ||--o{ FIELD_VALUES : referenced_by
    ENTRIES ||--o{ ENTRY_CATEGORY : tagged_with
    CATEGORIES ||--o{ ENTRY_CATEGORY : assigned_to
    ENTRIES ||--o{ ENTRY_TAG : tagged_with
    TAGS ||--o{ ENTRY_TAG : assigned_to
    ENTRIES ||--o{ ENTRY_MEDIA : uses
    PAGES ||--o{ PAGE_MEDIA : uses
    MEDIA ||--o{ ENTRY_MEDIA : referenced_by
    MEDIA ||--o{ PAGE_MEDIA : referenced_by
    MODULES ||--o| PUBLIC_ROUTES : owns
    PAGES ||--o| PUBLIC_ROUTES : owns
    MENUS ||--o{ MENU_ITEMS : contains
```

The diagram shows the main relationships. Audit references, menu targets, and SEO image references are described below.

## Conventions

- Use unsigned big integer `id` primary keys and matching foreign key types. Use `created_at` and `updated_at` timestamps on entity tables unless noted.
- Store timestamps in UTC. Use `utf8mb4` for text. Normalize URL slugs and field keys to lowercase before validation.
- Foreign keys must exist for referenced records. Use transactions for operations that change multiple related rows.
- A deletion policy is specified per relationship below. Content deletion and soft deletion behavior require product approval before implementation.
- Lengths are proposed limits. Validate inputs in Laravel as well as enforcing database constraints where supported.

## Users and access

### `users`

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `name` | varchar(255) | Required |
| `email` | varchar(255) | Required, unique, normalized |
| `password` | varchar(255) | Required, Laravel password hash |
| `role` | varchar(20) | Required, `admin` or `editor` |
| `email_verified_at` | timestamp | Nullable, if email verification is enabled |
| `remember_token` | varchar(100) | Nullable, if remember-me is enabled |
| `created_at`, `updated_at` | timestamp | Required |

Use Laravel authorization checks for every protected action. Admins manage configuration and assign Editors to modules. Editors manage and publish entries and manage categories only in assigned modules. They also manage and publish static pages and manage global tags and media.

### `module_user`

| Column | Type | Rules |
| --- | --- | --- |
| `module_id` | bigint unsigned | Required reference to `modules.id` |
| `user_id` | bigint unsigned | Required reference to `users.id` |

Use a composite primary key on `(module_id, user_id)` and index `user_id`. Only Editors need assignments. Admins have access to all modules. Check the role when assigning a user and remove assignments when the role changes. Deleting a user or module may cascade to assignment rows.

## Dynamic content

### `modules`

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `name` | varchar(255) | Required display name |
| `description` | text | Nullable |
| `created_by`, `updated_by` | bigint unsigned | Nullable references to `users.id` |
| `created_at`, `updated_at` | timestamp | Required |

The public URL prefix is stored in `public_routes`. A module may exist without a public route until configured.

### `field_definitions`

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `module_id` | bigint unsigned | Required reference to `modules.id` |
| `key` | varchar(100) | Required stable identifier within the module |
| `label` | varchar(255) | Required display label |
| `type` | varchar(30) | `text`, `textarea`, `image`, or `select` initially |
| `is_required` | boolean | Default false |
| `options` | json | Nullable, list of stable values and labels for select fields |
| `validation_rules` | json | Nullable, structured supported constraints such as maximum length |
| `sort_order` | integer | Default 0 |
| `created_at`, `updated_at` | timestamp | Required |

Enforce uniqueness on `(module_id, key)` and `(id, module_id)`. Only allow supported validation constraints. Keep keys stable after values exist. Changes to type, options, or required status must check existing values and require an explicit handling plan.

### `entries`

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `module_id` | bigint unsigned | Required reference to `modules.id` |
| `title` | varchar(255) | Required |
| `slug` | varchar(191) | Required, unique within the module |
| `body` | json | Nullable Editor.js output, proposed storage format |
| `status` | varchar(20) | Proposed values `draft`, `published`; default `draft` |
| `published_at` | timestamp | Nullable, required when published |
| `seo_title` | varchar(255) | Nullable |
| `seo_description` | text | Nullable |
| `seo_image_id` | bigint unsigned | Nullable reference to `media.id` |
| `created_by`, `updated_by` | bigint unsigned | Nullable references to `users.id` |
| `created_at`, `updated_at` | timestamp | Required |

Enforce uniqueness on `(module_id, slug)` and `(id, module_id)`. Index `(module_id, status, published_at)` for public listing. A published entry resolves under its module prefix, for example `/teachers/ada-santoso`. Only published content is publicly visible.

### `field_values`

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `module_id` | bigint unsigned | Required, matches both entry and field definition |
| `entry_id` | bigint unsigned | Required |
| `field_definition_id` | bigint unsigned | Required |
| `value` | json | Nullable scalar for text, textarea, or select |
| `media_id` | bigint unsigned | Nullable reference to `media.id` for image fields |
| `created_at`, `updated_at` | timestamp | Required |

Enforce uniqueness on `(entry_id, field_definition_id)`. Use composite foreign keys `(entry_id, module_id)` to `entries(id, module_id)` and `(field_definition_id, module_id)` to `field_definitions(id, module_id)`. These prevent assigning a field from another module.

For image fields, use `media_id` and leave `value` null. For other types, use `value` and leave `media_id` null. Validate the value against its field definition, including allowed select values. An absent row represents an unset field. Validate required fields before publishing.

Deleting an entry may cascade to its field values. Restrict deletion of a field definition with values until the Admin explicitly resolves those values. Index field definition and media references for lookup.

## Static pages and public routes

### `pages`

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `title` | varchar(255) | Required |
| `body` | json | Nullable Editor.js output, proposed storage format |
| `status` | varchar(20) | Same proposed values as entries |
| `published_at` | timestamp | Nullable, required when published |
| `seo_title` | varchar(255) | Nullable |
| `seo_description` | text | Nullable |
| `seo_image_id` | bigint unsigned | Nullable reference to `media.id` |
| `created_by`, `updated_by` | bigint unsigned | Nullable references to `users.id` |
| `created_at`, `updated_at` | timestamp | Required |

Index `(status, published_at)`. The page slug is stored in `public_routes`.

### `public_routes`

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `path` | varchar(191) | Required, unique normalized path such as `/teachers` |
| `module_id` | bigint unsigned | Nullable, unique reference to `modules.id` |
| `page_id` | bigint unsigned | Nullable, unique reference to `pages.id` |
| `created_at`, `updated_at` | timestamp | Required |

Exactly one owner must be set. Use a database check constraint and application validation. The initial design permits one root-level path per module or page. Entry URLs combine the module path with the entry slug. The shared registry prevents a page and module from claiming the same path.

Reserve system paths such as the CMS login and asset routes. If taxonomy archives are enabled, reserve their prefixes too. Validate these paths against the application's route configuration before saving. Deleting an owner can cascade to its route. Redirects after path changes remain an open decision.

## Confirmed module rules

The project owner approved these rules on 2027-01-02.

- A module cannot be deleted while it has field definitions, entries, or categories. Deleting an empty module removes its Editor assignments and public route.
- A module path is a single segment, such as `/teachers`. Reserve at least `cms` and application asset paths.
- The first field validation rules are `required` for every type, maximum length for text and textarea, and an option list for select.
- While a field has stored values, option labels and order may change and options may be added. Removing or renaming an option value is rejected, as are changes to type, required status, or validation rules, and deleting the field.

Until Milestone 7 adds pages, `public_routes.module_id` is required and there is no `page_id` column or owner check constraint.

## Categories and tags

### `categories`

Each category belongs to exactly one module. For example, Articles and Teachers can each have a category with the slug `news`.

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `module_id` | bigint unsigned | Required reference to `modules.id` |
| `name` | varchar(255) | Required |
| `slug` | varchar(191) | Required, unique within the module |
| `created_at`, `updated_at` | timestamp | Required |

Enforce uniqueness on `(module_id, slug)` and `(id, module_id)`. Restrict module deletion while categories exist until their contents and associations are resolved.

### `tags`

Tags remain global and can be associated with entries across modules.

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `name` | varchar(255) | Required |
| `slug` | varchar(191) | Required, unique within its table |
| `created_at`, `updated_at` | timestamp | Required |

### `entry_category` and `entry_tag`

| Table | Columns | Rules |
| --- | --- | --- |
| `entry_category` | `entry_id`, `category_id`, `module_id` | Composite primary key on `(entry_id, category_id)` |
| `entry_tag` | `entry_id`, `tag_id` | Foreign keys, composite primary key |

For `entry_category`, use composite foreign keys `(entry_id, module_id)` to `entries(id, module_id)` and `(category_id, module_id)` to `categories(id, module_id)`. This prevents assigning a category from another module. Index the term IDs for reverse lookup. Deleting an entry or term may cascade to its associations only. Show the number of affected entries before deleting a term. Category hierarchy remains an open decision.

## Media

### `media`

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `disk` | varchar(50) | Required Laravel storage disk name |
| `path` | varchar(512) | Required storage-relative path |
| `original_name` | varchar(255) | Required original filename |
| `mime_type` | varchar(150) | Required, determined by server validation |
| `size_bytes` | bigint unsigned | Required |
| `width`, `height` | integer unsigned | Nullable for non-images |
| `alt_text` | varchar(255) | Nullable |
| `caption` | text | Nullable |
| `uploaded_by` | bigint unsigned | Nullable reference to `users.id` |
| `created_at`, `updated_at` | timestamp | Required |

Enforce uniqueness on `(disk, path)` within the supported index length. Use generated storage filenames and validate file type and size on upload.

### `entry_media` and `page_media`

| Table | Columns | Rules |
| --- | --- | --- |
| `entry_media` | `entry_id`, `media_id` | Foreign keys, composite primary key |
| `page_media` | `page_id`, `media_id` | Foreign keys, composite primary key |

These associations track media embedded in rich text. Image custom fields and SEO images are tracked by their own foreign keys. Update embedded media associations when content is saved. Index `media_id` for usage checks.

Restrict deletion of referenced media, including custom fields and SEO references. Deleting content may cascade to its association rows. Delete the physical file only after the database change succeeds and no references remain. Handle storage failures with a retry or cleanup process.

## Menus and site settings

### `menus`

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `location` | varchar(30) | Required, unique, `header` or `footer` initially |
| `name` | varchar(255) | Required |
| `created_at`, `updated_at` | timestamp | Required |

### `menu_items`

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `menu_id` | bigint unsigned | Required reference to `menus.id` |
| `parent_id` | bigint unsigned | Nullable self-reference for nested items |
| `label` | varchar(255) | Required |
| `target_type` | varchar(20) | `url`, `page`, `entry`, or `module` |
| `url` | varchar(2048) | Required only for a custom URL |
| `page_id`, `entry_id`, `module_id` | bigint unsigned | Nullable foreign keys to the corresponding tables |
| `sort_order` | integer | Default 0 |
| `created_at`, `updated_at` | timestamp | Required |

Require exactly one target matching `target_type`. Resolve internal links from the target's current route. Validate that a parent belongs to the same menu and that there are no cycles. Index `(menu_id, parent_id, sort_order)`. Restrict deletion of referenced targets until menu items are removed or reassigned. Deleting a menu may cascade to its items.

### `site_settings`

| Column | Type | Rules |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key, one row with ID 1 |
| `site_name` | varchar(255) | Required |
| `active_theme` | varchar(100) | Required theme identifier |
| `default_seo_title` | varchar(255) | Nullable |
| `default_seo_description` | text | Nullable |
| `default_seo_image_id` | bigint unsigned | Nullable reference to `media.id` |
| `created_at`, `updated_at` | timestamp | Required |

Enforce the singleton in application logic and with an ID check constraint. Validate `active_theme` against available theme directories before activation. Theme assets and Blade files are deployed with the application. The proposed SEO rule uses content-specific values first and site defaults when those values are absent.

## Integrity and operational behavior

- On user deletion, set nullable audit references to null. Protect the last active Admin through application authorization and transactional checks.
- Restrict deletion of referenced media and menu targets. Remove dependent association rows when their owning content is deleted.
- Apply field validation on every save and check required fields before publication. Validate field changes against existing entries before applying them.
- Create or update routes transactionally. Unique indexes resolve concurrent attempts to claim the same path or slug.
- Validate Editor.js block data and sanitize any HTML rendered from it. Validate custom menu URL schemes and authorize all writes server-side.
- Use database transactions when saving entries with custom fields, taxonomies, and media references.
- Index foreign keys and common listing filters. Review query plans before adding indexes to JSON values. Filtering or sorting by custom fields may need a dedicated strategy later.
- Keep Laravel infrastructure tables separate from the CMS schema. Add session, cache, queue, or password reset tables only when the selected Laravel drivers require them.

## Open decisions

- Confirm scheduling, archival, and whether soft deletion is needed.
- Confirm whether categories need hierarchy and whether pages should support taxonomies. Categories are module-specific and tags are global in the current design.
- Decide how to handle populated field changes, select option removal, and custom field search.
- Confirm URL change redirects, taxonomy archive paths, and whether the homepage needs a dedicated route.
- Confirm media retention, allowed file types and sizes, and whether images need reusable variants.
- Confirm account recovery, deactivation, and audit retention requirements.
