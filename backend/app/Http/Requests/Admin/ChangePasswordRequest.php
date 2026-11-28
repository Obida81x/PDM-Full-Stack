<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\ApiRequest;

/**
 * "Change my password" form: current password + a strong new one.
 */
class ChangePasswordRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'current' => ['required', 'string'],
            'next' => ['required', 'string', 'max:200', 'regex:/^(?=.*[A-Za-z])(?=.*\d).{10,}$/'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + ['next.regex' => 'كلمة المرور الجديدة 10 أحرف على الأقل وتحتوي حروفاً وأرقاماً.'];
    }
}
