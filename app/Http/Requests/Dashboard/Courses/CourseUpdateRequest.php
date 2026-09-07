<?php

namespace App\Http\Requests\Dashboard\Courses;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseUpdateRequest extends FormRequest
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
        $courseId = $this->route('id');

        return [
            'slug' => ['required', 'string', 'max:255', Rule::unique('courses', 'slug')->ignore($courseId)],
            'delivery_modes' => 'required|array|min:1',
            'delivery_modes.*' => ['required', 'string', Rule::in(['online', 'offline', 'hybrid'])],
            'default_price' => 'required|numeric|min:0|max:9999999999',
            'is_active' => 'boolean',
            'translations' => 'required|array|min:1',
            'translations.*.language' => ['required', 'string', Rule::in(['ar', 'en'])],
            'translations.*.title' => 'required|string|max:255',
            'translations.*.description' => 'nullable|string|max:1000',
            'translations.*.content' => 'nullable|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'slug.required' => __('validation.required', ['attribute' => 'slug']),
            'slug.unique' => __('validation.unique', ['attribute' => 'slug']),
            'delivery_modes.required' => __('validation.required', ['attribute' => 'delivery modes']),
            'delivery_modes.min' => __('validation.min.array', ['attribute' => 'delivery modes', 'min' => 1]),
            'delivery_modes.*.in' => __('validation.in', ['attribute' => 'delivery mode']),
            'default_price.required' => __('validation.required', ['attribute' => 'default price']),
            'default_price.numeric' => __('validation.numeric', ['attribute' => 'default price']),
            'default_price.min' => __('validation.min.numeric', ['attribute' => 'default price', 'min' => 0]),
            'translations.required' => __('validation.required', ['attribute' => 'translations']),
            'translations.*.language.required' => __('validation.required', ['attribute' => 'language']),
            'translations.*.language.in' => __('validation.in', ['attribute' => 'language']),
            'translations.*.title.required' => __('validation.required', ['attribute' => 'title']),
            'translations.*.title.max' => __('validation.max.string', ['attribute' => 'title', 'max' => 255]),
            'translations.*.description.max' => __('validation.max.string', ['attribute' => 'description', 'max' => 1000]),
        ];
    }
}
