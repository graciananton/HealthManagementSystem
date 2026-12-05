<?php

namespace App\Http\Controllers;

use App\Services\EquipmentService;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    private EquipmentService $equipmentService;

    public function __construct(EquipmentService $equipmentService)
    {
        $this->equipmentService = $equipmentService;
    }

    public function viewEquipmentIssues()
    {
        $equipmentIssues = $this->equipmentService->getEquipmentIssues();

        return view('app', ['req' => 'equipments', 'equipmentIssues' => $equipmentIssues]);
    }

    public function viewEquipmentIssue(?int $issueId = null)
    {
        return $this->equipmentService->viewEquipmentIssue($issueId);
    }

    public function createEquipmentIssue(Request $request)
    {
        return $this->equipmentService->createEquipmentIssue($request);
    }

    public function updateEquipmentIssue(Request $request, int $issueId)
    {
        return $this->equipmentService->updateEquipmentIssue($request, $issueId);
    }
}
