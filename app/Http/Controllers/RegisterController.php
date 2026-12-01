<?php

namespace App\Http\Controllers;

use App\Services\RegisterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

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

        return view("app", ['req' => 'classes', 'classes' => $classes]);
    }

    public function registerClass(Request $request): RedirectResponse
    {
        return $this->RegisterService->registerClass($request);
    }
    public function deleteClass(Request $request): RedirectResponse
    {
        return $this->RegisterService->deleteClass($request);
    }

}
