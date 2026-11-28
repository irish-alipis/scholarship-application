<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    /** Only the evaluator assigned to this application may review or decide it. */
    public function evaluate(User $user, Application $application): bool
    {
        if ($user->role !== Role::Evaluator || ! $user->evaluator) {
            return false;
        }

        return (int) $application->assigned_evaluator_id === (int) $user->evaluator->id;
    }

    public function view(User $user, Application $application): bool
    {
        return match ($user->role) {
            Role::Admin => true,
            Role::Evaluator => $this->evaluate($user, $application),
            Role::Applicant => $this->ownsApplication($user, $application),
        };
    }

    public function update(User $user, Application $application): bool
    {
        return $user->role === Role::Applicant && $this->ownsApplication($user, $application);
    }

    public function submit(User $user, Application $application): bool
    {
        return $user->role === Role::Applicant && $this->ownsApplication($user, $application);
    }

    public function cancel(User $user, Application $application): bool
    {
        return $user->role === Role::Applicant && $this->ownsApplication($user, $application);
    }

    private function ownsApplication(User $user, Application $application): bool
    {
        return $user->applicant !== null
            && (int) $application->applicant_id === (int) $user->applicant->id;
    }
}
