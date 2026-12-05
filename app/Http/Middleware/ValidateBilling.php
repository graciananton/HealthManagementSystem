<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateBilling
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->validate([
            'status' => ['required', 'in:Pending,Paid'],
            'date' => ['required', 'date'],
        ]);

        return $next($request);
    }
}
