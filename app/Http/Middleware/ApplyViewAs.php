<?php

namespace App\Http\Middleware;

use App\Services\ViewAs;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyViewAs
{
    public function __construct(private readonly ViewAs $viewAs) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $this->viewAs->apply($request);

        return $next($request);
    }
}
