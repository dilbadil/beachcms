# beachCMS User Flows

## Scope and roles

These flows describe the expected user experience for the features in the project brief and PRD. They are a design proposal. Decisions not specified in the PRD are listed under Open decisions.

| Actor | Responsibilities |
| --- | --- |
| Admin (Super Admin) | Configure modules, fields, themes, menus, site settings, SEO, and users. Also manage content. |
| Editor | Manage and publish entries in assigned modules, manage and publish static pages, and manage categories, tags, and media. |
| Visitor | Browse publicly available frontend content and navigation. |

## 1. Sign in and access the dashboard

1. Admin or Editor opens the CMS sign-in page.
2. The user enters credentials and submits the form.
3. On success, the dashboard displays navigation appropriate to the user's role.
4. On failure, the form displays an error and allows another attempt.
5. The user can sign out and return to the sign-in page.

Access to restricted screens and actions is checked even when a user opens a URL directly.

## 2. Create or edit a module

1. Admin opens Modules and selects Create Module or an existing module.
2. Admin enters the module name and frontend URL slug, such as `teachers`.
3. Admin configures its custom fields using the field builder.
4. The CMS validates required values, field identifiers, and URL conflicts.
5. Admin saves the module. It becomes available for entry management.
6. Admin opens the module's entry list to verify the form.

If validation fails, the form retains input and identifies the affected fields. Before changing or removing a field with existing values, show the impact and require confirmation. The handling of existing values needs a product decision.

## 3. Configure custom fields

1. In the module editor, Admin selects Add Field.
2. Admin enters a label and field identifier and chooses a type such as text, textarea, image, or select.
3. For a select field, Admin supplies the available options.
4. Admin adds or edits fields and saves the module.
5. The entry form displays the configured fields.

Duplicate identifiers or incomplete field definitions prevent saving. Removing a populated field follows the confirmation flow in section 2.

## 4. Create and edit an entry

1. Admin selects any module, or Editor selects an assigned module, and opens its entry list.
2. The user selects Create Entry or opens an existing entry.
3. The form displays the module's fields and categories. The user enters values and uses Editor.js where rich text is available.
4. The user selects existing media or uploads an asset when an image is needed.
5. The user enters content SEO details if needed and saves.
6. Admin or the assigned Editor may publish the entry. The CMS validates the form and returns to the entry view or list after a successful save.

If validation fails, preserve the entered values and highlight errors. Deny access to unassigned modules even through direct URLs. Scheduling and detailed publishing states remain open.

## 5. Manage static pages

1. Admin or Editor opens Pages and creates or edits a page.
2. The user enters a title, URL slug, and body using the rich text editor.
3. The user selects media and adds page SEO details as needed.
4. The CMS checks the slug and required values, then saves the page.
5. The user returns to the page list or opens the saved page.

## 6. Manage categories and tags

1. Admin or Editor opens Categories or Tags.
2. For Categories, the user selects a module. Editors can access only their assigned modules. Tags are global.
3. The user creates or edits a term and saves it. Category slugs must be unique within the selected module.
4. In an entry form, the user selects categories from the entry's module and applicable global tags.
5. The CMS validates and saves the associations, rejecting categories from other modules.

If a term is already in use, explain the effect of deletion before confirmation. Category hierarchy and taxonomy support for pages remain open decisions.

## 7. Manage and insert media

1. Admin or Editor opens Media Library or the media picker from a content form.
2. The user browses previews or uploads a file.
3. The CMS validates the file and displays the uploaded asset.
4. The user reviews or edits metadata.
5. In the picker, the user selects an asset and returns to the form with the selection inserted.

If an upload fails, show the reason and allow retry. Before deleting an asset, surface any known references and confirm the action.

## 8. Switch the frontend theme

1. Admin opens Themes and reviews the available themes.
2. Admin selects a theme and activates it.
3. The CMS checks that the theme can be used and confirms activation.
4. Admin visits the frontend to verify the result.

Adding a theme through the separate `themes/` directory is a deployment or developer workflow. An upload interface is not specified.

## 9. Configure navigation and site settings

1. Admin opens Menus and selects Header or Footer.
2. Admin adds links to available content or enters a custom URL, then orders the items.
3. Admin saves and checks the frontend navigation.
4. In Site Settings, Admin updates site information and global SEO defaults and saves.

Invalid links or missing required settings should produce actionable validation messages.

## 10. Manage SEO

1. Admin opens global SEO settings and saves default metadata.
2. When editing an entry or page, Admin or Editor enters content-specific SEO values where permitted.
3. The frontend uses content-specific values when provided and falls back to global defaults.

The fallback rule is a proposed default for review.

## 11. Manage users

1. Admin opens Users and creates or edits a user.
2. Admin assigns the Admin or Editor role.
3. For an Editor, Admin selects the modules the user may manage.
4. Admin saves. The CMS validates the account information and applies the role and module assignments.

Account recovery, deactivation, and safeguards for the last Admin require a decision.

## 12. Browse the frontend

1. A Visitor opens the website using the active theme.
2. The Visitor follows a header or footer link or visits a configured module URL, such as `/teachers`.
3. The frontend displays the available content and links to individual items.
4. The Visitor opens an item and views its content and applicable SEO metadata.
5. An unknown URL displays a not-found page.

## Open decisions

- Define detailed draft, unpublish, and scheduling behavior.
- Confirm module and entry URL patterns, reserved slugs, and redirects after slug changes.
- Define field types, validation rules, and how existing values are handled when fields change.
- Define taxonomy associations and deletion behavior for content, terms, and media.
- Confirm theme validation, SEO fallback behavior, and user account recovery.
