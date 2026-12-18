<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        // Honeypot spam check
        if ($request->filled('website')) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Thank you! Your inquiry has been received.'])
                : back()->with('contact_success', 'Thank you! Your inquiry has been received.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ]);

        $serviceTitle = null;
        if (! empty($validated['service_id'])) {
            $serviceTitle = Service::where('id', $validated['service_id'])->value('title');
        }

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'service_id' => $validated['service_id'] ?? null,
            'subject' => ! empty($validated['subject']) ? $validated['subject'] : ($serviceTitle ?: 'General Consultation'),
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
            'is_read' => false,
        ]);

        $msg = 'Thank you! Your message has been sent. Our team will contact you shortly.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $msg], 201);
        }

        return back()->with('contact_success', $msg);
    }
}
