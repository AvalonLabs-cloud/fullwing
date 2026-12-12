<?php

namespace App\Http\Middleware;

use App\RegistrationPhase;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class JobSeekerProfileInfoPhase
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (! Auth::check()) {
            return redirect()->route('register');
        }

        // if (is_null(auth('web')->user()->registrationPhase) && auth('web')->user()->is_admin) {
        //     return redirect()->route('admin-dashboard');
        // }

        if (auth('web')->user()->registrationPhase->phase !== RegistrationPhase::JobSeekerProfileInfo) {
            if (auth('web')->user()->registrationPhase->phase === RegistrationPhase::RoleSelection) {
                return redirect()->route('selectRole');
            }
            // if (auth('web')->user()->registrationPhase === RegistrationPhase::EmployerProfileInfo) {
            //     return redirect()->route('employer-registration');
            // }
            if (auth('web')->user()->registrationPhase->phase === RegistrationPhase::PhoneNumber) {
                return redirect()->route('providePhoneNumber');
            }
        }

        return $next($request);
    }
}
