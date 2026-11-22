<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $real = $request->attributes->get('real_admin');
        $user = $real instanceof User ? $real : $request->user();

        if (! $user || $user->role !== Role::Admin) {
            abort(403);
        }

        return $next($request);
    }
}
