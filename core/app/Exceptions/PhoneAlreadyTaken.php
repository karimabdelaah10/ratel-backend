<?php

namespace App\Exceptions;

use App\Models\User;
use Illuminate\Validation\ValidationException;

/**
 * The phone already belongs to an account. For the website (API) it is a normal 422 with the usual message;
 * the dashboard turns it into its own message with a link to that account (see DuplicatePhoneReply).
 */
class PhoneAlreadyTaken extends ValidationException
{
    public string $field;

    public User $existing;

    public static function for(string $field, User $existing): self
    {
        $e = self::withMessages([$field => 'رقم الموبايل ده مسجّل قبل كده. سجّل دخول، أو استخدم رقم تاني.']);
        $e->field = $field;
        $e->existing = $existing;

        return $e;
    }
}
