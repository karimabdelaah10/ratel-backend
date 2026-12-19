<?php

namespace App\Actions\Registration;

use App\Enums\UserStatus;
use App\Exceptions\PhoneAlreadyTaken;
use App\Models\User;
use App\Support\Phone;

class EnsurePhoneIsFree
{
    /** one account owner per country code + phone; children share it but carry a student number */
    public function __invoke(string $phone, string $field, ?string $countryCode = null): void
    {
        $code = Phone::countryCode($countryCode);
        $taken = User::where('phone', $phone)
            ->when($code !== '', fn ($q) => $q->where('country_code', $code))
            ->accountOwners()
            ->where('status', '!=', UserStatus::Rejected)
            ->first();

        if ($taken) {
            throw PhoneAlreadyTaken::for($field, $taken);
        }
    }
}
