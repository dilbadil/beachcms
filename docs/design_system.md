# beachCMS Design System

## Frontend direction

- Use Laravel Blade for server-rendered views, layouts, and reusable components.
- Use Tailwind CSS for styling. Use Vite to build CSS and any required browser assets.
- Apply this stack to the CMS interface and the default public theme. Keep public theme views in the separate `themes/` directory so additional themes can define their own presentation.
- Use Editor.js for rich text editing. Validate block data and sanitize rendered HTML.

## Sea color palette

The Sea palette is the default visual direction for beachCMS. The hex values below define the colors.

| Color | Hex | Suggested use |
| --- | --- | --- |
| Deep Navy | `#131B2B` | Primary text, dark backgrounds, navigation |
| Ocean Blue | `#2F4A63` | Secondary surfaces, buttons, navigation accents |
| Sea Blue | `#5B91A3` | Highlights, icons, borders, and interactive accents |
| Sea Mist | `#CFEAE0` | Light surfaces, subtle highlights, and text on dark backgrounds |

These usage assignments are design guidance. Check text and control contrast against their actual backgrounds before using a combination. Add distinct, accessible colors for success, warning, and error states as needed.

## Component guidance

- Use Blade layouts and components for shared navigation, forms, buttons, tables, alerts, and media pickers.
- Use consistent Tailwind color tokens for the palette across the CMS and default theme.
- Provide visible keyboard focus, clear validation messages, and responsive layouts.
- Keep content-specific rich text styling readable and consistent with the active theme.

## CMS workspace

- The desktop workspace uses a persistent sidebar and top bar. On smaller screens, navigation is available through the Menu disclosure in the top bar.
- Navigation reflects the current route and hides Admin-only user management from Editors. Server-side authorization remains required for protected routes.
- Shared Blade components live in `src/resources/views/components/cms/` and cover icons, navigation, buttons, inputs, selects, validation errors, alerts, and tables.
- Use Deep Navy and Sea Mist for navigation, and Ocean Blue for primary actions and focus outlines. Sea Blue is an accent and needs a contrast check before use for text.
- Form errors are associated with their fields using `aria-invalid` and `aria-describedby`. Keep keyboard focus visible and preserve the skip-to-content link.
