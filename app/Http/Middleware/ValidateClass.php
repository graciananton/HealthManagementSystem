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
            if ($request->route('classId') !== null) {
                $request->validate([
                    'trainerId' => ['required', 'integer'],
                    'roomId' => ['required', 'integer'],
                    'typeOfSession' => ['required', 'in:Personal,Group'],
                    'startTime' => ['required', 'date'],
                    'endTime' => [
                        'required',
                        'date',
                        'after:startTime',
                        function ($attribute, $value, $fail) use ($request) {
                            $startTime = $request->input('startTime');
                            $endTime = $request->input('endTime');

                            if (!is_string($startTime) || !is_string($endTime)) {
                                return;
                            }

                            $startTimestamp = strtotime($startTime);
                            $endTimestamp = strtotime($endTime);

                            if (
                                $startTimestamp !== false
                                && $endTimestamp !== false
                                && (
                                    $endTimestamp - $startTimestamp > 2 * 60 * 60
                                    || $endTimestamp - $startTimestamp < 15 * 60
                                )
                            ) {
                                $fail('The class duration may not exceed two hours and must be at least 15 minutes.');
                            }
                        },
                    ],
                ]);
            } else {
                $request->validate([
                    'trainerId' => ['required', 'integer'],
                    'roomId' => ['required', 'integer'],
                    'typeOfSession' => ['required', 'in:Personal,Group'],
                    'startTime' => ['required', 'date', 'after:now'],
                    'endTime' => [
                        'required',
                        'date',
                        'after:now',
                        'after:startTime',
                        function ($attribute, $value, $fail) use ($request) {
                            $startTime = $request->input('startTime');
                            $endTime = $request->input('endTime');

                            if (!is_string($startTime) || !is_string($endTime)) {
                                return;
                            }

                            $startTimestamp = strtotime($startTime);
                            $endTimestamp = strtotime($endTime);

                            if (
                                $startTimestamp !== false
                                && $endTimestamp !== false
                                && (
                                    $endTimestamp - $startTimestamp > 2 * 60 * 60
                                    || $endTimestamp - $startTimestamp < 15 * 60
                                )
                            ) {
                                $fail('The class duration may not exceed two hours and must be at least 15 minutes.');
                            }
                        },
                    ],
                ]);
            }

            return $next($request);
        }
        catch(ValidationException $e){
            $errors = $e->errors();
            return redirect()->back()->withErrors($errors)->withInput();
        }
    }
}
