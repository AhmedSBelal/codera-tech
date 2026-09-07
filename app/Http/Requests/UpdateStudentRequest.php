<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                Rule::unique('students')->ignore($this->student),
            ],
            'phone' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'branches' => 'nullable|array',
            'branches.*' => 'exists:branches,id',
            // Profile fields
            'guardian_phone' => 'nullable|string|max:255',
            'education_level' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:1|max:150',
            'notes' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => __('dashboard.students.update-request.student_name_required'),
            'email.nullable' => __('dashboard.students.update-request.email_nullable'),
            'email.email' => __('dashboard.students.update-request.email_valid'),
            'email.unique' => __('dashboard.students.update-request.email_unique'),
        ];
    }
}
