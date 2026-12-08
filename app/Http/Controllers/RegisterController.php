<?php

namespace App\Http\Controllers;

use App\Services\RegisterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{   
    private RegisterService $RegisterService;
    public function __construct(RegisterService $RegisterService)
    {
        $this->RegisterService = $RegisterService;
    }   

    public function viewClasses()
    {
        $classes = $this->RegisterService->getClasses();
        
        return view('app', ['req' => 'classes', 'classes' => $classes]);
    }

    public function viewBookings()
    {
        $bookings = $this->RegisterService->getBookings();

        return view("app", ['req' => 'bookings', 'bookings' => $bookings]);
    }

    public function viewRegisterClass($request)
    {
        $classId = $request->route('classId');

        if($classId == null){
            $class = [];
        }
        else{
            $class = $this->RegisterService->getClass($classId);
        }

        $rooms = $this->RegisterService->getRooms();
        $trainers = $this->RegisterService->getTrainers();

        return view('app', ['req' => 'class', 'rooms' => $rooms, 'trainers' => $trainers, 'class' => $class]);
    }

    public function createClass(Request $request): RedirectResponse
    {
        return $this->RegisterService->createClass($request);
    }
    public function deleteClass(string $classId): RedirectResponse{
        return $this->RegisterService->deleteClass($classId);
    }

    public function registerBooking(Request $request): RedirectResponse
    {
        return $this->RegisterService->registerBooking($request);
    }
    public function deleteBooking(Request $request): RedirectResponse
    {
        return $this->RegisterService->deleteBooking($request);
    }

}
