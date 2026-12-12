<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\RegistrationPhase as RegistrationPhaseEnum;
use Inertia\Inertia;

class IsRegistrationCompleted
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user('web')->registration_completed) {
            switch ($request->user('web')->registrationPhase->phase) {
                case RegistrationPhaseEnum::PhoneNumber:
                    return redirect()->route('providePhoneNumber');
                    break;
                case RegistrationPhaseEnum::EmployerProfileInfo:
                    return redirect()->route('employer-registration');
                    break;
                case RegistrationPhaseEnum::RoleSelection:
                    return redirect()->route('selectRole');
                    break;
                case RegistrationPhaseEnum::JobSeekerProfileInfo:
                    return redirect()->route('job-seeker-registration');
                    break;

                default:
                    # code...
                    break;
            }
        }
        return $next($request);
    }
}
