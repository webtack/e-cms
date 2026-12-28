/** Derived state of a node: what the site does with it. */
export type NodeStatus = 'published' | 'scheduled' | 'expired' | 'disabled';


/**
 * The current moment as `YYYY-MM-DDTHH:mm` in the site time zone (`site.timezone`), the format of `published_at`
 * in the form. The same strings order lexicographically, so they can be compared as text.
 *
 * @example
 * formatNow('Europe/Kyiv', new Date('2026-12-31T12:34:56Z')); // '2026-12-31T14:34'
 */
export function formatNow(timeZone: string, now: Date = new Date()): string {
    const format = new Intl.DateTimeFormat('en-US', { timeZone, hourCycle: 'h23', year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit' });
    const part = Object.fromEntries(format.formatToParts(now).map(({ type, value }) => [type, value]));

    return `${part.year}-${part.month}-${part.day}T${part.hour}:${part.minute}`;
}

/**
 * The state of a node from the form state (before saving), checked in this order: a disabled node is
 * `disabled` whatever its dates; an active one with a future `publishedAt` is `scheduled`; one whose
 * `unpublishedAt` has been reached is `expired`; otherwise `published`. An empty or invalid `publishedAt`
 * counts as "now" (the server fills it on create), an empty or invalid `unpublishedAt` as "no end date".
 * Mirrors `ContentNode::status()`. Both form dates are in the site time zone `timeZone`.
 *
 * @example
 * nodeStatus(false, '2030-01-01T00:00', '', 'Europe/Kyiv');                  // 'disabled'
 * nodeStatus(true, '2030-01-01T00:00', '', 'Europe/Kyiv');                   // 'scheduled'
 * nodeStatus(true, '2020-01-01T00:00', '2021-01-01T00:00', 'Europe/Kyiv');   // 'expired'
 * nodeStatus(true, '2020-01-01T00:00', '', 'Europe/Kyiv');                   // 'published'
 */
export function nodeStatus(isActive: boolean, publishedAt: string, unpublishedAt: string, timeZone: string, now: Date = new Date()): NodeStatus {
    if (!isActive) {
        return 'disabled';
    }

    const valid = (value: string) => /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/.test(value);
    const current = formatNow(timeZone, now);

    if (valid(publishedAt) && publishedAt > current) {
        return 'scheduled';
    }

    return valid(unpublishedAt) && unpublishedAt <= current ? 'expired' : 'published';
}
