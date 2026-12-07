<?php

namespace App\Http\Requests\Students;

use App\Enums\Permission;
use Illuminate\Foundation\Http\FormRequest;

class DepositStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can(Permission::DEPOSIT_STUDENT_BALANCE->value);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'gt:0', 'max:1000000'],
            'notes'  => ['nullable', 'string', 'max:255'],
        ];
    }
}
