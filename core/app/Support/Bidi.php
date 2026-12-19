<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Latin dates, times and numbers inside Arabic text: in an RTL line «2026-12-19 18:00» can flip to «18:00 19-12-2026».
 * These helpers keep every such run left-to-right, exactly as written. The text and the digits are not changed.
 */
class Bidi
{
    /** a number, a date, a time, a date with a time, or a count out of a total: «2026-12-19 18:00», «18:00», «12», «3 / 8» */
    private const RUN = '/\d[\d:\-\/.]*(?:(?: \/ | )\d[\d:\-\/.]*)*/u';

    /** for HTML: the text is escaped, and each run is wrapped in <bdi dir="ltr"> */
    public static function ltr(?string $text): HtmlString
    {
        return new HtmlString(preg_replace(self::RUN, '<bdi dir="ltr">$0</bdi>', e($text ?? '')));
    }

    /** for places that cannot hold HTML (<option>): the same runs between invisible left-to-right isolate marks */
    public static function plain(?string $text): string
    {
        return preg_replace(self::RUN, "\u{2066}$0\u{2069}", $text ?? '');
    }
}
