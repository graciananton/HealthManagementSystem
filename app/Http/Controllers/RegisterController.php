<?php

namespace App\Http\Controllers;

use App\Services\RegisterService;

class RegisterController extends Controller
{
    public function __construct(private RegisterService $registerService)
    {
        
    }

    public function viewRegisterClasses()
    {
        
    }
}
