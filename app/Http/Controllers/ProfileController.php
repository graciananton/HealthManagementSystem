<?php

namespace App\Http\Controllers;

use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    private ProfileService $profileService;
    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }
    public function viewProfile(int $profileId)
    {
        $profile = $this->profileService->getProfile($profileId);
        abort_if($profile === null, 404);
        return view('app', [
            'req' => 'profile',
            'profile' => $profile,
            'healthMetrics' => $this->profileService->getHealthMetrics($profileId),
            'fitnessGoals' => $this->profileService->getFitnessGoals($profileId),
            'upcomingBookings' => $this->profileService->getUpcomingBookings($profileId),
        ]);
    }
    public function viewProfileInfo(int $profileId){
        $profile = $this->profileService->getProfile($profileId);
        abort_if($profile === null, 404);

        return view('app', [
            'req' => 'profileInfo',
            'profile' => $profile,
        ]);
    }
    public function storeProfileInfo(Request $request){
        $result = $this->profileService->storeProfileInfo($request);

        if($result instanceof RedirectResponse){
            return $result;
        }

        return redirect()->back()->with('error', "Not Updated")->withInput();
    }   
    public function storeProfileHealthMetrics(Request $request){
        $result = $this->profileService->storeProfileHealthMetrics($request);

        if($result instanceof RedirectResponse){
            return $result;
        }

        if (!$result) {
            return redirect()->back()->with('error', 'Unable to add health metric.');
        }

        return redirect()->back()->with('message', 'Health metric added.')->with('page', 'healthMetrics')->withInput();
    }

    public function storeProfileFitnessGoals(Request $request){
        $result = $this->profileService->storeProfileFitnessGoals($request);

        if($result instanceof RedirectResponse){
            return $result;
        }

        if (!$result) {
            return redirect()->back()->with('error', 'Unable to add fitness goal.');
        }

        return redirect()->back()->with('message', 'Fitness Goal added.')->with('page', 'fitnessGoals')->withInput();

    }

}
