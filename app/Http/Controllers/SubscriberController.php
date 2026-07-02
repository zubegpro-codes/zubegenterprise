<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SubscriberController extends Controller
{
    public function index()
    {
        return response()->json(Subscriber::orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:subscribers,email',
            ], [
                'email.unique' => 'This email is already subscribed!',
                'email.required' => 'Please enter your email address.',
                'email.email' => 'Please enter a valid email address.',
                'name.required' => 'Please enter your name.',
            ]);

            $subscriber = Subscriber::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for subscribing!',
                'data' => $subscriber
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->errors()['email'][0] ?? $e->errors()['name'][0] ?? 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return response()->json([
            'success' => true,
            'message' => 'Subscriber deleted successfully'
        ]);
    }

    public function export()
    {
        $subscribers = Subscriber::all();
        
        $csv = "Name,Email,Date\n";
        foreach ($subscribers as $sub) {
            $csv .= "\"{$sub->name}\",\"{$sub->email}\",\"{$sub->created_at->format('Y-m-d')}\"\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="subscribers.csv"');
    }

    // Check if email exists (optional - for real-time validation)
    public function checkEmail(Request $request)
    {
        $exists = Subscriber::where('email', $request->email)->exists();
        
        return response()->json([
            'exists' => $exists,
            'message' => $exists ? 'This email is already subscribed!' : 'Email available'
        ]);
    }
}