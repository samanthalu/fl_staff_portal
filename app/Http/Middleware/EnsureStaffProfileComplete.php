<?php

namespace App\Http\Middleware;

use App\Filament\Resources\Staff\StaffResource;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffProfileComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // dd([
        //     'route_name' => $request->route()?->getName(),
        //     'url' => $request->url(),
        //     'expected' => StaffResource::getUrl('onboarding'),
        // ]);

        // dd($request->route()?->getName());

        // Exempt logout route from onboarding check
        if ($request->route()?->getName() === 'filament.admin.auth.logout') {
            return $next($request);
        }

        if ($user && ! $user->staff()->exists() && ! $user->isAdmin()) {
            // If already on onboarding page → allow
            if ($request->url() === StaffResource::getUrl('onboarding')) {
                return $next($request);
            }

            // Otherwise redirect
            return redirect()->to(
                StaffResource::getUrl('onboarding')
            );
        }

        return $next($request);
    }
}
