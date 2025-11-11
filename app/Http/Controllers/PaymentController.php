<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\Plant;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class PaymentController extends Controller
{
    /**
     * Store a new payment in the database
     */
    public function store(Request $request)
    {
        try {
            // Debug: Log received data
            \Log::info('Payment submission received:', [
                'gcash_name' => $request->gcash_name,
                'reference_number' => $request->reference_number,
                'has_receipt_image' => $request->hasFile('receipt_image'),
                'reserved_plants_raw' => $request->reserved_plants,
                'all_data' => $request->all(),
                'authenticated' => auth()->check(),
                'user_id' => auth()->id(),
                'user_role' => auth()->user() ? auth()->user()->role : null,
                'session_id' => session()->getId(),
                'headers' => $request->headers->all()
            ]);
            
            // Parse reserved_plants from JSON string if needed
            $reservedPlants = $request->reserved_plants;
            if (is_string($reservedPlants)) {
                $reservedPlants = json_decode($reservedPlants, true);
            }
            
            // Validate the request
            $validator = Validator::make($request->all(), [
                'gcash_name' => 'required|string|max:255',
                'reference_number' => 'nullable|string|max:255',
                'receipt_image' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5MB max
                'reserved_plants' => 'required',
            ]);

            // Additional validation for reserved plants array
            if (!is_array($reservedPlants) || empty($reservedPlants)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => ['reserved_plants' => ['No plants reserved']]
                ], 422);
            }

            // Validate each plant in the array
            foreach ($reservedPlants as $index => $plant) {
                if (!isset($plant['id']) || !isset($plant['quantity']) || !isset($plant['price'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => ['reserved_plants' => ['Invalid plant data at index ' . $index]]
                    ], 422);
                }
            }

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Enrich reserved_plants with plant data (expected_date, batch_number, etc.)
            // This ensures expected_date is stored in the payment for notifications
            foreach ($reservedPlants as &$plant) {
                if (isset($plant['id'])) {
                    // Use withTrashed() to include soft-deleted plants
                    $plantModel = Plant::withTrashed()->find($plant['id']);
                    if ($plantModel) {
                        // Store expected_date, batch_number, and other plant data
                        $plant['expected_date'] = $plantModel->expected_date ? 
                            (is_string($plantModel->expected_date) ? $plantModel->expected_date : $plantModel->expected_date->format('Y-m-d')) 
                            : ($plant['expected_date'] ?? null);
                        $plant['batch_number'] = $plantModel->batch_number ?? ($plant['batch_number'] ?? null);
                        $plant['seed_type'] = $plantModel->seed_type ?? ($plant['seed_type'] ?? null);
                        $plant['varieties'] = $plantModel->varieties ?? ($plant['varieties'] ?? null);
                        $plant['status'] = $plantModel->status ?? ($plant['status'] ?? null);
                        $plant['stock'] = $plantModel->stock ?? ($plant['stock'] ?? null);
                        $plant['display_stock'] = $plantModel->display_stock ?? ($plant['display_stock'] ?? null);
                    }
                }
            }
            unset($plant); // Break reference
            
            // Calculate totals
            $subtotal = 0;
            
            foreach ($reservedPlants as $plant) {
                $subtotal += $plant['price'] * $plant['quantity'];
            }
            
            $reservationFee = 20.00;
            $downpaymentAmount = $subtotal * 0.20;
            $totalAmount = $downpaymentAmount + $reservationFee;
            $remainingBalance = $subtotal - $downpaymentAmount;

            // Handle receipt image upload (store under public/receipts for easy hosting compatibility)
            $receiptImagePath = null;
            if ($request->hasFile('receipt_image')) {
                $file = $request->file('receipt_image');
                $filename = 'receipt_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                // Target webroot (Hostinger public_html), not the Laravel /public subfolder
                $webRoot = realpath(public_path('..')) ?: dirname(public_path());
                $destination = $webRoot . DIRECTORY_SEPARATOR . 'receipts';
                if (!File::exists($destination)) {
                    File::makeDirectory($destination, 0755, true);
                }
                $file->move($destination, $filename);
                // Save relative path starting with receipts/
                $receiptImagePath = 'receipts/' . $filename;
            }

            // Create payment record for the authenticated user (session/web guard)
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            // Generate unique 6-char reservation code (A-Z0-9)
            $reservationCode = null;
            for ($i = 0; $i < 5; $i++) {
                $code = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6));
                if (!Payment::where('reservation_code', $code)->exists()) {
                    $reservationCode = $code;
                    break;
                }
            }
            if (!$reservationCode) {
                $reservationCode = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
            }

            $payment = Payment::create([
                'reservation_code' => $reservationCode,
                'user_id' => $user->id,
                'payment_method' => 'gcash',
                'gcash_name' => $request->gcash_name,
                'reference_number' => $request->reference_number,
                'receipt_image_path' => $receiptImagePath,
                'reserved_plants' => $reservedPlants,
                'subtotal' => $subtotal,
                'reservation_fee' => $reservationFee,
                'downpayment_amount' => $downpaymentAmount,
                'total_amount' => $totalAmount,
                'remaining_balance' => $remainingBalance,
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment submitted successfully',
                'payment_id' => $payment->id,
                'data' => [
                    'payment_id' => $payment->id,
                    'reservation_code' => $payment->reservation_code,
                    'total_amount' => $totalAmount,
                    'status' => $payment->status,
                ]
            ]);

        } catch (\Exception $e) {
            // Log the full error for debugging
            \Log::error('Payment processing error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to process payment: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get payment details by ID
     */
    public function show($id)
    {
        try {
            $payment = Payment::with(['user', 'verifier'])->findOrFail($id);
            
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
     * Get payments for customer view (only their own payments)
     */
    public function index(Request $request)
    {
        try {
            \Log::info('PaymentController index called (customer view)', [
                'authenticated' => auth()->check(),
                'user_id' => auth()->id(),
                'user_role' => auth()->user() ? auth()->user()->role : null,
                'request_url' => $request->url(),
                'request_method' => $request->method()
            ]);
            
            // Only return payments for the authenticated customer
            $query = Payment::with(['user', 'verifier'])->orderBy('created_at', 'desc');

            $authUser = auth()->user();
            if ($authUser) {
                $query->where('user_id', $authUser->id);
                \Log::info('Filtering payments for customer', ['user_id' => $authUser->id]);
            } else {
                \Log::warning('No authenticated user found');
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $payments = $query->get();
            \Log::info('Customer payments found', ['count' => $payments->count()]);

            // Ensure reserved_plants is properly formatted as array and enrich with latest plant data
            $payments->each(function ($payment) {
                if (is_string($payment->reserved_plants)) {
                    $payment->reserved_plants = json_decode($payment->reserved_plants, true) ?: [];
                } elseif (is_null($payment->reserved_plants)) {
                    $payment->reserved_plants = [];
                }

                // Enrich each reserved plant with current plant fields (expected_date, status, image, varieties)
                if (is_array($payment->reserved_plants)) {
                    $payment->reserved_plants = array_map(function ($rp) {
                        if (!is_array($rp) || !isset($rp['id'])) {
                            return $rp;
                        }
                        // Use withTrashed() to include soft-deleted plants (archived)
                        $plant = Plant::withTrashed()->find($rp['id']);
                        if ($plant) {
                            $rp['expected_date'] = $plant->expected_date ? $plant->expected_date : ($rp['expected_date'] ?? null);
                            $rp['status'] = $plant->status ? $plant->status : ($rp['status'] ?? null);
                            $rp['image'] = $plant->image ? $plant->image : ($rp['image'] ?? null);
                            $rp['varieties'] = $plant->varieties ? $plant->varieties : ($rp['varieties'] ?? null);
                            $rp['seed_type'] = $plant->seed_type ? $plant->seed_type : ($rp['seed_type'] ?? null);
                            $rp['batch_number'] = $plant->batch_number ? $plant->batch_number : ($rp['batch_number'] ?? null);
                            $rp['stock'] = $plant->stock ?? ($rp['stock'] ?? null);
                            $rp['display_stock'] = $plant->display_stock ?? ($rp['display_stock'] ?? null);
                        }
                        return $rp;
                    }, $payment->reserved_plants);
                }
            });

            \Log::info('Returning customer payments data', [
                'success' => true,
                'count' => $payments->count(),
                'first_payment_id' => $payments->first() ? $payments->first()->id : null
            ]);

            return response()->json([
                'success' => true,
                'data' => $payments
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching customer payments:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch payments: ' . $e->getMessage()
            ], 500);
        }
    }



    /**
     * Get user's reservation count
     */
    public function getUserReservationCount(Request $request)
    {
        try {
            // Get the authenticated user
            $user = auth()->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                    'count' => 0
                ], 401);
            }
            
            // Get only PENDING payments for the authenticated user
            $payments = Payment::where('user_id', $user->id)
                              ->where('status', 'pending')
                              ->get();
            
            // Count pending reservations (not individual plants)
            $reservationCount = $payments->count();
            
            // Log for debugging
            \Log::info('Reservation count API called:', [
                'payments_count' => $payments->count(),
                'payments' => $payments->toArray()
            ]);
            
            return response()->json([
                'success' => true,
                'count' => $reservationCount
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getUserReservationCount:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get reservation count: ' . $e->getMessage(),
                'count' => 0
            ], 500);
        }
    }
}
