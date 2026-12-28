<?php

namespace Webtack\Ecms\Tests\Unit\Support;

use Carbon\CarbonImmutable;
use Webtack\Ecms\Support\SiteTime;
use Webtack\Ecms\Tests\TestCase;

class SiteTimeTest extends TestCase
{
    private function utc(string $value): CarbonImmutable
    {
        return CarbonImmutable::parse($value, 'UTC');
    }

    public function test_an_unset_zone_is_the_application_zone(): void
    {
        config(['ecms.timezone' => null]);

        $this->assertSame('UTC', SiteTime::zone());
        $this->assertSame('07:00', site_time($this->utc('2026-12-29 07:00'))->format('H:i'));
    }

    public function test_a_null_date_stays_null(): void
    {
        $this->assertNull(site_time(null));
    }

    public function test_the_offset_follows_winter_and_summer_time(): void
    {
        config(['ecms.timezone' => 'Europe/Kyiv']);

        $this->assertSame('09:00', site_time($this->utc('2026-12-29 07:00'))->format('H:i'));
        $this->assertSame('10:00', site_time($this->utc('2026-07-29 07:00'))->format('H:i'));
    }

    public function test_today_is_the_day_of_the_site_just_after_local_midnight(): void
    {
        config(['ecms.timezone' => 'Europe/Kyiv']);
        $this->travelTo($this->utc('2026-12-28 23:00'));

        $this->assertSame('2026-12-29 00:00 +02:00', SiteTime::today()->format('Y-m-d H:i P'));
        $this->assertSame('01:00', SiteTime::now()->format('H:i'));
    }

    public function test_input_is_read_as_site_time_unless_it_has_an_offset(): void
    {
        config(['ecms.timezone' => 'Europe/Kyiv']);

        $this->assertSame('2026-12-29 07:00 UTC', SiteTime::fromInput('2026-12-29T09:00')->format('Y-m-d H:i T'));
        $this->assertSame('2026-12-29 09:00', SiteTime::fromInput('2026-12-29T09:00+00:00')->format('Y-m-d H:i'));
        $this->assertSame('2026-12-29 09:00', SiteTime::fromInput($this->utc('2026-12-29 09:00'))->format('Y-m-d H:i'));
        $this->assertNull(SiteTime::fromInput(null));
        $this->assertNull(SiteTime::fromInput('  '));
    }

    public function test_a_wall_value_keeps_its_clock_reading(): void
    {
        config(['ecms.timezone' => 'Europe/Kyiv']);

        $this->assertSame('2026-12-29T18:30:00+02:00', SiteTime::wall($this->utc('2026-12-29 18:30'))->toIso8601String());
    }
}
