<?php

namespace Database\Factories;

use App\Enums\AttendanceStatus;
use App\Models\Lecture;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LectureAttendance>
 */
class LectureAttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // نختار حالة عشوائية بأوزان مختلفة
        $status = $this->faker->randomElement([
            AttendanceStatus::Present->value => 60,   // 60% حاضر
            AttendanceStatus::Absent->value => 20,    // 20% غائب
            AttendanceStatus::Late->value => 15,      // 15% متأخر
            AttendanceStatus::Excused->value => 5,    // 5% غائب بعذر
        ]);

        $checkInTime = null;
        $minutesLate = 0;

        // لو حاضر أو متأخر، نحدد وقت الحضور
        if (in_array($status, [AttendanceStatus::Present->value, AttendanceStatus::Late->value])) {
            if ($status === AttendanceStatus::Late->value) {
                $minutesLate = $this->faker->numberBetween(5, 30);
                $checkInTime = date('H:i', strtotime("+{$minutesLate} minutes"));
            } else {
                $checkInTime = $this->faker->time('H:i');
            }
        }

        return [
            'lecture_id' => Lecture::factory(),
            'student_id' => Student::factory(),
            'status' => $status,
            'check_in_time' => $checkInTime,
            'check_out_time' => in_array($status, [AttendanceStatus::Present->value, AttendanceStatus::Late->value])
                ? $this->faker->time('H:i')
                : null,
            'minutes_late' => $minutesLate,
            'notes' => $this->faker->optional(0.3)->sentence(),
            'marked_by' => User::whereHas('roles', function ($query) {
                $query->whereIn('name', ['admin', 'manager', 'instructor']);
            })->inRandomOrder()->first()?->id,
        ];
    }

    // ════════════════════════════════════════════════════
    // States
    // ════════════════════════════════════════════════════

    public function present(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttendanceStatus::Present,
            'check_in_time' => $this->faker->time('H:i'),
            'minutes_late' => 0,
        ]);
    }

    public function absent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttendanceStatus::Absent,
            'check_in_time' => null,
            'check_out_time' => null,
            'minutes_late' => 0,
        ]);
    }

    public function late(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttendanceStatus::Late,
            'minutes_late' => $this->faker->numberBetween(5, 30),
            'check_in_time' => $this->faker->time('H:i'),
        ]);
    }

    public function excused(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttendanceStatus::Excused,
            'notes' => $this->faker->sentence(),
        ]);
    }

    public function forLecture(Lecture $lecture): static
    {
        return $this->state(fn (array $attributes) => [
            'lecture_id' => $lecture->id,
        ]);
    }

    public function forStudent(Student $student): static
    {
        return $this->state(fn (array $attributes) => [
            'student_id' => $student->id,
        ]);
    }
}
