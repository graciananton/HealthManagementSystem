<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;

class ValidateProfileHealthMetrics
{
    public function handle(Request $request, Closure $next): Response
    {
        try{
            $request->validate([
                'weight' => 'required|numeric|multiple_of:0.1',
                'height' => 'required|numeric|multiple_of:0.1',
                'heartRate' => 'required|integer|min:1',
                'fatPercentage' => 'required|numeric|multiple_of:0.1',
            ]);

            return $next($request);
        }
        catch(ValidationException $e){
            $errors = $e->errors;
            return redirect()->back()->withErrors($errors)->with('message', 'Health metric added.')->with('page', 'healthMetrics');
        }
    }
}