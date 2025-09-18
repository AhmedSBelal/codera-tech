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
                Rule::unique('users', 'email')->ignore($userId)
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'language' => ['required', 'in:en,ar'],
            
            // Avatar validation
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:2048' // 2MB max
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
        ];

        // Password rules - different for create vs update
        if (!$isUpdate) {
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
            // Basic field messages
            'name.required' => 'The name field is required.',
            'name.min' => 'The name must be at least 2 characters.',
            'name.max' => 'The name must not exceed 255 characters.',
            
            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'email.max' => 'The email must not exceed 255 characters.',
            
            'phone.max' => 'The phone number must not exceed 20 characters.',
            
            'language.required' => 'Please select a language.',
            'language.in' => 'The selected language is invalid.',
            
            // Password messages
            'password.required' => 'The password field is required.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
            
            // Avatar messages
            'avatar.image' => 'The avatar must be an image file.',
            'avatar.mimes' => 'The avatar must be a file of type: jpeg, png, jpg, gif.',
            'avatar.max' => 'The avatar file size must not exceed 2MB.',
            
            // Roles messages
            'roles.array' => 'The roles field must be an array.',
            'roles.*.string' => 'Each role must be a string.',
            'roles.*.exists' => 'One or more selected roles do not exist.',
            
            // Permissions messages
            'permissions.array' => 'The permissions field must be an array.',
            'permissions.*.string' => 'Each permission must be a string.',
            'permissions.*.exists' => 'One or more selected permissions do not exist.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'full name',
            'email' => 'email address',
            'phone' => 'phone number',
            'is_active' => 'account status',
            'password' => 'password',
            'roles.*' => 'role',
            'permissions.*' => 'permission',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Prevent self-demotion for updates
            if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
                $user = $this->route('user');
                if ($user && $user->id === auth()->id()) {
                    $currentUserRoles = auth()->user()->roles->pluck('name')->toArray();
                    $hasAdminRole = array_intersect($currentUserRoles, ['super-admin', 'admin']);
                    $newRoles = $this->input('roles', []);
                    $willHaveAdminRole = array_intersect($newRoles, ['super-admin', 'admin']);
                    
                    if (!empty($hasAdminRole) && empty($willHaveAdminRole)) {
                        $validator->errors()->add('roles', 'You cannot remove admin roles from your own account.');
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
                'is_active' => $this->boolean('is_active')
            ]);
        } else {
            // If checkbox not present, set to false
            $this->merge(['is_active' => false]);
        }

        // Convert remove_avatar to boolean
        if ($this->has('remove_avatar')) {
            $this->merge([
                'remove_avatar' => $this->boolean('remove_avatar')
            ]);
        }

        // Ensure roles and permissions are arrays
        if ($this->has('roles') && !is_array($this->input('roles'))) {
            $this->merge(['roles' => []]);
        }

        if ($this->has('permissions') && !is_array($this->input('permissions'))) {
            $this->merge(['permissions' => []]);
        }
    }
}