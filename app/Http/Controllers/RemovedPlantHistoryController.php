<?php

namespace App\Http\Controllers;

use App\Models\RemovedPlantHistory;
use Illuminate\Http\Request;

class RemovedPlantHistoryController extends Controller
{
    /**
     * Get all removed plants history
     */
    public function index()
    {
        $history = RemovedPlantHistory::orderBy('removed_date', 'desc')
            ->get()
            ->map(function($item) {
                return [
                    'date' => $item->removed_date->format('Y-m-d'),
                    'batch' => $item->batch_number,
                    'plantType' => $item->plant_type,
                    'quantity' => $item->quantity,
                    'stage' => $item->stage ?? 'Unknown'
                ];
            });
            
        return response()->json($history);
    }
    
    /**
     * Store a new removal record
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_number' => 'required|string',
            'plant_type' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'stage' => 'nullable|string',
            'removed_date' => 'required|date'
        ]);
        
        $history = RemovedPlantHistory::create($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Removal recorded successfully',
            'data' => $history
        ]);
    }
}










