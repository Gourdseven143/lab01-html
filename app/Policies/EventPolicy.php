<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    /**
     * Anyone can view the event list.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Anyone can view an event.
     */
    public function view(?User $user, Event $event): bool
    {
        return true;
    }

    /**
     * Only organizers can create events.
     */
    public function create(User $user): bool
    {
        return $user->isOrganizer();
    }

    /**
     * Only the organizer who owns the event can update it.
     */
    public function update(User $user, Event $event): bool
    {
        return $user->isOrganizer()
            && (int) $event->user_id === (int) $user->id;
    }

    /**
     * Only the organizer who owns the event can delete it.
     */
    public function delete(User $user, Event $event): bool
    {
        return $user->isOrganizer()
            && (int) $event->user_id === (int) $user->id;
    }
}