<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Course;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories<\App\Models\Group>
 */
class GroupFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Group::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Get random course and branch
        $course = Course::inRandomOrder()->first() ?? Course::factory()->create();
        $branch = Branch::inRandomOrder()->first() ?? Branch::factory()->create();
        
        // Generate dates
        $startDate = $this->faker->dateTimeBetween('-1 month', '+3 months');
        $endDate = (clone $startDate)->modify('+'. $this->faker->numberBetween(30, 180) .' days');
        
        // Generate status based on dates
        $status = $this->determineStatus($startDate, $endDate);
        
        // Generate a unique group code
        $code = $this->generateGroupCode($course->code);
        
        return [
            'course_id' => $course->id,
            'branch_id' => $branch->id,
            'code' => $code,
            'delivery_mode' => $this->faker->randomElement([
                Group::DELIVERY_ONLINE,
                Group::DELIVERY_OFFLINE,
                Group::DELIVERY_HYBRID
            ]),
            'capacity' => $this->faker->numberBetween(10, 30),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $status,
            'assigned_instructor_id' => User::whereHas('roles', function ($query) {
                $query->where('name', 'instructor');
            })->inRandomOrder()->first()?->id,
            'created_by' => User::whereHas('roles', function ($query) {
                $query->whereIn('name', ['admin', 'manager']);
            })->inRandomOrder()->first()?->id,
            'updated_by' => null, // Will be set when updated
        ];
    }

    /**
     * Determine group status based on dates.
     */
    private function determineStatus($startDate, $endDate): string
    {
        $now = now();
        
        if ($startDate > $now) {
            return Group::STATUS_PLANNED;
        } elseif ($endDate < $now) {
            return $this->faker->randomElement([
                Group::STATUS_COMPLETED,
                Group::STATUS_CANCELLED,
                Group::STATUS_POSTPONED
            ]);
        } else {
            return Group::STATUS_ACTIVE;
        }
    }

    /**
     * Generate a unique group code based on course code.
     */
    private function generateGroupCode($courseCode): string
    {
        // Generate a random suffix
        $suffix = $this->faker->bothify('??-##');
        
        // Combine course code with suffix
        $code = $courseCode . '-' . $suffix;
        
        // Ensure uniqueness
        while (Group::where('code', $code)->exists()) {
            $suffix = $this->faker->bothify('??-##');
            $code = $courseCode . '-' . $suffix;
        }
        
        return $code;
    }

    /**
     * Indicate that the group is planned.
     */
    public function planned(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Group::STATUS_PLANNED,
            'start_date' => $this->faker->dateTimeBetween('now', '+3 months'),
        ]);
    }

    /**
     * Indicate that the group is active.
     */
    public function active(): static
    {
        $startDate = $this->faker->dateTimeBetween('-1 month', 'now');
        $endDate = (clone $startDate)->modify('+'. $this->faker->numberBetween(30, 120) .' days');
        
        return $this->state(fn (array $attributes) => [
            'status' => Group::STATUS_ACTIVE,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
    }

    /**
     * Indicate that the group is completed.
     */
    public function completed(): static
    {
        $endDate = $this->faker->dateTimeBetween('-3 months', '-1 week');
        $startDate = (clone $endDate)->modify('-'. $this->faker->numberBetween(30, 120) .' days');
        
        return $this->state(fn (array $attributes) => [
            'status' => Group::STATUS_COMPLETED,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
    }

    /**
     * Indicate that the group is cancelled.
     */
    public function cancelled(): static
    {
        $startDate = $this->faker->dateTimeBetween('-3 months', '-1 week');
        $endDate = (clone $startDate)->modify('+'. $this->faker->numberBetween(30, 120) .' days');
        
        return $this->state(fn (array $attributes) => [
            'status' => Group::STATUS_CANCELLED,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
    }

    /**
     * Indicate that the group is postponed.
     */
    public function postponed(): static
    {
        $startDate = $this->faker->dateTimeBetween('-3 months', '-1 week');
        $endDate = (clone $startDate)->modify('+'. $this->faker->numberBetween(30, 120) .' days');
        
        return $this->state(fn (array $attributes) => [
            'status' => Group::STATUS_POSTPONED,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
    }

    /**
     * Indicate that the group is delivered online.
     */
    public function online(): static
    {
        return $this->state(fn (array $attributes) => [
            'delivery_mode' => Group::DELIVERY_ONLINE,
        ]);
    }

    /**
     * Indicate that the group is delivered offline.
     */
    public function offline(): static
    {
        return $this->state(fn (array $attributes) => [
            'delivery_mode' => Group::DELIVERY_OFFLINE,
        ]);
    }

    /**
     * Indicate that the group is delivered in hybrid mode.
     */
    public function hybrid(): static
    {
        return $this->state(fn (array $attributes) => [
            'delivery_mode' => Group::DELIVERY_HYBRID,
        ]);
    }

    /**
     * Create a group for a specific course.
     */
    public function forCourse(Course $course): static
    {
        return $this->state(fn (array $attributes) => [
            'course_id' => $course->id,
            'code' => $this->generateGroupCode($course->code),
        ]);
    }

    /**
     * Create a group at a specific branch.
     */
    public function atBranch(Branch $branch): static
    {
        return $this->state(fn (array $attributes) => [
            'branch_id' => $branch->id,
        ]);
    }

    /**
     * Create a group with a specific instructor.
     */
    public function withInstructor(User $instructor): static
    {
        return $this->state(fn (array $attributes) => [
            'assigned_instructor_id' => $instructor->id,
        ]);
    }

    /**
     * Create a group with a specific capacity.
     */
    public function withCapacity(int $capacity): static
    {
        return $this->state(fn (array $attributes) => [
            'capacity' => $capacity,
        ]);
    }

    /**
     * Create a group with a specific status.
     */
    public function withStatus(string $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
        ]);
    }

    /**
     * Create a group with a specific delivery mode.
     */
    public function withDeliveryMode(string $deliveryMode): static
    {
        return $this->state(fn (array $attributes) => [
            'delivery_mode' => $deliveryMode,
        ]);
    }

    /**
     * Create a group with translations.
     */
    public function withTranslations(): static
    {
        return $this->afterCreating(function (Group $group) {
            // Create Arabic translation
            $group->setTranslation('name', $this->faker->sentence(3), 'ar');
            $group->setTranslation('notes', $this->faker->paragraph(), 'ar');
            
            // Create English translation
            $group->setTranslation('name', $this->faker->sentence(3), 'en');
            $group->setTranslation('notes', $this->faker->paragraph(), 'en');
        });
    }
}