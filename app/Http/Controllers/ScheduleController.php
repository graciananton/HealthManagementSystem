<?php

namespace App\Http\Controllers;

use App\Services\ScheduleService;

class ScheduleController extends Controller
{
    public function __construct(private ScheduleService $scheduleService)
    {
    }

    public function viewSchedule($profileId)
    {
        return view('app', [
            'req' => 'schedule',
            'schedule' => $this->scheduleService->getSchedule($profileId), 
        ]);
    }
    public function viewLookup($profileId, $name){
        return view('app', [
            'req' => 'lookup',
            'members' => $this->scheduleService->getMembers($profileId, $name), // profileId is the trainer Id
        ]);
    }
}