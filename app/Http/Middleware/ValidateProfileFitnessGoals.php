<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;

class ValidateProfileFitnessGoals
{
    public function handle(Request $request, Closure $next): Response
    {
        $dateSet = now('America/Toronto')->toDateString();
        try{
            $request->validate([
                'dateSet' => ['required', 'date_format:Y-m-d', Rule::in([$dateSet])],
                'dateGoal' => ['required', 'date_format:Y-m-d', 'after:dateSet'],
                'weight' => ['required', 'numeric', 'multiple_of:0.1'],
                'fatPercentage' => ['required', 'numeric', 'multiple_of:0.1'],
            ]);

            return $next($request);
        }
        catch(ValidationException $e){
            $errors = $e->errors;
            return redirect()->back()->withErrors($errors)->with('message', 'Health metric added.')->with('page', 'healthMetrics');
        }
    }
}
