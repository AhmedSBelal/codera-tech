<?php

// namespace Database\Seeders;

// use App\Models\Lecture;
// use App\Models\Group;
// use App\Models\User;
// use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\DB;
// use Faker\Generator as Faker;

// class LectureSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         // Get all groups and instructors
//         $groups = Group::all();
//         $instructors = User::whereHas('roles', function ($query) {
//             $query->where('name', 'instructor');
//         })->get();

//         // Create admins/managers for created_by/updated_by
//         $admins = User::whereHas('roles', function ($query) {
//             $query->whereIn('name', ['administrator', 'manager']);
//         })->get();

//         if ($groups->isEmpty() || $instructors->isEmpty() || $admins->isEmpty()) {
//             $this->command->warn('Skipping LectureSeeder: Missing required groups, instructors, or admins');
//             return;
//         }

//         // Clear existing lectures
//         DB::table('lectures')->delete();

//         // Create lectures for each group
//         foreach ($groups as $group) {
//             // Determine number of lectures based on course duration
//             $lectureCount = $this->getFaker()->numberBetween(10, 30);
            
//             // Create a series of lectures for this group
//             for ($i = 1; $i <= $lectureCount; $i++) {
//                 // Generate a date starting from group creation or 3 months ago
//                 $startDate = $group->created_at->gt(now()->subMonths(3)) 
//                     ? $group->created_at 
//                     : now()->subMonths(3);
                
//                 // Calculate lecture date (weekly or bi-weekly)
//                 $lectureDate = (clone $startDate)->addDays(($i - 1) * $this->getFaker()->numberBetween(5, 14));
                
//                 // Skip if too far in future
//                 if ($lectureDate > now()->addMonths(3)) {
//                     continue;
//                 }

//                 // Generate time slot
//                 $timeSlots = [
//                     ['09:00', '11:00'],
//                     ['11:00', '13:00'],
//                     ['14:00', '16:00'],
//                     ['16:00', '18:00'],
//                 ];
                
//                 $timeSlot = $this->getFaker()->randomElement($timeSlots);
                
//                 // Determine if delivered
//                 $isDelivered = $lectureDate < now() ? $this->getFaker()->boolean(75) : false;
                
//                 Lecture::create([
//                     'group_id' => $group->id,
//                     'lecture_number' => $i,
//                     'date' => $lectureDate->format('Y-m-d'),
//                     'start_time' => $timeSlot[0],
//                     'end_time' => $timeSlot[1],
//                     'instructor_id' => $instructors->random()->id,
//                     'topics_covered' => $isDelivered ? $this->generateTopics() : null,
//                     'delivered' => $isDelivered,
//                     'created_by' => $admins->random()->id,
//                     'updated_by' => $isDelivered ? $admins->random()->id : null,
//                 ]);
//             }
//         }

//         // Create some specific test scenarios
//         $this->createTestScenarios($groups, $instructors, $admins);

//         $this->command->info('Lectures seeded successfully!');
//     }

//     /**
//      * Get a Faker instance.
//      */
//     private function getFaker(): Faker
//     {
//         return app(Faker::class);
//     }

//     /**
//      * Generate realistic topics covered.
//      */
//     private function generateTopics(): string
//     {
//         $topics = [
//             "Introduction to programming concepts and variables",
//             "Data types and operators in programming",
//             "Control structures: if-else statements and loops",
//             "Functions and modular programming",
//             "Arrays and data structures basics",
//             "Object-oriented programming principles",
//             "Classes and objects in detail",
//             "Inheritance and polymorphism",
//             "Exception handling and error management",
//             "File I/O operations",
//             "Database connectivity and SQL basics",
//             "Web development fundamentals",
//             "Frontend technologies: HTML, CSS, JavaScript",
//             "Backend development with frameworks",
//             "API design and implementation",
//             "Version control with Git",
//             "Testing methodologies and unit testing",
//             "Debugging techniques and tools",
//             "Software design patterns",
//             "Agile development methodologies",
//             "Project management best practices",
//         ];

//         // Select 2-4 random topics
//         $selectedTopics = $this->getFaker()->randomElements($topics, $this->getFaker()->numberBetween(2, 4));
        
//         return implode("\n\n", $selectedTopics);
//     }

//     /**
//      * Create specific test scenarios for better testing.
//      */
//     private function createTestScenarios($groups, $instructors, $admins): void
//     {
//         if ($groups->isEmpty()) return;

//         $group = $groups->first();
//         $instructor = $instructors->first();
//         $admin = $admins->first();

//         // Today's lecture (not delivered)
//         Lecture::create([
//             'group_id' => $group->id,
//             'lecture_number' => 999,
//             'date' => now()->format('Y-m-d'),
//             'start_time' => '10:00',
//             'end_time' => '12:00',
//             'instructor_id' => $instructor->id,
//             'topics_covered' => null,
//             'delivered' => false,
//             'created_by' => $admin->id,
//         ]);

//         // Yesterday's lecture (delivered)
//         Lecture::create([
//             'group_id' => $group->id,
//             'lecture_number' => 998,
//             'date' => now()->subDay()->format('Y-m-d'),
//             'start_time' => '14:00',
//             'end_time' => '16:00',
//             'instructor_id' => $instructor->id,
//             'topics_covered' => "Advanced JavaScript concepts\nAsync programming and promises\nModern ES6+ features",
//             'delivered' => true,
//             'created_by' => $admin->id,
//             'updated_by' => $admin->id,
//         ]);

//         // Missed lecture (past date but not delivered)
//         Lecture::create([
//             'group_id' => $group->id,
//             'lecture_number' => 997,
//             'date' => now()->subDays(2)->format('Y-m-d'),
//             'start_time' => '10:00',
//             'end_time' => '12:00',
//             'instructor_id' => $instructor->id,
//             'topics_covered' => null,
//             'delivered' => false,
//             'created_by' => $admin->id,
//         ]);

//         // Future lecture
//         Lecture::create([
//             'group_id' => $group->id,
//             'lecture_number' => 1000,
//             'date' => now()->addWeek()->format('Y-m-d'),
//             'start_time' => '09:00',
//             'end_time' => '11:00',
//             'instructor_id' => $instructor->id,
//             'topics_covered' => null,
//             'delivered' => false,
//             'created_by' => $admin->id,
//         ]);
//     }
// }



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