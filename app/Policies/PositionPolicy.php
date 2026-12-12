<?php

namespace App\Policies;

use App\Models\Position;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PositionPolicy
{
    public function view(User $user, Position $position)
    {
        if ($user->id === $position->employer_id) {
            return Response::allow();
        }

        return Response::deny('You cannot access this position.');
    }

    public function update(User $user, Position  $position)
    {
        if ($user->id === $position->employer_id) {
            return Response::allow();
        }
        return Response::deny('You cannot access this position.');
    }

    public function delete(User $user, Position  $position)
    {
        if ($user->id === $position->employer_id) {
            return Response::allow();
        }

        return Response::deny('You cannot access this position.');
    }
}
