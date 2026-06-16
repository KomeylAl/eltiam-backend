<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTherapist
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== UserRole::Therapist) {
            abort(Response::HTTP_FORBIDDEN, 'Only therapists can access this resource.');
        }

        return $next($request);
    }
}
