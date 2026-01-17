<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckCompanyAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()->company_id) {
            abort(403, 'No company assigned');
        }

        return $next($request);
    }
}
