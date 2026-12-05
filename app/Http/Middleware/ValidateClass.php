<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;

class ValidateClass
{
    public function handle(Request $request, Closure $next): Response
    {
        try{
            $request->validate([
                'trainerId' => ['required', 'integer'],
                'roomId' => ['required', 'integer'],
                'typeOfSession' => ['required', 'in:Personal,Group'],
                'startTime' => ['required', 'date', 'after:now'],
                'endTime' => ['required', 'date', 'after:now', 'after:startTime'],
            ]);

            return $next($request);
        }
        catch(ValidationException $e){
            $errors = $e->errors();
            dd($errors);
            return redirect()->back()->withErrors($errors)->withInput();
        }
    }
}
