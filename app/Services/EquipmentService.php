<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class EquipmentService
{
    public function getEquipmentIssues(): array
    {
        try {
            //return DB::select('SELECT * FROM "Equipment"');
            $results = DB::select('SELECT 
                                  "Equipment"."EquipmentId", 
                                  "Equipment"."RoomId", 
                                  "Equipment"."Name", 
                                  "Equipment"."Category", 
                                  "Issues"."IssueId", 
                                  "Issues"."ProfileId", 
                                  "Issues"."Issue", 
                                  "Issues"."Status"  
                                   FROM "Equipment" 
                                   INNER JOIN "Issues" 
                                   ON "Equipment"."EquipmentId" = "Issues"."EquipmentId"');
            return $results;
        } catch (Throwable $e) {
            dd($e->getMessage());
            //abort(500, 'Internal Server Error');
        }
    }

    public function getEquipmentIssue(int $issueId)
    {
        return DB::select(
            'SELECT "Issues"."IssueId", "Issues"."EquipmentId", "Issues"."Issue",
                    "Issues"."Status", "Equipment"."Name", "Equipment"."Category",
                    "Equipment"."RoomId"
             FROM "Issues"
             INNER JOIN "Equipment" ON "Equipment"."EquipmentId" = "Issues"."EquipmentId"
             WHERE "Issues"."IssueId" = ?',
            [$issueId]
        );
    }

    public function viewEquipmentIssue(?int $issueId = null)
    {
        if ($issueId === null) {
            $equipment = DB::select(
                'SELECT "EquipmentId", "Name" FROM "Equipment" ORDER BY "Name"'
            );

            return view('app', [
                'req' => 'equipmentIssue',
                'equipmentIssue' => null,
                'equipment' => $equipment,
            ]);
        }

        $equipmentIssue = $this->getEquipmentIssue($issueId);

        if (count($equipmentIssue) !== 1) {
            return redirect()->route('equipmentIssue.create')->with('error', 'Equipment issue not found or invalid');
        }

        $equipmentIssue = $equipmentIssue[0];

        return view('app', ['req' => 'equipmentIssue', 'equipmentIssue' => $equipmentIssue]);
    }

    public function createEquipmentIssue(Request $request)
    {
        try {
            $result = DB::insert(
                'INSERT INTO "Issues" ("ProfileId", "EquipmentId", "Issue", "Status") VALUES (?, ?, ?, ?)',
                [
                    $request->session()->get('profileId'),
                    $request->input('equipmentId'),
                    $request->input('issue'),
                    $request->input('status'),
                ]
            );

            if ($result == 1) {
                return redirect()->route('equipmentIssue.create')->with('message', 'Equipment issue added successfully.')->withInput();
            }

            return redirect()->back()->with('error', 'Equipment issue was not added.')->withInput();
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function updateEquipmentIssue(Request $request, int $issueId)
    {
        try {
            $result = $this->getEquipmentIssue($issueId);

            if (count($result) != 1) {
                return redirect()->back()->with('error', 'Equipment issue not found.')->withInput();
            }

            $result = DB::update(
                'UPDATE "Issues" SET "EquipmentId" = ?, "Issue" = ?, "Status" = ? WHERE "IssueId" = ?',
                [$request->input('equipmentId'), $request->input('issue'), $request->input('status'), $issueId]
            );

            if ($result == 1) {
                return redirect()->route('equipmentIssue', $issueId)->with('message', 'Equipment issue updated successfully.')->withInput();
            }

            return redirect()->back()->with('error', 'Equipment issue was not updated.')->withInput();
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

}
