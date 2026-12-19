<?php

use App\Actions\Users\BackfillStudentNumbers;
use Illuminate\Database\Migrations\Migration;

/** every student has a student number now: the adults who study themselves get one (the same job as `php artisan students:backfill-numbers`) */
return new class extends Migration
{
    public function up(): void
    {
        app(BackfillStudentNumbers::class)();
    }

    public function down(): void
    {
        // numbers are identifiers people may already have been told: never taken back
    }
};
