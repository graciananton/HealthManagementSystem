<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateProfileInfo
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->validate([
            'firstName'    => 'required|string|max:100',
            'lastName'     => 'required|string|max:100',
            'dateOfBirth'  => 'required|date|before_or_equal:today',
            'emailAddress' => 'required|email|unique:Profile,EmailAddress',
            'password'     => 'required|string|min:8|max:72',
            'gender'       => 'required|in:M,F',
            'areaCode'     => 'required|digits:3',
            'localNumber'  => 'required|regex:/^[0-9]{3}-[0-9]{4}$/'
        ]);

        return $next($request);
    }
}