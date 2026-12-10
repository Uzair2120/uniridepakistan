<?php

namespace App\Policies;

use App\Models\User;

class ReportPolicy
{
    public function create(User $reporter, User $reportedUser): bool
    {
        return $reporter->isStudent()
            && $reportedUser->isStudent()
            && $reporter->id !== $reportedUser->id;
    }
}
