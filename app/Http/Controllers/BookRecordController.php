<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Plant;

class BookRecordController extends Controller
{
    /**
     * Display the plants record logs page
     */
    public function index()
    {
        return view('book-record');
    }

    /**
     * Store a new monitoring record
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plant_id' => 'required|exists:plants,id',
            'record_date' => 'required|date',
            'height' => 'nullable|numeric|min:0',
            'leaf_count' => 'nullable|integer|min:0',
            'temperature' => 'nullable|numeric|min:0|max:50',
            'humidity' => 'nullable|integer|min:0|max:100',
            'soil_moisture' => 'nullable|integer|min:0|max:100',
            'growth_stage' => 'nullable|string',
            'care_activities' => 'nullable|array',
            'notes' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // For now, we'll store in a JSON file or database table
        // This could be enhanced to use a proper MonitoringRecord model
        $record = [
            'id' => time() . rand(1000, 9999),
            'plant_id' => $request->plant_id,
            'record_date' => $request->record_date,
            'height' => $request->height,
            'leaf_count' => $request->leaf_count,
            'temperature' => $request->temperature,
            'humidity' => $request->humidity,
            'soil_moisture' => $request->soil_moisture,
            'growth_stage' => $request->growth_stage,
            'care_activities' => $request->care_activities ?? [],
            'notes' => $request->notes,
            'created_at' => now()->toISOString(),
            'updated_at' => now()->toISOString()
        ];

        // Store in storage/app/monitoring_records.json
        $records = $this->getRecords();
        array_unshift($records, $record);
        $this->saveRecords($records);

        return response()->json([
            'success' => true,
            'record' => $record,
            'message' => 'Monitoring record saved successfully'
        ]);
    }

    /**
     * Get all monitoring records
     */
    public function getRecords()
    {
        $filePath = storage_path('app/monitoring_records.json');
        
        if (!file_exists($filePath)) {
            return [];
        }

        $content = file_get_contents($filePath);
        return json_decode($content, true) ?? [];
    }

    /**
     * Save monitoring records to file
     */
    private function saveRecords($records)
    {
        $filePath = storage_path('app/monitoring_records.json');
        file_put_contents($filePath, json_encode($records, JSON_PRETTY_PRINT));
    }

    /**
     * Get monitoring records API endpoint
     */
    public function apiGetRecords(Request $request)
    {
        $records = $this->getRecords();

        // Apply filters if provided
        if ($request->has('plant_id') && $request->plant_id) {
            $records = array_filter($records, function($record) use ($request) {
                return $record['plant_id'] == $request->plant_id;
            });
        }



        if ($request->has('date_from') && $request->date_from) {
            $records = array_filter($records, function($record) use ($request) {
                return $record['record_date'] >= $request->date_from;
            });
        }

        if ($request->has('date_to') && $request->date_to) {
            $records = array_filter($records, function($record) use ($request) {
                return $record['record_date'] <= $request->date_to;
            });
        }

        // Limit records if requested
        if ($request->has('limit')) {
            $records = array_slice($records, 0, (int)$request->limit);
        }

        return response()->json([
            'success' => true,
            'records' => array_values($records),
            'total' => count($records)
        ]);
    }

    /**
     * Get monitoring statistics
     */
    public function getStatistics()
    {
        $records = $this->getRecords();
        $today = date('Y-m-d');

        $stats = [
            'total_monitored' => count($records),
            'records_today' => count(array_filter($records, function($record) use ($today) {
                return $record['record_date'] === $today;
            })),
            'growth_trends' => []
        ];

        // Growth trends (average height by date)
        $heightByDate = [];
        foreach ($records as $record) {
            if ($record['height'] > 0) {
                $date = $record['record_date'];
                if (!isset($heightByDate[$date])) {
                    $heightByDate[$date] = [];
                }
                $heightByDate[$date][] = $record['height'];
            }
        }

        foreach ($heightByDate as $date => $heights) {
            $stats['growth_trends'][] = [
                'date' => $date,
                'average_height' => array_sum($heights) / count($heights)
            ];
        }

        // Sort by date
        usort($stats['growth_trends'], function($a, $b) {
            return strcmp($a['date'], $b['date']);
        });

        return response()->json([
            'success' => true,
            'statistics' => $stats
        ]);
    }

    /**
     * Update a monitoring record
     */
    public function update(Request $request, $id)
    {
        $records = $this->getRecords();
        $recordIndex = null;

        foreach ($records as $index => $record) {
            if ($record['id'] == $id) {
                $recordIndex = $index;
                break;
            }
        }

        if ($recordIndex === null) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'plant_id' => 'required|exists:plants,id',
            'record_date' => 'required|date',
            'height' => 'nullable|numeric|min:0',
            'leaf_count' => 'nullable|integer|min:0',
            'temperature' => 'nullable|numeric|min:0|max:50',
            'humidity' => 'nullable|integer|min:0|max:100',
            'soil_moisture' => 'nullable|integer|min:0|max:100',
            'growth_stage' => 'nullable|string',
            'care_activities' => 'nullable|array',
            'notes' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Update the record
        $records[$recordIndex] = array_merge($records[$recordIndex], [
            'plant_id' => $request->plant_id,
            'record_date' => $request->record_date,
            'height' => $request->height,
            'leaf_count' => $request->leaf_count,
            'temperature' => $request->temperature,
            'humidity' => $request->humidity,
            'soil_moisture' => $request->soil_moisture,
            'growth_stage' => $request->growth_stage,
            'care_activities' => $request->care_activities ?? [],
            'notes' => $request->notes,
            'updated_at' => now()->toISOString()
        ]);

        $this->saveRecords($records);

        return response()->json([
            'success' => true,
            'record' => $records[$recordIndex],
            'message' => 'Record updated successfully'
        ]);
    }

    /**
     * Delete a monitoring record
     */
    public function destroy($id)
    {
        $records = $this->getRecords();
        $recordIndex = null;

        foreach ($records as $index => $record) {
            if ($record['id'] == $id) {
                $recordIndex = $index;
                break;
            }
        }

        if ($recordIndex === null) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 404);
        }

        array_splice($records, $recordIndex, 1);
        $this->saveRecords($records);

        return response()->json([
            'success' => true,
            'message' => 'Record deleted successfully'
        ]);
    }

    /**
     * Export monitoring records as CSV
     */
    public function export(Request $request)
    {
        $records = $this->getRecords();

        // Apply filters if provided
        if ($request->has('plant_id') && $request->plant_id) {
            $records = array_filter($records, function($record) use ($request) {
                return $record['plant_id'] == $request->plant_id;
            });
        }

        if ($request->has('date_from') && $request->date_from) {
            $records = array_filter($records, function($record) use ($request) {
                return $record['record_date'] >= $request->date_from;
            });
        }

        if ($request->has('date_to') && $request->date_to) {
            $records = array_filter($records, function($record) use ($request) {
                return $record['record_date'] <= $request->date_to;
            });
        }

        // Create CSV content
        $headers = [
            'ID', 'Plant ID', 'Record Date', 'Height (cm)', 'Leaf Count',
            'Temperature (°C)', 'Humidity (%)', 'Soil Moisture (%)',
            'Growth Stage', 'Care Activities', 'Notes', 'Created At'
        ];

        $csvContent = implode(',', $headers) . "\n";

        foreach ($records as $record) {
            $careActivities = '';
            if (!empty($record['care_activities'])) {
                $activities = [];
                foreach ($record['care_activities'] as $activity => $done) {
                    if ($done) $activities[] = $activity;
                }
                $careActivities = implode('; ', $activities);
            }

            $row = [
                $record['id'],
                $record['plant_id'],
                $record['record_date'],
                $record['height'] ?? '',
                $record['leaf_count'] ?? '',
                $record['temperature'] ?? '',
                $record['humidity'] ?? '',
                $record['soil_moisture'] ?? '',
                $record['growth_stage'] ?? '',
                '"' . str_replace('"', '""', $careActivities) . '"',
                '"' . str_replace('"', '""', $record['notes'] ?? '') . '"',
                $record['created_at']
            ];

            $csvContent .= implode(',', $row) . "\n";
        }

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="plant_monitoring_records_' . date('Y-m-d') . '.csv"');
    }
} 