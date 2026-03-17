<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Http\Requests\StoreLeadNoteRequest;

class LeadNoteController extends Controller
{
    public function store(StoreLeadNoteRequest $request, Lead $lead)
    {
        $note = $lead->notes()->create([
            'note' => $request->note,
            'user_id' => 1 
        ]);

        return response()->json([
            'data' => $note
        ], 201);
    }
}