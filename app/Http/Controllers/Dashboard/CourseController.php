<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\DeliveryMode;
use App\Enums\DiscountType;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    /**
     * Display a listing of the courses.
     */
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_COURSES->value), 403);

        $query = Course::with([
            'translations' => function ($q) {
                $q->whereIn('language', ['ar', 'en']);
            },
            'deliveryModes', // Eager load new relationship
            'discounts'      // Eager load new relationship
        ]);

        // Filter by active status
        if ($request->filled('status') && $request->status !== '') {
            $status = $request->status == '1' ? true : false;
            $query->where('is_active', $status);
        }

        // Filter by delivery mode (Updated to use whereHas)
        if ($request->filled('delivery_mode') && $request->delivery_mode !== '') {
            $mode = trim($request->delivery_mode);
            $query->whereHas('deliveryModes', function ($q) use ($mode) {
                $q->where('mode', $mode)->where('is_active', true);
            });
        }

        // Search by title
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('translations', function ($q) use ($search) {
                $q->where('field_name', 'title')
                    ->where('field_value', 'LIKE', "%{$search}%");
            });
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        if (in_array($sortBy, ['created_at', 'updated_at', 'default_price'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        $courses = $query->paginate($perPage);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $courses,
                'message' => __('dashboard.courses.controller.courses_retrieved_successfully')
            ]);
        }

        return view('dashboard.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        return view('dashboard.courses.create');
    }

    /**
     * Store a newly created course.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|max:255|unique:courses,slug',
            'default_price' => 'required|numeric|min:0|max:9999999999',
            'is_active' => 'boolean',
            'lectures_count' => 'nullable|integer|min:1',

            // Pricing validation (Assuming frontend sends associative array like ['online' => 100, 'offline' => 200])
            'pricing' => 'nullable|array',
            'pricing.*' => ['nullable', 'numeric', 'min:0'],

            // Discounts validation (Optional array of objects)
            'discounts' => 'nullable|array',
            'discounts.*.id' => 'nullable|integer|exists:course_discounts,id',
            'discounts.*.type' => ['required_with:discounts', 'string', Rule::in(DiscountType::values())],
            'discounts.*.value' => 'required_with:discounts|numeric|min:0',
            'discounts.*.reason' => 'nullable|string|max:255',
            'discounts.*.valid_from' => 'nullable|date',
            'discounts.*.valid_to' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    // استخراج الفهرس من اسم الحقل (مثلاً: discounts.0.valid_to)
                    if (preg_match('/discounts\.(\d+)\.valid_to/', $attribute, $matches)) {
                        $index = $matches[1];
                        $validFrom = $request->input("discounts.{$index}.valid_from");

                        if ($validFrom) {
                            $from = \Carbon\Carbon::parse($validFrom);
                            $to = \Carbon\Carbon::parse($value);

                            if ($to->lessThanOrEqualTo($from)) {
                                $fail(__('dashboard.courses.validation.valid_to_must_be_after_valid_from'));
                            } elseif ($to->lessThan($from->copy()->addMinutes(5))) {
                                $fail(__('dashboard.courses.validation.valid_to_must_be_at_least_5_minutes'));
                            }
                        }
                    }
                }
            ],

            // Translations validation (unchanged)
            'translations' => 'required|array|min:1',
            'translations.*.language' => ['required', 'string', Rule::in(['ar', 'en'])],
            'translations.*.title' => 'required|string|max:255',
            'translations.*.description' => 'nullable|string|max:1000',
            'translations.*.short_description' => 'nullable|string|max:500',
            'translations.*.content' => 'nullable|string',
            'translations.*.final_output' => 'nullable|string|max:500',
            'translations.*.course_goals' => 'nullable|array',
            'translations.*.course_goals.*' => 'nullable|string|max:255',
            'translations.*.course_outline' => 'nullable|array',
            'translations.*.course_outline.*' => 'nullable|string|max:255',
            'translations.*.duration' => 'nullable|string|max:255',
            'translations.*.prerequisites' => 'nullable|string|max:5000',
            'translations.*.target_audience' => 'nullable|string|max:5000',
            'translations.*.certificate' => 'nullable|string|max:5000',
        ]);

        DB::beginTransaction();
        try {
            // 1. Create the course (Removed delivery_modes JSON)
            $course = Course::create([
                'slug' => $validated['slug'],
                'default_price' => $validated['default_price'],
                'lectures_count' => $validated['lectures_count'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            // 2. Create Delivery Modes from 'pricing' array (if provided)
            if (!empty($validated['pricing'])) {
                foreach ($validated['pricing'] as $mode => $price) {
                    // التأكد من أن السعر ليس null قبل الحفظ
                    if (!is_null($price)) {
                        $course->deliveryModes()->create([
                            'mode' => $mode,
                            'price' => $price,
                            'installments_count' => 1,
                            'default_discount_type' => null,
                            'default_discount_value' => null,
                            'is_active' => true,
                            'created_by' => Auth::id(),
                            'updated_by' => Auth::id(),
                        ]);
                    } else {
                        $course->deliveryModes()->create([
                            'mode' => $mode,
                            'price' => $request->default_price,
                            'installments_count' => 1,
                            'default_discount_type' => null,
                            'default_discount_value' => null,
                            'is_active' => true,
                            'created_by' => Auth::id(),
                            'updated_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // 3. Create Promotional Discounts (if provided)
            if (!empty($validated['discounts'])) {
                foreach ($validated['discounts'] as $discount) {
                    $course->discounts()->create([
                        'type' => $discount['type'],
                        'value' => $discount['value'],
                        'reason' => $discount['reason'] ?? null,
                        'valid_from' => $discount['valid_from'] ?? null,
                        'valid_to' => $discount['valid_to'] ?? null,
                        'is_active' => true,
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);
                }
            }

            // 4. Create translations
            foreach ($validated['translations'] as $translation) {
                foreach (['title', 'description', 'short_description', 'content', 'final_output'] as $field) {
                    if (isset($translation[$field])) {
                        CourseTranslation::create([
                            'course_id' => $course->id,
                            'language' => $translation['language'],
                            'field_name' => $field,
                            'field_value' => $translation[$field],
                        ]);
                    }
                }

                foreach (['course_goals', 'course_outline'] as $field) {
                    if (isset($translation[$field]) && is_array($translation[$field])) {
                        CourseTranslation::create([
                            'course_id' => $course->id,
                            'language' => $translation['language'],
                            'field_name' => $field,
                            'field_value' => json_encode($translation[$field]),
                        ]);
                    }
                }

                foreach (['duration', 'prerequisites', 'target_audience', 'certificate'] as $field) {
                    if (isset($translation[$field])) {
                        CourseTranslation::create([
                            'course_id' => $course->id,
                            'language' => $translation['language'],
                            'field_name' => $field,
                            'field_value' => $translation[$field],
                        ]);
                    }
                }
            }

            $course->load(['translations', 'deliveryModes', 'discounts']);

            $response = [
                'success' => true,
                'data' => $course,
                'message' => __('dashboard.courses.controller.course_created_successfully')
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 201);
            }

            DB::commit();
            return redirect()
                ->route('dashboard.courses.show', $course->id)
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Course Creation Error: ' . $e->getMessage());
            $response = [
                'success' => false,
                'message' => __('dashboard.courses.controller.course_creation_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()->back()->withInput()->with('error', $response['message']);
        }
    }

    /**
     * Display the specified course.
     */
    public function show(Request $request, string $id)
    {
        $course = Course::with(['translations', 'deliveryModes', 'discounts'])->findOrFail($id);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $course,
                'message' => __('dashboard.courses.controller.course_retrieved_successfully')
            ]);
        }

        return view('dashboard.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit(string $id)
    {
        $course = Course::with(['translations', 'deliveryModes', 'discounts'])->findOrFail($id);
        return view('dashboard.courses.edit', compact('course'));
    }

    /**
     * Update the specified course.
     */
    public function update(Request $request, string $id)
    {
        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:255', Rule::unique('courses', 'slug')->ignore($course->id)],
            'default_price' => 'required|numeric|min:0|max:9999999999',
            'is_active' => 'boolean',
            'lectures_count' => 'nullable|integer|min:1',

            'pricing' => 'nullable|array',
            'pricing.*' => ['nullable', 'numeric', 'min:0'],

            'discounts' => 'nullable|array',
            'discounts.*.type' => ['required_with:discounts', 'string', Rule::in(DiscountType::values())],
            'discounts.*.value' => 'required_with:discounts|numeric|min:0',
            'discounts.*.reason' => 'nullable|string|max:255',
            'discounts.*.valid_from' => 'nullable|date',
            'discounts.*.valid_to' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    // استخراج الفهرس من اسم الحقل (مثلاً: discounts.0.valid_to)
                    if (preg_match('/discounts\.(\d+)\.valid_to/', $attribute, $matches)) {
                        $index = $matches[1];
                        $validFrom = $request->input("discounts.{$index}.valid_from");

                        if ($validFrom) {
                            $from = \Carbon\Carbon::parse($validFrom);
                            $to = \Carbon\Carbon::parse($value);

                            if ($to->lessThanOrEqualTo($from)) {
                                $fail(__('dashboard.courses.validation.valid_to_must_be_after_valid_from'));
                            } elseif ($to->lessThan($from->copy()->addMinutes(5))) {
                                $fail(__('dashboard.courses.validation.valid_to_must_be_at_least_5_minutes'));
                            }
                        }
                    }
                }
            ],

            'translations' => 'required|array|min:1',
            'translations.*.language' => ['required', 'string', Rule::in(['ar', 'en'])],
            'translations.*.title' => 'required|string|max:255',
            'translations.*.short_description' => 'nullable|string|max:500',
            'translations.*.description' => 'nullable|string|max:1000',
            'translations.*.content' => 'nullable|string',
            'translations.*.final_output' => 'nullable|string|max:255',
            'translations.*.course_goals' => 'nullable|string',
            'translations.*.course_outline' => 'nullable|string',
            'translations.*.duration' => 'nullable|string|max:255',
            'translations.*.prerequisites' => 'nullable|string|max:5000',
            'translations.*.target_audience' => 'nullable|string|max:5000',
            'translations.*.certificate' => 'nullable|string|max:5000',
        ]);

        try {
            // 1. Update the course
            $course->update([
                'slug' => $validated['slug'],
                'default_price' => $validated['default_price'],
                'lectures_count' => $validated['lectures_count'] ?? null,
                'is_active' => $validated['is_active'] ?? $course->is_active,
                'updated_by' => Auth::id(),
            ]);

            // 2. Sync Delivery Modes
            // We use forceDelete to avoid unique constraint issues with soft deletes
            $course->deliveryModes()->forceDelete();
            if (!empty($validated['pricing'])) {
                foreach ($validated['pricing'] as $mode => $price) {
                    // ✅ التأكد من أن السعر ليس null قبل الحفظ
                    if (!is_null($price)) {
                        $course->deliveryModes()->create([
                            'mode' => $mode,
                            'price' => $price,
                            'installments_count' => 1,
                            'is_active' => true,
                            'created_by' => Auth::id(),
                            'updated_by' => Auth::id(),
                        ]);
                    } else {
                        $course->deliveryModes()->create([
                            'mode' => $mode,
                            'price' => $request->default_price,
                            'installments_count' => 1,
                            'default_discount_type' => null,
                            'default_discount_value' => null,
                            'is_active' => true,
                            'created_by' => Auth::id(),
                            'updated_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // 3. Sync Discounts
            $course->discounts()->forceDelete();
            if (!empty($validated['discounts'])) {
                foreach ($validated['discounts'] as $discount) {
                    $course->discounts()->create([
                        'type' => $discount['type'],
                        'value' => $discount['value'],
                        'reason' => $discount['reason'] ?? null,
                        'valid_from' => $discount['valid_from'] ?? null,
                        'valid_to' => $discount['valid_to'] ?? null,
                        'is_active' => true,
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);
                }
            }

            // 4. Update translations
            foreach ($validated['translations'] as $translation) {
                $language = $translation['language'];

                $course->setTranslation('title', $translation['title'], $language);

                if (isset($translation['short_description'])) {
                    $course->setTranslation('short_description', $translation['short_description'], $language);
                }
                if (isset($translation['description'])) {
                    $course->setTranslation('description', $translation['description'], $language);
                }
                if (isset($translation['content'])) {
                    $course->setTranslation('content', $translation['content'], $language);
                }
                if (isset($translation['final_output'])) {
                    $course->setTranslation('final_output', $translation['final_output'], $language);
                }

                if (isset($translation['course_goals'])) {
                    $goals = array_filter(array_map('trim', explode("\n", $translation['course_goals'])));
                    $course->setTranslation('course_goals', json_encode($goals, JSON_UNESCAPED_UNICODE), $language);
                }

                if (isset($translation['course_outline'])) {
                    $outline = array_filter(array_map('trim', explode("\n", $translation['course_outline'])));
                    $course->setTranslation('course_outline', json_encode($outline, JSON_UNESCAPED_UNICODE), $language);
                }

                foreach (['duration', 'prerequisites', 'target_audience', 'certificate'] as $field) {
                    if (isset($translation[$field])) {
                        $course->setTranslation($field, $translation[$field], $language);
                    }
                }
            }

            $course->load(['translations', 'deliveryModes', 'discounts']);

            $response = [
                'success' => true,
                'data' => $course,
                'message' => __('dashboard.courses.controller.course_updated_successfully')
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.courses.show', $course->id)
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            Log::error('Course Update Error: ' . $e->getMessage());
            $response = [
                'success' => false,
                'message' => __('dashboard.courses.controller.course_update_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()->back()->withInput()->with('error', $response['message']);
        }
    }

    /**
     * Remove the specified course.
     */
    public function destroy(Request $request, string $id)
    {
        $course = Course::findOrFail($id);

        try {
            // cascadeOnDelete in migration will handle deliveryModes and discounts automatically
            $course->delete();

            $response = [
                'success' => true,
                'message' => __('dashboard.courses.controller.course_deleted_successfully')
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()->route('dashboard.courses.index')->with('success', $response['message']);

        } catch (\Exception $e) {
            Log::error('Course Deletion Error: ' . $e->getMessage());
            $response = [
                'success' => false,
                'message' => __('dashboard.courses.controller.course_deletion_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()->back()->with('error', $response['message']);
        }
    }

    /**
     * Restore a soft deleted course.
     */
    public function restore(Request $request, string $id)
    {
        $course = Course::withTrashed()->findOrFail($id);

        try {
            $course->restore();

            // Restore related soft-deleted records
            $course->deliveryModes()->withTrashed()->restore();
            $course->discounts()->withTrashed()->restore();

            $response = [
                'success' => true,
                'data' => $course->load(['translations', 'deliveryModes', 'discounts']),
                'message' => __('dashboard.courses.controller.course_restored_successfully')
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()->route('dashboard.courses.show', $course->id)->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.courses.controller.course_restoration_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()->back()->with('error', $response['message']);
        }
    }

    /**
     * Force delete the specified course.
     */
    public function forceDelete(Request $request, string $id)
    {
        $course = Course::withTrashed()->findOrFail($id);

        try {
            // forceDelete will permanently remove the course and cascade to related tables
            $course->forceDelete();

            $response = [
                'success' => true,
                'message' => __('dashboard.courses.controller.course_force_deleted_successfully')
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()->route('dashboard.courses.trashed')->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.courses.controller.course_force_deletion_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()->back()->with('error', $response['message']);
        }
    }

    /**
     * Get trashed courses.
     */
    public function trashed(Request $request)
    {
        $courses = Course::onlyTrashed()
            ->with([
                'translations' => function ($q) {
                    $q->whereIn('language', ['ar', 'en']);
                },
                'deliveryModes',
                'discounts'
            ])
            ->paginate($request->get('per_page', 15));

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $courses,
                'message' => __('dashboard.courses.controller.trashed_courses_retrieved_successfully')
            ]);
        }

        return view('dashboard.courses.trashed', compact('courses'));
    }

    /**
     * Toggle course active status.
     */
    public function toggleStatus(Request $request, string $id)
    {
        $course = Course::findOrFail($id);

        try {
            $course->update([
                'is_active' => !$course->is_active,
                'updated_by' => Auth::id(),
            ]);

            $response = [
                'success' => true,
                'data' => $course,
                'message' => __('dashboard.courses.controller.course_status_updated_successfully')
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()->back()->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.courses.controller.course_status_update_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()->back()->with('error', $response['message']);
        }
    }

    /**
     * Get courses by delivery mode.
     */
    public function getByDeliveryMode(Request $request, string $mode)
    {
        // Validate mode against Enum
        if (!in_array($mode, DeliveryMode::values())) {
            $response = [
                'success' => false,
                'message' => __('dashboard.courses.controller.invalid_delivery_mode')
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 422);
            }

            return redirect()->route('dashboard.courses.index')->with('error', $response['message']);
        }

        // Updated query to use whereHas
        $courses = Course::whereHas('deliveryModes', function ($q) use ($mode) {
            $q->where('mode', $mode)->where('is_active', true);
        })
            ->where('is_active', true)
            ->with([
                'translations' => function ($q) {
                    $q->whereIn('language', ['ar', 'en']);
                },
                'deliveryModes',
                'discounts'
            ])
            ->paginate($request->get('per_page', 15));

        $response = [
            'success' => true,
            'data' => $courses,
            'message' => __('dashboard.courses.controller.courses_by_delivery_mode_retrieved_successfully')
        ];

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json($response);
        }

        return view('dashboard.courses.index', compact('courses'));
    }

    /**
     * Generate unique slug.
     */
    public function generateSlug(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'language' => 'nullable|string|in:ar,en'
        ]);

        $language = $validated['language'] ?? 'ar';
        $slug = Str::slug($validated['title'], language: $language);
        $originalSlug = $slug;
        $counter = 1;

        while (Course::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $response = [
            'success' => true,
            'data' => ['slug' => $slug],
            'message' => __('dashboard.courses.controller.slug_generated_successfully')
        ];

        return response()->json($response);
    }

    /**
     * Bulk restore courses.
     */
    public function bulkRestore(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', __('dashboard.courses.controller.no_courses_selected'));
        }

        $courses = Course::onlyTrashed()->whereIn('id', $ids)->get();

        foreach ($courses as $course) {
            $course->restore();
            $course->deliveryModes()->withTrashed()->restore();
            $course->discounts()->withTrashed()->restore();
        }

        return redirect()
            ->route('dashboard.courses.trashed')
            ->with('success', __('dashboard.courses.controller.courses_restored_successfully', ['count' => count($ids)]));
    }

    /**
     * Bulk delete courses permanently.
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', __('dashboard.courses.controller.no_courses_selected'));
        }

        Course::onlyTrashed()->whereIn('id', $ids)->forceDelete();

        return redirect()
            ->route('dashboard.courses.trashed')
            ->with('success', __('dashboard.courses.controller.courses_deleted_permanently', ['count' => count($ids)]));
    }
}