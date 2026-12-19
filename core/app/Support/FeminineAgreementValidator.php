<?php

namespace App\Support;

/**
 * Default messages from lang/ar/validation.php are written for a masculine field («مطلوب», «لازم يكون»).
 * When the field's display name is listed in validation.feminine (الدولة، كلمة المرور، الإجازة...), the message agrees with it
 * («مطلوبة», «لازم تكون»). Messages written inline in a Request are never touched.
 */
class FeminineAgreementValidator extends ArabicDigitsValidator
{
    /** masculine words => feminine words. Only the part of the message before «لما» / «إلا لو» is changed: after it the words belong to :other / :values. */
    private const SWAPS = [
        'لازم يكون' => 'لازم تكون',
        'لازم يحتوي' => 'لازم تحتوي',
        'لازم يبدأ' => 'لازم تبدأ',
        'لازم ينتهي' => 'لازم تنتهي',
        'مينفعش يحتوي' => 'مينفعش تحتوي',
        'مينفعش يبدأ' => 'مينفعش تبدأ',
        'مينفعش ينتهي' => 'مينفعش تنتهي',
        'مش مسموح بيه' => 'مش مسموح بيها',
        'مش موجود' => 'مش موجودة',
        'مش مطابق' => 'مش مطابقة',
        'مش صحيح' => 'مش صحيحة',
        'المختار' => 'المختارة',
        'مطلوب' => 'مطلوبة',
        'مستخدم' => 'مستخدمة',
        'حجمه' => 'حجمها',
        'امتداده' => 'امتدادها',
        'له قيمة' => 'لها قيمة',
        'فيه ' => 'فيها ',
        'ظهر ' => 'ظهرت ',
    ];

    protected function getMessage($attribute, $rule)
    {
        $message = parent::getMessage($attribute, $rule);

        if (! is_string($message) || $this->translator->getLocale() !== 'ar'
            || $this->getInlineMessage($this->replacePlaceholderInString($attribute), $rule) !== null) {
            return $message;
        }

        $feminine = $this->translator->get('validation.feminine');

        return is_array($feminine) && in_array($this->getDisplayableAttribute($attribute), $feminine, true)
            ? self::agree($message)
            : $message;
    }

    /** only messages that start with the field («:attribute مطلوب.»): «شكل :attribute مش صحيح» is about the shape, not the field */
    public static function agree(string $message): string
    {
        if (! str_starts_with($message, ':attribute ')) {
            return $message;
        }

        $parts = preg_split('/( لما | إلا لو )/u', $message, 2, PREG_SPLIT_DELIM_CAPTURE);
        $parts[0] = strtr($parts[0], self::SWAPS);

        return implode('', $parts);
    }
}
