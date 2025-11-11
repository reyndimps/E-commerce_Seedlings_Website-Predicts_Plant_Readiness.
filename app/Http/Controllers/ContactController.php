<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function sendContactMessage(Request $request)
    {
        // Log the request for debugging
        \Log::info('Contact form submission', $request->all());
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000'
        ]);

        if ($validator->fails()) {
            \Log::error('Contact form validation failed', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            \Log::info('Attempting to send contact emails');
            
            // Send email to business using a simpler approach
            $businessEmail = Mail::raw("
New Contact Form Message from Efres Seedlings Website

From: {$request->name} ({$request->email})
Subject: {$request->subject}

Message:
{$request->message}

---
This message was sent from the contact form on your Efres Seedlings website.
You can reply directly to this email to respond to {$request->name}.
", function ($message) use ($request) {
                $message->to('efresseedlings@gmail.com', 'Efres Seedlings')
                    ->subject('[Contact Form] ' . $request->subject)
                    ->replyTo($request->email, $request->name);
            });
            
            \Log::info('Business email sent successfully');

            // Send confirmation email to customer
            $customerEmail = Mail::raw("
Dear {$request->name},

Thank you for reaching out to us regarding \"{$request->subject}\". We have received your message and will get back to you as soon as possible.

What happens next?
- Our team will review your message within 24 hours
- We'll respond directly to your email address
- For urgent inquiries, you can call us at +63 9510366119

Best regards,
The Efres Seedlings Team

---
Efres Seedlings | Cawa-cawa Purok 9, Catalunan Pequeno, Davao City
Phone: +63 9510366119 | Email: efresseedlings@gmail.com
", function ($message) use ($request) {
                $message->to($request->email, $request->name)
                    ->subject('Thank you for contacting Efres Seedlings');
            });
            
            \Log::info('Confirmation email sent successfully');

            return response()->json([
                'success' => true,
                'message' => 'Your message has been sent successfully! We\'ll get back to you soon.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Contact form email error: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Sorry, there was an error sending your message. Please try again later.'
            ], 500);
        }
    }
}
