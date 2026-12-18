<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $contact = ContactMessage::create($validated);

        NotificationService::push(
            'contact',
            "Contact Msg: {$contact->name}",
            "{$contact->phone} • " . str($contact->message)->limit(45),
            route('admin.enquiries.index') . '#contact-messages',
            'info',
            'Message',
            "contact:{$contact->id}"
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Message sent successfully, {$validated['name']}! We will get back to you shortly.",
            ]);
        }

        return back()->with('success', 'Your message has been sent successfully.');
    }
}
