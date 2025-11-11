<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CustomerController extends Controller
{
    public function index()
    {
        try {
            $customers = User::where('role', 'customer')
                ->select([
                    'id',
                    'name',
                    'email',
                    'phone',
                    'address',
                    'is_active',
                    'email_verified_at',
                    'created_at'
                ])
                ->withCount('orders')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function($customer) {
                    // Map is_active to status for frontend compatibility
                    $customer->status = $customer->is_active ? 'active' : 'inactive';
                    return $customer;
                });

            return response()->json([
                'success' => true,
                'customers' => $customers
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching customers: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $customer = User::where('id', $id)
                ->where('role', 'customer')
                ->select([
                    'id',
                    'name',
                    'email',
                    'phone',
                    'address',
                    'is_active',
                    'email_verified_at',
                    'created_at'
                ])
                ->withCount('orders')
                ->first();

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found'
                ], 404);
            }

            // Map is_active to status for frontend compatibility
            $customer->status = $customer->is_active ? 'active' : 'inactive';

            return response()->json([
                'success' => true,
                'customer' => $customer
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching customer details: ' . $e->getMessage()
            ], 500);
        }
    }

    public function statistics()
    {
        try {
            $totalCustomers = User::where('role', 'customer')->count();
            $activeCustomers = User::where('role', 'customer')
                ->where('is_active', true)
                ->count();
            $newCustomers = User::where('role', 'customer')
                ->where('created_at', '>=', Carbon::now()->startOfMonth())
                ->count();
            
            $verifiedCustomers = User::where('role', 'customer')
                ->where('email_verified_at', '!=', null)
                ->count();
            
            // Count orders from reservations table since orders table might not exist
            $totalOrders = 0;
            try {
                $totalOrders = DB::table('reservations')->count();
            } catch (\Exception $e) {
                // If reservations table doesn't exist, default to 0
                $totalOrders = 0;
            }

            return response()->json([
                'success' => true,
                'statistics' => [
                    'totalCustomers' => $totalCustomers,
                    'activeCustomers' => $activeCustomers,
                    'newCustomers' => $newCustomers,
                    'verifiedCustomers' => $verifiedCustomers,
                    'totalReservations' => $totalOrders
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $customer = User::where('id', $id)
                ->where('role', 'customer')
                ->first();

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found'
                ], 404);
            }

            $request->validate([
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|unique:users,email,' . $id,
                'phone' => 'sometimes|string|max:20',
                'address' => 'sometimes|string|max:500',
                'status' => 'sometimes|in:active,inactive'
            ]);

            $updateData = $request->only([
                'name',
                'email',
                'phone',
                'address'
            ]);

            // Convert status to is_active if provided
            if ($request->has('status')) {
                $updateData['is_active'] = $request->status === 'active';
            }

            $customer->update($updateData);

            // Add status attribute for response
            $customer->status = $customer->is_active ? 'active' : 'inactive';

            return response()->json([
                'success' => true,
                'message' => 'Customer updated successfully',
                'customer' => $customer
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating customer: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $customer = User::where('id', $id)
                ->where('role', 'customer')
                ->first();

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found'
                ], 404);
            }

            // Check if customer has any orders
            $hasOrders = DB::table('orders')->where('user_id', $id)->exists();
            
            if ($hasOrders) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete customer with existing orders'
                ], 400);
            }

            $customer->delete();

            return response()->json([
                'success' => true,
                'message' => 'Customer deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting customer: ' . $e->getMessage()
            ], 500);
        }
    }

    public function search(Request $request)
    {
        try {
            $query = $request->get('query', '');
            $status = $request->get('status', '');

            $customers = User::where('role', 'customer')
                ->when($query, function ($q) use ($query) {
                    $q->where(function ($subQ) use ($query) {
                        $subQ->where('name', 'like', "%{$query}%")
                             ->orWhere('email', 'like', "%{$query}%")
                             ->orWhere('phone', 'like', "%{$query}%");
                    });
                })
                ->when($status, function ($q) use ($status) {
                    // Convert status to is_active for database query
                    $isActive = $status === 'active';
                    $q->where('is_active', $isActive);
                })
                ->select([
                    'id',
                    'name',
                    'email',
                    'phone',
                    'address',
                    'is_active',
                    'email_verified_at',
                    'created_at'
                ])
                ->withCount('orders')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function($customer) {
                    // Map is_active to status for frontend compatibility
                    $customer->status = $customer->is_active ? 'active' : 'inactive';
                    return $customer;
                });

            return response()->json([
                'success' => true,
                'customers' => $customers
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error searching customers: ' . $e->getMessage()
            ], 500);
        }
    }
}
