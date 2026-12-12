<?php

namespace App\Http\Middleware;

use App\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsJobSeeker
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user('web')->role->role !== Role::JobSeeker) {
            switch ($request->user('web')->role->role) {
                case Role::Employer:
                    return redirect()->back()->with('authorization_issue', "You don't have permission to view that page");
                    break;
                case null:
                    return redirect()->back()->with('authorization_issue', "You don't have permission to view that page");
                    break;

                default:
                    return redirect()->back()->with('authorization_issue', "You don't have permission to view that page");
                    break;
            }
        }

        return $next($request);
    }
}
