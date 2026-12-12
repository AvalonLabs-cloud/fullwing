<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Role;
use App\RegistrationPhase;

class CanAccessJobSeekerPages
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user('web');
        if ($user->registration_completed && $user->role->role === Role::JobSeeker) {
            return $next($request);
        }
        if ($user->registration_completed && $user->role->role === Role::Employer) {
            return redirect()->route('employer-dashboard');
        }

        if (!$user->registration_completed && !$user->is_admin ) {
            if (auth('web')->user()->registrationPhase->phase === RegistrationPhase::RoleSelection) {
                return redirect()->route('selectRole');
            }
            if (auth('web')->user()->registrationPhase->phase === RegistrationPhase::JobSeekerProfileInfo) {
                return redirect()->route('job-seeker-registration');
            }
        }
        else{
            return redirect()->route('');
        }
    }
}
