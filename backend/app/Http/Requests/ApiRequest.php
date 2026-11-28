<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base class of every API request: open to the caller (authorization is done by routes / middleware)
 * and answers validation errors in Arabic.
 */
abstract class ApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Generic Arabic messages per rule (a request can still override any of them). */
    public function messages(): array
    {
        return [
            'required' => 'هذا الحقل مطلوب.',
            'email' => 'البريد الإلكتروني غير صالح.',
            'string' => 'القيمة يجب أن تكون نصاً.',
            'max' => 'القيمة أطول من المسموح.',
            'min' => 'القيمة أقصر من المطلوب.',
            'unique' => 'هذه القيمة مستخدمة من قبل.',
            'in' => 'القيمة المختارة غير صحيحة.',
            'boolean' => 'القيمة يجب أن تكون نعم أو لا.',
            'integer' => 'القيمة يجب أن تكون رقماً صحيحاً.',
            'array' => 'صيغة البيانات غير صحيحة.',
            'regex' => 'صيغة القيمة غير صحيحة.',
            'image' => 'الملف ليس صورة صالحة.',
            'mimes' => 'نوع الملف غير مسموح (jpg, png, webp, gif فقط).',
        ];
    }
}
