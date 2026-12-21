<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'phone' => '+91 98765 43210',
            'email' => 'info@netrika.com',
            'location' => 'Gurugram, India',
            'hero_eyebrow' => 'STRATEGY • TECHNOLOGY • TRANSFORMATION',
            'hero_title' => 'Building a Smarter Future',
            'hero_title_highlight' => 'Together',
            'hero_subtitle' => 'We help organizations navigate change, harness technology, and achieve sustainable growth.',
            'hero_video_url' => 'https://youtu.be/uAoIlrmhKVA?si=5AsJtITEoxOh6zCH',
            'services_heading' => 'End-to-End Consulting Solutions',
            'services_subtext' => 'From strategy to execution, we offer comprehensive services to meet your business needs.',
            'services_display_count' => '5',
            'case_studies_display_count' => '3',
            'blog_display_count' => '3',
            'footer_services_count' => '5',
            'about_heading' => 'Trusted Partner for Business Transformation',
            'about_text' => 'With decades of experience, Netrika Consulting helps organizations achieve their goals through innovative solutions, deep expertise and unwavering commitment to excellence.',
            'stat_years' => '10',
            'stat_years_label' => 'Years of Excellence',
            'stat_clients' => '500',
            'stat_clients_label' => 'Happy Clients',
            'stat_countries' => '25',
            'stat_countries_label' => 'Countries',
            'why_heading' => 'Your Success, Our Priority',
            'cta_card_title' => "Let's Build Something Great Together",
            'cta_card_text' => 'Get in touch with our experts today.',
            'cta_band_title' => 'Ready to Transform Your Business?',
            'cta_band_text' => 'Partner with Netrika for expert guidance and innovative solutions.',
            'footer_tagline' => 'Strategy. Technology. Transformation.',
            'footer_copyright' => '© 2026 Netrika Consulting. All rights reserved.',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
