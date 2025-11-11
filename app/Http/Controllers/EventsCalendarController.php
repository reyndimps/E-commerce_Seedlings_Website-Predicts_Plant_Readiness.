<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Plant;
use App\Models\PlantProgress;
use App\Models\Payment;

class EventsCalendarController extends Controller
{
    public function events(Request $request)
    {
        $start = $request->query('start');
        $end = $request->query('end');
        $startDate = $start ? Carbon::parse($start)->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $end ? Carbon::parse($end)->endOfDay() : Carbon::now()->endOfMonth();

        // Plants with expected_date in range
        $plants = Plant::query()
            ->whereNotNull('expected_date')
            ->whereBetween('expected_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->select('id', 'seed_type', 'varieties', 'batch_number', 'expected_date')
            ->get();

        $plantIds = $plants->pluck('id');

        // Latest progress per plant
        $latestProgress = PlantProgress::query()
            ->whereIn('plant_id', $plantIds)
            ->select('plant_id', 'record_date', 'height')
            ->orderBy('record_date', 'desc')
            ->get()
            ->groupBy('plant_id')
            ->map(function($items){ return $items->first(); });

        $expected = $plants->map(function($p) use ($latestProgress) {
            $prog = $latestProgress->get($p->id);
            return [
                'plant_id' => $p->id,
                'batch_number' => $p->batch_number,
                'seed_type' => $p->seed_type,
                'varieties' => $p->varieties,
                'expected_date' => $p->expected_date,
                'progress' => $prog ? [
                    'record_date' => optional($prog->record_date)->toDateString(),
                    'height' => (float)$prog->height,
                ] : null
            ];
        })->values();

        // Progress entries within range
        $progressEntries = PlantProgress::query()
            ->whereBetween('record_date', [$startDate, $endDate])
            ->with(['plant:id,batch_number,seed_type,varieties'])
            ->select('plant_id', 'record_date', 'height')
            ->orderBy('record_date', 'desc')
            ->get()
            ->map(function($r){
                return [
                    'date' => optional($r->record_date)->toDateString(),
                    'batch_number' => optional($r->plant)->batch_number,
                    'seed_type' => optional($r->plant)->seed_type,
                    'varieties' => optional($r->plant)->varieties,
                    'height' => (float)$r->height,
                ];
            })->values();

        // Reservations derived from payments within range (created_at as placeholder date)
        $payments = Payment::query()
            ->with(['user'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();
        $reservations = $payments->map(function($p){
            $status = $p->status;
            $mapped = ($status === 'verified' || $status === 'claimed') ? 'confirmed' : ($status === 'rejected' ? 'cancelled' : 'pending');
            $items = is_array($p->reserved_plants) ? $p->reserved_plants : [];
            $first = $items[0] ?? null;
            $plantLabel = $first ? (($first['seed_type'] ?? 'Plant') . (isset($first['varieties']) ? ' - ' . $first['varieties'] : '')) : 'Reservation';
            $qty = array_sum(array_map(fn($i)=> (int)($i['quantity'] ?? 0), $items));
            $plantType = $first['seed_type'] ?? '';
            $plantImage = $first['image'] ?? '';
            $plantBatch = $first['batch_number'] ?? '';
            $plantVarieties = $first['varieties'] ?? '';

            // Backfill missing details from Plant record if available
            try {
                $plantId = $first['id'] ?? null;
                if ($plantId) {
                    $plant = \App\Models\Plant::find($plantId);
                    if ($plant) {
                        if (!$plantImage && $plant->image) { $plantImage = $plant->image; }
                        if (!$plantBatch && $plant->batch_number) { $plantBatch = $plant->batch_number; }
                        if (!$plantType && $plant->seed_type) { $plantType = $plant->seed_type; }
                        if (!$plantVarieties && $plant->varieties) { $plantVarieties = $plant->varieties; }
                    }
                }
            } catch (\Throwable $e) {
                // ignore backfill errors
            }
            return [
                'id' => $p->id,
                'customer_name' => optional($p->user)->name ?? 'Customer',
                'customer_phone' => optional($p->user)->phone ?? 'N/A',
                'plant_name' => $plantLabel,
                'quantity' => $qty ?: 1,
                'pickup_date' => optional($p->created_at)->toDateString(),
                'total_amount' => (string)$p->total_amount,
                'status' => $mapped,
                'reserved_at' => optional($p->created_at)->toDateString(),
                'special_instructions' => '',
                'plant_type' => $plantType,
                'plant_image' => $plantImage,
                'plant_batch' => $plantBatch,
                'plant_varieties' => $plantVarieties
            ];
        })->values();

        return response()->json([
            'success' => true,
            'events' => $expected,
            'progress' => $progressEntries,
            'reservations' => $reservations
        ]);
    }

    /**
     * Placeholder reservations feed for Events Calendar UI compatibility.
     * Returns an empty list to avoid client errors if no reservations API exists.
     */
    public function reservations(Request $request)
    {
        $start = $request->query('start');
        $end = $request->query('end');
        $startDate = $start ? Carbon::parse($start)->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $end ? Carbon::parse($end)->endOfDay() : Carbon::now()->endOfMonth();

        $payments = Payment::query()
            ->with(['user'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        $reservations = $payments->map(function($p){
            $status = $p->status;
            $mapped = ($status === 'verified' || $status === 'claimed') ? 'confirmed' : ($status === 'rejected' ? 'cancelled' : 'pending');
            $items = is_array($p->reserved_plants) ? $p->reserved_plants : [];
            $first = $items[0] ?? null;
            $plantLabel = $first ? (($first['seed_type'] ?? 'Plant') . (isset($first['varieties']) ? ' - ' . $first['varieties'] : '')) : 'Reservation';
            $qty = array_sum(array_map(fn($i)=> (int)($i['quantity'] ?? 0), $items));
            $plantType = $first['seed_type'] ?? '';
            $plantImage = $first['image'] ?? '';
            $plantBatch = $first['batch_number'] ?? '';
            $plantVarieties = $first['varieties'] ?? '';

            // Backfill missing details from Plant record if available (parity with events())
            try {
                $plantId = $first['id'] ?? null;
                if ($plantId) {
                    $plant = \App\Models\Plant::find($plantId);
                    if ($plant) {
                        if (!$plantImage && $plant->image) { $plantImage = $plant->image; }
                        if (!$plantBatch && $plant->batch_number) { $plantBatch = $plant->batch_number; }
                        if (!$plantType && $plant->seed_type) { $plantType = $plant->seed_type; }
                        if (!$plantVarieties && $plant->varieties) { $plantVarieties = $plant->varieties; }
                    }
                }
            } catch (\Throwable $e) {
                // ignore backfill errors
            }
            return [
                'id' => $p->id,
                'customer_name' => optional($p->user)->name ?? 'Customer',
                'customer_phone' => optional($p->user)->phone ?? 'N/A',
                'plant_name' => $plantLabel,
                'quantity' => $qty ?: 1,
                'pickup_date' => optional($p->created_at)->toDateString(),
                'total_amount' => (string)$p->total_amount,
                'status' => $mapped,
                'reserved_at' => optional($p->created_at)->toDateString(),
                'special_instructions' => '',
                'plant_type' => $plantType,
                'plant_image' => $plantImage,
                'plant_batch' => $plantBatch,
                'plant_varieties' => $plantVarieties
            ];
        })->values();

        return response()->json([
            'success' => true,
            'reservations' => $reservations
        ]);
    }
}


