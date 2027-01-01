# Product Requirements Document: beachCMS

## Product Name (Draft)

**beachCMS** (Laravel Dynamic Entity & Themeable CMS)

## Background and Goals

Build a lightweight, modular, and easily customizable Laravel-based content management system (CMS) for corporate websites, news portals, universities, and other institutions. Instead of limiting content to fixed `Posts` and `Pages`, the CMS lets Admins create dynamic modules or entities, such as Articles, Teachers, Events, and Study Programs, with custom fields and their own frontend URL settings.

## Target Users

1. **Admin (Super Admin):** Manages system structure, modules and entities, custom fields, themes, menus, site settings, SEO, and users.
2. **Editor:** Manages and publishes entries in assigned modules and manages static pages, categories, tags, and media.

## Scope and Key Features

* **Dynamic Content Engine:** Replaces the fixed `posts` table concept with generic `entries` or `contents` associated with `modules`.
* **Custom Fields Builder:** Adds dynamic fields such as text, textarea, image, and select per module without manual database migrations.
* **WordPress-like Media Manager:** Provides centralized asset management with uploads, previews, metadata, and image selection directly in the editor or forms.
* **Multi-Theme System:** Uses a separate `themes/` directory so frontend themes can be switched or added easily.
* **Frontend Stack:** Use Laravel Blade for server-rendered views and reusable components, Tailwind CSS for styling, and Vite for asset builds. Use the [Sea palette](design_system.md) for the default visual design.
* **Flexible Routing and SEO:** Supports frontend URL slugs per module (for example, `/articles`, `/teachers`, and `/tags`), header and footer menus, and global and per-content SEO settings.
* **Free Rich Text Editor:** Uses Editor.js for content editing.

## Access and publishing

- Admins can manage and publish content across modules.
- Editors can manage and publish entries only in modules assigned to them by an Admin.
- Editors can also manage and publish static pages and manage categories in assigned modules, global tags, and media.
- Categories belong to one module and can be assigned only to entries in that module. Tags are shared across modules.
