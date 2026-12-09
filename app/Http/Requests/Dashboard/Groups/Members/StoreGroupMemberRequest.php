<?php

namespace App\Http\Requests\Dashboard\Groups\Members;

use App\Enums\EnrollmentType;
use App\Models\Group;
use App\Services\EnrollmentPricingService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGroupMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create-group-members');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $group = $this->route('group');
        $totalLectures = $group->course->lectures_count;
        $maxInstallments = $totalLectures > 0
            ? max(1, (int) floor($totalLectures / 5))
            : 1;

        return [
            'student_id' => 'required|exists:students,id',
            'joined_at' => 'required|date',
            'enrollment_type' => ['required', Rule::enum(EnrollmentType::class)],
            'private_price'   => ['required_if:enrollment_type,private', 'nullable', 'numeric', 'min:0.01'],
            'manual_discount_amount' => 'nullable|numeric|min:0',
            'installments_count' => 'required|integer|min:1|max:' . $maxInstallments,
            'notes' => 'nullable|string',

            // ✅ الأقساط مع الـ validation الكامل
            'installments' => 'required|array|min:1|max:' . $maxInstallments,
            'installments.*.installment_number' => 'nullable|integer|min:1|max:' . $maxInstallments,
            'installments.*.due_on_lecture_number' => 'nullable|integer|min:1|max:' . $totalLectures,
            'installments.*.amount' => 'required_with:installments|numeric|min:0',

            'payment' => 'nullable|array',
            'payment.amount' => 'required_with:payment|numeric|min:0.01',
            'payment.payment_date' => 'required_with:payment|date',
            'payment.payment_method' => 'required_with:payment|in:cash,bank_transfer,instapay,card,other',
            'payment.transaction_id' => 'nullable|string|max:255',
            'payment.receipt_image' => 'nullable|image|max:4096',
            'payment.notes' => 'nullable|string',
        ];
    }


    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // ✅ التحقق من المجموع + التكرار + الترتيب
            $this->assertScheduleIsValid($validator);
        });
    }

    /**
     * ✅ التحقق الشامل من جدول الأقساط
     */
    private function assertScheduleIsValid($validator): void
    {
        $installments = $this->input('installments', []);

        if (empty($installments)) {
            return; // مش هنتحقق لو مفيش أقساط
        }

        $group = $this->route('group');
        $totalLectures = $group->course->lectures_count;
        $maxInstallments = $totalLectures > 0
            ? max(1, (int) floor($totalLectures / 5))
            : 1;

        // ✅ نحسب الـ totalCost هنا (نفس الـ logic في الـ controller)
        $totalCost = $this->calculateTotalCost($group);

        $sum = 0.0;
        $lectureNumbers = [];
        $previousLecture = 0;

        foreach ($installments as $index => $row) {
            $number = $index + 1;
            $amount = round((float) ($row['amount'] ?? 0), 2);
            $lectureNumber = (int) ($row['due_on_lecture_number'] ?? 0);

            // (1) رقم المحاضرة مطلوب
            if ($lectureNumber < 1) {
                $validator->errors()->add(
                    "installments.$index.due_on_lecture_number",
                    __('dashboard.groups.members.create.installment_lecture_required', ['index' => $number])
                );
                continue;
            }

            // (2) رقم المحاضرة في النطاق
            if ($lectureNumber > $totalLectures) {
                $validator->errors()->add(
                    "installments.$index.due_on_lecture_number",
                    __('dashboard.groups.members.create.installment_lecture_invalid', [
                        'index' => $number,
                        'lecture' => $lectureNumber,
                        'total' => $totalLectures,
                    ])
                );
                continue;
            }

            // (3) مفيش تكرار
            if (in_array($lectureNumber, $lectureNumbers, true)) {
                $validator->errors()->add(
                    "installments.$index.due_on_lecture_number",
                    __('dashboard.groups.members.create.installment_lecture_duplicate', [
                        'lecture' => $lectureNumber,
                        'first' => array_search($lectureNumber, $lectureNumbers) + 1,
                        'second' => $number,
                    ])
                );
                continue;
            }

            // (4) ترتيب تصاعدي
            if ($lectureNumber <= $previousLecture) {
                $validator->errors()->add(
                    "installments.$index.due_on_lecture_number",
                    __('dashboard.groups.members.create.installment_lecture_order', [
                        'first' => $number - 1,
                        'lecture_a' => $previousLecture,
                        'second' => $number,
                        'lecture_b' => $lectureNumber,
                    ])
                );
                continue;
            }

            // (5) المبلغ مش سالب
            if ($amount < 0) {
                $validator->errors()->add(
                    "installments.$index.amount",
                    __('dashboard.groups.members.create.installment_amount_negative', [
                        'index' => $number,
                        'amount' => number_format($amount, 2),
                    ])
                );
                continue;
            }

            $previousLecture = $lectureNumber;
            $lectureNumbers[] = $lectureNumber;
            $sum += $amount;
        }

        // (6) ✅ المجموع = السعر النهائي
        if (abs(round($sum, 2) - round($totalCost, 2)) > 0.01) {
            $diff = round($totalCost - $sum, 2);
            $diffWord = $diff > 0
                ? __('dashboard.groups.members.create.installments_sum_diff_short')
                : __('dashboard.groups.members.create.installments_sum_diff_extra');

            $validator->errors()->add(
                'installments',
                __('dashboard.groups.members.create.installments_sum_invalid', [
                    'sum' => number_format($sum, 2),
                    'total' => number_format($totalCost, 2),
                    'diff' => $diffWord,
                    'amount' => number_format(abs($diff), 2),
                ])
            );
        }
    }

    /**
     * ✅ حساب السعر النهائي (نفس الـ logic في الـ controller)
     */
    private function calculateTotalCost(Group $group): float
    {
        return app(EnrollmentPricingService::class)->calculate(
            $group,
            EnrollmentType::from($this->input('enrollment_type', 'group')),
            (float) $this->input('manual_discount_amount', 0),
            $this->filled('private_price') ? (float) $this->input('private_price') : null,
        )['total_cost'];
    }

}
