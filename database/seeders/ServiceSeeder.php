<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Cyber Security',
                'slug' => 'cyber-security',
                'short_description' => 'Strengthen your digital defenses with expert guidance.',
                'icon' => 'shield',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Risk & Compliance',
                'slug' => 'risk-compliance',
                'short_description' => 'Stay compliant and manage risks effectively.',
                'icon' => 'chart',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Forensic Investigation',
                'slug' => 'forensic-investigation',
                'short_description' => 'Uncover the truth with forensic expertise.',
                'icon' => 'search',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Training & Development',
                'slug' => 'training-development',
                'short_description' => 'Build skills for a future-ready workforce.',
                'icon' => 'users',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Global Advisory',
                'slug' => 'global-advisory',
                'short_description' => 'Expand globally with local insights.',
                'icon' => 'globe',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Due Diligence',
                'slug' => 'due-diligence',
                'short_description' => 'Make confident M&A and vendor decisions with verified intelligence.',
                'icon' => 'chart',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'title' => 'Brand Protection',
                'slug' => 'brand-protection',
                'short_description' => 'Combat counterfeiting, grey-market diversion, and IP infringement.',
                'icon' => 'rocket',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'title' => 'Background Checks',
                'slug' => 'background-checks',
                'short_description' => 'Build a trusted workforce with compliant pre-employment screening.',
                'icon' => 'head',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($services as $data) {
            Service::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
