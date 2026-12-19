<?php

namespace App\Actions\Users;

use App\Enums\Role;
use App\Models\User;
use App\Support\Codes;

/**
 * Gives a student number to every student account that has none (the adults who study themselves).
 * Idempotent: an account that already has a number is never touched, so running it again changes nothing.
 */
class BackfillStudentNumbers
{
    /** @return int how many accounts got a number now */
    public function __invoke(): int
    {
        $given = 0;
        // whereHas, not User::role(): the role may not exist yet on a fresh database (the migration runs before the seeders)
        User::whereHas('roles', fn ($r) => $r->where('name', Role::Student->value))->whereNull('student_number')
            ->chunkById(200, function ($users) use (&$given) {
                foreach ($users as $user) {
                    // a guarded update: a concurrent run cannot overwrite a number that was just given
                    $given += User::whereKey($user->getKey())->whereNull('student_number')->update(['student_number' => Codes::studentNumber()]);
                }
            }, 'users.id', 'id');

        return $given;
    }
}
