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
        $featuredServices = $allServices->where('is_featured', true)->take(5);

        if ($featuredServices->isEmpty()) {
            $featuredServices = $allServices->take(5);
        }

        return view('home', [
            'settings' => $settings,
            'allServices' => $allServices,
            'featuredServices' => $featuredServices,
        ]);
    }
}
