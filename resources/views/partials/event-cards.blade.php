@forelse($events as $event)
    @include('partials.event-card', ['event' => $event])
@empty
    <div class="col-span-full text-center py-12">
        <svg class="w-16 h-16 text-gray-300 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <h3 class="text-xl font-semibold text-gray-500 dark:text-gray-400 mb-2">No Events Found</h3>
        <p class="text-gray-400 dark:text-gray-500">No events match your selected filter.</p>
    </div>
@endforelse