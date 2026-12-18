<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const ALLOWED_KEYS = [
        'phone',
        'email',
        'location',
        'hero_eyebrow',
        'hero_title',
        'hero_title_highlight',
        'hero_subtitle',
        'services_heading',
        'services_subtext',
        'about_heading',
        'about_text',
        'stat_years',
        'stat_years_label',
        'stat_clients',
        'stat_clients_label',
        'stat_countries',
        'stat_countries_label',
        'why_heading',
        'cta_card_title',
        'cta_card_text',
        'cta_band_title',
        'cta_band_text',
        'footer_tagline',
        'footer_copyright',
    ];

    public function edit(): View
    {
        return view('admin.settings', [
            'settings' => SiteSetting::getAllKeyed(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (self::ALLOWED_KEYS as $key) {
            $rules[$key] = ['nullable', 'string', 'max:1000'];
        }

        $validated = $request->validate($rules);

        foreach (self::ALLOWED_KEYS as $key) {
            if (array_key_exists($key, $validated)) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $validated[$key] ?? '']
                );
            }
        }

        return back()->with('status', 'Homepage content updated successfully!');
    }
}
