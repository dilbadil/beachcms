# Project Brief: beachCMS

## Project Name (Draft)

**beachCMS** (Laravel Dynamic Entity & Themeable CMS)

## Background and Goals

Build a lightweight, modular, and easily customizable Laravel-based content management system (CMS) for corporate websites, news portals, universities, and other institutions. Instead of limiting content to fixed `Posts` and `Pages`, the CMS lets Admins create dynamic modules or entities, such as Articles, Teachers, Events, and Study Programs, with custom fields and their own frontend URL settings.

## Target Users

1. **Admin (Super Admin):** Manages system structure, modules and entities, custom fields, themes, menus, site settings, SEO, and users.
2. **Editor:** Manages and publishes entries and manages categories in assigned modules. Also manages static pages, global tags, and media.

## Scope and Key Features

* **Dynamic Content Engine:** Replaces the fixed `posts` table concept with generic `entries` or `contents` associated with `modules`.
* **Custom Fields Builder:** Adds dynamic fields such as text, textarea, image, and select per module without manual database migrations.
* **WordPress-like Media Manager:** Provides centralized asset management with uploads, previews, metadata, and image selection directly in the editor or forms.
* **Multi-Theme System:** Uses a separate `themes/` directory so frontend themes can be switched or added easily.
* **Frontend Stack:** Uses Laravel Blade for server-rendered views and Tailwind CSS for styling. The default design uses the [Sea palette](design_system.md).
* **Flexible Routing and SEO:** Supports frontend URL slugs per module (for example, `/articles`, `/teachers`, and `/tags`), header and footer menus, and global and per-content SEO settings.
* **Free Rich Text Editor:** Uses Editor.js for content editing.
