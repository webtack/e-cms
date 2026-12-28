# Proposal

## Why

Service dates of nodes and menu items are stored, entered and shown in UTC, so an editor in another time zone has to subtract the offset by hand: a publication date typed as local time makes the node appear hours late, and the archive boundary of a list moves to the next day hours after local midnight. A site needs one display time zone while the database keeps UTC.

## What Changes

- New setting `ecms.timezone` (environment `APP_TIMEZONE`): the time zone of the site. Unset means the application time zone (`app.timezone`), so hosts that set nothing see no change.
- Service dates (`created_at`, `updated_at`, `published_at`, `unpublished_at`) are stored in the application time zone (UTC) and are shown and entered in the site time zone: node and menu item forms, node list, media library, dashboard.
- Values of `date` and `datetime` fields are wall-clock values: stored, entered and shown as typed, never converted.
- "Today" for the public archive is the current day in the site time zone.
- The default theme writes the correct offset of the site time zone in the machine-readable attribute of a `datetime` value.
- **BREAKING** (only for a host that sets `APP_TIMEZONE`): date strings without an offset passed to the menu item writer are read in the site time zone, and the form hint "Times are in UTC." names the site time zone instead.

Stored data is not converted by this change. A host whose existing rows hold local time keeps them as they are.

## Capabilities

### New Capabilities
- `site-timezone`: the time zone of the site, which dates are converted for people and which are not, and what "now" and "today" mean.

### Modified Capabilities
- `admin-content-nodes`: the dates of the node table are in the site time zone instead of UTC.
- `menus`: the publication window of an item is entered in the site time zone instead of UTC.
- `public-site`: the archive boundary is the start of the current day in the site time zone instead of UTC.

## Impact

- Code: `config/ecms.php`; a new helper in `src/Support` and the `site_time()` function in `src/helpers.php`; `ContentNodeController`, `StoreContentNodeRequest`, `MenuItemController`, `MenuItemWriter`, `StoreMenuItemRequest`, `MediaController`, `PublicNodeController`, `ContentNodeQuery`, `HandleInertiaRequests`.
- Frontend: `status.ts`, `ContentNodeForm.tsx`, `NodeServicePanel.tsx`, `MenuItemForm.tsx`, `lib/format.ts` and the dashboard widgets; `lang/en.json`, `lang/uk.json`; `dist/` is rebuilt.
- Theme: `themes/default/views/fields/field-datetime.blade.php`.
- Docs: `configuration.md`, `content-model.md`, `content-querying.md`, `public-site.md`, `menus.md`, `admin-menus.md`, `admin-content-nodes.md`, `admin-dashboard.md`, `media-library.md`, `theme-templates.md`; `CHANGELOG.md`, `UPGRADING.md`.
- No migrations. A host with its own theme converts service dates itself with `site_time()`.
