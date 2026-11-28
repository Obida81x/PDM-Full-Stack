<?php

namespace App\Http\Requests;

/**
 * The website contact form.
 */
class ContactRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            // no line breaks in name / subject (they end up in e-mail headers)
            'name' => ['required', 'string', 'max:120', 'not_regex:/[\r\n]/'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'subject' => ['required', 'string', 'max:190', 'not_regex:/[\r\n]/'],
            'message' => ['required', 'string', 'min:5', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + ['not_regex' => 'القيمة تحتوي على رموز غير مسموحة.', 'message.min' => 'الرسالة قصيرة جداً.'];
    }
}
