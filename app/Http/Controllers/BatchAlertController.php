<?php

namespace App\Http\Controllers;

use App\Models\BatchAlert;
use Illuminate\Http\Request;

class BatchAlertController extends Controller
{
    public function poll(Request $request)
    {
        if ($request->boolean('latest')) {
            $latestId = (int) (BatchAlert::query()->max('id') ?? 0);

            return response()->json([
                'success' => true,
                'latest_id' => $latestId,
            ]);
        }

        $sinceId = (int) $request->query('since_id', 0);
        $limit = (int) $request->query('limit', 20);
        if ($limit < 1) {
            $limit = 1;
        }
        if ($limit > 50) {
            $limit = 50;
        }

        $query = BatchAlert::query();
        if ($sinceId > 0) {
            $query->where('id', '>', $sinceId);
        }

        $alerts = $query
            ->orderBy('id', 'asc')
            ->limit($limit)
            ->get(['id', 'kind', 'batch_number', 'seed_type', 'message', 'created_at']);

        return response()->json([
            'success' => true,
            'alerts' => $alerts,
        ]);
    }
}
