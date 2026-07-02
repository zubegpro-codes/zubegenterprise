<!-- Event Card -->
<div class="event-card bg-white dark:bg-dark-700 rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl border border-gray-100 dark:border-dark-600" data-category="{{ $event->category }}">
    <div class="relative h-56 overflow-hidden">
        <img src="{{ $event->image ? asset($event->image) : 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600' }}" alt="{{ $event->title }}" class="event-image w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
        
        <!-- Category Badge -->
        <div class="absolute top-4 left-4">
            @php
                $categoryColors = [
                    'sale'     => 'red',
                    'launch'   => 'purple',
                    'workshop' => 'blue',
                    'giveaway' => 'yellow',
                ];
                $color = $categoryColors[$event->category] ?? 'gold';
            @endphp
            <span class="px-3 py-1 rounded-full bg-{{ $color }}-500 text-white text-xs font-semibold">{{ $event->category_label }}</span>
        </div>
        
        <!-- Badge Text (Discount/Free/etc) -->
        @if($event->badge_text)
        <div class="absolute top-4 right-4">
            <span class="px-3 py-1 rounded-full bg-gold-500 text-white text-xs font-semibold">{{ $event->badge_text }}</span>
        </div>
        @elseif($event->discount_percentage)
        <div class="absolute top-4 right-4">
            <span class="px-3 py-1 rounded-full bg-gold-500 text-white text-xs font-semibold">Up to {{ $event->discount_percentage }}% OFF</span>
        </div>
        @elseif($event->category === 'workshop' && $event->prize_value == 0)
        <div class="absolute top-4 right-4">
            <span class="px-3 py-1 rounded-full bg-green-500 text-white text-xs font-semibold">FREE</span>
        </div>
        @endif

        <!-- ✅ Edit/Delete buttons - Only for Admin & Staff -->
        @auth
            @if(auth()->user()->canManageEvents())
                @if($event->is_editable || $event->is_deletable)
                <div class="absolute top-12 right-4 flex flex-col space-y-2">
                    {{-- Edit button - Only for future events --}}
                    @if($event->is_editable)
                    <button onclick="openEditEventModal({{ $event->id }})" class="p-2 bg-white/90 dark:bg-dark-700/90 rounded-lg shadow-lg hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300" title="Edit Event">
                        <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                    @endif
                    
                    {{-- Delete button - For ALL events --}}
                    @if($event->is_deletable)
                    <button onclick="confirmDeleteEvent({{ $event->id }}, '{{ addslashes($event->title) }}')" class="p-2 bg-white/90 dark:bg-dark-700/90 rounded-lg shadow-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-all duration-300" title="Delete Event">
                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                    @endif
                </div>
                @endif
            @endif
        @endauth

        <div class="absolute bottom-4 left-4 right-4">
            <div class="flex items-center space-x-2 text-white text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span>{{ $event->formatted_date }}</span>
            </div>
        </div>
    </div>
    <div class="p-6">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">{{ $event->title }}</h3>
        <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">{{ Str::limit($event->description, 120) }}</p>
        
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>{{ $event->location ?? 'TBA' }}</span>
            </div>
            <div class="flex items-center space-x-1">
                <div class="w-6 h-6 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center">
                    <svg class="w-3 h-3 text-gold-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                    </svg>
                </div>
                <span class="text-xs text-gray-500 dark:text-gray-400">{{ number_format($event->participants_count) }} interested</span>
            </div>
        </div>

        @if($event->category === 'giveaway' && $event->prize_value)
        <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400 mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>Prize: ₦{{ number_format($event->prize_value) }}</span>
        </div>
        @endif

        {{-- ============================================================ --}}
        {{-- ✅ SMART CTA BUTTON - Uses link if set, else WhatsApp        --}}
        {{-- ============================================================ --}}
        @php
            // Determine the CTA URL based on what's available
            if (!empty($event->link)) {
                // Priority 1: Use the custom link the admin set
                $ctaUrl   = $event->link;
                $linkType = 'custom';
            } elseif (!empty($event->whatsapp_message)) {
                // Priority 2: Fall back to WhatsApp message
                $ctaUrl   = $event->whatsapp_link;
                $linkType = 'whatsapp';
            } else {
                // Priority 3: Default WhatsApp inquiry
                $ctaUrl   = 'https://wa.me/2349051756261?text=' . urlencode("Hello, I'm interested in: " . $event->title);
                $linkType = 'whatsapp';
            }
        @endphp

        <div class="flex gap-3">
            <a href="{{ $ctaUrl }}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="flex-1 flex items-center justify-center px-4 py-3 bg-gradient-to-r from-gold-400 to-gold-600 rounded-xl text-white text-sm font-semibold btn-shine hover:glow-gold transition-all duration-300">
                
                {{-- Show appropriate icon based on link type --}}
                @if($linkType === 'whatsapp')
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
                    </svg>
                @else
                    {{-- External link icon for custom URLs --}}
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                @endif
                
                <span>{{ $event->cta_text ?? "I'm Interested" }}</span>
            </a>
            
            <button class="share-btn p-3 rounded-xl border border-gray-200 dark:border-dark-600 hover:border-gold-400 transition-all duration-300 group" title="Share Event">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-gold-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                </svg>
            </button>
        </div>
    </div>
</div>