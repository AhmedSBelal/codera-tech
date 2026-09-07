<?php

namespace App\Http\Requests\Dashboard\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $userId = $this->route('user') ? $this->route('user')->id : null;
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        $rules = [
            // Basic user information
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'phone' => ['nullable', 'string', 'max:20'],

            // Avatar validation
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:2048', // 2MB max
            ],

            // Avatar removal flag
            'remove_avatar' => ['nullable', 'boolean'],

            // Status
            'is_active' => ['nullable', 'boolean'],

            // Roles validation - Allow empty array
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],

            // Permissions validation - Allow empty array
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],

            'branches' => 'nullable|array',
            'branches.*' => 'exists:branches,id',
        ];

        // Password rules - different for create vs update
        if (! $isUpdate) {
            // For create (store method)
            $rules['password'] = ['nullable', 'string', 'min:8', 'confirmed'];
        } else {
            // For update - password is optional
            $rules['password'] = ['nullable', 'string', 'min:8', 'confirmed'];
        }

        return $rules;
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => __('dashboard.users.userRequest.name_required'),
            'name.min' => __('dashboard.users.userRequest.name_min'),
            'name.max' => __('dashboard.users.userRequest.name_max'),
            'email.required' => __('dashboard.users.userRequest.email_required'),
            'email.email' => __('dashboard.users.userRequest.email_email'),
            'email.unique' => __('dashboard.users.userRequest.email_unique'),
            'email.max' => __('dashboard.users.userRequest.email_max'),
            'phone.max' => __('dashboard.users.userRequest.phone_max'),
            'language.required' => __('dashboard.users.userRequest.language_required'),
            'language.in' => __('dashboard.users.userRequest.language_in'),
            'password.required' => __('dashboard.users.userRequest.password_required'),
            'password.min' => __('dashboard.users.userRequest.password_min'),
            'password.confirmed' => __('dashboard.users.userRequest.password_confirmed'),
            'avatar.image' => __('dashboard.users.userRequest.avatar_image'),
            'avatar.mimes' => __('dashboard.users.userRequest.avatar_mimes'),
            'avatar.max' => __('dashboard.users.userRequest.avatar_max'),
            'roles.array' => __('dashboard.users.userRequest.roles_array'),
            'roles.*.string' => __('dashboard.users.userRequest.roles_each_string'),
            'roles.*.exists' => __('dashboard.users.userRequest.roles_each_exists'),
            'permissions.array' => __('dashboard.users.userRequest.permissions_array'),
            'permissions.*.string' => __('dashboard.users.userRequest.permissions_each_string'),
            'permissions.*.exists' => __('dashboard.users.userRequest.permissions_each_exists'),
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => __('dashboard.users.userRequest.attribute_name'),
            'email' => __('dashboard.users.userRequest.attribute_email'),
            'phone' => __('dashboard.users.userRequest.attribute_phone'),
            'is_active' => __('dashboard.users.userRequest.attribute_is_active'),
            'password' => __('dashboard.users.userRequest.attribute_password'),
            'roles.*' => __('dashboard.users.userRequest.attribute_roles_each'),
            'permissions.*' => __('dashboard.users.userRequest.attribute_permissions_each'),
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
                $user = $this->route('user');
                if ($user && $user->id === auth()->id()) {
                    $currentUserRoles = auth()->user()->roles->pluck('name')->toArray();
                    $hasAdminRole = array_intersect($currentUserRoles, ['super-admin', 'admin']);
                    $newRoles = $this->input('roles', []);
                    $willHaveAdminRole = array_intersect($newRoles, ['super-admin', 'admin']);

                    if (! empty($hasAdminRole) && empty($willHaveAdminRole)) {
                        $validator->errors()->add('roles', __('dashboard.users.userRequest.roles_self_demotion'));
                    }
                }
            }
        });
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        // Convert checkbox value to boolean
        if ($this->has('is_active')) {
            $this->merge([
                'is_active' => $this->boolean('is_active'),
            ]);
        } else {
            // If checkbox not present, set to false
            $this->merge(['is_active' => false]);
        }

        // Convert remove_avatar to boolean
        if ($this->has('remove_avatar')) {
            $this->merge([
                'remove_avatar' => $this->boolean('remove_avatar'),
            ]);
        }

        // Ensure roles and permissions are arrays
        if ($this->has('roles') && ! is_array($this->input('roles'))) {
            $this->merge(['roles' => []]);
        }

        if ($this->has('permissions') && ! is_array($this->input('permissions'))) {
            $this->merge(['permissions' => []]);
        }
    }
}
