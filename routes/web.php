<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\ValidateInput;
use App\Http\Middleware\ValidateSignup;
use App\Http\Middleware\ValidateLogin;
use App\Services\AuthenticationService;
use Illuminate\Http\Request;

// you cannot only put the dependency injection in the group() function
Route::get('/', function(AuthenticationService $AuthenticationService){
    return $AuthenticationService->hashPasswords();
});

Route::get('/signup', function(Request $request) {
    return view('app', [
        'req'=>'signup', 
        'request' => $request,
    ]);
})->middleware(ValidateInput::class)->name('signup');

Route::post('/signup', function(Request $request, AuthenticationController $AuthenticationController) {
    return $AuthenticationController->saveUser($request);
})->middleware(ValidateSignup::class);

Route::get('/login', function(Request $request) {
    return view('app', [
        'req' => 'login',
        'request' => $request,
    ]);
})->middleware(ValidateInput::class)->name('login');

Route::post('/login', function(Request $request, AuthenticationController $AuthenticationController) {
    return $AuthenticationController->checkUser($request);
})->middleware(ValidateLogin::class);


Route::get('/profile', function (Request $request, ProfileController $ProfileController) {
    if(!$request->session()->has('role')){
        return redirect('/login');
    }

    if($request->session()->get('role') != "member"){
        abort(403); 
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $ProfileController->viewProfile($profileId);

})->name('profile');

Route::get("/profile_info", function(Request $request, ProfileController $ProfileController){
    if(!$request->session()->has('role')){
        return redirect('/login');
    }

    if($request->session()->get('role') != "member"){
        abort(403); 
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $ProfileController->viewProfileInfo($profileId);
});

Route::post("/profile_info", function(Request $request, ProfileController $ProfileController){
    if(!$request->session()->has('role')){
        return redirect('/login');
    }

    if($request->session()->get('role') != "member"){
        abort(403); 
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $ProfileController->storeProfileInfo($request);
});

Route::post('/profile_health_metrics', function(Request $request, ProfileController $ProfileController){
    if(!$request->session()->has('role')){
        return redirect('/login');
    }

    if($request->session()->get('role') != "member"){
        abort(403); 
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $ProfileController->storeProfileHealthMetrics($request);
});

Route::post('/profile_fitness_goals', function(Request $request, ProfileController $ProfileController){
    if(!$request->session()->has('role')){
        return redirect('/login');
    }

    if($request->session()->get('role') != "member"){
        abort(403); 
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $ProfileController->storeProfileFitnessGoals($request);
});

