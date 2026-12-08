<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->validate([
            'emailAddress' => 'required|email',
            'password'     => 'required|string|min:8|max:72'
        ]);

        return $next($request);
    }
}