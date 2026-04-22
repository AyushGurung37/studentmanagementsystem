<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Store contact form and send email
     */
    public function store(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'contact_email' => 'required|email|max:255',
            'contact_message' => 'required|string|max:2000',
        ]);

        // For AJAX requests, return JSON response
        if ($request->ajax()) {
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Prepare form data
            $contactData = [
                'name' => $request->contact_name,
                'phone' => $request->contact_phone,
                'email' => $request->contact_email,
                'message' => $request->contact_message,
            ];

            // Send emails in background
            $this->sendContactEmail($contactData);
            
            // Always return success for AJAX requests (no user notification)
            return response()->json(['success' => true]);
        }

        // For non-AJAX requests (fallback)
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Prepare form data
        $contactData = [
            'name' => $request->contact_name,
            'phone' => $request->contact_phone,
            'email' => $request->contact_email,
            'message' => $request->contact_message,
        ];

        // Send emails
        $this->sendContactEmail($contactData);
        
        // Redirect back without any flash messages
        return back();
    }

    /**
     * Send email notification synchronously
     */
    private function sendContactEmail($contactData)
    {
        try {
            // Send email to admin (using the configured email from .env)
            Mail::send('emails.contact-notification', ['contact' => $contactData], function ($message) use ($contactData) {
                $message->to(config('mail.from.address'))
                        ->subject('New Contact Message from ' . $contactData['name'])
                        ->replyTo($contactData['email'], $contactData['name']);
            });

            // Send confirmation email to user
            Mail::send('emails.contact-confirmation', ['contact' => $contactData], function ($message) use ($contactData) {
                $message->to($contactData['email'], $contactData['name'])
                        ->subject('Thank you for contacting SMS')
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            \Log::info('Contact emails sent successfully for: ' . $contactData['email']);
            return true;

        } catch (\Exception $e) {
            \Log::error('Mail sending failed: ' . $e->getMessage());
            \Log::error('Contact data: ' . json_encode($contactData));
            // Don't throw the exception, just log it and return false
            return false;
        }
    }
}