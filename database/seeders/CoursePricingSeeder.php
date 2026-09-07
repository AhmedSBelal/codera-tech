<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\DeliveryMode;
use App\Enums\DiscountType;
use App\Models\Course;
use App\Models\CourseDeliveryMode;
use App\Models\CourseDiscount;
use App\Models\Group;
use App\Models\GroupDiscount;
use Illuminate\Database\Seeder;

class CoursePricingSeeder extends Seeder
{
    /**
     * Seeds the exact example from the business requirements:
     * Laravel Course — Online 5000 / Offline 6500 / Hybrid 6000,
     * plus a 20% course-level discount and a 10% group-level promotion.
     */
    public function run(): void
    {
        $course = Course::query()->firstOrCreate(
            ['name' => 'Laravel Course'],
            ['name' => 'Laravel Course']
        );

        CourseDeliveryMode::query()->updateOrCreate(
            ['course_id' => $course->id, 'mode' => DeliveryMode::Online->value],
            ['price' => '5000.00', 'installments_count' => 2, 'is_active' => true]
        );

        CourseDeliveryMode::query()->updateOrCreate(
            ['course_id' => $course->id, 'mode' => DeliveryMode::Offline->value],
            ['price' => '6500.00', 'installments_count' => 3, 'is_active' => true]
        );

        CourseDeliveryMode::query()->updateOrCreate(
            ['course_id' => $course->id, 'mode' => DeliveryMode::Hybrid->value],
            ['price' => '6000.00', 'installments_count' => 3, 'is_active' => true]
        );

        CourseDiscount::query()->create([
            'course_id' => $course->id,
            'type' => DiscountType::Percentage->value,
            'value' => '20.00',
            'reason' => 'Course-wide promotional discount',
            'is_active' => true,
        ]);

        $group = Group::query()->firstOrCreate(
            ['name' => 'Laravel July Group', 'course_id' => $course->id],
            ['name' => 'Laravel July Group', 'course_id' => $course->id]
        );

        GroupDiscount::query()->create([
            'group_id' => $group->id,
            'type' => DiscountType::Percentage->value,
            'value' => '10.00',
            'reason' => 'July cohort promotion',
            'is_active' => true,
        ]);
    }
}
