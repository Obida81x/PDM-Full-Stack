<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\ApiRequest;

/**
 * Image upload. SVG is deliberately NOT allowed (it can carry scripts).
 */
class MediaRequest extends ApiRequest
{
    public function rules(): array
    {
        return ['file' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120']];
    }

    public function messages(): array
    {
        return parent::messages() + ['file.max' => 'حجم الصورة أكبر من 5 ميغابايت.'];
    }
}
