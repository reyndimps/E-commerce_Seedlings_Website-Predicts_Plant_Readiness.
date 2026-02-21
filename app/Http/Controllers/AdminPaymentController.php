<?php

namespace App\Http\Controllers;

use App\Models\BatchAlert;
use App\Models\Payment;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AdminPaymentController extends Controller
{
    /**
     * Get all payments for admin view (no user filtering)
     */
    public function index(Request $request)
    {
        try {
            \Log::info('AdminPaymentController index called', [
                'authenticated' => auth()->check(),
                'user_id' => auth()->id(),
                'user_role' => auth()->user() ? auth()->user()->role : null,
                'request_url' => $request->url(),
                'request_method' => $request->method(),
                'session_id' => session()->getId(),
                'headers' => $request->headers->all()
            ]);
            
            // Get all payments for admin view
            $query = Payment::with(['user', 'verifier'])->orderBy('created_at', 'desc');
            \Log::info('Admin access - showing all payments');

            $payments = $query->get();
            \Log::info('Payments found', ['count' => $payments->count()]);

            // Ensure reserved_plants is properly formatted as array and add receipt image URLs
            $payments->each(function ($payment) {
                if (is_string($payment->reserved_plants)) {
                    $payment->reserved_plants = json_decode($payment->reserved_plants, true) ?: [];
                } elseif (is_null($payment->reserved_plants)) {
                    $payment->reserved_plants = [];
                }
                
                // Generate proper receipt image URL
                if ($payment->receipt_image_path) {
                    $payment->receipt_image_url = $this->getReceiptImageUrl($payment->receipt_image_path);
                }
            });

            \Log::info('Returning payments data', [
                'success' => true,
                'count' => $payments->count(),
                'first_payment_id' => $payments->first() ? $payments->first()->id : null
            ]);

            return response()->json([
                'success' => true,
                'data' => $payments
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching payments:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch payments: ' . $e->getMessage()
            ], 500);
        }
    }

    public function complete(Request $request, $id)
    {
        try {
            $payment = Payment::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'picked_up' => 'required|boolean',
                'remaining_balance_paid' => 'required|boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            if ($payment->status !== 'verified') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only verified payments can be completed'
                ], 422);
            }

            $pickedUp = (bool) $request->boolean('picked_up');
            $remainingPaid = (bool) $request->boolean('remaining_balance_paid');

            if (!$pickedUp || !$remainingPaid) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pickup and remaining balance payment must be confirmed'
                ], 422);
            }

            // Move stock deduction + space alert creation here so it triggers on pickup/claim (not on verification)
            $this->deductStockFromReservedPlants($payment);
            $this->createSpaceAlertsForVerifiedPayment($payment);

            $now = now();

            if (!$payment->picked_up_at) {
                $payment->picked_up_at = $now;
            }
            if (!$payment->remaining_balance_paid_at) {
                $payment->remaining_balance_paid_at = $now;
            }
            if (!$payment->completed_at) {
                $payment->completed_at = $now;
            }
            if (!$payment->completed_by) {
                $payment->completed_by = auth()->id();
            }

            // Mark as claimed once picked up and remaining balance is paid
            $payment->status = 'claimed';

            $payment->remaining_balance = 0;
            $payment->save();

            return response()->json([
                'success' => true,
                'message' => 'Reservation marked as picked up and fully paid',
                'data' => $payment
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to complete payment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get payment details by ID for admin
     */
    public function show($id)
    {
        try {
            $payment = Payment::with(['user', 'verifier'])->findOrFail($id);
            
            // Generate proper receipt image URL
            if ($payment->receipt_image_path) {
                $payment->receipt_image_url = $this->getReceiptImageUrl($payment->receipt_image_path);
            }
            
            return response()->json([
                'success' => true,
                'data' => $payment
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found'
            ], 404);
        }
    }

    /**
     * Generate proper receipt image URL
     */
    private function getReceiptImageUrl($imagePath)
    {
        // Handle different path formats
        if (empty($imagePath)) {
            return null;
        }

        // If it's already a full URL, return as is
        if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://')) {
            return $imagePath;
        }

        // Normalize common prefixes that can appear when moving between environments
        $normalized = $imagePath;
        $normalized = ltrim($normalized, '/');
        $normalized = str_replace(['\\'], '/', $normalized);
        // Strip storage/app/public and public prefixes
        $normalized = preg_replace('#^(storage/app/public/|app/public/|public/)#', '', $normalized);

        // If it points to receipts but without folder, ensure receipts/ prefix
        if (!str_starts_with($normalized, 'receipts/')) {
            // When file name only was stored
            if (preg_match('/^receipt_.*\.(jpg|jpeg|png|webp)$/i', basename($normalized))) {
                $normalized = 'receipts/' . basename($normalized);
            }
        }

        $baseName = basename($normalized);
        if ($baseName === '' || $baseName === '.' || $baseName === '..') {
            return null;
        }

        // Serve receipts from Laravel public folder for reliability under php artisan serve
        $publicDir = public_path('images/receipts');
        $publicFile = $publicDir . DIRECTORY_SEPARATOR . $baseName;

        if (!File::exists($publicDir)) {
            File::makeDirectory($publicDir, 0755, true);
        }

        // If already in public/images/receipts, use it
        if (file_exists($publicFile)) {
            return '/images/receipts/' . $baseName;
        }

        // Attempt to migrate/copy from known legacy locations
        $candidates = [
            // Current project-level receipts folder
            base_path('receipts/' . $baseName),
            // storage/app/public/receipts (Storage::disk('public'))
            storage_path('app/public/receipts/' . $baseName),
            // public/storage/receipts (storage:link)
            public_path('storage/receipts/' . $baseName),
            // public/receipts
            public_path('receipts/' . $baseName),
        ];

        // Legacy webroot receipts (one level above public)
        $webRoot = realpath(public_path('..')) ?: dirname(public_path());
        $candidates[] = $webRoot . DIRECTORY_SEPARATOR . 'receipts' . DIRECTORY_SEPARATOR . $baseName;

        // If imagePath itself is a relative file inside public/, try that too
        $candidates[] = public_path($normalized);

        foreach ($candidates as $candidate) {
            if ($candidate && file_exists($candidate)) {
                try {
                    File::copy($candidate, $publicFile);
                } catch (\Exception $e) {
                    // If copy fails, continue checking other candidates
                }
                if (file_exists($publicFile)) {
                    return '/images/receipts/' . $baseName;
                }
            }
        }

        // Check if file exists in the public disk
        if (Storage::disk('public')->exists($normalized)) {
            return url('storage/' . $normalized);
        }

        // Check if file exists directly under public/storage (Hostinger without symlink)
        if (file_exists(public_path('storage/' . $normalized))) {
            return url('storage/' . $normalized);
        }

        // Fallbacks: allow placing receipts in webroot/receipts and laravel public/receipts
        $baseName = basename($normalized);
        $webRoot = realpath(public_path('..')) ?: dirname(public_path());
        $webrootReceipts = $webRoot . DIRECTORY_SEPARATOR . 'receipts' . DIRECTORY_SEPARATOR . $baseName;
        if (file_exists($webrootReceipts)) {
            return url('receipts/' . $baseName);
        }

        // Also check Laravel public/receipts in case files were placed there
        if (file_exists(public_path('receipts/' . $baseName))) {
            return url('receipts/' . $baseName);
        }

        // If it was saved with an extra storage/ prefix already
        if (str_starts_with($normalized, 'storage/')) {
            if (file_exists(public_path($normalized))) {
                return url($normalized);
            }
        }

        // Last resort: try original path under /storage
        if (file_exists(public_path($imagePath))) {
            $candidate = ltrim($imagePath, '/');
            return url($candidate);
        }

        // Not found - return null so frontend can show placeholder
        return null;
    }

    /**
     * Verify a payment (confirm or reject) - admin only
     */
    public function verify(Request $request, $id)
    {
        try {
            $payment = Payment::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'status' => 'required|in:verified,rejected'
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            if ($request->status === 'verified') {
                if ($payment->status === 'verified') {
                    return response()->json([
                        'success' => true,
                        'message' => 'Payment already verified',
                        'data' => $payment
                    ]);
                }
                \Log::info('Payment verification started for ID: ' . $payment->id);
                \Log::info('Reserved plants data: ' . json_encode($payment->reserved_plants));
            }
            
            $payment->update([
                'status' => $request->status,
                'verified_at' => now(),
                'verified_by' => auth()->id()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Payment ' . $request->status . ' successfully',
                'data' => $payment
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify payment: ' . $e->getMessage()
            ], 500);
        }
    }

    private function createSpaceAlertsForVerifiedPayment(Payment $payment): void
    {
        try {
            $soldByBatch = $this->getReservedQuantityByBatch($payment);
            if (empty($soldByBatch)) {
                return;
            }

            foreach ($soldByBatch as $batchNumber => $info) {
                $batchNo = (string) $batchNumber;
                $seedType = (string) ($info['seed_type'] ?? '');
                $qty = (int) ($info['quantity'] ?? 0);
                if ($batchNo === '' || $qty <= 0) {
                    continue;
                }

                $message = 'Batch ' . $batchNo . ' • ' . $seedType . ' has ' . $qty . ' new spaces available for planting';

                BatchAlert::create([
                    'kind' => 'space',
                    'batch_number' => $batchNo,
                    'seed_type' => $seedType ?: null,
                    'message' => $message,
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Failed creating space alerts for verified payment', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function getReservedQuantityByBatch(Payment $payment): array
    {
        $reservedPlants = $payment->reserved_plants;
        if (is_string($reservedPlants)) {
            $reservedPlants = json_decode($reservedPlants, true) ?: [];
        }
        if (empty($reservedPlants) || !is_array($reservedPlants)) {
            return [];
        }

        $byBatch = [];
        foreach ($reservedPlants as $reservedPlant) {
            if (!isset($reservedPlant['id']) || !isset($reservedPlant['quantity'])) {
                continue;
            }
            $plantId = (int) $reservedPlant['id'];
            $qty = (int) $reservedPlant['quantity'];
            if ($plantId <= 0 || $qty <= 0) {
                continue;
            }

            $plant = Plant::find($plantId);
            if (!$plant || !$plant->batch_number) {
                continue;
            }

            $batchNo = (string) $plant->batch_number;
            if (!isset($byBatch[$batchNo])) {
                $byBatch[$batchNo] = [
                    'seed_type' => (string) ($plant->seed_type ?? ''),
                    'quantity' => 0,
                ];
            }
            $byBatch[$batchNo]['quantity'] += $qty;
        }

        return $byBatch;
    }

    /**
     * Deduct stock from reserved plants when payment is verified
     */
    private function deductStockFromReservedPlants(Payment $payment): void
    {
        try {
            $reservedPlants = $payment->reserved_plants;
            \Log::info('Starting stock deduction for payment ID: ' . $payment->id);
            \Log::info('Reserved plants: ' . json_encode($reservedPlants));

            if (empty($reservedPlants) || !is_array($reservedPlants)) {
                \Log::warning('No reserved plants found for payment ID: ' . $payment->id);
                return;
            }

            $processedCount = 0;
            foreach ($reservedPlants as $reservedPlant) {
                if (!isset($reservedPlant['id']) || !isset($reservedPlant['quantity'])) {
                    \Log::warning('Invalid reserved plant data: ' . json_encode($reservedPlant));
                    continue;
                }

                $plantId = (int) $reservedPlant['id'];
                $quantity = (int) $reservedPlant['quantity'];

                if ($quantity <= 0) {
                    \Log::warning('Invalid quantity for plant ID ' . $plantId . ': ' . $quantity);
                    continue;
                }

                $plant = Plant::find($plantId);
                if (!$plant) {
                    \Log::warning('Plant not found with ID: ' . $plantId);
                    continue;
                }

                if ($plant->display_stock < $quantity) {
                    \Log::warning('Insufficient display_stock for plant ID ' . $plantId . '. Available: ' . $plant->display_stock . ', Required: ' . $quantity);
                    continue;
                }

                $oldStock = $plant->stock;
                $oldDisplayStock = $plant->display_stock;

                if ($plant->reserveStock($quantity)) {
                    \Log::info('Stock reserved for plant ID ' . $plantId . '. Old stock: ' . $oldStock . ', Old display_stock: ' . $oldDisplayStock . ', Quantity reserved: ' . $quantity . ', New stock: ' . $plant->stock . ', New display_stock: ' . $plant->display_stock);
                } else {
                    \Log::warning('Failed to reserve stock for plant ID ' . $plantId . '. Insufficient display_stock.');
                    continue;
                }

                $processedCount++;
            }

            \Log::info('Stock deduction completed. Processed ' . $processedCount . ' plants for payment ID: ' . $payment->id);
        } catch (\Exception $e) {
            \Log::error('Error deducting stock for payment ID ' . $payment->id . ': ' . $e->getMessage());
            throw $e;
        }
    }

}