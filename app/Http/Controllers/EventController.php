<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventNotification;
use App\Models\EventInterest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;

class EventController extends Controller
{
    /**
     * Display the events page.
     */
    public function index(Request $request)
    {
        try {
            // Keep all event statuses up to date
            $this->updateAllEventStatuses();

            // ── Featured event: prefer live > upcoming > any live ──
            $featuredEvent = Event::featured()->live()->first()
                ?? Event::featured()->upcoming()->first()
                ?? Event::live()->first();

            // ── Upcoming events (excluding the featured one) ──
            $upcomingQuery = Event::active()->orderBy('start_date', 'asc');

            if ($featuredEvent) {
                $upcomingQuery->where('id', '!=', $featuredEvent->id);
            }

            $upcomingEvents = $upcomingQuery->get();

            // ── Past events (limit 4) ──
            $pastEvents = Event::ended()
                ->orderBy('end_date', 'desc')
                ->limit(4)
                ->get();

            // ── Statistics ──
            $stats = [
                'active_events'      => Event::active()->count(),
                'max_discount'       => (int) (Event::active()->max('discount_percentage') ?? 0),
                'total_participants' => (int) Event::sum('participants_count'),
            ];

            return view('events', compact(
                'featuredEvent',
                'upcomingEvents',
                'pastEvents',
                'stats'
            ));

        } catch (Exception $e) {
            Log::error('Events index page failed', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile(),
            ]);

            // Render the page with empty defaults rather than 500ing.
            return view('events', [
                'featuredEvent'  => null,
                'upcomingEvents' => collect(),
                'pastEvents'     => collect(),
                'stats'          => [
                    'active_events'      => 0,
                    'max_discount'       => 0,
                    'total_participants' => 0,
                ],
                'loadError'      => 'Some events could not be loaded.',
            ]);
        }
    }

    /**
     * Filter events by category (AJAX).
     */
    public function filter(Request $request)
    {
        try {
            $category = $request->input('category', 'all');

            $events = Event::active()
                ->byCategory($category)
                ->orderBy('start_date', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'html'    => view('partials.event-cards', compact('events'))->render(),
                'count'   => $events->count(),
            ]);

        } catch (Exception $e) {
            Log::error('Event filter failed', [
                'error'    => $e->getMessage(),
                'category' => $request->input('category'),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to filter events: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a notification subscription.
     */
    public function subscribe(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name'  => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'email' => 'nullable|email|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please correct the highlighted fields.',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $existing = EventNotification::where('phone', $request->phone)->first();

            if ($existing) {
                $existing->update([
                    'name'          => $request->name,
                    'email'         => $request->email ?: $existing->email,
                    'is_subscribed' => true,
                ]);
            } else {
                EventNotification::create([
                    'name'          => $request->name,
                    'phone'         => $request->phone,
                    'email'         => $request->email,
                    'is_subscribed' => true,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'You have been subscribed successfully!',
            ]);

        } catch (Exception $e) {
            Log::error('Event subscription failed', [
                'error' => $e->getMessage(),
                'data'  => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Subscription failed. Please try again.',
            ], 500);
        }
    }

    /**
     * Track interest in an event.
     */
    public function interest(Request $request, Event $event)
    {
        try {
            // Prevent duplicate interest from the same IP within 24 hours
            $existing = EventInterest::where('event_id', $event->id)
                ->where('ip_address', $request->ip())
                ->where('created_at', '>', Carbon::now()->subHours(24))
                ->exists();

            if (!$existing) {
                EventInterest::create([
                    'event_id'   => $event->id,
                    'ip_address' => $request->ip(),
                ]);

                $event->incrementParticipants();
            }

            return response()->json([
                'success'            => true,
                'participants_count' => $event->fresh()->participants_count,
            ]);

        } catch (Exception $e) {
            Log::error('Event interest tracking failed', [
                'error'    => $e->getMessage(),
                'event_id' => $event->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to register interest.',
            ], 500);
        }
    }

    /**
     * Show create event form.
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a new event.
     */
    public function store(Request $request)
    {
        try {
            // ── STEP 1: Normalize dates BEFORE validation ──────
            $this->normalizeDateInputs($request);

            // ── STEP 2: Normalize the link (add https:// if user forgot)
            $this->normalizeLink($request);

            // ── STEP 3: Normalize checkbox values ──────────────
            $request->merge([
                'is_featured' => $request->boolean('is_featured'),
            ]);

            // ── STEP 4: Validate ───────────────────────────────
            $validator = Validator::make($request->all(), [
                'title'               => 'required|string|max:255',
                'description'         => 'required|string',
                'category'            => 'required|in:sale,launch,workshop,giveaway',
                'start_date'          => 'required|date',
                'end_date'            => 'required|date|after_or_equal:start_date',
                'image'               => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'time'                => 'nullable|string|max:50',
                'location'            => 'nullable|string|max:255',
                'link'                => 'nullable|url|max:500',
                'discount_percentage' => 'nullable|integer|min:0|max:100',
                'prize_value'         => 'nullable|numeric|min:0',
                'is_featured'         => 'nullable|boolean',
                'cta_text'            => 'nullable|string|max:50',
                'badge_text'          => 'nullable|string|max:50',
                'whatsapp_message'    => 'nullable|string|max:500',
            ], [
                'end_date.after_or_equal' => 'The end date must be the same as or after the start date.',
                'category.in'             => 'Please choose a valid category.',
                'image.max'               => 'Image must be smaller than 5MB.',
                'link.url'                => 'Please enter a valid URL (e.g., https://example.com).',
            ]);

            if ($validator->fails()) {
                return $this->jsonOrRedirect($request, [
                    'success' => false,
                    'message' => 'Please correct the highlighted fields.',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $data = $validator->validated();

            // ── STEP 5: Generate unique slug ───────────────────
            $data['slug'] = $this->generateUniqueSlug($data['title']);

            // ── STEP 6: Handle image upload ────────────────────
            if ($request->hasFile('image')) {
                $data['image'] = $this->uploadImage($request->file('image'), $data['title']);
            }

            // ── STEP 7: Set default status based on dates ──────
            $data['status']  = $this->determineStatus($data['start_date'], $data['end_date']);
            $data['is_live'] = $data['status'] === 'live';

            // ── STEP 8: Create the event ───────────────────────
            $event = Event::create($data);

            Log::info('Event created', ['id' => $event->id, 'title' => $event->title]);

            return $this->jsonOrRedirect($request, [
                'success'  => true,
                'message'  => 'Event created successfully!',
                'event'    => $event,
                'redirect' => route('events.index'),
            ], 201);

        } catch (Exception $e) {
            Log::error('Event creation failed', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile(),
                'data'  => $request->except(['image']),
            ]);

            return $this->jsonOrRedirect($request, [
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Return event data for editing (AJAX) or show edit form.
     */
    public function edit(Request $request, Event $event)
    {
        try {
            if ($request->ajax() || $request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'event'   => $event,
                ]);
            }

            return view('events.edit', compact('event'));

        } catch (Exception $e) {
            Log::error('Event edit fetch failed', [
                'error'    => $e->getMessage(),
                'event_id' => $event->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to load event: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update an existing event.
     */
    public function update(Request $request, Event $event)
    {
        try {
            // ── STEP 1: Normalize dates ────────────────────────
            $this->normalizeDateInputs($request);

            // ── STEP 2: Normalize the link ─────────────────────
            $this->normalizeLink($request);

            // ── STEP 3: Normalize checkbox ─────────────────────
            $request->merge([
                'is_featured' => $request->boolean('is_featured'),
            ]);

            // ── STEP 4: Validate ───────────────────────────────
            $validator = Validator::make($request->all(), [
                'title'               => 'required|string|max:255',
                'description'         => 'required|string',
                'category'            => 'required|in:sale,launch,workshop,giveaway',
                'start_date'          => 'required|date',
                'end_date'            => 'required|date|after_or_equal:start_date',
                'image'               => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'time'                => 'nullable|string|max:50',
                'location'            => 'nullable|string|max:255',
                'link'                => 'nullable|url|max:500',
                'discount_percentage' => 'nullable|integer|min:0|max:100',
                'prize_value'         => 'nullable|numeric|min:0',
                'is_featured'         => 'nullable|boolean',
                'cta_text'            => 'nullable|string|max:50',
                'badge_text'          => 'nullable|string|max:50',
                'whatsapp_message'    => 'nullable|string|max:500',
            ], [
                'end_date.after_or_equal' => 'The end date must be the same as or after the start date.',
                'link.url'                => 'Please enter a valid URL (e.g., https://example.com).',
            ]);

            if ($validator->fails()) {
                return $this->jsonOrRedirect($request, [
                    'success' => false,
                    'message' => 'Please correct the highlighted fields.',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $data = $validator->validated();

            // ── STEP 5: Handle image upload (replace old) ──────
            if ($request->hasFile('image')) {
                $this->deleteEventImage($event->image);
                $data['image'] = $this->uploadImage($request->file('image'), $data['title']);
            }

            // ── STEP 6: Update slug if title changed ───────────
            if ($event->title !== $data['title']) {
                $data['slug'] = $this->generateUniqueSlug($data['title'], $event->id);
            }

            // ── STEP 7: Update status based on new dates ───────
            $data['status']  = $this->determineStatus($data['start_date'], $data['end_date']);
            $data['is_live'] = $data['status'] === 'live';

            // ── STEP 8: Update event ───────────────────────────
            $event->update($data);

            Log::info('Event updated', ['id' => $event->id, 'title' => $event->title]);

            return $this->jsonOrRedirect($request, [
                'success'  => true,
                'message'  => 'Event updated successfully!',
                'event'    => $event->fresh(),
                'redirect' => route('events.index'),
            ]);

        } catch (Exception $e) {
            Log::error('Event update failed', [
                'error'    => $e->getMessage(),
                'line'     => $e->getLine(),
                'event_id' => $event->id,
                'data'     => $request->except(['image']),
            ]);

            return $this->jsonOrRedirect($request, [
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete an event.
     */
    public function destroy(Request $request, Event $event)
    {
        try {
            $this->deleteEventImage($event->image);

            $eventTitle = $event->title;
            $event->delete();

            Log::info('Event deleted', ['title' => $eventTitle]);

            return $this->jsonOrRedirect($request, [
                'success'  => true,
                'message'  => 'Event deleted successfully!',
                'redirect' => route('events.index'),
            ]);

        } catch (Exception $e) {
            Log::error('Event delete failed', [
                'error'    => $e->getMessage(),
                'event_id' => $event->id,
            ]);

            return $this->jsonOrRedirect($request, [
                'success' => false,
                'message' => 'Failed to delete event: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get countdown data for an event (AJAX).
     */
    public function countdown(Event $event)
    {
        try {
            return response()->json([
                'success'   => true,
                'countdown' => $event->countdown_data,
                'status'    => $event->status,
                'is_live'   => $event->is_live,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load countdown: ' . $e->getMessage(),
            ], 500);
        }
    }

    // =================================================================
    // ==================== PRIVATE HELPER METHODS =====================
    // =================================================================

    /**
     * Normalize date inputs from HTML datetime-local format into MySQL datetime.
     */
    private function normalizeDateInputs(Request $request): void
    {
        if ($request->filled('start_date')) {
            try {
                $request->merge([
                    'start_date' => Carbon::parse($request->input('start_date'))
                        ->format('Y-m-d H:i:s'),
                ]);
            } catch (Exception $e) {
                // Leave value as-is so validator can flag it
            }
        }

        if ($request->filled('end_date')) {
            try {
                $request->merge([
                    'end_date' => Carbon::parse($request->input('end_date'))
                        ->format('Y-m-d H:i:s'),
                ]);
            } catch (Exception $e) {
                // Leave value as-is
            }
        }
    }

    /**
     * Normalize the link input.
     * Auto-prepends "https://" if the user didn't include a protocol,
     * so they can paste "google.com" or "wa.me/2349051756261" without failing URL validation.
     */
    private function normalizeLink(Request $request): void
    {
        $link = trim((string) $request->input('link'));

        // If empty, leave as null
        if ($link === '') {
            $request->merge(['link' => null]);
            return;
        }

        // If it doesn't start with http://, https://, or //, add https://
        if (!preg_match('#^(https?:)?//#i', $link)) {
            $link = 'https://' . $link;
        }

        $request->merge(['link' => $link]);
    }

    /**
     * Generate a unique URL slug for an event.
     */
    private function generateUniqueSlug(string $title, ?int $ignoreEventId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug     = $baseSlug;
        $counter  = 1;

        while (true) {
            $query = Event::where('slug', $slug);

            if ($ignoreEventId) {
                $query->where('id', '!=', $ignoreEventId);
            }

            if (!$query->exists()) {
                break;
            }

            $slug = $baseSlug . '-' . $counter;
            $counter++;

            if ($counter > 1000) {
                $slug = $baseSlug . '-' . time();
                break;
            }
        }

        return $slug;
    }

    /**
     * Upload an event image to public/uploads/events.
     */
    private function uploadImage($file, string $title): string
    {
        $uploadDir = public_path('uploads/events');

        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $extension = $file->getClientOriginalExtension();
        $filename  = time() . '_' . Str::slug($title) . '.' . $extension;

        $file->move($uploadDir, $filename);

        return 'uploads/events/' . $filename;
    }

    /**
     * Delete an event image file from the public folder.
     */
    private function deleteEventImage(?string $imagePath): void
    {
        if (!$imagePath) return;

        $fullPath = public_path($imagePath);

        if (File::exists($fullPath)) {
            try {
                File::delete($fullPath);
            } catch (Exception $e) {
                Log::warning('Failed to delete event image', [
                    'path'  => $fullPath,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Determine an event's status based on its start/end dates.
     */
    private function determineStatus(string $startDate, string $endDate): string
    {
        $now   = Carbon::now();
        $start = Carbon::parse($startDate);
        $end   = Carbon::parse($endDate);

        if ($now->lt($start))            return 'upcoming';
        if ($now->between($start, $end)) return 'live';
        return 'ended';
    }

    /**
     * Update statuses across all events.
     */
    private function updateAllEventStatuses(): void
    {
        try {
            $now = Carbon::now();

            // Upcoming → Live
            Event::where('status', 'upcoming')
                ->where('start_date', '<=', $now)
                ->where('end_date', '>=', $now)
                ->update([
                    'status'  => 'live',
                    'is_live' => true,
                ]);

            // Live → Ended
            Event::where('status', 'live')
                ->where('end_date', '<', $now)
                ->update([
                    'status'  => 'ended',
                    'is_live' => false,
                ]);

            // Upcoming → Ended (if start was missed entirely)
            Event::where('status', 'upcoming')
                ->where('end_date', '<', $now)
                ->update([
                    'status'  => 'ended',
                    'is_live' => false,
                ]);

        } catch (Exception $e) {
            Log::warning('Status update failed', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Return either a JSON response (for AJAX) or a redirect (for HTML requests).
     */
    private function jsonOrRedirect(Request $request, array $data, int $status = 200)
    {
        $isAjax = $request->ajax()
            || $request->expectsJson()
            || $request->wantsJson()
            || $request->isXmlHttpRequest()
            || $request->header('X-Requested-With') === 'XMLHttpRequest'
            || $request->header('Accept') === 'application/json'
            || str_contains((string) $request->header('Accept'), 'application/json');

        if ($isAjax) {
            return response()->json($data, $status);
        }

        if ($data['success'] ?? false) {
            $redirect = $data['redirect'] ?? route('events.index');
            return redirect($redirect)->with('success', $data['message'] ?? '');
        }

        return redirect()->back()
            ->withInput($request->except(['image']))
            ->withErrors($data['errors'] ?? ['general' => $data['message'] ?? 'An error occurred.']);
    }
}