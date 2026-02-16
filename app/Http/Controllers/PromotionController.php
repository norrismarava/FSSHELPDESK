<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\PromotionSubmission;

class PromotionController extends Controller
{
    public function enquiry()
    {
        return view('promotions-form');
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'product' => 'required|string|in:pos_device,virtual_fiscalisation,escan',
            'accounting_system' => 'nullable|string|in:quickbooks,pastel,xero,zoho,sage,tally,wave,other,none|required_if:product,virtual_fiscalisation',
            'accounting_system_other' => 'nullable|string|max:255|required_if:accounting_system,other',
            'contact_name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'message' => 'nullable|string|max:1000',
        ]);

        $recipients = array_values(array_unique([
           'salesmanager@fiscalsupportservices.com',
           'sales2@fiscalsupportservices.com',
        ]));
        Log::info('Dispatching PromotionSubmission', [
            'to' => $recipients,
            'queue_connection' => env('QUEUE_CONNECTION'),
            'mail_default' => config('mail.default'),
            'mail_host' => config('mail.mailers.smtp.host'),
            'mail_port' => config('mail.mailers.smtp.port'),
            'mail_scheme' => config('mail.mailers.smtp.scheme'),
            'from' => config('mail.from.address'),
            'data_keys' => array_keys($data),
        ]);

        try {
            Mail::to($recipients)->send(new PromotionSubmission($data));
            Log::info('Sent PromotionSubmission email synchronously', [
                'to' => $recipients,
                'data_keys' => array_keys($data),
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to send PromotionSubmission email synchronously', [
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null,
            ]);
        }

        return redirect()
            ->route('promotions')
            ->with('success', 'Your information has been submitted successfully.');
    }
}
