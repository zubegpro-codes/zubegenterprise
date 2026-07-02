<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * WhatsApp phone number
     */
    protected string $whatsappNumber = '2349051756261';

    /**
     * Subject options
     */
    protected array $subjects = [
        'product-inquiry' => 'Product Inquiry',
        'order-status' => 'Order Status',
        'technical-support' => 'Technical Support',
        'partnership' => 'Partnership',
        'feedback' => 'Feedback',
        'other' => 'Other',
    ];

    /**
     * Display the contact page.
     */
    public function index(): View
    {
        return view('contact', [
            'subjects' => $this->subjects
        ]);
    }

    /**
     * Process form and generate WhatsApp URL.
     */
    public function store(Request $request): JsonResponse
    {
        // Validate the request
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'in:' . implode(',', array_keys($this->subjects))],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Please enter your full name.',
            'name.min' => 'Name must be at least 2 characters.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'subject.required' => 'Please select a subject.',
            'subject.in' => 'Please select a valid subject.',
            'message.required' => 'Please enter your message.',
            'message.min' => 'Message must be at least 10 characters.',
        ]);

        // Get subject label
        $subjectLabel = $this->subjects[$validated['subject']] ?? $validated['subject'];

        // Generate formatted WhatsApp message
        $whatsappMessage = $this->formatWhatsAppMessage(
            $validated['name'],
            $validated['email'],
            $validated['phone'] ?? null,
            $subjectLabel,
            $validated['message']
        );

        // Generate WhatsApp URL
        $whatsappUrl = "https://wa.me/{$this->whatsappNumber}?text=" . urlencode($whatsappMessage);

        return response()->json([
            'success' => true,
            'message' => 'Redirecting to WhatsApp...',
            'whatsapp_url' => $whatsappUrl,
        ]);
    }

    /**
     * Format the WhatsApp message with nice formatting.
     */
    protected function formatWhatsAppMessage(
        string $name,
        string $email,
        ?string $phone,
        string $subject,
        string $message
    ): string {
        $date = now()->format('M d, Y \a\t h:i A');

        $text = "📬 *NEW CONTACT MESSAGE*\n";
        $text .= "━━━━━━━━━━━━━━━━━━━━━\n\n";

        $text .= "👤 *Customer Details*\n";
        $text .= "┌─────────────────────\n";
        $text .= "│ *Name:* {$name}\n";
        $text .= "│ *Email:* {$email}\n";

        if ($phone) {
            $text .= "│ *Phone:* {$phone}\n";
        }

        $text .= "└─────────────────────\n\n";

        $text .= "📋 *Subject:* _{$subject}_\n\n";

        $text .= "💬 *Message:*\n";
        $text .= "```\n{$message}\n```\n\n";

        $text .= "━━━━━━━━━━━━━━━━━━━━━\n";
        $text .= "📅 _Sent on {$date}_\n";
        $text .= "🌐 _Via Zubeg Website Contact Form_";

        return $text;
    }
}