<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ScheduleController;
use App\Http\Middleware\ValidateSignup;
use App\Http\Middleware\ValidateLogin;
use App\Http\Middleware\ValidateProfileHealthMetrics;
use App\Http\Middleware\ValidateProfileInfo;
use App\Http\Middleware\ValidateProfileFitnessGoals;
use App\Http\Middleware\ValidateClass;
use App\Http\Middleware\ValidateEquipmentIssue;
use App\Http\Middleware\ValidateBilling;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\BillingController;
use App\Services\AuthenticationService;
use Illuminate\Http\Request;


// you cannot only put the dependency injection in the group() function

Route::get('/', function(Request $request){
    return (string) $request->route()->getName() . "Hello World";
});
Route::get('/logout', function(Request $request, AuthenticationController $AuthenticationController) {
    return $AuthenticationController->logout();
});

Route::get('/signup', function(Request $request) {
    return view('app', [
        'req'=>'signup', 
        'request' => $request,
    ]);
});

Route::post('/signup', function(Request $request, AuthenticationController $AuthenticationController) {
    return $AuthenticationController->saveUser($request);
})->middleware(ValidateSignup::class);

Route::get('/trainer', function (Request $request) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return view('app', ['req' => 'trainerRegistration']);
});

Route::post('/trainer', function (Request $request, AuthenticationController $AuthenticationController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $AuthenticationController->saveTrainer($request);
})->middleware(ValidateSignup::class);

Route::get('/login', function(Request $request) {
    return view('app', [
        'req' => 'login',
        'request' => $request,
    ]);
})->name('login');

Route::post('/login', function(Request $request, AuthenticationController $AuthenticationController) {
    return $AuthenticationController->checkUser($request);
})->middleware(ValidateLogin::class);

Route::get('/dashboard', function(Request $request, DashboardController $DashboardController){
    return $DashboardController->viewDashboard();
});

Route::get('/bookings', function (Request $request, RegisterController $RegisterController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if($request->session()->get('role') != "member"){
        abort(403); 
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $RegisterController->viewBookings();
})->name('bookings');

Route::put('/booking', function (Request $request, RegisterController $RegisterController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if($request->session()->get('role') != "member"){
        abort(403);
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $RegisterController->registerBooking($request);
});

Route::delete('/booking', function (Request $request, RegisterController $RegisterController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if($request->session()->get('role') != "member"){
        abort(403);
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $RegisterController->deleteBooking($request);
})->name('bookings.destroy');

Route::get('/classes', function (Request $request, RegisterController $RegisterController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if($request->session()->get('role') != "administrator"){
        abort(403); 
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $RegisterController->viewClasses();
})->name('classes');

Route::get('/class', function (Request $request, RegisterController $RegisterController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $RegisterController->viewRegisterClass($request);
})->name('classes');

Route::get('/class/{classId}', function (Request $request, RegisterController $RegisterController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $RegisterController->viewRegisterClass($request);
})->name('class');

Route::put('/class', function (Request $request, RegisterController $RegisterController) {
    
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }
    return $RegisterController->createClass($request);
})->name('class')->middleware(ValidateClass::class);

Route::put('/class/{classId}', function (Request $request, RegisterController $RegisterController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $RegisterController->createClass($request);
})->name('class.classId')->middleware(ValidateClass::class);

Route::delete('/class/{classId}', function (Request $request, RegisterController $RegisterController) {
    $classId = $request->route('classId');
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $RegisterController->deleteClass($classId);
})->name('class.destroy');


Route::get('/profile', function (Request $request, ProfileController $ProfileController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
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

Route::get('/subscriptions', function (Request $request, SubscriptionController $SubscriptionController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if($request->session()->get('role') != "member"){
        abort(403); 
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $SubscriptionController->viewSubscriptions();
})->name('subscriptions');

Route::put('/subscriptions', function (Request $request, SubscriptionController $SubscriptionController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if($request->session()->get('role') != "member"){
        abort(403);
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $SubscriptionController->storeSubscription($request);
});

Route::delete('/subscriptions', function (Request $request, SubscriptionController $SubscriptionController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if($request->session()->get('role') != "member"){
        abort(403);
    }

    $profileId = $request->session()->get('profileId');
    if (!$profileId) {
        return redirect('/login');
    }

    return $SubscriptionController->deleteSubscription($request);
});


Route::get('/equipmentIssues', function (Request $request, EquipmentController $EquipmentController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $EquipmentController->viewEquipmentIssues();
})->name('equipmentIssues');

Route::get('/billings', function (Request $request, BillingController $BillingController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $BillingController->viewBillings();
})->name('billings');

Route::post('/billing/generation', function (Request $request, BillingController $BillingController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $BillingController->generateBillings();
})->name('billing.generation');

Route::get('/billings/{billingId}', function (Request $request, BillingController $BillingController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $BillingController->viewBilling($request->route('billingId'));
})->name('billings.show');

Route::put('/billings/{billingId}', function (Request $request, BillingController $BillingController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $BillingController->updateBilling($request, $request->route('billingId'));
})->name('billings.update')->middleware(ValidateBilling::class);

Route::get('/equipmentIssue', function (Request $request, EquipmentController $EquipmentController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $EquipmentController->viewEquipmentIssue();
})->name('equipmentIssue.create');

Route::post('/equipmentIssue', function (Request $request, EquipmentController $EquipmentController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $EquipmentController->createEquipmentIssue($request);
})->name('equipmentIssue.store')->middleware(ValidateEquipmentIssue::class);

Route::get('/equipmentIssues/{issueId}', function (Request $request, EquipmentController $EquipmentController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $EquipmentController->viewEquipmentIssue($request->route('issueId'));
})->name('equipmentIssue');

Route::put('/equipmentIssues/{issueId}', function (Request $request, EquipmentController $EquipmentController) {
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if ($request->session()->get('role') !== 'administrator') {
        abort(403);
    }

    if (!$request->session()->get('profileId')) {
        return redirect('/login');
    }

    return $EquipmentController->updateEquipmentIssue($request, $request->route('issueId'));
})->name('equipmentIssue.update')->middleware(ValidateEquipmentIssue::class);

Route::get("/profile_info", function(Request $request, ProfileController $ProfileController){
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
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
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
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
})->middleware(ValidateProfileInfo::class);

Route::post('/profile_health_metrics', function(Request $request, ProfileController $ProfileController){
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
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
})->middleware(ValidateProfileHealthMetrics::class);

Route::post('/profile_fitness_goals', function(Request $request, ProfileController $ProfileController){
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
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
})->middleware(ValidateProfileFitnessGoals::class);

Route::get("/schedule", function(Request $request, ScheduleController $ScheduleController){
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if($request->session()->get('role') != "trainer"){
        abort(403);
    }

    $profileId = $request->session()->get('profileId');

    if(!$profileId){
        return redirect('/login');
    }

    return $ScheduleController->viewSchedule($profileId);
})->name("schedule");

Route::get("/lookup", function(Request $request, ScheduleController $ScheduleController){
    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if($request->session()->get('role') != "trainer"){
        abort(403);
    }

    $profileId = $request->session()->get('profileId');

    if(!$profileId){
        return redirect('/login');
    }

    return $ScheduleController->viewLookup($profileId, '');
})->name("schedule");
// access name variable
Route::get("/lookup/{name}", function(Request $request, ScheduleController $ScheduleController, string $name){

    if (!$request->session()->has('role') || !$request->session()->has('profileId')) {
        return redirect('/login');
    }

    if($request->session()->get('role') != "trainer"){
        abort(403);
    }
    
    session()->put('name', $name);

    $profileId = $request->session()->get('profileId');

    if(!$profileId){
        return redirect('/login');
    }

    return $ScheduleController->viewLookup($profileId, $name);
})->name("schedule");


Route::fallback(function () {
    abort(500, 'Page not found');
});