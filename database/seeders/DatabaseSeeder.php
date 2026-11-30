<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EventCategory;
use App\Models\Venue;
use App\Models\User;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => bcrypt('adminpassword'),
        ]);
        
        // Categories
        $categories = ['Conference', 'Workshop', 'Webinar', 'Meetup', 'Training'];
        foreach ($categories as $cat) {
            EventCategory::create(['name' => $cat]);
        }

        // Venue
        Venue::create(['name' => 'ATTA Centre', 'city' => 'Riga', 'address' => 'Krasta iela 60, Riga, LV-1003', 'capacity' => 2000]);
        Venue::create(['name' => 'Radisson Blu', 'city' => 'Riga', 'address' => 'Elizabetes iela 55', 'capacity' => 500]);
        Venue::create(['name' => 'TechHub Riga', 'city' => 'Riga', 'address' => 'Stabu iela 12', 'capacity' => 150]);

        // Users
        $user1 = User::create(['name' => 'Alice', 'email' => 'alice333@gmail.com', 'password' => ('dfhfp123')]);
        $user2 = User::create(['name' => 'Liana', 'email' => 'liana55@gmail.com', 'password' => ('laldllpbib23')]);

        // Events
        $event1 = Event::create([
            'title' => 'Laravel Conference 2026',
            'description' => 'Annual Laravel developers conference.',
            'event_date' => '2026-06-15 10:00:00',
            'user_id' => $user1->id,
            'venue_id' => 1,
            'event_category_id' => 1,
        ]);
        $event2 = Event::create([
            'title' => 'PHP Workshop',
            'description' => 'Hands-on PHP workshop for beginners.',
            'event_date' => '2026-07-20 14:00:00',
            'user_id' => $user2->id,
            'venue_id' => 2,
            'event_category_id' => 2,
        ]);

        // Registrations
        Registration::create(['user_id' => $user1->id, 'event_id' => $event2->id, 'registered_at' => now()]);
        Registration::create(['user_id' => $user2->id, 'event_id' => $event1->id, 'registered_at' => now()]);
    }
}