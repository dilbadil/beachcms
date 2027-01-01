# Git Workflow

## Branch strategy

- Keep `main` stable and verified. Use short-lived branches for implementation and documentation work.
- Create one branch per feature or coherent submilestone. Include the milestone number where applicable, such as `feat/04-module-migrations`.
- Use `feat/` for features, `fix/` for fixes, and `docs/` for documentation. A permanent `develop` branch is unnecessary for the current workflow.
- Merge dependent work in order. Start each new branch from the latest `main` after its prerequisites are merged.

## Daily workflow

1. Check the working tree with `git status`. Preserve any existing uncommitted changes before switching branches.
2. Update `main` and create a branch.

   ```powershell
   git switch main
   git pull --ff-only origin main
   git switch -c feat/04-module-migrations
   ```

3. Implement the scoped task. Update `docs/milestones.md` when each subtask has been verified. Keep related documentation in sync.
4. Run the relevant checks. Run Laravel tests in the isolated test environment and the Vite production build for frontend changes. Test migrations against an isolated database.
5. Review and stage only the relevant files. Replace the placeholder with actual paths.

   ```powershell
   git diff
   git add <file-paths>
   git diff --cached
   git commit -m "feat: add module and field definition migrations"
   ```

6. Push the feature branch and open a pull request to `main` for review.

   ```powershell
   git push -u origin feat/04-module-migrations
   ```

7. Review the changes and verification results. Squash and merge the pull request once approved. Update local `main` before starting the next task.

## Commit messages

Use Conventional Commits with a concise English description.

| Prefix | Example |
| --- | --- |
| `feat:` | `feat: add module management` |
| `fix:` | `fix: prevent cross-module category assignment` |
| `docs:` | `docs: clarify category schema` |
| `test:` | `test: add module authorization tests` |
| `refactor:` | `refactor: extract module validation` |
| `chore:` | `chore: update Docker configuration` |

## Milestone 4 branch examples

Possible branches include `feat/04-module-migrations`, `feat/04-module-models`, `feat/04-module-assignments`, `feat/04-module-management`, `feat/04-field-builder`, and `feat/04-public-routes`. Adjust the split to keep each pull request coherent and its dependencies explicit.

## Review checklist

- Laravel tests pass and relevant frontend builds succeed.
- Schema changes are verified on an isolated database.
- Completed milestone tasks and related documentation are updated.
- No secrets, local environment files, or database dumps are staged.
- The pull request describes the change, verification, and any remaining limitations.

Enable branch protection for `main` on GitHub where available. Require review and passing checks as appropriate for the team. Avoid direct feature commits to `main` and avoid force-pushing shared branches.

## Working with the assistant

For implementation tasks, the assistant creates the scoped branch, implements and verifies the work, updates milestone checkboxes, and prepares relevant commits. The project owner reviews the pull request before merging into `main`. Publishing branches and opening pull requests should follow the owner's authorization for the task.
