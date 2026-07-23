<?php

namespace Database\Seeders;

use App\Enums\GroupMemberStatus;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\GroupSchedule;
use App\Models\GroupTranslation;
use App\Models\Student;
use App\Models\User;
use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure required data exists
        $this->ensureRequiredData();

        // Get all courses, branches, and instructors
        $courses = Course::all();
        $branches = Branch::all();
        $instructors = User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->get();

        $admins = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['administrator', 'manager']);
        })->get();

        if ($courses->isEmpty() || $branches->isEmpty() || $instructors->isEmpty() || $admins->isEmpty()) {
            $this->command->warn('Skipping GroupSeeder: Missing required courses, branches, instructors, or admins');
            return;
        }

        // Clear existing groups and related data
        DB::table('groups')->delete();
        DB::table('group_translations')->delete();

        $this->command->info('Creating groups...');

        // Create groups for each course
        foreach ($courses as $course) {
            // Create 1-3 groups for each course
            $groupCount = $this->getFaker()->numberBetween(1, 3);
            
            for ($i = 1; $i <= $groupCount; $i++) {
                // Create group with factory
                $group = Group::factory()
                    ->forCourse($course)
                    ->atBranch($branches->random())
                    ->withInstructor($instructors->random())
                    ->withTranslations()
                    ->create();

                // Create schedules for the group
                $this->createSchedulesForGroup($group);
                
                // Create members for the group
                $this->createMembersForGroup($group);
            }
        }

        // Create some specific test scenarios
        $this->createTestScenarios($courses, $branches, $instructors, $admins);

        $this->command->info('Groups seeded successfully!');
    }

    /**
     * Get a Faker instance.
     */
    private function getFaker(): Faker
    {
        return app(Faker::class);
    }

    /**
     * Ensure required data exists, create if necessary.
     */
    private function ensureRequiredData(): void
    {
        // Check if courses exist, create if not
        if (Course::count() === 0) {
            $this->command->info('Creating sample courses...');
            $this->call(CourseSeeder::class);
        }

        // Check if branches exist, create if not
        if (Branch::count() === 0) {
            $this->command->info('Creating sample branches...');
            $this->call(BranchSeeder::class);
        }

        // Check if instructors exist, create if not
        if (User::role('instructor')->count() === 0) {
            $this->command->info('Creating sample instructors...');
            
            // Create 5 instructors
            for ($i = 1; $i <= 5; $i++) {
                $instructor = User::factory()->create([
                    'name' => "Instructor {$i}",
                    'email' => "instructor{$i}@example.com",
                ]);
                $instructor->assignRole('instructor');
            }
        }

        // Check if admins exist, create if not
        if (User::role(['administrator', 'manager'])->count() === 0) {
            $this->command->info('Creating sample admins...');
            
            // Create an admin
            $admin = User::factory()->create([
                'name' => 'Admin User',
                'email' => 'group-admin@example.com',
            ]);
            $admin->assignRole('administrator');
        }
    }

    /**
     * Create schedules for a group.
     */
    private function createSchedulesForGroup(Group $group): void
    {
        // Create 1-3 schedules per group
        $scheduleCount = $this->getFaker()->numberBetween(1, 3);
        
        for ($i = 0; $i < $scheduleCount; $i++) {
            $dayOfWeek = $this->getFaker()->numberBetween(0, 6); // 0=Sunday, 6=Saturday
            
            // Generate time slots
            $timeSlots = [
                ['09:00', '11:00'],
                ['11:00', '13:00'],
                ['14:00', '16:00'],
                ['16:00', '18:00'],
                ['18:00', '20:00'],
            ];
            
            $timeSlot = $this->getFaker()->randomElement($timeSlots);
            
            GroupSchedule::create([
                'group_id' => $group->id,
                'day_of_week' => $dayOfWeek,
                'start_time' => $timeSlot[0],
                'end_time' => $timeSlot[1],
                'room' => $group->delivery_mode === Group::DELIVERY_OFFLINE || $group->delivery_mode === Group::DELIVERY_HYBRID 
                    ? 'Room ' . $this->getFaker()->bothify('##?') 
                    : null,
                'online_link' => $group->delivery_mode === Group::DELIVERY_ONLINE || $group->delivery_mode === Group::DELIVERY_HYBRID 
                    ? $this->getFaker()->url() 
                    : null,
            ]);
        }
    }

    /**
     * Create members for a group.
     */
    private function createMembersForGroup(Group $group): void
    {
        // Get all students
        $students = Student::all();
        
        if ($students->isEmpty()) {
            // Create some students if none exist
            for ($i = 1; $i <= 20; $i++) {
                $student = Student::factory()->create([
                    'name' => "Student {$i}",
                    'email' => "student{$i}@example.com",
                ]);
                $students->push($student);
            }
        }
        
        // Enroll random number of students (0 to capacity)
        $memberCount = $this->getFaker()->numberBetween(0, $group->capacity);
        $selectedStudents = $students->random(min($memberCount, $students->count()));
        
        foreach ($selectedStudents as $student) {
            GroupMember::create([
                'group_id' => $group->id,
                'student_id' => $student->id,
                'status' => $this->getFaker()->randomElement([
                    GroupMemberStatus::Active,
                    GroupMemberStatus::Active,
                    GroupMemberStatus::Active,
                    GroupMemberStatus::Pending,
                    GroupMemberStatus::Left,
                ]),
                'joined_at' => $this->getFaker()->dateTimeBetween($group->created_at, 'now'),
                'left_at' => null, // Will be set if status is LEFT
                'total_cost' => $this->getFaker()->randomFloat(2, 500, 5000),
            ]);
        }
    }

    /**
     * Create specific test scenarios for better testing.
     */
    private function createTestScenarios($courses, $branches, $instructors, $admins): void
    {
        if ($courses->isEmpty() || $branches->isEmpty() || $instructors->isEmpty()) return;

        $course = $courses->first();
        $branch = $branches->first();
        $instructor = $instructors->first();
        $admin = $admins->first();

        // Create an active group starting today
        $activeGroup = Group::create([
            'course_id' => $course->id,
            'branch_id' => $branch->id,
            'code' => $course->code . '-ACTIVE-01',
            'delivery_mode' => Group::DELIVERY_HYBRID,
            'capacity' => 20,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addMonths(3)->format('Y-m-d'),
            'status' => Group::STATUS_ACTIVE,
            'assigned_instructor_id' => $instructor->id,
            'created_by' => $admin->id,
        ]);

        // Add translations
        $activeGroup->setTranslation('name', 'مجموعة نشطة', 'ar');
        $activeGroup->setTranslation('name', 'Active Group', 'en');
        $activeGroup->setTranslation('notes', 'مجموعة نشطة للاختبار', 'ar');
        $activeGroup->setTranslation('notes', 'Active group for testing', 'en');

        // Create schedule for active group
        GroupSchedule::create([
            'group_id' => $activeGroup->id,
            'day_of_week' => now()->dayOfWeek,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'room' => 'Room A101',
            'online_link' => 'https://zoom.us/j/123456789',
        ]);

        // Create a planned group starting next month
        $plannedGroup = Group::create([
            'course_id' => $course->id,
            'branch_id' => $branch->id,
            'code' => $course->code . '-PLANNED-01',
            'delivery_mode' => Group::DELIVERY_ONLINE,
            'capacity' => 15,
            'start_date' => now()->addMonth()->format('Y-m-d'),
            'end_date' => now()->addMonths(4)->format('Y-m-d'),
            'status' => Group::STATUS_PLANNED,
            'assigned_instructor_id' => $instructor->id,
            'created_by' => $admin->id,
        ]);

        // Add translations
        $plannedGroup->setTranslation('name', 'مجموعة مخططة', 'ar');
        $plannedGroup->setTranslation('name', 'Planned Group', 'en');
        $plannedGroup->setTranslation('notes', 'مجموعة مخططة للاختبار', 'ar');
        $plannedGroup->setTranslation('notes', 'Planned group for testing', 'en');

        // Create a completed group
        $completedGroup = Group::create([
            'course_id' => $course->id,
            'branch_id' => $branch->id,
            'code' => $course->code . '-COMPLETED-01',
            'delivery_mode' => Group::DELIVERY_OFFLINE,
            'capacity' => 25,
            'start_date' => now()->subMonths(6)->format('Y-m-d'),
            'end_date' => now()->subMonth()->format('Y-m-d'),
            'status' => Group::STATUS_COMPLETED,
            'assigned_instructor_id' => $instructor->id,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        // Add translations
        $completedGroup->setTranslation('name', 'مجموعة مكتملة', 'ar');
        $completedGroup->setTranslation('name', 'Completed Group', 'en');
        $completedGroup->setTranslation('notes', 'مجموعة مكتملة للاختبار', 'ar');
        $completedGroup->setTranslation('notes', 'Completed group for testing', 'en');
    }
}