<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create an admin user
        $admin = User::first() ?? User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        // Ensure we have branches
        if (Branch::count() === 0) {
            $this->call(BranchSeeder::class);
        }

        $branches = Branch::where('is_active', true)->pluck('id')->toArray();

        // Create 50 students with profiles and branch assignments
        Student::factory()
            ->count(50)
            ->create([
                'created_by' => $admin->id,
            ])
            ->each(function ($student) use ($branches) {
                // Create profile for each student
                $student->profile()->create([
                    'guardian_phone' => fake()->phoneNumber(),
                    'education_level' => fake()->randomElement([
                        'Elementary',
                        'Middle School',
                        'High School',
                        'University',
                        'Graduate'
                    ]),
                    'age' => fake()->numberBetween(5, 65),
                    'notes' => fake()->optional(0.6)->paragraph(),
                    'created_by' => $student->created_by,
                ]);

                // Assign random branches (1-3 branches per student)
                if (!empty($branches)) {
                    $studentBranches = fake()->randomElements(
                        $branches,
                        rand(1, min(3, count($branches)))
                    );
                    $student->branches()->attach($studentBranches);
                }
            });

        // Create some specific test students
        $testStudents = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '+1 (555) 111-2222',
                'is_active' => true,
                'profile' => [
                    'guardian_phone' => '+1 (555) 111-3333',
                    'education_level' => 'High School',
                    'age' => 16,
                    'notes' => 'Excellent student with strong programming skills.',
                ],
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '+1 (555) 222-3333',
                'is_active' => true,
                'profile' => [
                    'guardian_phone' => '+1 (555) 222-4444',
                    'education_level' => 'University',
                    'age' => 20,
                    'notes' => 'Computer Science major, interested in AI.',
                ],
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob.johnson@example.com',
                'phone' => null,
                'is_active' => false,
                'profile' => [
                    'guardian_phone' => '+1 (555) 333-4444',
                    'education_level' => 'Middle School',
                    'age' => 13,
                    'notes' => 'Currently on leave.',
                ],
            ],
        ];

        foreach ($testStudents as $studentData) {
            $profileData = $studentData['profile'];
            unset($studentData['profile']);

            $student = Student::create(array_merge($studentData, [
                'created_by' => $admin->id,
            ]));

            $student->profile()->create(array_merge($profileData, [
                'created_by' => $admin->id,
            ]));

            // Assign to random branches
            if (!empty($branches)) {
                $student->branches()->attach(
                    fake()->randomElements($branches, rand(1, 2))
                );
            }
        }
    }
}