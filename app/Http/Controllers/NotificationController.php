<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Plant;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * Get user notifications
     */
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated',
                    'notifications' => []
                ], 401);
            }
            
            $notifications = [];

            // Get recent payments for the user (optimized query)
            $payments = Payment::where('user_id', $user->id)
                ->select('id', 'status', 'created_at', 'verified_at', 'picked_up_at', 'completed_at', 'reserved_plants', 'pickup_reminders', 'reservation_code')
                ->orderBy('created_at', 'desc')
                ->limit(5) // Reduced from 10 to 5 for faster loading
                ->get();

            foreach ($payments as $payment) {
                // Payment status notifications
                $displayCode = $payment->reservation_code ?: str_pad($payment->id, 6, '0', STR_PAD_LEFT);

                if ($payment->status === 'verified') {
                    $notifications[] = [
                        'id' => 'payment_verified_' . $payment->id,
                        'type' => 'payment',
                        'title' => 'Payment Verified',
                        'message' => 'Your payment for Reservation #' . $displayCode . ' has been verified.',
                        'time' => $this->getTimeAgo($payment->verified_at ?? $payment->created_at),
                        'read' => false,
                        'icon' => 'fas fa-check-circle',
                        'color' => 'text-emerald-600',
                        'created_at' => $payment->verified_at ?? $payment->created_at
                    ];
                } elseif ($payment->status === 'pending') {
                    $notifications[] = [
                        'id' => 'payment_pending_' . $payment->id,
                        'type' => 'payment',
                        'title' => 'Payment Pending',
                        'message' => 'Your payment for Reservation #' . $displayCode . ' is being reviewed.',
                        'time' => $this->getTimeAgo($payment->created_at),
                        'read' => false,
                        'icon' => 'fas fa-clock',
                        'color' => 'text-yellow-600',
                        'created_at' => $payment->created_at
                    ];
                } elseif ($payment->status === 'rejected') {
                    $notifications[] = [
                        'id' => 'payment_rejected_' . $payment->id,
                        'type' => 'payment',
                        'title' => 'Payment Rejected',
                        'message' => 'Your payment for Reservation #' . $displayCode . ' has been rejected.',
                        'time' => $this->getTimeAgo($payment->created_at),
                        'read' => false,
                        'icon' => 'fas fa-times-circle',
                        'color' => 'text-red-600',
                        'created_at' => $payment->created_at
                    ];
                } elseif ($payment->status === 'claimed') {
                    $claimedAt = $payment->completed_at ?? $payment->picked_up_at ?? $payment->created_at;
                    $notifications[] = [
                        'id' => 'reservation_claimed_' . $payment->id,
                        'type' => 'reservation',
                        'title' => 'Reservation Claimed',
                        'message' => 'Your Reservation #' . $displayCode . ' has been claimed and marked as fully paid.',
                        'time' => $this->getTimeAgo($claimedAt),
                        'read' => false,
                        'icon' => 'fas fa-box-open',
                        'color' => 'text-emerald-600',
                        'created_at' => $claimedAt
                    ];
                }

                // Check if plants are ready for pickup
                if ($payment->status === 'verified' && $payment->reserved_plants) {
                    $reservedPlants = is_string($payment->reserved_plants) 
                        ? json_decode($payment->reserved_plants, true) 
                        : $payment->reserved_plants;

                    $pickupReminders = is_string($payment->pickup_reminders)
                        ? json_decode($payment->pickup_reminders, true)
                        : ($payment->pickup_reminders ?? []);

                    if (!is_array($pickupReminders)) {
                        $pickupReminders = [];
                    }

                    if (is_array($reservedPlants)) {
                        foreach ($reservedPlants as $plant) {
                            // If expected_date is missing, try to fetch from Plant model
                            if (!isset($plant['expected_date']) && isset($plant['id'])) {
                                $plantModel = Plant::withTrashed()->find($plant['id']);
                                if ($plantModel && $plantModel->expected_date) {
                                    $plant['expected_date'] = is_string($plantModel->expected_date) 
                                        ? $plantModel->expected_date 
                                        : $plantModel->expected_date->format('Y-m-d');
                                    $plant['batch_number'] = $plantModel->batch_number ?? ($plant['batch_number'] ?? null);
                                    $plant['seed_type'] = $plantModel->seed_type ?? ($plant['seed_type'] ?? null);
                                }
                            }
                            
                            if (isset($plant['expected_date']) && !empty($plant['expected_date'])) {
                                $expectedDate = Carbon::parse($plant['expected_date']);
                                $today = Carbon::today();
                                
                                if ($expectedDate->lte($today)) {
                                    $batchNumber = $plant['batch_number'] ?? '';
                                    $batchText = $batchNumber ? " (Batch {$batchNumber})" : '';
                                    
                                    $notifications[] = [
                                        'id' => 'plants_ready_' . $payment->id . '_' . $plant['id'],
                                        'type' => 'reservation',
                                        'title' => 'Reserved Batch Ready',
                                        'message' => 'Your ' . ($plant['seed_type'] ?? 'plants') . $batchText . ' are<br>ready for pickup!',
                                        'time' => $this->getTimeAgo($expectedDate),
                                        'read' => false,
                                        'icon' => 'fas fa-seedling',
                                        'color' => 'text-emerald-600',
                                        'created_at' => $expectedDate
                                    ];

                                    // If a 7-day pickup reminder was sent, show it as a separate notification
                                    if ($batchNumber && isset($pickupReminders[$batchNumber]) && is_array($pickupReminders[$batchNumber])) {
                                        $sentAtRaw = $pickupReminders[$batchNumber]['sent_at'] ?? null;
                                        if ($sentAtRaw) {
                                            $sentAt = Carbon::parse($sentAtRaw);
                                            $notifications[] = [
                                                'id' => 'pickup_reminder_' . $payment->id . '_' . $batchNumber,
                                                'type' => 'reservation',
                                                'title' => 'Pickup Reminder',
                                                'message' => 'Reminder: please pick up your ' . ($plant['seed_type'] ?? 'plants') . $batchText . ' reservation.',
                                                'time' => $this->getTimeAgo($sentAt),
                                                'read' => false,
                                                'icon' => 'fas fa-bell',
                                                'color' => 'text-amber-600',
                                                'created_at' => $sentAt
                                            ];
                                        }
                                    }
                                } else {
                                    // Plant not yet ready, but show expected date
                                    $formattedDate = $expectedDate->format('M d, Y');
                                    $batchNumber = $plant['batch_number'] ?? '';
                                    $batchText = $batchNumber ? " (Batch {$batchNumber})" : '';
                                    $daysUntil = $today->diffInDays($expectedDate);
                                    
                                    $notifications[] = [
                                        'id' => 'plants_expected_' . $payment->id . '_' . $plant['id'],
                                        'type' => 'reservation',
                                        'title' => 'Plants Expected',
                                        'message' => 'Your ' . ($plant['seed_type'] ?? 'plants') . $batchText . ' will be ready on ' . $formattedDate . ' (' . $daysUntil . ' day' . ($daysUntil !== 1 ? 's' : '') . ' remaining)',
                                        'time' => $this->getTimeAgo($expectedDate),
                                        'read' => false,
                                        'icon' => 'fas fa-calendar-alt',
                                        'color' => 'text-blue-600',
                                        // Use a stable timestamp so Mark All as Read works and doesn't flip back to unread
                                        'created_at' => $payment->verified_at ?? $payment->created_at
                                    ];
                                }
                            }
                        }
                    }
                }
            }

            // Mark notifications as read if user has clicked them previously
            $readNotificationIds = session('notifications_read', []);

            // Check if user has marked all notifications as read
            $markedReadAt = session('notifications_marked_read_at');
            if ($markedReadAt) {
                foreach ($notifications as &$notification) {
                    // If notification was created before the "mark all as read" timestamp, mark it as read
                    if (isset($notification['created_at']) && $notification['created_at'] <= $markedReadAt) {
                        $notification['read'] = true;
                    }
                }
            }

            // Also mark individual notifications stored in session as read
            if (!empty($readNotificationIds)) {
                foreach ($notifications as &$notification) {
                    if (in_array($notification['id'], $readNotificationIds, true)) {
                        $notification['read'] = true;
                    }
                }
            }

            // Sort by creation date (newest first)
            usort($notifications, function($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });

            return response()->json([
                'success' => true,
                'notifications' => array_slice($notifications, 0, 20) // Limit to 20 notifications
            ]);

        } catch (\Exception $e) {
            \Log::error('Error fetching notifications:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch notifications',
                'notifications' => []
            ], 500);
        }
    }

    /**
     * Mark a notification as read
     */
    public function markAsRead(Request $request)
    {
        try {
            $id = $request->input('id');
            if (!$id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Notification ID is required'
                ], 422);
            }

            $readNotificationIds = session('notifications_read', []);
            if (!in_array($id, $readNotificationIds, true)) {
                $readNotificationIds[] = $id;
                session(['notifications_read' => $readNotificationIds]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notification as read'
            ], 500);
        }
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(Request $request)
    {
        try {
            $user = auth()->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $readTimestamp = now();
            
            // Store in session or cache to persist across requests
            session(['notifications_marked_read_at' => $readTimestamp]);
            session(['notifications_read' => []]); // reset individual list since all handled
            
            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read',
                'read_at' => $readTimestamp->toISOString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark all notifications as read'
            ], 500);
        }
    }

    /**
     * Get time ago string
     */
    private function getTimeAgo($date)
    {
        $carbon = Carbon::parse($date);
        return $carbon->diffForHumans();
    }
}
