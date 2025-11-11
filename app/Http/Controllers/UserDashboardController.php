<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plant;

class UserDashboardController extends Controller
{

    public function getPlants(Request $request)
    {
        $plants = Plant::orderBy('created_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'plants' => $plants
        ]);
    }
} 