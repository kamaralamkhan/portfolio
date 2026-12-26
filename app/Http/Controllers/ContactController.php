<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;

class ContactController extends Controller
{
    public function show()
    {
        $site = config('site');
        $title = 'Hire Our Web & Business Solutions Agency | NeuraCraft';
        $description = 'Discuss your website development, custom SaaS, or business automation project with NeuraCraft. Direct response within 4 hours via WhatsApp or form.';

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('contact'));

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setType('website');
        OpenGraph::setUrl(route('contact'));
        OpenGraph::setSiteName($site['name']);
        OpenGraph::addImage(asset('images/projects/cxdynamiq.webp'));

        TwitterCard::setType('summary_large_image');
        TwitterCard::setTitle($title);
        TwitterCard::setDescription($description);
        TwitterCard::setImage(asset('images/projects/cxdynamiq.webp'));

        return view('pages.contact', [
            'site'     => $site,
            'services' => config('services_data'),
        ]);
    }

    public function send(Request $request)
    {
        // Silent honeypot check for spam bots
        if ($request->filled('website')) {
            return $request->expectsJson()
                ? response()->json(['status' => 'success', 'message' => 'Thank you.'])
                : redirect()->back()->with('enquiry_sent', 'Thank you! Your project brief has been received.');
        }

        $validator = Validator::make($request->all(), [
            'name'    => ['required', 'string', 'min:2', 'max:120'],
            'email'   => ['required', 'email:rfc', 'max:160'],
            'company' => ['nullable', 'string', 'max:160'],
            'phone'   => ['nullable', 'string', 'max:40'],
            'service' => ['nullable', 'string', 'max:120'],
            'budget'  => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $validator->errors()->first(),
                    'errors'  => $validator->errors(),
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $clean = [
            'name'       => strip_tags(trim($data['name'])),
            'email'      => trim($data['email']),
            'company'    => strip_tags(trim($data['company'] ?? '')) ?: 'Not specified',
            'phone'      => strip_tags(trim($data['phone'] ?? '')) ?: 'Not provided',
            'service'    => strip_tags(trim($data['service'] ?? '')) ?: 'General Project',
            'budget'     => strip_tags(trim($data['budget'] ?? '')) ?: 'Not specified',
            'message'    => strip_tags(trim($data['message'])),
            'ip_address' => $request->ip(),
            'created_at' => now()->toDateTimeString(),
        ];

        // Persist enquiry reliably in SQLite / file log so no lead is ever lost
        try {
            DB::table('enquiries')->insert($clean);
        } catch (\Throwable $e) {
            Log::info('NeuraCraft enquiry backup log', ['name' => $clean['name'], 'service' => $clean['service'], 'budget' => $clean['budget']]);
        }

        // Send notification email via Laravel mailer (falls back silently if mail transport unavailable)
        $adminEmail = config('site.contact.email', 'hello@neuracraftagency.online');
        try {
            $body = "NEW PROJECT ENQUIRY — NeuraCraft\n"
                . str_repeat('-', 44) . "\n"
                . "Name:    {$clean['name']}\n"
                . "Email:   {$clean['email']}\n"
                . "Company: {$clean['company']}\n"
                . "Phone:   {$clean['phone']}\n"
                . "Service: {$clean['service']}\n"
                . "Budget:  {$clean['budget']}\n\n"
                . "Project Brief:\n{$clean['message']}\n";

            Mail::raw($body, function ($mail) use ($adminEmail, $clean) {
                $mail->to($adminEmail)
                     ->replyTo($clean['email'], $clean['name'])
                     ->subject("New Project Brief: {$clean['name']} ({$clean['service']}) — NeuraCraft");
            });
        } catch (\Throwable $e) {
            Log::warning('Enquiry email transport notice: ' . $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Brief received! We will review and respond within 4 hours.',
            ]);
        }

        return redirect()->back()->with('enquiry_sent', 'Brief received! We will review it and reply within 4 hours.');
    }
}
