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
