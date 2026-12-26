<?php

namespace App\Policies;

use App\Models\PositionApplicant;
use App\Models\User;
use App\Role;
use Illuminate\Auth\Access\Response;

class PositionApplicantPolicy
{
    public function view_candidate_detail(User $user, PositionApplicant $positionApplicant)
    {
        if ($user->id === $positionApplicant->position->employer_id) {
            return Response::allow();
        }

        return Response::deny('You cannot access this position.');
    }

    public function view_candidate_edit_page(User $user, PositionApplicant $positionApplicant)
    {
        if ($user->id === $positionApplicant->user->id) {
            return Response::allow();
        }

        return Response::deny('You cannot access this position.');
    }

    public function download(User $user, PositionApplicant $positionApplicant)
    {
        return Response::allow();
        if ($user->id === $positionApplicant->user->id) {
            return Response::allow();
        }
        if ($user->role->role === Role::Employer) {
            return Response::allow();
        }

        return Response::deny('You are not authorized to download that file.');
    }
          public function delete_application(User $user, PositionApplicant $positionApplicant)
    {
        if ($user->id === $positionApplicant->user->id) {
            return Response::allow();
        }
        return Response::deny('You cannot access this position.');
    }
}
