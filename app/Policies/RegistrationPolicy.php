<?php

namespace App\Policies;

use App\Models\Registration;
use App\Models\User;

class RegistrationPolicy
{
    /**
     * Students can view their own registrations.
     */
    public function viewAny(User $user): bool
    {
        return $user->isStudent();
    }

    /**
     * Students can only view their own registrations.
     */
    public function view(User $user, Registration $registration): bool
    {
        return $user->isStudent()
            && (int) $registration->user_id === (int) $user->id;
    }

    /**
     * Only students can register for events.
     */
    public function create(User $user): bool
    {
        return $user->isStudent();
    }

    /**
     * Students cannot modify registrations directly.
     */
    public function update(User $user, Registration $registration): bool
    {
        return false;
    }

    /**
     * Students cannot delete registrations directly.
     */
    public function delete(User $user, Registration $registration): bool
    {
        return false;
    }
}