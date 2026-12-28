# Tasks

Prerequisite: the demo application mounts this package at `/var/www/e-cms-package` (task 1 of the demo change `use-site-timezone`); PHP commands below run there.

## 1. Setting and helper

- [x] 1.1 Add `timezone` (`APP_TIMEZONE`) to `config/ecms.php` and document it in `docs/configuration.md`; verify `node scripts/check-config-docs.mjs` and `node scripts/check-docs.mjs` pass
- [x] 1.2 Add `src/Support/SiteTime.php` and `site_time()` in `src/helpers.php` with PHPDoc and examples; verify unit tests cover `site_time(null)`, the unset fallback, winter and summer offsets, `today()` just after local midnight, empty input and `wall()`
- [x] 1.3 Describe in `docs/content-model.md` which dates are converted and which are not, and in `docs/theme-templates.md` how a theme uses `site_time()`; verify `node scripts/check-docs.mjs` passes

## 2. Admin server side

- [x] 2.1 Node create, edit and save (`ContentNodeController`, `StoreContentNodeRequest::scheduleCheck()`) convert through the helper; verify `vendor/bin/phpunit --filter=ContentNodeWriteTest` with added cases for `Europe/Kyiv`, including a resave without changes
- [x] 2.2 Node table columns and media library dates are in the site zone; verify `--filter=ContentNodeIndexTest` and the media controller tests, with added non-UTC cases
- [x] 2.3 Menu item edit, `MenuItemWriter` and `StoreMenuItemRequest` convert through the helper; verify `--filter=MenuItem` with added non-UTC cases (with and without an offset)
- [x] 2.4 Update PHPDoc of the changed methods and `docs/admin-content-nodes.md`, `docs/menus.md`, `docs/admin-menus.md`, `docs/media-library.md`; verify no text in them still says these dates are UTC

## 3. Admin frontend

- [x] 3.1 Share `site.timezone` in `HandleInertiaRequests`; verify a Feature test reads the prop
- [x] 3.2 `status.ts`, `ContentNodeForm.tsx`, `NodeServicePanel.tsx` use the site zone for "now"; verify `npm run build:package` type-checks and the badge of a new node reads "Published" with `APP_TIMEZONE=Europe/Kyiv` in the demo
- [x] 3.3 `formatDateTime()` and the dashboard widgets format in the site zone; replace the menu form hint in `MenuItemForm.tsx`, `lang/en.json`, `lang/uk.json`; verify `--filter=Dashboard` and by opening the dashboard with the browser in another zone
- [x] 3.4 Update JSDoc and `docs/admin-content-nodes.md`, `docs/admin-dashboard.md`; rebuild `dist/`; verify `npm run check:dist`

## 4. Public side

- [x] 4.1 `ContentNodeQuery::applyPeriod()` converts the boundary for `created_at` and `unpublished_at`; `PublicNodeController` passes the site's today; verify `--filter=ContentNodeQueryTest` and `--filter=PublicRoutesTest` with cases at 23:00 UTC in `Europe/Kyiv`
- [x] 4.2 The default theme's `field-datetime` writes the offset of the site zone without moving the time; verify with a theme test that 18:30 gives `18:30:00+02:00`
- [x] 4.3 Update `docs/content-querying.md` and `docs/public-site.md`; verify no text in them still says the boundary is the UTC day

## 5. Release notes and integration

- [x] 5.1 Add the entry to `CHANGELOG.md` and the note on existing data to `UPGRADING.md`; verify both name `APP_TIMEZONE`
- [x] 5.2 Run the full `vendor/bin/phpunit` (configuration and global middleware changed) and `vendor/bin/pint --test`; verify both pass

## Workflow follow-up

- Release `v0.1.1` (commit, tag, push) on the owner's request; the demo change `use-site-timezone` needs it.
