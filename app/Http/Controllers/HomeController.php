<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\MenuItem;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'setting' => SiteSetting::firstOrCreate([]),
            'featuredMenus' => MenuItem::where('is_featured', true)->latest()->take(6)->get(),
            'menusByCategory' => MenuItem::latest()->get()->groupBy('category'),
            'galleryImages' => GalleryImage::latest()->take(6)->get(),
            'events' => Event::orderBy('event_date')->take(4)->get(),
            'testimonials' => Testimonial::where('is_featured', true)->latest()->take(6)->get(),
        ]);
    }
}
