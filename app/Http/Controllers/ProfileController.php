<?php

namespace App\Http\Controllers;

use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function __construct(private ProfileService $profileService)
    {
    }

    public function view(int|string $profileId)
    {
        $profile = $this->profileService->getProfile($profileId);
        abort_if($profile === null, 404);
        return view('app', [
            'req' => 'profile',
            'profile' => $profile,
            'healthMetrics' => $this->profileService->getHealthMetrics($profileId),
            'fitnessGoals' => $this->profileService->getFitnessGoals($profileId),
        ]);
    }
}
