<?php

namespace Webtack\Ecms\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use DateTimeInterface;

/**
 * The time zone of the site (`ecms.timezone`, environment `APP_TIMEZONE`; unset means `app.timezone`).
 *
 * Moments (the service dates `created_at`, `updated_at`, `published_at`, `unpublished_at`) are stored in
 * `app.timezone` and are converted only where a person reads or types them. Values of `date` and `datetime`
 * fields are calendar values: they are never converted (see {@see self::wall()}).
 *
 * @example
 *   // APP_TIMEZONE=Europe/Kyiv, app.timezone=UTC
 *   SiteTime::toSite($node->published_at)->format('H:i');   // '09:00' for a stored 07:00 in winter
 *   $node->published_at = SiteTime::fromInput('2026-12-29T09:00'); // 2026-12-29 07:00 UTC
 */
class SiteTime
{
    /**
     * The name of the site time zone.
     *
     * @example SiteTime::zone(); // 'Europe/Kyiv'
     */
    public static function zone(): string
    {
        return (string) (config('ecms.timezone') ?: config('app.timezone'));
    }

    /**
     * A copy of a moment in the site time zone, for showing it; `null` stays `null`.
     * Never save the result to a model: Eloquent stores the clock reading without converting it.
     *
     * @example SiteTime::toSite($file->created_at)?->format('Y-m-d H:i');
     */
    public static function toSite(?DateTimeInterface $date): ?CarbonImmutable
    {
        return $date === null ? null : CarbonImmutable::instance($date)->setTimezone(self::zone());
    }

    /**
     * A typed date as a moment in `app.timezone`, ready to be saved; `null` and a blank string give `null`.
     * A string without an offset is read as site time, a string with an offset (and a date object) keeps its moment.
     *
     * @example
     *   SiteTime::fromInput('2026-12-29T09:00');       // 07:00 UTC for Europe/Kyiv
     *   SiteTime::fromInput('2026-12-29T09:00+00:00'); // 09:00 UTC
     */
    public static function fromInput(DateTimeInterface|string|null $value): ?CarbonImmutable
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return null;
        }

        $moment = $value instanceof DateTimeInterface
            ? CarbonImmutable::instance($value)
            : CarbonImmutable::parse($value, self::zone());

        return $moment->setTimezone((string) config('app.timezone'));
    }

    /**
     * The current moment in the site time zone.
     *
     * @example SiteTime::now()->format('Y');
     */
    public static function now(): CarbonImmutable
    {
        return CarbonImmutable::now(self::zone());
    }

    /**
     * The start of the current day of the site, in the site time zone. Its clock reading is the calendar day
     * to compare `date` fields with; as a moment it is the boundary for service dates.
     *
     * @example SiteTime::today()->toDateString(); // '2026-12-29' at 23:00 UTC on the 28th in Europe/Kyiv
     */
    public static function today(): CarbonImmutable
    {
        return self::now()->startOfDay();
    }

    /**
     * The same clock reading labelled with the site time zone, for values of `date` and `datetime` fields:
     * the time does not move, only the offset becomes the right one.
     *
     * @example SiteTime::wall($value)->toIso8601String(); // '2026-12-29T18:30:00+02:00' for a typed 18:30
     */
    public static function wall(CarbonInterface $date): CarbonImmutable
    {
        return CarbonImmutable::parse($date->format('Y-m-d H:i:s.u'), self::zone());
    }
}
