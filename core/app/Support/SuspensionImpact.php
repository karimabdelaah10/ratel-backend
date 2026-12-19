<?php

namespace App\Support;

use App\Enums\CouncilStatus;
use App\Enums\HalaqaStatus;
use App\Enums\Role;
use App\Models\Halaqa;
use App\Models\User;

/**
 * What the confirm step before «توقيف الحساب» tells the admin. It only counts: suspending changes nothing else
 * (what happens to a suspended teacher's upcoming halaqas is not decided yet).
 */
class SuspensionImpact
{
    /** @return array{councils: ?int, halaqas: ?int}  null = not relevant for this account */
    public static function of(User $account): array
    {
        $councils = null;
        $halaqas = null;

        if ($account->hasRole(Role::Teacher->value)) {
            $councils = $account->taughtCouncils()->where('status', CouncilStatus::Active->value)->count();
            $halaqas = Halaqa::whereHas('council', fn ($c) => $c->where('teacher_id', $account->getKey()))
                ->where('status', HalaqaStatus::Scheduled->value)
                ->where('scheduled_at', '>=', now()->utc()->format('Y-m-d H:i:s'))
                ->count();
        } elseif ($account->hasRole(Role::Student->value)) {
            $councils = $account->councils()->where('councils.status', CouncilStatus::Active->value)->count();
        }

        return ['councils' => $councils, 'halaqas' => $halaqas];
    }
}
