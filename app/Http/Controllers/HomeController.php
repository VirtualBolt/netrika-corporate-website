<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::getAllKeyed();
        $allServices = Service::active()->ordered()->get();

        $displayCount = max(1, min(12, (int) ($settings['services_display_count'] ?? 5)));
        $featuredServices = $allServices->where('is_featured', true);

        if ($featuredServices->count() < $displayCount) {
            $extra = $allServices->where('is_featured', false);
            $featuredServices = $featuredServices->concat($extra);
        }

        $featuredServices = $featuredServices->take($displayCount);

        return view('home', [
            'settings' => $settings,
            'allServices' => $allServices,
            'featuredServices' => $featuredServices,
        ]);
    }
}
