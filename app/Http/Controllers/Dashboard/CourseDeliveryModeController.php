<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseDeliveryMode;
use App\Enums\DeliveryMode;
use Illuminate\Http\Request;

class CourseDeliveryModeController extends Controller
{

    public static function middleware(): array
    {
        return [
            
        ];
    }

    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'mode' => ['required', 'string', 'max:32'],
            'price' => 'required|numeric|min:0',
            'installments_count' => 'required|integer|min:1|max:36',
            'max_installments_count' => 'required|integer|min:1|max:36|gte:installments_count',
            'default_discount_type' => 'nullable|in:percentage,fixed',
            'default_discount_value' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        // التحقق من عدم التكرار
        $exists = $course->deliveryModes()->where('mode', $validated['mode'])->exists();
        if ($exists) {
            return back()->with('error', 'طريقة التقديم هذه موجودة بالفعل لهذا الكورس');
        }

        $validated['course_id'] = $course->id;
        $validated['created_by'] = auth()->id();

        CourseDeliveryMode::create($validated);

        return back()->with('success', 'تم إضافة طريقة التقديم بنجاح');
    }

    public function update(Request $request, Course $course, CourseDeliveryMode $deliveryMode)
    {
        $validated = $request->validate([
            'price' => 'required|numeric|min:0',
            'installments_count' => 'required|integer|min:1|max:36',
            'max_installments_count' => 'required|integer|min:1|max:36|gte:installments_count',
            'default_discount_type' => 'nullable|in:percentage,fixed',
            'default_discount_value' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['updated_by'] = auth()->id();

        $deliveryMode->update($validated);

        return back()->with('success', 'تم تحديث طريقة التقديم بنجاح');
    }

    public function destroy(Course $course, CourseDeliveryMode $deliveryMode)
    {
        $deliveryMode->delete();

        return back()->with('success', 'تم حذف طريقة التقديم بنجاح');
    }
}