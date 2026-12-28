# Design

## Context

`app.timezone` is UTC and is the zone of every stored value; Eloquent does not convert a `Carbon` of another zone when saving or binding it. The forms of nodes assume UTC explicitly (`createFromFormat(..., 'UTC')`), the menu item form uses `->utc()`, lists format the stored value, the dashboard formats ISO strings in the browser's zone, and `status.ts` compares form strings with "now" in UTC. Values of `date` and `datetime` fields are stored without a zone and read back as typed.

## Goals / Non-Goals

**Goals:**
- One place that knows the site time zone; conversion only where a person reads or types a date.
- No behaviour change for a host that sets nothing.

**Non-Goals:**
- Converting stored data (decided by the owner: existing rows stay as they are).
- Per-user time zones.
- Converting values of `date` and `datetime` fields, including storing them in UTC: a date without a time would move to the previous day.

## Decisions

1. **Separate setting, `app.timezone` untouched.** `config/ecms.php` gets `'timezone' => env('APP_TIMEZONE')`; empty falls back to `config('app.timezone')`. Alternative: set `app.timezone` to the local zone. Rejected: the database would hold local time, ambiguous for one hour a year.

2. **One class, `Webtack\Ecms\Support\SiteTime`.** `zone()`, `toSite(?CarbonInterface)` (a copy in the site zone), `fromInput(?string)` (reads in the site zone, returns in the application zone), `now()`, `today()` (start of the site day, in the site zone), `wall(CarbonInterface)` (same clock reading labelled with the site zone, for field values). Public. For templates `src/helpers.php` gets one function, `site_time(?CarbonInterface $date): ?CarbonImmutable`, a shortcut for `toSite()`, next to `image_style()` and `file_url()`. The argument is required and `null` stays `null`, so an empty `unpublished_at` never turns into the current moment; "now" is `site_time(now())`. No other global helpers: `today()` and `wall()` are rarely needed in templates.

3. **No converting cast on the models.** A cast returning local `Carbon` would silently save and query local time. Models stay as they are; controllers, requests, the menu writer and templates convert.

4. **Period boundary chooses its form by the column.** `ContentNodeQuery::applyPeriod()` converts `since` to the application zone for `created_at` and `unpublished_at` and takes its clock reading as it is for fields (the current behaviour of `prepare()`). `PublicNodeController` passes `SiteTime::today()`. A caller passing `now()->startOfDay()` behaves as before.

5. **Menu writer.** `Carbon::parse($value, SiteTime::zone())`, then the application zone: a string with an offset keeps its moment, a string without one is site time. `StoreMenuItemRequest` compares the two dates through the same method.

6. **Client gets the zone name** as a shared Inertia prop `site.timezone`. `formatNow()`, `nodeStatus()` and `formatDateTime()` take it and use `Intl.DateTimeFormat` with `timeZone` and `hourCycle: 'h23'`. The dashboard keeps receiving ISO strings. The menu form hint becomes "Both dates are optional. Time zone: :zone."

Described in `docs/configuration.md` (setting), `docs/content-model.md` (which dates convert), `docs/content-querying.md` (period boundary), `docs/public-site.md`, `docs/menus.md`, `docs/theme-templates.md` (helper use in themes) and the admin pages listed in the proposal.

## Risks / Trade-offs

- [A new place formats a service date without the helper] -> one helper, the rule in `content-model.md`, tests with a non-UTC zone.
- [The hour repeated in autumn: resaving may move a date by one hour] -> accepted, documented.
- [A host that already holds local time in the database sets `APP_TIMEZONE` and sees dates shifted forward] -> `UPGRADING.md` says to convert the data or leave the setting empty; no automatic conversion.
- [A field value passed through `toSite()` shifts] -> documented: service dates convert, field values never.
- [An invalid zone name] -> PHP raises an exception on first use; no silent fallback.

## Migration Plan

No migrations. Deploy the code, set `APP_TIMEZONE`, rebuild the config cache, publish assets. Rollback: remove the variable.
