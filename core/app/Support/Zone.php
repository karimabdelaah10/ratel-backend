<?php

namespace App\Support;

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Times are stored in UTC and shown in the viewer's country time zone
 * (users.country_id -> countries.timezone, fallback Africa/Cairo).
 */
class Zone
{
    public const FALLBACK = 'Africa/Cairo';

    public static function of(?User $user): string
    {
        $tz = $user?->country?->timezone;

        return $tz && in_array($tz, \DateTimeZone::listIdentifiers(), true) ? $tz : self::FALLBACK;
    }

    /** a raw database datetime («2026-12-19 16:00:00») is UTC */
    public static function fromDb(string $raw): Carbon
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $raw, 'UTC');
    }

    /** a UTC moment in the viewer's zone */
    public static function local(CarbonInterface|string|null $moment, ?User $viewer): ?Carbon
    {
        if ($moment === null) {
            return null;
        }
        // a plain string from the database (an aggregate such as withMin) is UTC wall time
        $at = is_string($moment) ? Carbon::parse($moment, 'UTC') : Carbon::instance($moment);

        return $at->setTimezone(self::of($viewer));
    }

    /**
     * The one readable date + time for people: «السبت 19 ديسمبر 2026 · 6:00 م».
     * Latin digits, 12-hour clock with ص/م, in the viewer's zone. The year is always shown
     * (some of these texts are stored, e.g. alert subjects, and are read later).
     */
    public static function show(CarbonInterface|string|null $moment, ?User $viewer): string
    {
        $t = self::local($moment, $viewer);

        return $t ? Labels::DAYS[$t->dayOfWeek].' '.self::date($t).' · '.self::clock($t) : '—';
    }

    /** a calendar date: «19 ديسمبر 2026» */
    public static function date(?CarbonInterface $date): string
    {
        return $date ? $date->day.' '.Labels::MONTHS[$date->month].' '.$date->year : '—';
    }

    /** «6:00 م», «12:30 ص» */
    private static function clock(CarbonInterface $t): string
    {
        return ($t->hour % 12 ?: 12).':'.$t->format('i').' '.($t->hour < 12 ? 'ص' : 'م');
    }

    /** API: «2026-12-19T16:00:00Z» */
    public static function iso(CarbonInterface|string|null $moment): ?string
    {
        if ($moment === null) {
            return null;
        }
        $at = is_string($moment) ? Carbon::parse($moment, 'UTC') : Carbon::instance($moment);

        return $at->utc()->format('Y-m-d\TH:i:s\Z');
    }

    /** API: the same instant with the viewer's offset, «2026-12-19T18:00:00+02:00» */
    public static function isoLocal(CarbonInterface|string|null $moment, ?User $viewer): ?string
    {
        return self::local($moment, $viewer)?->format('Y-m-d\TH:i:sP');
    }

    /** a wall-clock date + time written in a zone -> UTC */
    public static function toUtc(string $date, string $time, string $zone): Carbon
    {
        return Carbon::parse("$date $time", $zone)->utc();
    }
}
