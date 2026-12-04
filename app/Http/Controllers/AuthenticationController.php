<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Services\AuthenticationService;

class AuthenticationController extends Controller
{   
    private AuthenticationService $AuthenticationService;
    public function __construct(AuthenticationService $AuthenticationService){
        $this->AuthenticationService = $AuthenticationService;
    }
    public function logout(){
        return $this->AuthenticationService->logout();
    }
    public function saveUser(Request $request){
        $result = $this->AuthenticationService->saveUser($request);

        if ($result instanceof RedirectResponse) {
            return $result;
        }
        
        if($result){
            return redirect()->route('login')
            ->with('message', 'Thanks for signing up, you can log in now.');
        }
        // redirect to another page
    }
    public function checkUser(Request $request){
        $result = $this->AuthenticationService->checkUser($request);

        if ($result instanceof RedirectResponse) {
            return $result;
        }

        $profile = DB::selectOne(
            'SELECT "ProfileId", "Password", "Role" FROM "Profile" WHERE "EmailAddress" = ?',
            [$request->input('emailAddress')]
        );

        if (
            $profile === null
            || !is_string($profile->Password)
            || !Hash::check($request->input('password'), $profile->Password)
        ) {
            return redirect()->route('login')
                ->with('error', 'Invalid email address or password.');
        }

        $request->session()->regenerate();
        $request->session()->put([
            'profileId' => $profile->ProfileId,
            'role' => $profile->Role,
        ]);

        if ($profile->Role === 'member') {
            return redirect()->route('profile');
        }
        if ($profile->Role === 'trainer') {
            return redirect()->route('schedule');
        }
        if ($profile->Role === 'administrator') {
            return redirect()->route('classes');
        }  

        return redirect()->route('login')
            ->with('error', 'This account has an unsupported role.');
    }
}
