<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Event;

class EventPolicy
{
    public function before(User $user, string $ability)
    {
        if ($user->isAdmin()) {
            return true;
        }
    }

    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Event $event): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isEmployee();
    }

    public function update(User $user, Event $event): bool
    {
        return $user->isEmployee() && $user->id === $event->user_id;
    }

    public function delete(User $user, Event $event): bool
    {
        return $user->isEmployee() && $user->id === $event->user_id;
    }
}