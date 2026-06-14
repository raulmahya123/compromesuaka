<?php

namespace App\Http\Controllers;

use App\Models\ContactLead;
use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\MenuItem;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard.index', [
            'setting' => SiteSetting::firstOrCreate([]),
            'menuItems' => MenuItem::latest()->get(),
            'events' => Event::orderBy('event_date')->get(),
            'galleryImages' => GalleryImage::latest()->get(),
            'testimonials' => Testimonial::latest()->get(),
            'contacts' => ContactLead::latest()->take(20)->get(),
            'subscribers' => NewsletterSubscriber::latest()->take(50)->get(),
            'stats' => [
                'menus' => MenuItem::count(),
                'events' => Event::count(),
                'leads' => ContactLead::count(),
                'subscribers' => NewsletterSubscriber::count(),
                'testimonials' => Testimonial::count(),
            ],
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        SiteSetting::firstOrCreate([])->update($request->validate([
            'brand_name' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:180'],
            'hero_copy' => ['nullable', 'string', 'max:600'],
            'about_copy' => ['nullable', 'string', 'max:1000'],
            'address' => ['nullable', 'string', 'max:200'],
            'phone' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:160'],
            'opening_hours' => ['nullable', 'string', 'max:120'],
            'instagram' => ['nullable', 'string', 'max:120'],
        ]));

        return back()->with('success', 'Konten utama berhasil diperbarui.');
    }

    public function storeMenu(Request $request): RedirectResponse
    {
        MenuItem::create($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
        ]) + ['is_featured' => $request->boolean('is_featured')]);

        return back()->with('success', 'Menu baru ditambahkan.');
    }

    public function destroyMenu(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete();

        return back()->with('success', 'Menu dihapus.');
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        Event::create($request->validate([
            'title' => ['required', 'string', 'max:140'],
            'event_date' => ['required', 'date'],
            'starts_at' => ['required', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:700'],
        ]));

        return back()->with('success', 'Event baru ditambahkan.');
    }

    public function destroyEvent(Event $event): RedirectResponse
    {
        $event->delete();

        return back()->with('success', 'Event dihapus.');
    }

    public function storeGallery(Request $request): RedirectResponse
    {
        GalleryImage::create($request->validate([
            'title' => ['required', 'string', 'max:120'],
            'image_url' => ['required', 'url', 'max:500'],
            'caption' => ['nullable', 'string', 'max:240'],
        ]));

        return back()->with('success', 'Gambar galeri ditambahkan.');
    }

    public function destroyGallery(GalleryImage $galleryImage): RedirectResponse
    {
        $galleryImage->delete();

        return back()->with('success', 'Gambar galeri dihapus.');
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        Testimonial::create($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:140'],
            'quote' => ['required', 'string', 'max:1000'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'is_featured' => ['nullable', 'boolean'],
        ]) + ['is_featured' => $request->boolean('is_featured')]);

        return back()->with('success', 'Testimonial baru ditambahkan.');
    }

    public function destroyTestimonial(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return back()->with('success', 'Testimonial dihapus.');
    }
}
