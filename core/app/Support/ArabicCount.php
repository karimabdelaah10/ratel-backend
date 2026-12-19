<?php

namespace App\Support;

/**
 * Laravel adds «(وفي N أخطاء تانية)» to a validation message when there is more than one error.
 * lang/ar.json can only hold one wording for all N, so the number is made grammatical here (Latin digits):
 * 1 → «(وفي خطأ تاني)», 2 → «(وفي خطأين تانيين)», 3–10 → «(وفي N أخطاء تانية)», 11+ → «(وفي N خطأ تاني)».
 */
class ArabicCount
{
    public static function moreErrors(int $count): string
    {
        return match (true) {
            $count === 1 => '(وفي خطأ تاني)',
            $count === 2 => '(وفي خطأين تانيين)',
            $count <= 10 => "(وفي $count أخطاء تانية)",
            default => "(وفي $count خطأ تاني)",
        };
    }

    /** rewrites the «(وفي N أخطاء تانية)» that Laravel put at the end of a validation message */
    public static function fixMessage(string $message): string
    {
        return preg_replace_callback('/\(وفي (\d+) أخطاء تانية\)$/u', fn ($m) => self::moreErrors((int) $m[1]), $message) ?? $message;
    }
}
