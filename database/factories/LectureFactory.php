<?php

// namespace Database\Factories;

// use App\Models\Lecture;
// use App\Models\Group;
// use App\Models\User;
// use Illuminate\Database\Eloquent\Factories\Factory;

// /**
//  * @extends \Illuminate\Database\Eloquent\Factories<\App\Models\Lecture>
//  */
// class LectureFactory extends Factory
// {
//     /**
//      * The name of the factory's corresponding model.
//      *
//      * @var string
//      */
//     protected $model = Lecture::class;

//     /**
//      * Define the model's default state.
//      *
//      * @return array<string, mixed>
//      */
//     public function definition(): array
//     {
//         // Get a random group
//         $group = Group::inRandomOrder()->first() ?? Group::factory()->create();
        
//         // Generate a date within the last 3 months to next 3 months
//         $date = $this->faker->dateTimeBetween('-3 months', '+3 months');
        
//         // Generate start and end times
//         $startTime = $this->faker->dateTimeBetween('08:00', '18:00');
//         $endTime = (clone $startTime)->modify('+'. $this->faker->numberBetween(1, 3) .' hours');
        
//         // Determine if lecture should be delivered based on date
//         $delivered = $date < now() ? $this->faker->boolean(80) : false;
        
//         return [
//             'group_id' => $group->id,
//             'lecture_number' => $this->faker->unique()->numberBetween(1, 50),
//             'date' => $date,
//             'start_time' => $startTime->format('H:i'),
//             'end_time' => $endTime->format('H:i'),
//             'instructor_id' => User::whereHas('roles', function ($query) {
//                 $query->where('name', 'instructor');
//             })->inRandomOrder()->first()?->id,
//             'topics_covered' => $delivered ? $this->faker->paragraphs(2, true) : null,
//             'delivered' => $delivered,
//             'created_by' => User::whereHas('roles', function ($query) {
//                 $query->whereIn('name', ['admin', 'manager']);
//             })->inRandomOrder()->first()?->id,
//             'updated_by' => $delivered ? User::whereHas('roles', function ($query) {
//                 $query->whereIn('name', ['admin', 'manager', 'instructor']);
//             })->inRandomOrder()->first()?->id : null,
//         ];
//     }

//     /**
//      * Indicate that the lecture is delivered.
//      */
//     public function delivered(): static
//     {
//         return $this->state(fn (array $attributes) => [
//             'delivered' => true,
//             'topics_covered' => $this->faker->paragraphs(2, true),
//             'updated_by' => User::whereHas('roles', function ($query) {
//                 $query->whereIn('name', ['admin', 'manager', 'instructor']);
//             })->inRandomOrder()->first()?->id,
//         ]);
//     }

//     /**
//      * Indicate that the lecture is upcoming.
//      */
//     public function upcoming(): static
//     {
//         return $this->state(fn (array $attributes) => [
//             'date' => $this->faker->dateTimeBetween('now', '+3 months'),
//             'delivered' => false,
//             'topics_covered' => null,
//         ]);
//     }

//     /**
//      * Indicate that the lecture is in the past.
//      */
//     public function past(): static
//     {
//         return $this->state(fn (array $attributes) => [
//             'date' => $this->faker->dateTimeBetween('-3 months', 'now'),
//             'delivered' => $this->faker->boolean(80),
//         ]);
//     }

//     /**
//      * Indicate that the lecture is for today.
//      */
//     public function today(): static
//     {
//         return $this->state(fn (array $attributes) => [
//             'date' => now(),
//             'delivered' => false,
//         ]);
//     }

//     /**
//      * Indicate that the lecture is missed (past date but not delivered).
//      */
//     public function missed(): static
//     {
//         return $this->state(fn (array $attributes) => [
//             'date' => $this->faker->dateTimeBetween('-3 months', '-1 day'),
//             'delivered' => false,
//             'topics_covered' => null,
//         ]);
//     }

//     /**
//      * Create a lecture for a specific group.
//      */
//     public function forGroup(Group $group): static
//     {
//         return $this->state(fn (array $attributes) => [
//             'group_id' => $group->id,
//         ]);
//     }

//     /**
//      * Create a lecture with a specific instructor.
//      */
//     public function withInstructor(User $instructor): static
//     {
//         return $this->state(fn (array $attributes) => [
//             'instructor_id' => $instructor->id,
//         ]);
//     }

//     /**
//      * Create a lecture with a specific lecture number.
//      */
//     public function withLectureNumber(int $number): static
//     {
//         return $this->state(fn (array $attributes) => [
//             'lecture_number' => $number,
//         ]);
//     }
// }



namespace Database\Factories;

use App\Enums\LectureStatus;
use App\Models\Lecture;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LectureFactory extends Factory
{
    protected $model = Lecture::class;

    public function definition(): array
    {
        $group = Group::inRandomOrder()->first() ?? Group::factory()->create();
        
        // ✅ جيب schedule عشوائي من المجموعة
        $schedule = $group->schedules()->inRandomOrder()->first();
        
        $date = $this->faker->dateTimeBetween('-3 months', '+3 months');
        $startTime = $this->faker->dateTimeBetween('08:00', '18:00');
        $endTime = (clone $startTime)->modify('+'. $this->faker->numberBetween(1, 3) .' hours');
        
        $delivered = $date < now() ? $this->faker->boolean(80) : false;
        
        return [
            'group_id' => $group->id,
            'schedule_id' => $schedule?->id, // ✅ أضف schedule_id
            'lecture_number' => $this->faker->unique()->numberBetween(1, 50),
            'date' => $date,
            'start_time' => $startTime->format('H:i'),
            'end_time' => $endTime->format('H:i'),
            'instructor_id' => User::whereHas('roles', function ($query) {
                $query->where('name', 'instructor');
            })->inRandomOrder()->first()?->id,
            'topics_covered' => $delivered ? $this->faker->paragraphs(2, true) : null,
            'status' => $delivered ? LectureStatus::Delivered : LectureStatus::Scheduled, // ✅ استخدم status
            'created_by' => User::whereHas('roles', function ($query) {
                $query->whereIn('name', ['admin', 'manager']);
            })->inRandomOrder()->first()?->id,
            'updated_by' => $delivered ? User::whereHas('roles', function ($query) {
                $query->whereIn('name', ['admin', 'manager', 'instructor']);
            })->inRandomOrder()->first()?->id : null,
        ];
    }

    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LectureStatus::Delivered, // ✅ استخدم status
            'topics_covered' => $this->faker->paragraphs(2, true),
        ]);
    }

    public function upcoming(): static
    {
        return $this->state(fn (array $attributes) => [
            'date' => $this->faker->dateTimeBetween('now', '+3 months'),
            'status' => LectureStatus::Scheduled, // ✅ استخدم status
            'topics_covered' => null,
        ]);
    }

    public function past(): static
    {
        return $this->state(fn (array $attributes) => [
            'date' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'status' => $this->faker->boolean(80) ? LectureStatus::Delivered : LectureStatus::Scheduled,
        ]);
    }

    public function today(): static
    {
        return $this->state(fn (array $attributes) => [
            'date' => now(),
            'status' => LectureStatus::Scheduled,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LectureStatus::Cancelled,
            'cancel_reason' => $this->faker->sentence(),
        ]);
    }

    public function postponed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LectureStatus::Scheduled,
            'date' => $this->faker->dateTimeBetween('now', '+3 months'),
            'notes' => 'Postponed from original date',
        ]);
    }

    public function forGroup(Group $group): static
    {
        return $this->state(fn (array $attributes) => [
            'group_id' => $group->id,
        ]);
    }

    public function withInstructor(User $instructor): static
    {
        return $this->state(fn (array $attributes) => [
            'instructor_id' => $instructor->id,
        ]);
    }

    public function withLectureNumber(int $number): static
    {
        return $this->state(fn (array $attributes) => [
            'lecture_number' => $number,
        ]);
    }
}