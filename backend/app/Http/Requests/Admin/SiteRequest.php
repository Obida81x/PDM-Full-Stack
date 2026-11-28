<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\ApiRequest;
use App\Rules\SafeTree;
use App\Rules\SafeUrl;

/**
 * The whole editable site document. Free-form parts (texts, numbers, story) are checked by SafeTree;
 * the structured parts (contact, slider, settings) have precise rules; every address goes through SafeUrl.
 */
class SiteRequest extends ApiRequest
{
    public function rules(): array
    {
        $tree = new SafeTree();

        return [
            'texts' => ['required', 'array', $tree],
            'numbers' => ['required', 'array', $tree],
            'story' => ['required', 'array', $tree],

            // ───────── Contact details ─────────
            'contact' => ['required', 'array'],
            'contact.email' => ['required', 'email:rfc', 'max:190'],
            'contact.phone' => ['nullable', 'string', 'max:40'],
            'contact.mapUrl' => ['nullable', new SafeUrl()],
            'contact.socials' => ['nullable', 'array', 'max:12'],
            'contact.socials.*.name' => ['required', 'in:instagram,linkedin,x,youtube'],
            'contact.socials.*.url' => ['nullable', new SafeUrl()],

            // ───────── Hero slider ─────────
            'slider' => ['required', 'array'],
            'slider.customEnabled' => ['required', 'boolean'],
            'slider.autoplay' => ['required', 'boolean'],
            'slider.interval' => ['required', 'integer', 'between:2,60'],
            'slider.transition' => ['required', 'in:fade,slide,zoom'],
            'slider.showDots' => ['required', 'boolean'],
            'slider.showArrows' => ['required', 'boolean'],
            'slider.pauseOnHover' => ['required', 'boolean'],
            'slider.slides' => ['present', 'array', 'max:30'],
            'slider.slides.*.id' => ['nullable', 'string', 'max:40'],
            'slider.slides.*.image' => ['nullable', new SafeUrl()],
            'slider.slides.*.active' => ['nullable', 'boolean'],
            'slider.slides.*.alt' => ['nullable', 'array', $tree],
            'slider.slides.*.title' => ['nullable', 'array', $tree],
            'slider.slides.*.subtitle' => ['nullable', 'array', $tree],

            // ───────── General settings ─────────
            'settings' => ['required', 'array'],
            'settings.siteName' => ['required', 'array', $tree],
            'settings.logo' => ['nullable', new SafeUrl()],
            'settings.favicon' => ['nullable', new SafeUrl()],
            'settings.primaryColor' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'settings.defaultLang' => ['required', 'in:ar,en'],
            'settings.defaultTheme' => ['required', 'in:light,dark'],
            'settings.showLangSwitcher' => ['required', 'boolean'],
            'settings.showThemeSwitcher' => ['required', 'boolean'],
            'settings.seo' => ['required', 'array'],
            'settings.seo.title' => ['required', 'array', $tree],
            'settings.seo.description' => ['required', 'array', $tree],
            'settings.seo.ogImage' => ['nullable', new SafeUrl()],
            'settings.maintenance' => ['required', 'array'],
            'settings.maintenance.on' => ['required', 'boolean'],
            'settings.maintenance.message' => ['required', 'array', $tree],
            'settings.tracking' => ['required', 'array'],
            'settings.tracking.enabled' => ['required', 'boolean'],
            'settings.tracking.googleAnalyticsId' => ['nullable', 'regex:/^G-[A-Z0-9]{4,14}$/'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'settings.primaryColor.regex' => 'اللون يجب أن يكون بصيغة #RRGGBB.',
            'settings.tracking.googleAnalyticsId.regex' => 'معرّف Google Analytics يجب أن يكون بصيغة G-XXXXXXXXXX.',
        ];
    }
}
