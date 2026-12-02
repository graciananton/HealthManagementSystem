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
}