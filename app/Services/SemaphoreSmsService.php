<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SemaphoreSmsService
{
    protected $apiKey;
    protected $senderName;
    protected $baseUrl = 'https://semaphore.co/api/v4';

    public function __construct()
    {
        $this->apiKey = config('services.semaphore.api_key');
        $this->senderName = config('services.semaphore.sender_name', 'Efres Seedlings');
    }

    /**
     * Send SMS via Semaphore API
     *
     * @param string $number Phone number (format: 09123456789 or +639123456789)
     * @param string $message Message to send
     * @return array
     */
    public function sendSms(string $number, string $message): array
    {
        try {
            // Normalize phone number format
            $normalizedNumber = $this->normalizePhoneNumber($number);
            
            if (!$normalizedNumber) {
                return [
                    'success' => false,
                    'message' => 'Invalid phone number format'
                ];
            }

            // Semaphore API endpoint
            $url = "{$this->baseUrl}/messages";

            $payload = [
                'apikey' => $this->apiKey,
                'number' => $normalizedNumber,
                'message' => $message
            ];

            // Note: Semaphore requires sender names to be registered first
            // If sender name is not registered, it will cause an error
            // For testing, we'll skip sendername to avoid errors
            // Uncomment below if you have registered your sender name
            // if (!empty($this->senderName)) {
            //     $payload['sendername'] = $this->senderName;
            // }

            $response = Http::asForm()->post($url, $payload);
            $data = $response->json();

            // Check if response indicates success or error
            // Semaphore returns errors in the response body even with 200 status
            if ($response->successful() && !isset($data['sendername']) && !isset($data['message'])) {
                // Check if we got a message_id (array response with message object)
                $messageData = null;
                $messageId = null;
                
                if (is_array($data) && isset($data[0]) && is_array($data[0])) {
                    // Response is an array of message objects
                    $messageData = $data[0];
                    $messageId = $messageData['message_id'] ?? null;
                } elseif (isset($data['message_id'])) {
                    // Response is a single message object
                    $messageData = $data;
                    $messageId = $data['message_id'];
                }
                
                // Check message status if available
                $status = $messageData['status'] ?? null;
                $warning = '';
                
                if ($status === 'Pending') {
                    $warning = ' (Status: Pending - Message queued for delivery)';
                } elseif ($status === 'Sent') {
                    $warning = ' (Status: Sent - Check if email is verified in Semaphore dashboard)';
                } elseif ($status) {
                    $warning = " (Status: {$status})";
                }
                
                Log::info('SMS sent successfully', [
                    'number' => $normalizedNumber,
                    'message_id' => $messageId,
                    'status' => $status,
                    'response' => $data
                ]);

                return [
                    'success' => true,
                    'message' => 'SMS sent successfully' . $warning,
                    'data' => $data,
                    'message_id' => $messageId,
                    'status' => $status,
                    'warning' => $status === 'Pending' ? 'If message not received, verify your email in Semaphore dashboard. Unverified accounts deduct credits but may not deliver messages.' : null
                ];
            } else {
                // Error - check for error messages in response
                $errorMessage = 'Failed to send SMS';
                
                if (isset($data['sendername']) && is_array($data['sendername'])) {
                    $errorMessage = $data['sendername'][0] ?? 'Invalid sender name';
                } elseif (isset($data['message'])) {
                    $errorMessage = is_array($data['message']) ? ($data['message'][0] ?? 'Error') : $data['message'];
                } elseif (isset($data['error'])) {
                    $errorMessage = is_array($data['error']) ? ($data['error'][0] ?? 'Error') : $data['error'];
                }
                
                Log::error('SMS sending failed', [
                    'number' => $normalizedNumber,
                    'error' => $data,
                    'status' => $response->status()
                ]);

                return [
                    'success' => false,
                    'message' => $errorMessage,
                    'error' => $data
                ];
            }
        } catch (\Exception $e) {
            Log::error('SMS service exception', [
                'number' => $number ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Normalize Philippine phone number to Semaphore format
     * Accepts: 09123456789, +639123456789, 639123456789, (09) 123-4567
     * Returns: 09123456789 (11 digits starting with 0)
     *
     * @param string $number
     * @return string|null
     */
    protected function normalizePhoneNumber(string $number): ?string
    {
        // Remove all non-numeric characters
        $cleaned = preg_replace('/[^0-9]/', '', $number);

        // Handle different formats
        if (strlen($cleaned) === 11 && substr($cleaned, 0, 1) === '0') {
            // Already in format: 09123456789
            return $cleaned;
        } elseif (strlen($cleaned) === 12 && substr($cleaned, 0, 2) === '63') {
            // Format: 639123456789 -> 09123456789
            return '0' . substr($cleaned, 2);
        } elseif (strlen($cleaned) === 10) {
            // Format: 9123456789 -> 09123456789
            return '0' . $cleaned;
        } elseif (strlen($cleaned) === 13 && substr($cleaned, 0, 3) === '639') {
            // Format: +639123456789 -> 09123456789
            return '0' . substr($cleaned, 3);
        }

        // Invalid format
        return null;
    }

    /**
     * Send batch ready notification
     *
     * @param string $number
     * @param string $customerName
     * @param string $batchNumber
     * @param string $plantType
     * @param string $reservationCode
     * @return array
     */
    public function sendBatchReadyNotification(
        string $number,
        string $customerName,
        string $batchNumber,
        string $plantType,
        string $reservationCode = '',
    ): array {
        $message = "Hello {$customerName}! Your {$plantType} plants (Batch {$batchNumber}) are now ready for pickup at Efres Seedlings. ";
        
        if ($reservationCode) {
            $message .= "Reservation: {$reservationCode}. ";
        }
        
        $message .= "Visit us at Cawa-cawa Purok 9, Catalunan Pequeno, Davao City. Thank you!";

        return $this->sendSms($number, $message);
    }

    public function sendPickupReminderNotification(
        string $number,
        string $customerName,
        string $batchNumber,
        string $plantType,
        string $reservationCode = '',
    ): array {
        $message = "Hello {$customerName}! Friendly reminder: your {$plantType} plants (Batch {$batchNumber}) are still reserved and ready for pickup at Efres Seedlings.";

        if ($reservationCode) {
            $message .= " Reservation: {$reservationCode}.";
        }

        $message .= " Visit us at Cawa-cawa Purok 9, Catalunan Pequeno, Davao City. Thank you!";

        return $this->sendSms($number, $message);
    }
}

