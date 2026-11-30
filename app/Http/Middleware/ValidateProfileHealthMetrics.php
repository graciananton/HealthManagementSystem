<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateProfileHealthMetrics
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->validate([
            'weight' => 'required|numeric|multiple_of:0.1',
            'height' => 'required|numeric|multiple_of:0.1',
            'heartRate' => 'required|integer|min:1',
            'fatPercentage' => 'required|numeric|multiple_of:0.1',
        ]);

        return $next($request);
    }
}