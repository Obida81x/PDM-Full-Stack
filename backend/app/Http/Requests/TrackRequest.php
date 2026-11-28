<?php

namespace App\Http\Requests;

/**
 * Page-view ping sent by the website on every navigation.
 */
class TrackRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'path' => ['required', 'string', 'max:160', 'regex:/^\/[A-Za-z0-9_\-.\/%\x{0600}-\x{06FF}]*$/u'],
            'lang' => ['nullable', 'in:ar,en'],
            'referrer' => ['nullable', 'string', 'max:300'],
        ];
    }
}
