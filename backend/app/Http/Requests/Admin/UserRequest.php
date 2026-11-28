<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\ApiRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

/**
 * Create / edit a dashboard account. The password is required on create and optional on edit.
 */
class UserRequest extends ApiRequest
{
    public function rules(): array
    {
        $user = $this->route('user'); // null when creating

        return [
            'name' => ['nullable', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9_.-]+$/', Rule::unique('users', 'username')->ignore($user)],
            'email' => ['nullable', 'email:rfc', 'max:190', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in(User::ROLES)],
            'active' => ['required', 'boolean'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'max:200', 'regex:/^(?=.*[A-Za-z])(?=.*\d).{10,}$/'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'username.regex' => 'اسم المستخدم: حروف إنجليزية وأرقام و . _ - فقط.',
            'password.regex' => 'كلمة المرور 10 أحرف على الأقل وتحتوي حروفاً وأرقاماً.',
        ];
    }
}
