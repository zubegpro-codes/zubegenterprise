<?php

namespace Database\Seeders;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Mega Weekend Flash Sale 🔥',
                'slug' => 'mega-weekend-flash-sale',
                'description' => 'Get up to 50% off on selected laptops, phones, and accessories. Limited stock available! This is our biggest sale of the season.',
                'category' => 'sale',
                'start_date' => Carbon::now()->subDay(),
                'end_date' => Carbon::now()->addDays(2),
                'time' => '9:00 AM - 9:00 PM WAT',
                'discount_percentage' => 50,
                'is_featured' => true,
                'is_live' => true,
                'participants_count' => 458,
                'status' => 'live',
                'whatsapp_message' => "Hello, I'm interested in the Mega Weekend Flash Sale",
            ],
            [
                'title' => 'iPhone 16 Series Launch Day',
                'slug' => 'iphone-16-launch',
                'description' => 'Be the first to get your hands on the new iPhone 16 series. Pre-order bonuses and exclusive gifts for early buyers!',
                'category' => 'launch',
                'start_date' => Carbon::now()->addDays(20),
                'end_date' => Carbon::now()->addDays(20),
                'time' => '10:00 AM WAT',
                'is_featured' => false,
                'participants_count' => 120,
                'status' => 'upcoming',
                'whatsapp_message' => "Hello, I'm interested in the iPhone 16 Launch event",
            ],
            [
                'title' => "Valentine's Day Special ❤️",
                'slug' => 'valentines-day-special',
                'description' => 'Gift your loved ones premium tech! Up to 40% off on selected phones and accessories. Perfect gifts await!',
                'category' => 'sale',
                'start_date' => Carbon::now()->addDays(15),
                'end_date' => Carbon::now()->addDays(19),
                'time' => '5 Days Event',
                'discount_percentage' => 40,
                'badge_text' => 'Up to 40% OFF',
                'is_featured' => false,
                'participants_count' => 256,
                'status' => 'upcoming',
                'whatsapp_message' => "Hello, I'm interested in the Valentine's Day Sale",
            ],
            [
                'title' => 'Smartphone Photography Masterclass 📸',
                'slug' => 'smartphone-photography-masterclass',
                'description' => 'Learn pro tips to take stunning photos with your smartphone. Free virtual workshop with Q&A session!',
                'category' => 'workshop',
                'start_date' => Carbon::now()->addDays(25),
                'end_date' => Carbon::now()->addDays(25),
                'time' => '2:00 PM WAT (Virtual)',
                'location' => 'Virtual',
                'badge_text' => 'FREE',
                'is_featured' => false,
                'participants_count' => 89,
                'status' => 'upcoming',
                'cta_text' => 'Register Now',
                'whatsapp_message' => "Hello, I want to register for the Smartphone Photography Masterclass",
            ],
            [
                'title' => 'Monthly Mega Giveaway 🎁',
                'slug' => 'monthly-mega-giveaway',
                'description' => 'Win a brand new AirPods Pro! Follow us on social media, share this post, and stand a chance to win.',
                'category' => 'giveaway',
                'start_date' => Carbon::now()->addDays(30),
                'end_date' => Carbon::now()->addDays(33),
                'prize_value' => 185000,
                'is_featured' => false,
                'participants_count' => 543,
                'status' => 'upcoming',
                'cta_text' => 'Enter Giveaway',
                'whatsapp_message' => "Hello, I want to participate in the Monthly Mega Giveaway",
            ],
            [
                'title' => 'Laptop Clearance Sale 💻',
                'slug' => 'laptop-clearance-sale',
                'description' => 'Major discounts on MacBooks, Dell XPS, and gaming laptops. Limited stock - first come, first served!',
                'category' => 'sale',
                'start_date' => Carbon::now()->addDays(35),
                'end_date' => Carbon::now()->addDays(37),
                'time' => '3 Days Only',
                'discount_percentage' => 35,
                'badge_text' => 'Up to 35% OFF',
                'is_featured' => false,
                'participants_count' => 198,
                'status' => 'upcoming',
                'whatsapp_message' => "Hello, I'm interested in the Laptop Clearance Sale",
            ],
            // Past Events
            [
                'title' => 'Black Friday Mega Sale',
                'slug' => 'black-friday-mega-sale-2023',
                'description' => 'Our biggest sale event of 2023.',
                'category' => 'sale',
                'start_date' => Carbon::now()->subMonths(2),
                'end_date' => Carbon::now()->subMonths(2)->addDays(3),
                'discount_percentage' => 60,
                'is_featured' => false,
                'participants_count' => 892,
                'status' => 'ended',
            ],
            [
                'title' => 'Laptop Care Workshop',
                'slug' => 'laptop-care-workshop',
                'description' => 'Learn how to maintain your laptop.',
                'category' => 'workshop',
                'start_date' => Carbon::now()->subMonth(),
                'end_date' => Carbon::now()->subMonth(),
                'is_featured' => false,
                'participants_count' => 156,
                'status' => 'ended',
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}