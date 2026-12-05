<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact', ['seo' => ['title' => site_setting('contact_seo_title', 'Plan Your Mentawai Surf Trip | Mentawai Surf Journey'), 'description' => site_setting('contact_seo_description', 'Tell us your preferred dates, group size and surf trip package to start planning your Mentawai surf trip.'), 'image' => content_image(site_setting('contact_hero_image_url') ?: site_setting('seo_default_image_url'), asset('images/mentawai-surf-journey-logo.png')), 'schema' => ['@context' => 'https://schema.org', '@type' => 'ContactPage', 'name' => site_setting('contact_seo_title', 'Plan Your Mentawai Surf Trip | Mentawai Surf Journey'), 'url' => route('contact')]]]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:190'],
            'phone_country_code' => ['required', 'string', 'regex:/^\+[1-9][0-9]{0,3}$/'],
            'phone_number' => ['required', 'string', 'max:40', 'regex:/^[0-9][0-9\s().-]{5,39}$/'],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1', 'max:100'],
            'package_interest' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['nullable', 'max:0'],
        ], [
            'phone_number.regex' => 'Please enter the local phone number using digits, spaces, parentheses, dots or hyphens. The country code is selected separately.',
            'check_out.after' => 'The check-out date must be after the check-in date.',
            'check_in.after_or_equal' => 'The check-in date cannot be in the past.',
        ]);

        unset($data['website']);
        $data['travel_dates'] = $data['check_in'].' to '.$data['check_out'];
        $inquiry = ContactMessage::create($data);

        // Use the business WhatsApp number configured under Site Settings > Contact & Partner.
        // Fall back to the published MSJ business number if the setting is missing or malformed.
        $recipient = preg_replace('/\D+/', '', (string) site_setting('contact_whatsapp', '6282315509025'));
        if ($recipient === '') {
            $recipient = '6282315509025';
        } elseif (str_starts_with($recipient, '0')) {
            $recipient = '62'.substr($recipient, 1);
        }

        $checkIn = new \DateTimeImmutable($data['check_in']);
        $checkOut = new \DateTimeImmutable($data['check_out']);
        $nights = (int) $checkIn->diff($checkOut)->days;
        $phone = trim($data['phone_country_code'].' '.$data['phone_number']);
        $package = filled($data['package_interest'] ?? null) ? $data['package_interest'] : 'Not sure yet';
        $message = trim($data['message']);

        $whatsappMessage = implode("\n", [
            '*NEW TRIP INQUIRY — MENTAWAI SURF JOURNEY*',
            '',
            '*Name:* '.$data['name'],
            '*Email:* '.$data['email'],
            '*Phone / WhatsApp:* '.$phone,
            '*Check-in:* '.$data['check_in'],
            '*Check-out:* '.$data['check_out'],
            '*Nights:* '.$nights,
            '*Guests:* '.$data['guests'],
            '*Package:* '.$package,
            '',
            '*Message:*',
            $message,
        ]);

        $whatsappUrl = 'https://wa.me/'.$recipient.'?text='.rawurlencode($whatsappMessage);
        $successMessage = 'Your inquiry has been saved. WhatsApp will open with your trip details ready to send. Please tap Send in WhatsApp to deliver the message to our team.';

        // SPA form submissions request JSON so the browser can open WhatsApp from the original user action.
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => $successMessage,
                'whatsapp_url' => $whatsappUrl,
            ], 201);
        }

        // Progressive-enhancement fallback for browsers with JavaScript disabled.
        return redirect()->away($whatsappUrl);
    }
}
