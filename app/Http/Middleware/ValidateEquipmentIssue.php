<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateEquipmentIssue
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->validate([
            'issue' => ['required', 'string'],
            'status' => ['required', 'in:Open,Resolved,In Progress'],
            'equipmentId' => ['required', 'integer'],
        ]);

        return $next($request);
    }
}
