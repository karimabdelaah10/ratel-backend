<?php

namespace App\Support;

/** Arabic labels for the values the forms send */
class Labels
{
    public const DAYS = [0 => 'الأحد', 1 => 'الإثنين', 2 => 'الثلاثاء', 3 => 'الأربعاء', 4 => 'الخميس', 5 => 'الجمعة', 6 => 'السبت'];

    public const MONTHS = [1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل', 5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس', 9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'];

    public const TIMES = ['morning' => 'صباحًا', 'noon' => 'ظهرًا', 'afternoon' => 'عصرًا', 'evening' => 'مساءً', 'night' => 'ليلًا'];

    public const SLOTS = ['m' => 'صباحًا', 'n' => 'ظهرًا', 'a' => 'عصرًا', 'e' => 'مساءً', 'l' => 'ليلًا'];

    public const HALAQA_TYPE = ['individual' => 'فردية', 'group' => 'مجلس جماعي', 'any' => 'لا فرق'];

    public const TEACHER_GENDER = ['male' => 'معلّم', 'female' => 'معلّمة', 'any' => 'لا فرق'];

    public const GENDER = ['male' => 'ذكر', 'female' => 'أنثى'];

    public const AGE_RANGE = ['u18' => 'أقل من ١٨', '18-30' => '١٨–٣٠', '30-50' => '٣٠–٥٠', '50+' => 'فوق ٥٠'];

    public const FOR = ['self' => 'لنفسه', 'child' => 'لأطفاله', 'both' => 'لنفسه ولأطفاله'];

    public const TEACHES = ['kids' => 'الأطفال', 'adults' => 'الكبار'];

    public static function list(array $values, array $map): string
    {
        return collect($values)->map(fn ($v) => $map[$v] ?? $v)->implode('، ');
    }
}
