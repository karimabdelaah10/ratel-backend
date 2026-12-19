<?php

namespace App\Support;

use App\Enums\Role;
use App\Exceptions\PhoneAlreadyTaken;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

/**
 * Dashboard answer to a phone that is already taken: «الرقم ده متسجّل لحساب تاني» under the phone field,
 * with a link to the account's dashboard page when the signed-in admin may open it (otherwise the message alone).
 */
class DuplicatePhoneReply
{
    public const MESSAGE = 'الرقم ده متسجّل لحساب تاني';

    public static function redirect(PhoneAlreadyTaken $e, ?User $actor): RedirectResponse
    {
        $reply = back()->withInput()->withErrors([$e->field => self::MESSAGE]);
        $url = $actor ? self::pageOf($e->existing, $actor) : null;

        return $url ? $reply->with('error_links', [$e->field => $url]) : $reply;
    }

    /** the account's own dashboard page, or null when this admin may not see it */
    public static function pageOf(User $account, User $actor): ?string
    {
        if ($account->hasRole(Role::Teacher->value) && Visibility::teachers($actor)->whereKey($account->getKey())->exists()) {
            return route('dashboard.teachers.show', $account);
        }
        if ($account->hasRole(Role::Admin->value) && $actor->isSuperAdmin()) {
            return route('dashboard.admins.show', $account);
        }
        if (Visibility::families($actor)->whereKey($account->getKey())->exists()) {
            return route('dashboard.students.show', $account);
        }

        return null;
    }
}
