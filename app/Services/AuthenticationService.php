<?php

namespace App\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;

class AuthenticationService
{
    public function hashPasswords(){
        $plainPasswords = ["SammZV8MmpS&^RRz", "7%RQIaH%o&luICqC", "8y!C=WMA7viO1K)w", "4ALaHJrPX&JjH#UG", "DqA@8hYMzP01wNiN"];
        $hashedPasswords = [];

        for($i = 0; $i < 5; $i++){
            $hashedPasswords[$i] = Hash::make($plainPasswords[$i]);
        }

        echo "<pre>";
        print_r($hashedPasswords);
        echo "</pre>";
    }
   
    public function saveUser(Request $request){
        return $this->createProfile($request, 'member');
    }

    public function saveTrainer(Request $request){
        return $this->createProfile($request, 'trainer');
    }

    private function createProfile(Request $request, string $role){
        try{
            $result = DB::select(
                'SELECT * FROM `Profile` WHERE `EmailAddress` = ?',
                [$request->input('emailAddress')]
            );

            if (count($result) >= 1) {
                return redirect()->back()
                ->with('error', 'An account with this email address already exists.')
                ->withInput($request->except('password'));
            }

            $result = DB::insert(
                    'INSERT INTO `Profile` 
                    (`EmailAddress`, `FirstName`, `LastName`, `DateOfBirth`, `Gender`, `AreaCode`, `LocalNumber`, `Role`, `Password`)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $request->input('emailAddress'),
                        $request->input('firstName'),
                        $request->input('lastName'),
                        $request->input('dateOfBirth'),
                        $request->input('gender'),
                        $request->input('areaCode'),
                        $request->input('localNumber'),
                        $role,
                        $this->hashPassword($request->input('password')),
                    ]
            );

            return true;
        }
        catch(QueryException $e){
            return redirect()->back()->withErrors([
                'error' => 'Unable to create profile.'
            ])->withInput($request->except('password'));
        }
    }
    public function checkUser(Request $request){
        $result = DB::select(
            'SELECT * FROM `Profile` WHERE `EmailAddress` = ?',
            [$request->input('emailAddress')]
        );

        if(count($result) == 1){
            $result = $result[0];
            if(Hash::check($request->input('password'), $result->Password)){
                $this->addToSession('role', $result->Role);
            }
            else{
                return redirect()->back()->with('error', 'Invalid password.');
            }
        }
        else{
            return redirect()->back()->with('error', 'Invalid email address.');
        }

        return $result;
    }
    public function logout(){
        $result = DB::select(
            'SELECT * FROM `Profile` WHERE `ProfileId` = ?',
            [session()->get('profileId')]
        );

        if(count($result) == 1){
            session()->flush(); // removes all variables from the session
            session()->invalidate(); // kills the session id
            return redirect()->route('login')->with('message', 'Successfully logged out');
        }
        else{
            return redirect()->back()->with('error', 'User does not exist or not logged in');
        }
    }
    private function addToSession($key, $value){
        session()->put($key, $value);
    }
    private function hashPassword(string $password)
    {
        return Hash::make($password);
    }

}

