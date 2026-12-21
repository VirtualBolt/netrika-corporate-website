<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public const IMAGE_FIELDS = [
        'hero_slide1_image' => ['label' => 'Hero Slide 1 Background', 'default' => 'images/hero1.jpg', 'max_width' => 1920],
        'hero_slide2_image' => ['label' => 'Hero Slide 2 Background', 'default' => 'images/case1.jpg', 'max_width' => 1920],
        'hero_slide3_image' => ['label' => 'Hero Slide 3 Background', 'default' => 'images/about.jpg', 'max_width' => 1920],
        'about_image' => ['label' => 'About Section Image', 'default' => 'images/about.jpg', 'max_width' => 1200],
        'cta_network_image' => ['label' => 'CTA Card & Bottom Banner Background', 'default' => 'images/cta-network.jpg', 'max_width' => 1600],
        'case1_image' => ['label' => 'Case Study 1 Image', 'default' => 'images/case1.jpg', 'max_width' => 900],
        'case2_image' => ['label' => 'Case Study 2 Image', 'default' => 'images/case2.jpg', 'max_width' => 900],
        'case3_image' => ['label' => 'Case Study 3 Image', 'default' => 'images/case3.jpg', 'max_width' => 900],
        'blog1_image' => ['label' => 'Blog Post 1 Image', 'default' => 'images/blog1.jpg', 'max_width' => 900],
        'blog2_image' => ['label' => 'Blog Post 2 Image', 'default' => 'images/blog2.jpg', 'max_width' => 900],
        'blog3_image' => ['label' => 'Blog Post 3 Image', 'default' => 'images/blog3.jpg', 'max_width' => 900],
        'testimonial1_avatar' => ['label' => 'Testimonial 1 Avatar', 'default' => 'images/avatar1.jpg', 'max_width' => 400],
    ];

    private const ALLOWED_KEYS = [
        'phone',
        'email',
        'location',
        'hero_eyebrow',
        'hero_title',
        'hero_title_highlight',
        'hero_subtitle',
        'hero_video_url',
        'services_heading',
        'services_subtext',
        'services_display_count',
        'about_heading',
        'about_text',
        'stat_years',
        'stat_years_label',
        'stat_clients',
        'stat_clients_label',
        'stat_countries',
        'stat_countries_label',
        'why_heading',
        'case_studies_display_count',
        'blog_display_count',
        'footer_services_count',
        'cta_card_title',
        'cta_card_text',
        'cta_band_title',
        'cta_band_text',
        'footer_tagline',
        'footer_copyright',
    ];

    public function __construct(private readonly ImageService $imageService)
    {
    }

    public function edit(): View
    {
        return view('admin.settings', [
            'settings' => SiteSetting::getAllKeyed(),
            'imageFields' => self::IMAGE_FIELDS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (self::ALLOWED_KEYS as $key) {
            if (in_array($key, ['services_display_count', 'footer_services_count'], true)) {
                $rules[$key] = ['nullable', 'integer', 'min:1', 'max:12'];
            } elseif (in_array($key, ['case_studies_display_count', 'blog_display_count'], true)) {
                $rules[$key] = ['nullable', 'integer', 'min:0', 'max:3'];
            } else {
                $rules[$key] = ['nullable', 'string', 'max:1000'];
            }
        }

        foreach (array_keys(self::IMAGE_FIELDS) as $imageKey) {
            $rules[$imageKey] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];
        }
        $rules['reset_images'] = ['nullable', 'array'];
        $rules['reset_images.*'] = ['string'];

        $validated = $request->validate($rules);

        foreach (self::ALLOWED_KEYS as $key) {
            if (array_key_exists($key, $validated)) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => (string) ($validated[$key] ?? '')]
                );
            }
        }

        $resetKeys = $validated['reset_images'] ?? [];
        foreach (self::IMAGE_FIELDS as $imageKey => $meta) {
            $existing = SiteSetting::where('key', $imageKey)->value('value');

            if (in_array($imageKey, $resetKeys, true) && ! $request->hasFile($imageKey)) {
                $this->imageService->delete($existing);
                SiteSetting::where('key', $imageKey)->delete();
                continue;
            }

            if ($request->hasFile($imageKey)) {
                $stored = $this->imageService->storeImage(
                    $request->file($imageKey),
                    'homepage',
                    $existing,
                    $meta['max_width']
                );
                SiteSetting::updateOrCreate(
                    ['key' => $imageKey],
                    ['value' => $stored]
                );
            }
        }

        return back()->with('status', 'Homepage content, photos & quantities updated successfully!');
    }
}
