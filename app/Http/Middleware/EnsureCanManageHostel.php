<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanManageHostel
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Super Admin can do anything
        if ($user->hasRole('Super Admin')) {
            return $next($request);
        }


        return $next($request);
    }

    /**
     * Try to resolve the hostel from route parameters or request
     */
    protected function getHostelFromRequest(Request $request)
    {


        if ($room = $request->route('room')) {
            return $room->hostel ?? null;
        }

        if ($roomType = $request->route('roomType')) {
            return $roomType->hostel ?? null;
        }

        if ($bed = $request->route('bed')) {
            return $bed->room->hostel ?? null;
        }


        return null;
    }
}
