<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateInput
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->merge([
            'req' => $request->segment(1),
            'message' => $request->session()->get('message'),
        ]);
        $request->validate([
            'req' => 'required|in:signup,login',
            'error' => 'nullable|string',
            'message' => 'nullable|string',
        ]);

        return $next($request);
    }
}
