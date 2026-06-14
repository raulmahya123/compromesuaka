<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\MenuItem;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mesuaka.test'],
            [
                'name' => 'Demo Admin',
                'password' => Hash::make('password'),
            ]
        );

        SiteSetting::updateOrCreate(['id' => 1], [
            'brand_name' => 'Mesuaka',
            'tagline' => 'Bar and kitchen services in Bali for villas, weddings, festivals, yachts, and brand activations.',
            'hero_copy' => 'The bar and kitchen come to you. Mesuaka brings professional bartenders, custom cocktails, curated food menus, bar booth setup, free-flow packages, and hospitality support for celebrations across Bali.',
            'about_copy' => 'Mesuaka comes from the Balinese-rooted expression of having fun and enjoying oneself. Born in Bali hospitality culture, Mesuaka creates mobile bar and kitchen experiences with trained bartenders, dedicated bar managers, food support, clean setup, fast service flow, and legally registered PT Bali Aksara Rasa support.',
            'address' => 'Gg. BPU Pudak Sari No. 83 Pemogan, Denpasar Selatan, Bali',
            'phone' => '+62 811-2502-6669',
            'email' => 'letsdrunk@mesuakabali.com',
            'opening_hours' => 'Available for private events, festivals, and brand activations',
            'instagram' => '@mesuakabali',
        ]);

        MenuItem::query()->delete();
        Event::query()->delete();
        GalleryImage::query()->delete();
        Testimonial::query()->delete();

        collect([
            ['Bartender Services', 'Core Services', 'Already have your own alcohol? Mesuaka supplies professional bartenders, barbacks, runners, bar booth setup, and a dedicated Bar Manager.', 0, true],
            ['Bartender & Free Flow Packages', 'Packages', 'All-inclusive bar experience with alcohol selection, mixers, garnishes, ice, glassware, booth setup, and event service flow.', 0, true],
            ['Custom Cocktail Creations', 'Beverage Program', 'Signature cocktails, mocktails, and themed drinks crafted around your event story, flavor preferences, or brand identity.', 0, true],
            ['Kitchen & Canape Support', 'Kitchen Services', 'Custom finger food, grazing bites, canapes, and event-friendly food menus coordinated with the bar concept.', 0, true],
            ['Festival Partnership & Brand Activation', 'Partnerships', 'Reliable bar partner for organizers, venues, villas, yachts, liquor brands, and lifestyle activations.', 0, true],
            ['Bar Setup & Decoration', 'Add-ons', 'Stylish bar counters, equipment, booth installation, and decorative concepts matched to your event theme.', 0, false],
            ['Custom Food Pairing', 'Kitchen Services', 'Food and drink pairing direction for birthdays, villas, weddings, and brand events based on guest count and theme.', 0, false],
            ['Beverage Consultation', 'Consulting', 'Menu development, hospitality training, drink pacing, and service-flow strategy for venues and event teams.', 0, false],
        ])->each(fn ($item) => MenuItem::updateOrCreate(
            ['name' => $item[0]],
            ['category' => $item[1], 'description' => $item[2], 'price' => $item[3], 'is_featured' => $item[4]]
        ));

        collect([
            ['Kuta Rock City Festival', '2026-06-20', 'Kuta Beach Skate Park', 'Festival bar booth support with high-volume service and brand-ready activation flow.'],
            ['XD Fiesta 2025', '2026-06-27', 'Bajra Sandhi Monument', 'Large-event bar team support, cocktails, mocktails, and guest pacing control.'],
            ['40th Birthday', '2026-07-04', 'Villa Tirto, Canggu', 'Private villa celebration with mobile bar setup and personalized cocktail service.'],
            ['Asry Birthday', '2026-07-11', 'Canggu', 'Intimate birthday celebration supported by Mesuaka bartenders and event hospitality staff.'],
        ])->each(fn ($event) => Event::updateOrCreate(
            ['title' => $event[0]],
            ['event_date' => $event[1], 'starts_at' => $event[2], 'description' => $event[3]]
        ));

        collect([
            ['Mesuaka Event Cover', 'https://mesuakabali.com/wp-content/uploads/2025/10/Cover-Mesuaka-001-1.jpg', 'Pouring joy from private events to pop-up bars at festivals.'],
            ['Mobile Bar Team', 'https://mesuakabali.com/wp-content/uploads/2025/10/DIR04858-scaled-1.jpg', 'Professional bartenders, managers, and event support.'],
            ['Crafted Cocktails', 'https://mesuakabali.com/wp-content/uploads/2025/10/Good-drinks-good-vibes-great-company.Thats-how-every-moment-feels-with-Mesuaka.From-crafted-c.jpg', 'Good drinks, good vibes, and custom beverage menus.'],
            ['Festival Service', 'https://mesuakabali.com/wp-content/uploads/2025/10/Our-second-festival-at-XD-Fiesta-—-and-what-an-amazing-ride-it-was-Huge-thanks-to-our-incredib-1-e1761254886277.webp', 'High-volume festival service with clean execution.'],
            ['Free Flow Setup', 'https://mesuakabali.com/wp-content/uploads/2025/10/Why-go-to-the-bar-when-the-bar-can-come-to-youStylish-setup-pro-bartenders-free-flow-drinks--e1761255330264.jpg', 'Stylish setup, pro bartenders, and free-flow drinks.'],
            ['Behind the Bar', 'https://mesuakabali.com/wp-content/uploads/2025/10/From-behind-the-scenes-to-every-glass-served-our-team-poured-their-hearts-into-every-detail.P-1.webp', 'Every glass served with detail and hospitality energy.'],
        ])->each(fn ($image) => GalleryImage::updateOrCreate(
            ['title' => $image[0]],
            ['image_url' => $image[1], 'caption' => $image[2]]
        ));

        collect([
            ['Nadya & Arman', 'Wedding client, Uluwatu', 'Mesuaka made our villa wedding feel effortless. The cocktails were beautiful, the staff was warm, and the bar setup looked premium in every photo.', 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=600&q=80', 5, true],
            ['Raka Events', 'Festival organizer', 'Fast service, clean booth setup, and a team that understood crowd flow. Mesuaka became a reliable partner for our activation.', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=600&q=80', 5, true],
            ['Clara Putri', 'Private birthday host', 'The custom mocktails and canapes matched the theme perfectly. Guests kept asking who handled the bar and kitchen.', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=600&q=80', 5, true],
        ])->each(fn ($testimonial) => Testimonial::updateOrCreate(
            ['name' => $testimonial[0]],
            [
                'role' => $testimonial[1],
                'quote' => $testimonial[2],
                'image_url' => $testimonial[3],
                'rating' => $testimonial[4],
                'is_featured' => $testimonial[5],
            ]
        ));

        NewsletterSubscriber::firstOrCreate(['email' => 'guest@example.com'], ['source' => 'demo']);
    }
}
