<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\ApiRequest;
use App\Rules\SafeTree;
use App\Rules\SafeUrl;
use Illuminate\Validation\Rule;

/**
 * Create / edit a project. Only the fields listed here are ever stored (anything else is dropped),
 * and every address is checked by SafeUrl.
 */
class ProjectRequest extends ApiRequest
{
    public function rules(): array
    {
        $tree = new SafeTree();

        return [
            'slug' => ['required', 'string', 'max:80', 'regex:/^[\p{L}\p{N}]+(-[\p{L}\p{N}]+)*$/u', Rule::unique('projects', 'slug')->ignore($this->route('project'))],
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(['web', 'uiux', 'marketing', 'branding'])],
            'art' => ['nullable', 'string', 'regex:/^[a-z]{2,12}$/'],
            'year' => ['nullable', 'string', 'max:10'],
            'liveUrl' => ['nullable', new SafeUrl()],
            'cover' => ['nullable', new SafeUrl()],
            'published' => ['nullable', 'boolean'],
            'inSlider' => ['nullable', 'boolean'],

            // translated texts ({ar, en}) and lists of them
            'summary' => ['required', 'array', $tree],
            'client' => ['nullable', 'array', $tree],
            'duration' => ['nullable', 'array', $tree],
            'challenge' => ['nullable', 'array', $tree],
            'solution' => ['nullable', 'array', $tree],
            'services' => ['nullable', 'array', 'max:20', $tree],
            'overview' => ['nullable', 'array', 'max:20', $tree],
            'features' => ['nullable', 'array', 'max:30', $tree],
            'results' => ['nullable', 'array', 'max:12', $tree],
            'caseStudy' => ['nullable', 'array', $tree],
            'tools' => ['nullable', 'array', 'max:30'],
            'tools.*' => ['string', 'max:40'],

            // gallery: image addresses or built-in illustration names
            'gallery' => ['nullable', 'array', 'max:40'],
            'gallery.*' => ['nullable', new SafeUrl(artName: true)],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + ['slug.regex' => 'الرابط (slug): حروف وأرقام وشرطات فقط.', 'slug.unique' => 'هذا الرابط (slug) مستخدم لمشروع آخر، غيّره.'];
    }
}
