<?php

namespace Database\Seeders;

use App\Enums\LectureStatus;
use App\Models\Lecture;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Generator as Faker;

class LectureSeeder extends Seeder
{
    public function run(): void
    {
        $groups = Group::all();
        $instructors = User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->get();

        $admins = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['administrator', 'manager']);
        })->get();

        if ($groups->isEmpty() || $instructors->isEmpty() || $admins->isEmpty()) {
            $this->command->warn('Skipping LectureSeeder: Missing required groups, instructors, or admins');
            return;
        }

        DB::table('lectures')->delete();

        foreach ($groups as $group) {
            $lectureCount = $this->getFaker()->numberBetween(10, 30);
            
            for ($i = 1; $i <= $lectureCount; $i++) {
                $startDate = $group->created_at->gt(now()->subMonths(3)) 
                    ? $group->created_at 
                    : now()->subMonths(3);
                
                $lectureDate = (clone $startDate)->addDays(($i - 1) * $this->getFaker()->numberBetween(5, 14));
                
                if ($lectureDate > now()->addMonths(3)) {
                    continue;
                }

                $timeSlots = [
                    ['09:00', '11:00'],
                    ['11:00', '13:00'],
                    ['14:00', '16:00'],
                    ['16:00', '18:00'],
                ];
                
                $timeSlot = $this->getFaker()->randomElement($timeSlots);
                $isDelivered = $lectureDate < now() ? $this->getFaker()->boolean(75) : false;
                
                // ✅ جيب schedule عشوائي من المجموعة
                $schedule = $group->schedules()->inRandomOrder()->first();
                
                Lecture::create([
                    'group_id' => $group->id,
                    'schedule_id' => $schedule?->id, // ✅ أضف schedule_id
                    'lecture_number' => $i,
                    'date' => $lectureDate->format('Y-m-d'),
                    'start_time' => $timeSlot[0],
                    'end_time' => $timeSlot[1],
                    'instructor_id' => $instructors->random()->id,
                    'topics_covered' => $isDelivered ? $this->generateTopics() : null,
                    'status' => $isDelivered ? LectureStatus::Delivered : LectureStatus::Scheduled, // ✅ استخدم status
                    'created_by' => $admins->random()->id,
                    'updated_by' => $isDelivered ? $admins->random()->id : null,
                ]);
            }
        }

        $this->createTestScenarios($groups, $instructors, $admins);
        $this->command->info('Lectures seeded successfully!');
    }

    private function getFaker(): Faker
    {
        return app(Faker::class);
    }

    private function generateTopics(): string
    {
        $topics = [
            "Introduction to programming concepts and variables",
            "Data types and operators in programming",
            "Control structures: if-else statements and loops",
            "Functions and modular programming",
            "Arrays and data structures basics",
            "Object-oriented programming principles",
            "Classes and objects in detail",
            "Inheritance and polymorphism",
            "Exception handling and error management",
            "File I/O operations",
        ];

        $selectedTopics = $this->getFaker()->randomElements($topics, $this->getFaker()->numberBetween(2, 4));
        return implode("\n\n", $selectedTopics);
    }

    private function createTestScenarios($groups, $instructors, $admins): void
    {
        if ($groups->isEmpty()) return;

        $group = $groups->first();
        $instructor = $instructors->first();
        $admin = $admins->first();
        $schedule = $group->schedules()->first();

        // Today's lecture (scheduled)
        Lecture::create([
            'group_id' => $group->id,
            'schedule_id' => $schedule?->id,
            'lecture_number' => 999,
            'date' => now()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'instructor_id' => $instructor->id,
            'topics_covered' => null,
            'status' => LectureStatus::Scheduled,
            'created_by' => $admin->id,
        ]);

        // Yesterday's lecture (delivered)
        Lecture::create([
            'group_id' => $group->id,
            'schedule_id' => $schedule?->id,
            'lecture_number' => 998,
            'date' => now()->subDay()->format('Y-m-d'),
            'start_time' => '14:00',
            'end_time' => '16:00',
            'instructor_id' => $instructor->id,
            'topics_covered' => "Advanced JavaScript concepts\nAsync programming and promises",
            'status' => LectureStatus::Delivered,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        // Cancelled lecture
        Lecture::create([
            'group_id' => $group->id,
            'schedule_id' => $schedule?->id,
            'lecture_number' => 997,
            'date' => now()->subDays(2)->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'instructor_id' => $instructor->id,
            'topics_covered' => null,
            'status' => LectureStatus::Cancelled,
            'cancel_reason' => 'Instructor unavailable',
            'created_by' => $admin->id,
        ]);

        // Future lecture
        Lecture::create([
            'group_id' => $group->id,
            'schedule_id' => $schedule?->id,
            'lecture_number' => 1000,
            'date' => now()->addWeek()->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'instructor_id' => $instructor->id,
            'topics_covered' => null,
            'status' => LectureStatus::Scheduled,
            'created_by' => $admin->id,
        ]);
    }
}