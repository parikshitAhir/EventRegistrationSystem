<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Laravel Workshop',
                'description' => 'Learn the fundamentals of Laravel framework and build your first web application.',
                'date' => Carbon::tomorrow(),
                'time' => '10:00:00',
                'location' => 'Conference Hall A, Tech Building',
            ],
            [
                'title' => 'Web Development Seminar',
                'description' => 'Explore modern web development trends, tools, and best practices.',
                'date' => Carbon::now()->addDays(3),
                'time' => '14:00:00',
                'location' => 'Auditorium, Main Campus',
            ],
            [
                'title' => 'Tech Meetup',
                'description' => 'Network with fellow developers and discuss the latest in technology.',
                'date' => Carbon::now()->addWeek(),
                'time' => '18:00:00',
                'location' => 'Community Center',
            ],
            [
                'title' => 'UI/UX Design Workshop',
                'description' => 'Master the principles of user interface and user experience design.',
                'date' => Carbon::now()->addDays(10),
                'time' => '09:00:00',
                'location' => 'Design Studio, Creative Block',
            ],
            [
                'title' => 'Database Management Seminar',
                'description' => 'Advanced database optimization and management techniques.',
                'date' => Carbon::now()->addDays(14),
                'time' => '15:30:00',
                'location' => 'IT Lab, Second Floor',
            ],
        ];

        foreach ($events as $eventData) {
            Event::create($eventData);
        }
    }
}