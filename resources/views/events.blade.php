@extends('layouts.app')

@section('title', 'Events - Zubeg Ideal Tech Hub')

@section('content')
    {{-- Error notification (if any events failed to load) --}}
    @isset($loadError)
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mx-4 my-4 rounded-lg">
        <p class="font-semibold">Heads up:</p>
        <p>{{ $loadError }}</p>
    </div>
    @endisset

    <!-- ==================== HERO SECTION ==================== -->
    <section class="relative pt-32 pb-20 lg:pb-32 hero-pattern overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-10 w-64 h-64 bg-gold-400/10 rounded-full blur-3xl animate-float"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl animate-float" style="animation-delay: -3s;"></div>
            <div class="particle" style="top: 20%; left: 15%; animation-delay: 0s;"></div>
            <div class="particle" style="top: 60%; left: 85%; animation-delay: -2s;"></div>
            <div class="particle" style="top: 80%; left: 25%; animation-delay: -4s;"></div>
            <div class="particle" style="top: 30%; left: 70%; animation-delay: -1s;"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm mb-8 animate-fade-in">
                <a href="{{ url('/') }}" class="text-gray-500 dark:text-gray-400 hover:text-gold-500 transition-colors duration-300">Home</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-gold-500 font-medium">Events</span>
            </nav>

            <!-- Hero Content -->
            <div class="text-center max-w-4xl mx-auto">
                <span class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-red-100 dark:bg-red-900/30 border border-red-200 dark:border-red-800 mb-6 animate-fade-in">
                    <span class="w-2 h-2 rounded-full bg-red-500 live-badge"></span>
                    <span class="text-sm font-medium text-red-600 dark:text-red-400">Live Events Happening Now!</span>
                </span>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 dark:text-white mb-6 animate-slide-up">
                    Discover <span class="text-gradient-gold">Exclusive Events</span>
                </h1>
                
                <p class="text-lg sm:text-xl text-gray-600 dark:text-gray-300 mb-8 animate-slide-up" style="animation-delay: 0.1s;">
                    Flash sales, product launches, tech workshops, and exclusive promotions. Don't miss out on the best deals at Zubeg Ideal Tech Hub!
                </p>

                <!-- Event Stats -->
                <div class="flex flex-wrap justify-center gap-6 sm:gap-12 mb-12 animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="text-center">
                        <div class="text-3xl sm:text-4xl font-bold text-gradient-gold" id="activeEventsCount">{{ $stats['active_events'] }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Active Events</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl sm:text-4xl font-bold text-gradient-gold">{{ $stats['max_discount'] }}%</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Max Discount</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl sm:text-4xl font-bold text-gradient-gold">{{ number_format($stats['total_participants']) }}+</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Happy Participants</div>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center animate-slide-up" style="animation-delay: 0.3s;">
                    <a href="#upcoming-events" class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-gold-400 to-gold-600 rounded-2xl text-white font-semibold text-lg btn-shine hover:glow-gold transition-all duration-300 hover:-translate-y-1">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        View Events
                    </a>
                    <a href="#notify" class="inline-flex items-center justify-center px-8 py-4 border-2 border-gold-400 rounded-2xl text-gold-500 font-semibold text-lg hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300 hover:-translate-y-1">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        Get Notified
                    </a>
                    
                    {{-- ✅ ADD EVENT BUTTON - Only for Admin & Staff --}}
                    @auth
                        @if(auth()->user()->canManageEvents())
                        <button type="button" onclick="openAddEventModal()" class="inline-flex items-center justify-center px-8 py-4 border-2 border-gold-400 rounded-2xl text-gold-500 font-semibold text-lg hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300 hover:-translate-y-1">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Add Event
                        </button>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FEATURED/LIVE EVENT ==================== -->
    @if($featuredEvent)
    <section class="py-16 lg:py-24 bg-gray-50 dark:bg-dark-800 relative overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute -top-20 -right-20 w-96 h-96 bg-gradient-to-br from-gold-400/20 to-transparent rounded-full blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 reveal">
                @if($featuredEvent->is_live)
                <span class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-sm font-semibold mb-4">
                    <span class="w-2 h-2 rounded-full bg-red-500 live-badge"></span>
                    <span>LIVE NOW</span>
                </span>
                @else
                <span class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-semibold mb-4">
                    <span>COMING SOON</span>
                </span>
                @endif
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                    Featured <span class="text-gradient-gold">Event</span>
                </h2>
            </div>

            <!-- Featured Event Card -->
            <div class="reveal">
                <div class="relative bg-white dark:bg-dark-700 rounded-3xl overflow-hidden shadow-2xl border border-gray-100 dark:border-dark-600">
                   <!-- ✅ Edit/Delete buttons for featured event - Only for Admin & Staff -->
                    @auth
                        @if(auth()->user()->canManageEvents())
                            @if($featuredEvent->is_editable || $featuredEvent->is_deletable)
                            <div class="absolute top-4 right-4 z-20 flex space-x-2">
                                {{-- Edit button - Only for future events --}}
                                @if($featuredEvent->is_editable)
                                <button onclick="openEditEventModal({{ $featuredEvent->id }})" class="p-2 bg-white/90 dark:bg-dark-700/90 rounded-lg shadow-lg hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300 group" title="Edit Event">
                                    <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                @endif
                                
                                {{-- Delete button - For ALL events --}}
                                @if($featuredEvent->is_deletable)
                                <button onclick="confirmDeleteEvent({{ $featuredEvent->id }}, '{{ addslashes($featuredEvent->title) }}')" class="p-2 bg-white/90 dark:bg-dark-700/90 rounded-lg shadow-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-all duration-300 group" title="Delete Event">
                                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                                @endif
                            </div>
                            @endif
                        @endif
                    @endauth

                    <div class="grid lg:grid-cols-2 gap-0">
                        <!-- Event Image -->
                        <div class="relative h-72 lg:h-auto overflow-hidden">
                            @if($featuredEvent->is_live)
                            <div class="ribbon bg-red-500 text-white">Live</div>
                            @endif
                            <img src="{{ $featuredEvent->image ? asset($featuredEvent->image) : 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=800' }}" alt="{{ $featuredEvent->title }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            <div class="absolute bottom-6 left-6 right-6">
                                <span class="px-3 py-1 rounded-full bg-{{ $featuredEvent->category_color }}-500 text-white text-sm font-semibold">{{ $featuredEvent->category_label }}</span>
                            </div>
                        </div>

                        <!-- Event Details -->
                        <div class="p-8 lg:p-12 flex flex-col justify-center">
                            <h3 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                                {{ $featuredEvent->title }}
                            </h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-6">
                                {{ $featuredEvent->description }}
                            </p>

                            <!-- Countdown Timer -->
                            <div class="mb-8">
                                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-3">
                                    {{ $featuredEvent->is_live ? 'Sale Ends In:' : 'Starts In:' }}
                                </p>
                                <div class="flex gap-3" id="featuredCountdown" data-target="{{ $featuredEvent->countdown_data['target_timestamp'] }}">
                                    <div class="countdown-box rounded-xl px-4 py-3 text-center min-w-[70px]">
                                        <div class="text-2xl font-bold text-gold-500" id="featured-days">{{ str_pad($featuredEvent->countdown_data['days'], 2, '0', STR_PAD_LEFT) }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Days</div>
                                    </div>
                                    <div class="countdown-box rounded-xl px-4 py-3 text-center min-w-[70px]">
                                        <div class="text-2xl font-bold text-gold-500" id="featured-hours">{{ str_pad($featuredEvent->countdown_data['hours'], 2, '0', STR_PAD_LEFT) }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Hours</div>
                                    </div>
                                    <div class="countdown-box rounded-xl px-4 py-3 text-center min-w-[70px]">
                                        <div class="text-2xl font-bold text-gold-500" id="featured-minutes">{{ str_pad($featuredEvent->countdown_data['minutes'], 2, '0', STR_PAD_LEFT) }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Mins</div>
                                    </div>
                                    <div class="countdown-box rounded-xl px-4 py-3 text-center min-w-[70px]">
                                        <div class="text-2xl font-bold text-gold-500 animate-countdown" id="featured-seconds">{{ str_pad($featuredEvent->countdown_data['seconds'], 2, '0', STR_PAD_LEFT) }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Secs</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Event Meta -->
                            <div class="flex flex-wrap gap-4 mb-8">
                                <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                                    <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span>{{ $featuredEvent->formatted_date }}</span>
                                </div>
                                <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                                    <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <span>{{ number_format($featuredEvent->participants_count) }} Participants</span>
                                </div>
                            </div>

                            <!-- CTA Buttons (smart link logic) -->
                            @php
                                // Smart link: use the event's link first, then fall back to WhatsApp
                                $primaryCtaUrl = $featuredEvent->link ?: url('/products');
                                $primaryCtaIsExternal = $featuredEvent->link && !str_contains($featuredEvent->link, request()->getHost());
                            @endphp

                            <div class="flex flex-col sm:flex-row gap-4">
                                <a href="{{ $primaryCtaUrl }}"
                                   @if($primaryCtaIsExternal) target="_blank" rel="noopener noreferrer" @endif
                                   class="flex-1 flex items-center justify-center px-8 py-4 bg-gradient-to-r from-gold-400 to-gold-600 rounded-xl text-white font-semibold btn-shine hover:glow-gold transition-all duration-300">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                    {{ $featuredEvent->cta_text ?: 'Visit Event' }}
                                </a>
                                <a href="{{ $featuredEvent->whatsapp_link }}" target="_blank" class="flex items-center justify-center px-6 py-4 border-2 border-green-500 rounded-xl text-green-500 font-semibold hover:bg-green-50 dark:hover:bg-green-900/20 transition-all duration-300">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                    </svg>
                                    Inquire
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- ==================== UPCOMING EVENTS ==================== -->
    <section id="upcoming-events" class="py-20 lg:py-32 page-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center mb-12 reveal">
                <span class="inline-block px-4 py-2 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-semibold mb-4">Upcoming Events</span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                    Don't Miss <span class="text-gradient-gold">What's Coming</span>
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                    Mark your calendar for these exciting events and exclusive offers
                </p>
            </div>

            <!-- Event Filters -->
            <div class="flex flex-wrap justify-center gap-3 mb-12 reveal">
                <button class="filter-btn active px-6 py-3 rounded-xl border border-gray-200 dark:border-dark-600 text-sm font-semibold transition-all duration-300" data-filter="all">
                    All Events
                </button>
                <button class="filter-btn px-6 py-3 rounded-xl border border-gray-200 dark:border-dark-600 text-sm font-semibold text-gray-600 dark:text-gray-300 hover:border-gold-400 transition-all duration-300" data-filter="sale">
                    Flash Sales
                </button>
                <button class="filter-btn px-6 py-3 rounded-xl border border-gray-200 dark:border-dark-600 text-sm font-semibold text-gray-600 dark:text-gray-300 hover:border-gold-400 transition-all duration-300" data-filter="launch">
                    Product Launch
                </button>
                <button class="filter-btn px-6 py-3 rounded-xl border border-gray-200 dark:border-dark-600 text-sm font-semibold text-gray-600 dark:text-gray-300 hover:border-gold-400 transition-all duration-300" data-filter="workshop">
                    Workshop
                </button>
                <button class="filter-btn px-6 py-3 rounded-xl border border-gray-200 dark:border-dark-600 text-sm font-semibold text-gray-600 dark:text-gray-300 hover:border-gold-400 transition-all duration-300" data-filter="giveaway">
                    Giveaway
                </button>
            </div>

            <!-- Events Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 stagger-children" id="eventsGrid">
                @forelse($upcomingEvents as $event)
                    @include('partials.event-card', ['event' => $event])
                @empty
                    <div class="col-span-full text-center py-12">
                        <svg class="w-16 h-16 text-gray-300 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-500 dark:text-gray-400 mb-2">No Upcoming Events</h3>
                        <p class="text-gray-400 dark:text-gray-500">Check back soon for exciting events!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==================== PAST EVENTS ==================== -->
    @if($pastEvents->count() > 0)
    <section class="py-20 lg:py-32 bg-gray-50 dark:bg-dark-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="text-center mb-12 reveal">
                <span class="inline-block px-4 py-2 rounded-full bg-gray-200 dark:bg-dark-600 text-gray-600 dark:text-gray-300 text-sm font-semibold mb-4">Past Events</span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                    Events You <span class="text-gradient-gold">Missed</span>
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                    Don't worry! Subscribe to get notified about future events so you never miss out again.
                </p>
            </div>

            <!-- Past Events Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 stagger-children">
                @foreach($pastEvents as $event)
                <div class="relative bg-white dark:bg-dark-700 rounded-2xl overflow-hidden shadow-lg border border-gray-100 dark:border-dark-600 opacity-75">
                    
                    {{-- ✅ Delete button for past events - Only for Admin & Staff --}}
                    @auth
                        @if(auth()->user()->canManageEvents() && $event->is_deletable)
                        <div class="absolute top-2 right-2 z-10">
                            <button onclick="confirmDeleteEvent({{ $event->id }}, '{{ addslashes($event->title) }}')" class="p-2 bg-white/90 dark:bg-dark-700/90 rounded-lg shadow-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-all duration-300" title="Delete Event">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                        @endif
                    @endauth
                    
                    <div class="relative h-40 overflow-hidden grayscale">
                        <img src="{{ $event->image ? asset($event->image) : 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400' }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                            <span class="px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-full">Ended</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <h4 class="font-bold text-gray-900 dark:text-white mb-1">{{ $event->title }}</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $event->formatted_date }}</p>
                        <p class="text-xs text-gold-500 mt-2">{{ number_format($event->participants_count) }} participants</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ==================== EVENT NOTIFICATION SIGNUP ==================== -->
    <section id="notify" class="py-20 lg:py-32 page-pattern relative overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl"></div>
        
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass rounded-3xl p-8 lg:p-12 text-center reveal">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center mx-auto mb-6 shadow-lg animate-bounce-subtle">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                    Never Miss an <span class="text-gradient-gold">Event</span>
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-300 mb-8 max-w-xl mx-auto">
                    Subscribe to get instant notifications about flash sales, product launches, and exclusive promotions.
                </p>
                
                <!-- Notification Form -->
                <form id="notifyForm" class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
                    @csrf
                    <div class="flex-1">
                        <input type="text" name="name" placeholder="Your Name" required class="w-full px-6 py-4 rounded-xl bg-white dark:bg-dark-700 border border-gray-200 dark:border-dark-600 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white placeholder-gray-400">
                    </div>
                    <div class="flex-1">
                        <input type="tel" name="phone" placeholder="WhatsApp Number" required class="w-full px-6 py-4 rounded-xl bg-white dark:bg-dark-700 border border-gray-200 dark:border-dark-600 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white placeholder-gray-400">
                    </div>
                    <button type="submit" class="px-8 py-4 bg-gradient-to-r from-gold-400 to-gold-600 rounded-xl text-white font-semibold btn-shine hover:glow-gold transition-all duration-300 hover:-translate-y-0.5">
                        Notify Me
                    </button>
                </form>
                
                <!-- Success Message -->
                <div id="notifySuccess" class="hidden mt-6 p-4 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
                    <p class="text-green-600 dark:text-green-400 font-medium">🎉 You're all set! We'll notify you about upcoming events via WhatsApp.</p>
                </div>
                
                <!-- Error Message -->
                <div id="notifyError" class="hidden mt-6 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                    <p class="text-red-600 dark:text-red-400 font-medium" id="notifyErrorMessage"></p>
                </div>
                
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-6">
                    By subscribing, you agree to receive event notifications via WhatsApp. We respect your privacy.
                </p>
            </div>
        </div>
    </section>

    @auth
        @if(auth()->user()->canManageEvents())
        <!-- ==================== ADD/EDIT EVENT MODAL ==================== -->
            <div id="eventModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                    <!-- Background overlay -->
                    <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 dark:bg-dark-900 dark:bg-opacity-75" onclick="closeEventModal()"></div>

                    <!-- Modal panel -->
                    <div class="relative inline-block w-full max-w-2xl p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-dark-700 shadow-xl rounded-2xl">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white" id="modalTitle">Add New Event</h3>
                            <button onclick="closeEventModal()" class="p-2 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <form id="eventForm" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="_method" id="formMethod" value="POST">
                            <input type="hidden" name="event_id" id="eventId" value="">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Event Title *</label>
                                    <input type="text" name="title" id="eventTitle" required class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white">
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description *</label>
                                    <textarea name="description" id="eventDescription" rows="3" required class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white resize-none"></textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Category *</label>
                                    <select name="category" id="eventCategory" required class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white">
                                        <option value="sale">Flash Sale</option>
                                        <option value="launch">Product Launch</option>
                                        <option value="workshop">Workshop</option>
                                        <option value="giveaway">Giveaway</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Event Image</label>
                                    <input type="file" name="image" id="eventImage" accept="image/*" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gold-50 file:text-gold-700 hover:file:bg-gold-100">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Start Date & Time *</label>
                                    <input type="datetime-local" name="start_date" id="eventStartDate" required class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">End Date & Time *</label>
                                    <input type="datetime-local" name="end_date" id="eventEndDate" required class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white">
                                </div>

                                {{-- ✅ NEW: EVENT LINK FIELD (replaces Time Display) --}}
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Event Link
                                        <span class="text-gray-400 text-xs font-normal">(URL where the CTA button will redirect)</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                            </svg>
                                        </div>
                                        <input type="url" name="link" id="eventLink" placeholder="https://example.com or https://wa.me/2349051756261" class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white">
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        💡 Tip: Paste any URL — a product page, WhatsApp link, registration form, etc.
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Location</label>
                                    <input type="text" name="location" id="eventLocation" placeholder="Virtual / Physical Address" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Discount Percentage</label>
                                    <input type="number" name="discount_percentage" id="eventDiscount" min="0" max="100" placeholder="e.g., 40" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Prize Value (₦)</label>
                                    <input type="number" name="prize_value" id="eventPrizeValue" min="0" step="0.01" placeholder="e.g., 185000" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Badge Text</label>
                                    <input type="text" name="badge_text" id="eventBadgeText" placeholder="e.g., Up to 40% OFF" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">CTA Button Text</label>
                                    <input type="text" name="cta_text" id="eventCtaText" placeholder="e.g., I'm Interested" class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white">
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">WhatsApp Message <span class="text-gray-400 text-xs font-normal">(Optional fallback if no link is set)</span></label>
                                    <input type="text" name="whatsapp_message" id="eventWhatsappMessage" placeholder="Hello, I'm interested in..." class="w-full px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white">
                                </div>

                                <div class="md:col-span-2">
                                    <label class="flex items-center space-x-3 cursor-pointer">
                                        <input type="checkbox" name="is_featured" id="eventIsFeatured" value="1" class="w-5 h-5 text-gold-500 bg-gray-100 border-gray-300 rounded focus:ring-gold-500 dark:focus:ring-gold-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Mark as Featured Event</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Form Errors -->
                            <div id="formErrors" class="hidden mb-4 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                                <ul class="list-disc list-inside text-red-600 dark:text-red-400 text-sm" id="errorList"></ul>
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button" onclick="closeEventModal()" class="px-6 py-3 rounded-xl border border-gray-200 dark:border-dark-500 text-gray-700 dark:text-gray-300 font-semibold hover:bg-gray-50 dark:hover:bg-dark-600 transition-all duration-300">
                                    Cancel
                                </button>
                                <button type="submit" id="submitBtn" class="px-6 py-3 bg-gradient-to-r from-gold-400 to-gold-600 rounded-xl text-white font-semibold btn-shine hover:glow-gold transition-all duration-300">
                                    <span id="submitBtnText">Create Event</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ==================== DELETE CONFIRMATION MODAL ==================== -->
            <div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                    <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 dark:bg-dark-900 dark:bg-opacity-75" onclick="closeDeleteModal()"></div>

                    <div class="relative inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-dark-700 shadow-xl rounded-2xl">
                        <div class="text-center">
                            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 dark:bg-red-900/30 mb-4">
                                <svg class="h-8 w-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Delete Event</h3>
                            <p class="text-gray-500 dark:text-gray-400 mb-6">
                                Are you sure you want to delete "<span id="deleteEventTitle" class="font-semibold"></span>"? This action cannot be undone.
                            </p>

                            <div class="flex justify-center space-x-4">
                                <button type="button" onclick="closeDeleteModal()" class="px-6 py-3 rounded-xl border border-gray-200 dark:border-dark-500 text-gray-700 dark:text-gray-300 font-semibold hover:bg-gray-50 dark:hover:bg-dark-600 transition-all duration-300">
                                    Cancel
                                </button>
                                <button type="button" onclick="deleteEvent()" id="confirmDeleteBtn" class="px-6 py-3 bg-red-500 hover:bg-red-600 rounded-xl text-white font-semibold transition-all duration-300">
                                    Delete Event
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endauth
    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-6 right-6 z-50 hidden">
        <div class="px-6 py-4 rounded-xl shadow-lg" id="toastContent">
            <p class="font-medium" id="toastMessage"></p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    /**
     * ============================================
     * ZUBEG IDEAL TECH HUB - EVENTS PAGE (LARAVEL)
     * ============================================
     */

    // ==================== CONFIGURATION ====================
    const CONFIG = {
        routes: {
            filter:    '{{ route("events.filter") }}',
            subscribe: '{{ route("events.subscribe") }}',
            store:     '{{ route("events.store") }}',
            edit:      '{{ url("/events") }}',
            update:    '{{ url("/events") }}',
            destroy:   '{{ url("/events") }}',
        },
        csrfToken: '{{ csrf_token() }}',
        canManageEvents: {{ auth()->check() && auth()->user()->canManageEvents() ? 'true' : 'false' }},
    };

    // ==================== DOM ELEMENTS ====================
    const notifyForm    = document.getElementById('notifyForm');
    const notifySuccess = document.getElementById('notifySuccess');
    const notifyError   = document.getElementById('notifyError');
    const filterBtns    = document.querySelectorAll('.filter-btn');
    const eventsGrid    = document.getElementById('eventsGrid');
    const eventModal    = document.getElementById('eventModal');
    const eventForm     = document.getElementById('eventForm');
    const deleteModal   = document.getElementById('deleteModal');

    let eventToDelete = null;

    // ==================== HELPER: SAFE JSON PARSE ====================
    async function safeJsonParse(response) {
        const text = await response.text();
        try {
            return { ok: true, data: JSON.parse(text), status: response.status };
        } catch (e) {
            console.error('❌ Server returned non-JSON response:');
            console.error('Status:', response.status);
            console.error('Body:', text.substring(0, 1000));
            return {
                ok: false,
                data: null,
                status: response.status,
                rawText: text,
                error: `Server error (${response.status}). Check console for details.`
            };
        }
    }

    // ==================== COUNTDOWN TIMER ====================
    function updateCountdown() {
        const countdownElement = document.getElementById('featuredCountdown');
        if (!countdownElement) return;

        const targetTimestamp = parseInt(countdownElement.dataset.target);
        if (!targetTimestamp || isNaN(targetTimestamp)) return;

        const now = Date.now();
        const diff = targetTimestamp - now;

        if (diff > 0) {
            const days    = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours   = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            const daysEl    = document.getElementById('featured-days');
            const hoursEl   = document.getElementById('featured-hours');
            const minutesEl = document.getElementById('featured-minutes');
            const secondsEl = document.getElementById('featured-seconds');

            if (daysEl)    daysEl.textContent    = String(days).padStart(2, '0');
            if (hoursEl)   hoursEl.textContent   = String(hours).padStart(2, '0');
            if (minutesEl) minutesEl.textContent = String(minutes).padStart(2, '0');
            if (secondsEl) secondsEl.textContent = String(seconds).padStart(2, '0');
        } else {
            location.reload();
        }
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();

    // ==================== EVENT FILTERS ====================
    filterBtns.forEach(btn => {
        btn.addEventListener('click', async () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.dataset.filter;

            try {
                const response = await fetch(CONFIG.routes.filter, {
                    method: 'POST',
                    headers: {
                        'Content-Type':     'application/json',
                        'X-CSRF-TOKEN':     CONFIG.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept':           'application/json',
                    },
                    body: JSON.stringify({ category: filter }),
                });

                const result = await safeJsonParse(response);

                if (!result.ok) {
                    throw new Error(result.error);
                }

                if (result.data.success) {
                    eventsGrid.innerHTML = result.data.html;
                    initScrollReveal();
                } else {
                    throw new Error(result.data.message || 'Filter failed');
                }
            } catch (error) {
                console.error('Filter error:', error);
                showToast(error.message || 'Failed to filter events', 'error');
            }
        });
    });

    // ==================== NOTIFICATION FORM ====================
    if (notifyForm) {
        notifyForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData     = new FormData(notifyForm);
            const submitBtn    = notifyForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="animate-spin inline-block">⏳</span> Processing...';

            try {
                const response = await fetch(CONFIG.routes.subscribe, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN':     CONFIG.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept':           'application/json',
                    },
                    body: formData,
                });

                const result = await safeJsonParse(response);

                if (!result.ok) {
                    throw new Error(result.error);
                }

                if (result.data.success) {
                    notifyForm.classList.add('hidden');
                    notifySuccess.classList.remove('hidden');
                    notifyError.classList.add('hidden');
                    notifyForm.reset();

                    setTimeout(() => {
                        notifySuccess.classList.add('hidden');
                        notifyForm.classList.remove('hidden');
                    }, 5000);
                } else {
                    throw new Error(result.data.message || 'Subscription failed');
                }
            } catch (error) {
                notifyError.classList.remove('hidden');
                document.getElementById('notifyErrorMessage').textContent =
                    error.message || 'Something went wrong. Please try again.';
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        });
    }

    // =================================================================
    // ==================== ADMIN-ONLY FUNCTIONS =======================
    // =================================================================

    if (CONFIG.canManageEvents && eventForm) {

        // ==================== ADD EVENT MODAL ====================
        window.openAddEventModal = function() {
            document.getElementById('modalTitle').textContent    = 'Add New Event';
            document.getElementById('submitBtnText').textContent = 'Create Event';
            document.getElementById('formMethod').value          = 'POST';
            document.getElementById('eventId').value             = '';

            eventForm.reset();
            eventForm.action = CONFIG.routes.store;

            const errEl = document.getElementById('formErrors');
            if (errEl) errEl.classList.add('hidden');

            eventModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        };

        // ==================== EDIT EVENT MODAL ====================
        window.openEditEventModal = async function(eventId) {
            try {
                const response = await fetch(`${CONFIG.routes.edit}/${eventId}/edit`, {
                    method: 'GET',
                    headers: {
                        'Accept':           'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN':     CONFIG.csrfToken,
                    },
                });

                const result = await safeJsonParse(response);

                if (!result.ok) {
                    throw new Error(result.error);
                }

                if (!result.data.success) {
                    showToast(result.data.message || 'Cannot edit this event', 'error');
                    return;
                }

                const event = result.data.event;

                document.getElementById('modalTitle').textContent    = 'Edit Event';
                document.getElementById('submitBtnText').textContent = 'Update Event';
                document.getElementById('formMethod').value          = 'PUT';
                document.getElementById('eventId').value             = event.id;

                setFieldValue('eventTitle',           event.title);
                setFieldValue('eventDescription',     event.description);
                setFieldValue('eventCategory',        event.category || 'sale');
                setFieldValue('eventStartDate',       formatDateTimeLocal(event.start_date));
                setFieldValue('eventEndDate',         formatDateTimeLocal(event.end_date));
                setFieldValue('eventLink',            event.link);             // ✅ CHANGED FROM eventTime
                setFieldValue('eventLocation',        event.location);
                setFieldValue('eventDiscount',        event.discount_percentage);
                setFieldValue('eventPrizeValue',      event.prize_value);
                setFieldValue('eventBadgeText',       event.badge_text);
                setFieldValue('eventCtaText',         event.cta_text);
                setFieldValue('eventWhatsappMessage', event.whatsapp_message);

                const featuredEl = document.getElementById('eventIsFeatured');
                if (featuredEl) featuredEl.checked = !!event.is_featured;

                const errEl = document.getElementById('formErrors');
                if (errEl) errEl.classList.add('hidden');

                eventModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } catch (error) {
                console.error('Edit error:', error);
                showToast(error.message || 'Failed to load event details', 'error');
            }
        };

        // ==================== HELPER: SAFE FIELD SETTER ====================
        function setFieldValue(id, value) {
            const el = document.getElementById(id);
            if (el) el.value = value ?? '';
        }

        // ==================== HELPER: DATETIME FORMATTING ====================
        function formatDateTimeLocal(dateString) {
            if (!dateString) return '';
            try {
                const date = new Date(dateString);
                if (isNaN(date.getTime())) return '';

                const pad  = (n) => String(n).padStart(2, '0');
                const yyyy = date.getFullYear();
                const mm   = pad(date.getMonth() + 1);
                const dd   = pad(date.getDate());
                const hh   = pad(date.getHours());
                const min  = pad(date.getMinutes());

                return `${yyyy}-${mm}-${dd}T${hh}:${min}`;
            } catch (e) {
                console.error('Date format error:', e);
                return '';
            }
        }

        // ==================== CLOSE EVENT MODAL ====================
        window.closeEventModal = function() {
            eventModal.classList.add('hidden');
            document.body.style.overflow = '';
            eventForm.reset();

            const errEl = document.getElementById('formErrors');
            if (errEl) errEl.classList.add('hidden');
        };

        // ==================== EVENT FORM SUBMISSION ====================
        eventForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const errEl = document.getElementById('formErrors');
            if (errEl) errEl.classList.add('hidden');

            const formData      = new FormData(eventForm);
            const method        = document.getElementById('formMethod').value;
            const eventId       = document.getElementById('eventId').value;
            const submitBtn     = document.getElementById('submitBtn');
            const submitBtnText = document.getElementById('submitBtnText');
            const originalText  = submitBtnText.textContent;

            let url = CONFIG.routes.store;
            if (method === 'PUT' && eventId) {
                url = `${CONFIG.routes.update}/${eventId}`;
                formData.append('_method', 'PUT');
            }

            console.log('🚀 Submitting event form');
            console.log('   URL:', url);
            console.log('   Method:', method);
            console.log('   Data:');
            for (let [key, value] of formData.entries()) {
                console.log(`     ${key}:`, value);
            }

            submitBtn.disabled = true;
            submitBtnText.innerHTML = '<span class="animate-spin inline-block">⏳</span> Processing...';

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN':     CONFIG.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept':           'application/json',
                    },
                    body: formData,
                });

                console.log('📥 Response status:', response.status);

                const result = await safeJsonParse(response);

                if (!result.ok) {
                    throw new Error(result.error);
                }

                if (response.status === 422) {
                    if (result.data.errors) {
                        displayFormErrors(result.data.errors);
                        showToast(result.data.message || 'Please correct the errors below.', 'error');
                    } else {
                        throw new Error(result.data.message || 'Validation failed');
                    }
                    return;
                }

                if (result.data.success) {
                    showToast(result.data.message || 'Event saved!', 'success');
                    closeEventModal();
                    setTimeout(() => location.reload(), 1000);
                } else if (result.data.errors) {
                    displayFormErrors(result.data.errors);
                } else {
                    throw new Error(result.data.message || 'Something went wrong');
                }

            } catch (error) {
                console.error('Submit error:', error);
                showToast(error.message || 'Failed to save event', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtnText.textContent = originalText;
            }
        });

        // ==================== DISPLAY VALIDATION ERRORS ====================
        function displayFormErrors(errors) {
            const errorContainer = document.getElementById('formErrors');
            const errorList      = document.getElementById('errorList');

            if (!errorContainer || !errorList) {
                console.warn('Error display elements not found in DOM');
                return;
            }

            errorList.innerHTML = '';

            document.querySelectorAll('.border-red-500').forEach(el => {
                el.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
            });

            Object.entries(errors).forEach(([field, messages]) => {
                const messageArray = Array.isArray(messages) ? messages : [messages];

                messageArray.forEach(msg => {
                    const li = document.createElement('li');
                    li.textContent = msg;
                    errorList.appendChild(li);
                });

                const fieldEl = document.querySelector(`[name="${field}"]`);
                if (fieldEl) {
                    fieldEl.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                }
            });

            errorContainer.classList.remove('hidden');
            errorContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // ==================== DELETE EVENT ====================
        window.confirmDeleteEvent = function(eventId, eventTitle) {
            eventToDelete = eventId;
            const titleEl = document.getElementById('deleteEventTitle');
            if (titleEl) titleEl.textContent = eventTitle;

            deleteModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        };

        window.closeDeleteModal = function() {
            deleteModal.classList.add('hidden');
            document.body.style.overflow = '';
            eventToDelete = null;
        };

        window.deleteEvent = async function() {
            if (!eventToDelete) return;

            const deleteBtn    = document.getElementById('confirmDeleteBtn');
            const originalText = deleteBtn.textContent;
            deleteBtn.disabled = true;
            deleteBtn.textContent = 'Deleting...';

            try {
                const response = await fetch(`${CONFIG.routes.destroy}/${eventToDelete}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN':     CONFIG.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept':           'application/json',
                    },
                });

                const result = await safeJsonParse(response);

                if (!result.ok) {
                    throw new Error(result.error);
                }

                if (result.data.success) {
                    showToast(result.data.message || 'Event deleted', 'success');
                    closeDeleteModal();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    throw new Error(result.data.message || 'Failed to delete event');
                }
            } catch (error) {
                console.error('Delete error:', error);
                showToast(error.message || 'Failed to delete event', 'error');
            } finally {
                deleteBtn.disabled = false;
                deleteBtn.textContent = originalText;
            }
        };

    } // end if CONFIG.canManageEvents

    // ==================== TOAST NOTIFICATIONS ====================
    function showToast(message, type = 'success') {
        const toast        = document.getElementById('toast');
        const toastContent = document.getElementById('toastContent');
        const toastMessage = document.getElementById('toastMessage');

        if (!toast || !toastContent || !toastMessage) {
            console.warn('Toast elements not found, falling back to console:', message);
            return;
        }

        toastMessage.textContent = message;

        if (type === 'success') {
            toastContent.className = 'px-6 py-4 rounded-xl shadow-lg bg-green-500 text-white';
        } else if (type === 'error') {
            toastContent.className = 'px-6 py-4 rounded-xl shadow-lg bg-red-500 text-white';
        } else {
            toastContent.className = 'px-6 py-4 rounded-xl shadow-lg bg-gray-800 text-white';
        }

        toast.classList.remove('hidden');

        setTimeout(() => {
            toast.classList.add('hidden');
        }, 3000);
    }

    // ==================== SHARE BUTTON FUNCTIONALITY ====================
    document.querySelectorAll('.share-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const card       = btn.closest('.event-card');
            const eventTitle = card.querySelector('h3').textContent;

            if (navigator.share) {
                try {
                    await navigator.share({
                        title: eventTitle,
                        text:  `Check out this event at Zubeg Ideal Tech Hub: ${eventTitle}`,
                        url:   window.location.href
                    });
                } catch (err) {
                    console.log('Share cancelled');
                }
            } else {
                const shareText = `Check out this event at Zubeg Ideal Tech Hub: ${eventTitle} - ${window.location.href}`;
                navigator.clipboard.writeText(shareText);
                showToast('Link copied to clipboard!', 'info');
            }
        });
    });

    // ==================== SCROLL REVEAL ====================
    function initScrollReveal() {
        const revealElements = document.querySelectorAll('.reveal, .stagger-children');

        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        revealElements.forEach(element => observer.observe(element));
    }

    initScrollReveal();

    // ==================== CONSOLE BRANDING ====================
    console.log(
        '%c🚀 Zubeg Ideal Tech Hub - Events Page (Laravel)',
        'font-size: 20px; font-weight: bold; color: #D4AF37;'
    );
    console.log('✅ Events Page initialized successfully!');
    console.log('🔐 Can manage events:', CONFIG.canManageEvents);
</script>
@endpush