<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plant;
use Carbon\Carbon;

class HarvestScheduleController extends Controller
{
    // Web view
    public function index()
    {
        return view('harvest-schedule');
    }

    // API endpoint for harvest schedule data
    public function getHarvestSchedule(Request $request)
    {
        $today = Carbon::today();
        $query = Plant::query();
        $query->whereNotNull('date_ready_to_sell');

        if ($request->has('seed_type') && $request->seed_type) {
            $query->where('seed_type', $request->seed_type);
        }

        $plants = $query->orderBy('date_ready_to_sell', 'asc')->get();

        // Calculate statistics
        $upcoming = $plants->filter(function($plant) use ($today) {
            $readyDate = Carbon::parse($plant->date_ready_to_sell);
            return $readyDate->gt($today) && $readyDate->diffInDays($today) > 7;
        })->count();

        $ready = $plants->filter(function($plant) use ($today) {
            $readyDate = Carbon::parse($plant->date_ready_to_sell);
            return $readyDate->gte($today) && $readyDate->diffInDays($today) <= 7;
        })->count();

        $overdue = $plants->filter(function($plant) use ($today) {
            $readyDate = Carbon::parse($plant->date_ready_to_sell);
            return $readyDate->lt($today);
        })->count();

        $completed = $plants->filter(function($plant) {
            return $plant->status === 'Completed' || $plant->stock === 0;
        })->count();

        return response()->json([
            'success' => true,
            'harvests' => $plants,
            'statistics' => [
                'upcoming' => $upcoming,
                'ready' => $ready,
                'overdue' => $overdue,
                'completed' => $completed
            ]
        ]);
    }

    // API endpoint for upcoming harvests (legacy)
    public function getUpcomingHarvests(Request $request)
    {
        return $this->getHarvestSchedule($request);
    }
} 