<x-layouts.app :title="$setting->brand_name . ' - Bartender Services in Bali'">
    @php
        $logo = asset('images/mesuaka-logo.jpeg');
        $heroImage = 'https://mesuakabali.com/wp-content/uploads/2025/10/Cover-Mesuaka-001-1.jpg';
        $whatsappUrl = 'https://wa.me/6281125026669?text=' . rawurlencode('Halo Mesuaka, saya mau booking Bar & Kitchen Service. Bisa bantu info package dan availability?');
        $mapsEmbed = 'https://www.google.com/maps?q=Gg.%20BPU%20Pudak%20Sari%20No.%2083%20Pemogan%20Denpasar%20Selatan%20Bali&output=embed';
        $productMenus = [
            [
                'icon' => 'glass',
                'type' => 'Bar',
                'name' => 'Signature Cocktails',
                'image' => 'https://mesuakabali.com/wp-content/uploads/2025/10/Good-drinks-good-vibes-great-company.Thats-how-every-moment-feels-with-Mesuaka.From-crafted-c.jpg',
                'copy' => 'Tropical, smoky, fresh, or bold drinks designed around your event theme.',
            ],
            [
                'icon' => 'sparkles',
                'type' => 'Bar',
                'name' => 'Mocktail Only',
                'image' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=900&q=80',
                'copy' => 'Sober-friendly menus with fruit, herbs, tea, spice, and beautiful garnish.',
            ],
            [
                'icon' => 'package',
                'type' => 'Kitchen',
                'name' => 'Canape & Finger Food',
                'image' => 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=900&q=80',
                'copy' => 'Small bites, canapes, and grazing food that match guest count and event flow.',
            ],
            [
                'icon' => 'wine',
                'type' => 'Bar + Kitchen',
                'name' => 'Food & Drink Pairing',
                'image' => 'https://images.unsplash.com/photo-1551218808-94e220e084d2?auto=format&fit=crop&w=900&q=80',
                'copy' => 'Pair cocktails, mocktails, and kitchen bites into one custom celebration menu.',
            ],
            [
                'icon' => 'palette',
                'type' => 'Custom',
                'name' => 'Custom Beverage Menu',
                'image' => 'https://mesuakabali.com/wp-content/uploads/2025/10/Mesuaka-offers-packages-from-mocktail-only-sober-vibes-to-full-on-blackout-cocktails—customizabl-e1761254989156.jpg',
                'copy' => 'Personalized recipes, printed menu direction, and brand/event storytelling.',
            ],
            [
                'icon' => 'users',
                'type' => 'Custom',
                'name' => 'Private Event Kitchen',
                'image' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=80',
                'copy' => 'Kitchen support for villa dinners, birthdays, weddings, and corporate hosting.',
            ],
        ];
    @endphp

    <header class="fixed inset-x-0 top-0 z-40 border-b border-mesuaka-green/15 bg-mesuaka-cream/90 text-mesuaka-ink backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3">
            <a href="#home" class="flex items-center gap-3">
                <img class="h-12 w-12 rounded-full border border-mesuaka-green/20 bg-mesuaka-cream object-contain" src="{{ $logo }}" alt="Mesuaka logo">
                <span class="font-serif text-2xl font-bold tracking-wide text-mesuaka-green">{{ $setting->brand_name }}</span>
            </a>
            <details class="relative lg:hidden">
                <summary class="flex cursor-pointer list-none items-center gap-2 rounded-full bg-mesuaka-green px-4 py-2 text-sm font-semibold text-mesuaka-cream">
                    <x-icon name="menu" class="h-4 w-4" />
                    Menu
                </summary>
                <div class="absolute right-0 top-full z-50 mt-3 max-h-[75vh] w-[min(88vw,340px)] overflow-auto rounded-lg border border-mesuaka-green/15 bg-mesuaka-cream p-4 text-mesuaka-green shadow-2xl">
                    <nav class="grid gap-2 text-sm font-semibold">
                        <a class="rounded-md px-3 py-2 hover:bg-white" href="#about">About</a>
                        <details class="rounded-md">
                            <summary class="flex cursor-pointer list-none items-center justify-between rounded-md px-3 py-2 hover:bg-white">
                                Packages
                                <x-icon name="chevron-down" class="h-4 w-4" />
                            </summary>
                            <div class="mt-2 grid gap-2 border-l border-mesuaka-green/15 pl-3">
                                @foreach($menusByCategory as $category => $items)
                                    <p class="mt-2 text-xs uppercase tracking-[0.16em] text-mesuaka-green/60">{{ $category }}</p>
                                    @foreach($items->take(4) as $item)
                                        <a class="rounded-md px-3 py-2 text-mesuaka-ink/75 hover:bg-white" href="#packages">{{ $item->name }}</a>
                                    @endforeach
                                @endforeach
                            </div>
                        </details>
                        <a class="rounded-md px-3 py-2 hover:bg-white" href="#products">Bar & Kitchen</a>
                        <a class="rounded-md px-3 py-2 hover:bg-white" href="#events">Events</a>
                        <a class="rounded-md px-3 py-2 hover:bg-white" href="#gallery">Gallery</a>
                        <a class="rounded-md px-3 py-2 hover:bg-white" href="#contact">Contact</a>
                        <a class="mt-2 inline-flex items-center justify-center gap-2 rounded-full bg-mesuaka-green px-4 py-3 text-mesuaka-cream" href="{{ $whatsappUrl }}">
                            <x-icon name="external-link" class="h-4 w-4" />
                            Booking WhatsApp
                        </a>
                    </nav>
                </div>
            </details>
            <div class="hidden items-center gap-6 text-sm font-semibold text-mesuaka-green/80 lg:flex">
                <a href="#about" class="hover:text-mesuaka-green">About</a>
                <div class="group relative">
                    <a href="#packages" class="inline-flex items-center gap-1 hover:text-mesuaka-green">
                        Packages
                        <x-icon name="chevron-down" class="h-4 w-4 transition group-hover:rotate-180" />
                    </a>
                    <div class="invisible absolute left-1/2 top-full z-50 mt-4 w-[680px] -translate-x-1/2 rounded-lg border border-mesuaka-green/15 bg-mesuaka-cream p-4 text-mesuaka-ink opacity-0 shadow-2xl transition group-hover:visible group-hover:opacity-100">
                        <div class="grid gap-3 md:grid-cols-2">
                            @foreach($menusByCategory as $category => $items)
                                <div class="rounded-lg border border-mesuaka-green/10 bg-white p-4">
                                    <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-mesuaka-green/70">{{ $category }}</p>
                                    <div class="space-y-3">
                                        @foreach($items->take(4) as $item)
                                            <a href="#packages" class="block rounded-md p-2 hover:bg-mesuaka-cream">
                                                <span class="flex items-start gap-2 font-serif text-lg font-bold text-mesuaka-green">
                                                    <x-icon name="package" class="mt-1 h-4 w-4 shrink-0" />
                                                    {{ $item->name }}
                                                </span>
                                                <span class="mt-1 block text-sm leading-5 text-mesuaka-ink/60">{{ \Illuminate\Support\Str::limit($item->description, 82) }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 flex items-center justify-between rounded-lg bg-mesuaka-green px-4 py-3 text-mesuaka-cream">
                            <span class="text-sm">Dropdown ini mengikuti package/service yang kamu tambah di CMS.</span>
                            <a href="{{ route('dashboard.index', ['tab' => 'packages']) }}" class="inline-flex items-center gap-2 rounded-full bg-mesuaka-cream px-4 py-2 text-sm font-semibold text-mesuaka-green">
                                <x-icon name="external-link" class="h-4 w-4" />
                                Custom Package
                            </a>
                        </div>
                    </div>
                </div>
                <a href="#products" class="hover:text-mesuaka-green">Bar & Kitchen</a>
                <a href="#events" class="hover:text-mesuaka-green">Events</a>
                <a href="#gallery" class="hover:text-mesuaka-green">Gallery</a>
                <a href="#contact" class="hover:text-mesuaka-green">Contact</a>
                <a href="{{ route('login') }}" class="rounded-full bg-mesuaka-green px-4 py-2 text-mesuaka-cream hover:bg-mesuaka-ink">CMS Login</a>
            </div>
        </nav>
    </header>

    <main id="home" class="bg-mesuaka-cream text-mesuaka-ink">
        <section class="relative min-h-[92vh] overflow-hidden">
            <img class="absolute inset-0 h-full w-full object-cover opacity-70" src="{{ $heroImage }}" alt="Mesuaka bartender service">
            <div class="absolute inset-0 bg-[linear-gradient(100deg,rgba(17,17,17,0.9),rgba(23,127,79,0.58),rgba(250,242,226,0.15))]"></div>
            <div class="relative mx-auto flex min-h-[92vh] max-w-7xl items-end px-5 pb-16 pt-32">
                <div class="max-w-4xl text-mesuaka-cream">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-mesuaka-cream/30 bg-mesuaka-cream/10 px-4 py-2 text-sm uppercase tracking-[0.24em]">
                        <x-icon name="sparkles" class="h-4 w-4" />
                        <span>The first licensed and trusted since 2025</span>
                    </div>
                    <h1 class="font-serif text-5xl font-bold leading-tight md:text-7xl">Mesuaka Bar & Kitchen Services</h1>
                    <p class="mt-5 max-w-2xl text-xl">{{ $setting->tagline }}</p>
                    <p class="mt-5 max-w-2xl text-mesuaka-cream/80">{{ $setting->hero_copy }}</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#contact" class="inline-flex items-center gap-2 rounded-full bg-mesuaka-cream px-6 py-3 font-semibold text-mesuaka-green">
                            <x-icon name="glass" class="h-5 w-5" />
                            Book Bartender
                        </a>
                        <a href="{{ $whatsappUrl }}" class="inline-flex items-center gap-2 rounded-full border border-mesuaka-cream/40 px-6 py-3 font-semibold text-mesuaka-cream hover:bg-mesuaka-cream hover:text-mesuaka-green">
                            <x-icon name="external-link" class="h-5 w-5" />
                            WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </section>

        @if(session('contact_success') || session('newsletter_success'))
            <div class="mx-auto mt-8 max-w-7xl px-5">
                <div class="rounded-lg border border-mesuaka-green/20 bg-white px-4 py-3 text-mesuaka-green">
                    {{ session('contact_success') ?? session('newsletter_success') }}
                </div>
            </div>
        @endif

        <section id="about" class="mx-auto grid max-w-7xl gap-10 px-5 py-20 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.25em] text-mesuaka-green">Crafting memorable moments</p>
                <h2 class="mt-3 font-serif text-4xl font-bold text-mesuaka-green">Why go to the bar when the bar comes to you?</h2>
            </div>
            <div class="space-y-6 text-lg leading-8 text-mesuaka-ink/75">
                <p>{{ $setting->about_copy }}</p>
                <div class="grid gap-3 text-sm sm:grid-cols-3">
                    <div class="rounded-lg border border-mesuaka-green/15 bg-white p-4"><x-icon name="file-text" class="mb-3 h-6 w-6 text-mesuaka-green" /><strong>Legal</strong><br>PT, AHU, NPWP ready</div>
                    <div class="rounded-lg border border-mesuaka-green/15 bg-white p-4"><x-icon name="users" class="mb-3 h-6 w-6 text-mesuaka-green" /><strong>Flow</strong><br>Bar manager on-site</div>
                    <div class="rounded-lg border border-mesuaka-green/15 bg-white p-4"><x-icon name="sparkles" class="mb-3 h-6 w-6 text-mesuaka-green" /><strong>Coverage</strong><br>Bali villas to festivals</div>
                </div>
            </div>
        </section>

        <section id="packages" class="bg-mesuaka-green py-20 text-mesuaka-cream">
            <div class="mx-auto max-w-7xl px-5">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.25em] text-mesuaka-nude">Products and services</p>
                        <h2 class="mt-3 font-serif text-4xl font-bold">Flexible packages for every celebration.</h2>
                        <p class="mt-4 max-w-2xl text-mesuaka-cream/75">Package list ini bisa ditambah, dihapus, dan dicustom dari dashboard CMS. Item yang ditandai homepage otomatis muncul di section ini, sementara dropdown navbar mengambil semua package/service.</p>
                    </div>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full border border-mesuaka-cream/30 px-4 py-2 text-sm font-semibold hover:bg-mesuaka-cream hover:text-mesuaka-green">
                        <x-icon name="external-link" class="h-4 w-4" />
                        Edit in CMS
                    </a>
                </div>
                <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach($featuredMenus as $item)
                        <article class="rounded-lg border border-mesuaka-cream/15 bg-mesuaka-ink/20 p-6">
                            <x-icon name="package" class="h-7 w-7 text-mesuaka-nude" />
                            <p class="mt-5 text-xs uppercase tracking-[0.2em] text-mesuaka-nude">{{ $item->category }}</p>
                            <h3 class="mt-3 font-serif text-2xl font-semibold">{{ $item->name }}</h3>
                            <p class="mt-4 min-h-28 text-sm leading-6 text-mesuaka-cream/75">{{ $item->description }}</p>
                            <p class="mt-5 font-semibold">{{ $item->price > 0 ? 'Rp ' . number_format($item->price, 0, ',', '.') : 'Custom quote' }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="products" class="mx-auto max-w-7xl px-5 py-20">
            <div class="mb-8">
                <p class="text-sm font-bold uppercase tracking-[0.25em] text-mesuaka-green">Product menu bonus</p>
                <h2 class="mt-3 font-serif text-4xl font-bold text-mesuaka-green">Custom drinks and food menus for every celebration.</h2>
                <p class="mt-4 max-w-3xl text-mesuaka-ink/70">Menu di bawah ini adalah contoh arah produk. Minuman dan makanan bisa dicustom mengikuti tema acara, lokasi, guest count, budget, dan preferensi rasa.</p>
            </div>
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach($productMenus as $menu)
                    <article class="group overflow-hidden rounded-lg border border-mesuaka-green/15 bg-white shadow-sm">
                        <div class="relative h-60 overflow-hidden">
                            <img class="h-full w-full object-cover transition duration-500 group-hover:scale-105" src="{{ $menu['image'] }}" alt="{{ $menu['name'] }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-mesuaka-ink/70 via-transparent to-transparent"></div>
                            <span class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full bg-mesuaka-cream px-3 py-1 text-xs font-bold uppercase tracking-[0.16em] text-mesuaka-green">
                                <x-icon :name="$menu['icon']" class="h-4 w-4" />
                                {{ $menu['type'] }}
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-serif text-2xl font-bold text-mesuaka-green">{{ $menu['name'] }}</h3>
                            <p class="mt-3 text-sm leading-6 text-mesuaka-ink/70">{{ $menu['copy'] }}</p>
                            <p class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-mesuaka-green">
                                <x-icon name="palette" class="h-4 w-4" />
                                Bisa dicustom
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl gap-8 px-5 py-20 lg:grid-cols-[1fr_1fr] lg:items-center">
            <div class="overflow-hidden rounded-lg border border-mesuaka-green/15 bg-white p-2">
                <img class="h-full min-h-[420px] w-full rounded-md object-cover" src="https://mesuakabali.com/wp-content/uploads/2025/10/DIR04858-scaled-1.jpg" alt="Mesuaka team">
            </div>
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.25em] text-mesuaka-green">Because experience matters</p>
                <h2 class="mt-3 font-serif text-4xl font-bold text-mesuaka-green">Professional, reliable, memorable.</h2>
                <p class="mt-5 text-lg leading-8 text-mesuaka-ink/75">Mesuaka is not just a bar service. The team brings hospitality culture, speed, consistency, clean booth setup, guest pacing, and tailored drink presentation so hosts can focus on celebrating.</p>
                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    @foreach(['Private villa parties', 'Weddings and birthdays', 'Corporate events', 'Festival brand booths'] as $point)
                        <div class="rounded-lg border border-mesuaka-green/15 bg-white px-4 py-3 text-sm font-semibold text-mesuaka-green">{{ $point }}</div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="events" class="bg-mesuaka-nude py-20">
            <div class="mx-auto max-w-7xl px-5">
                <p class="text-sm font-bold uppercase tracking-[0.25em] text-mesuaka-green">Previous events</p>
                <h2 class="mt-3 font-serif text-4xl font-bold text-mesuaka-green">From private villas to festivals.</h2>
                <div class="mt-8 grid gap-4 md:grid-cols-4">
                    @foreach($events as $event)
                        <article class="rounded-lg border border-mesuaka-green/15 bg-mesuaka-cream p-5">
                            <x-icon name="calendar" class="h-6 w-6 text-mesuaka-green" />
                            <p class="mt-4 font-semibold text-mesuaka-green">{{ $event->starts_at }}</p>
                            <h3 class="mt-3 font-serif text-xl font-semibold">{{ $event->title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-mesuaka-ink/70">{{ $event->description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="gallery" class="mx-auto max-w-7xl px-5 py-20">
            <div class="mb-8">
                <p class="text-sm font-bold uppercase tracking-[0.25em] text-mesuaka-green">Gallery</p>
                <h2 class="mt-3 font-serif text-4xl font-bold text-mesuaka-green">Good drinks, good vibes, great company.</h2>
            </div>
            <div class="grid gap-4 md:grid-cols-3">
                @foreach($galleryImages as $image)
                    <figure class="group overflow-hidden rounded-lg border border-mesuaka-green/15 bg-white shadow-sm">
                        <img class="h-72 w-full object-cover transition duration-500 group-hover:scale-105" src="{{ $image->image_url }}" alt="{{ $image->title }}">
                        <figcaption class="p-4">
                            <strong class="text-mesuaka-green">{{ $image->title }}</strong>
                            <p class="mt-1 text-sm text-mesuaka-ink/65">{{ $image->caption }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>

        <section class="bg-mesuaka-nude px-5 py-20">
            <div class="mx-auto max-w-7xl">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.25em] text-mesuaka-green">Testimonials</p>
                        <h2 class="mt-3 font-serif text-4xl font-bold text-mesuaka-green">Client stories that feel like celebration.</h2>
                    </div>
                    <a href="{{ route('dashboard.index', ['tab' => 'testimonials']) }}" class="inline-flex items-center gap-2 rounded-full border border-mesuaka-green/20 bg-mesuaka-cream px-4 py-2 text-sm font-semibold text-mesuaka-green">
                        <x-icon name="external-link" class="h-4 w-4" />
                        Manage in CMS
                    </a>
                </div>
                <div class="grid gap-5 md:grid-cols-3">
                    @forelse($testimonials as $testimonial)
                        <article class="rounded-lg border border-mesuaka-green/15 bg-mesuaka-cream p-6 shadow-sm">
                            <div class="flex items-center gap-4">
                                @if($testimonial->image_url)
                                    <img class="h-14 w-14 rounded-full object-cover" src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}">
                                @else
                                    <div class="grid h-14 w-14 place-items-center rounded-full bg-mesuaka-green text-mesuaka-cream"><x-icon name="users" class="h-6 w-6" /></div>
                                @endif
                                <div>
                                    <p class="font-semibold text-mesuaka-green">{{ $testimonial->name }}</p>
                                    <p class="text-sm text-mesuaka-ink/55">{{ $testimonial->role ?: 'Client' }}</p>
                                </div>
                            </div>
                            <div class="mt-5 flex gap-1 text-mesuaka-green">
                                @for($i = 0; $i < $testimonial->rating; $i++)
                                    <x-icon name="sparkles" class="h-4 w-4" />
                                @endfor
                            </div>
                            <p class="mt-4 text-sm leading-7 text-mesuaka-ink/75">"{{ $testimonial->quote }}"</p>
                        </article>
                    @empty
                        <p class="rounded-lg border border-mesuaka-green/15 bg-mesuaka-cream p-6 text-mesuaka-ink/65">Testimonials can be added from the CMS dashboard.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="bg-mesuaka-green px-5 py-14 text-mesuaka-cream">
            <div class="mx-auto grid max-w-7xl gap-6 lg:grid-cols-[1fr_auto] lg:items-center">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-mesuaka-nude">Booking cepat</p>
                    <h2 class="mt-3 font-serif text-4xl font-bold">Reserve your Bar & Kitchen team on WhatsApp.</h2>
                    <p class="mt-3 max-w-2xl text-mesuaka-cream/75">Kirim tanggal acara, lokasi, jumlah tamu, kebutuhan bar/kitchen, dan request menu custom. Tim Mesuaka bisa lanjut bantu rekomendasi package.</p>
                </div>
                <a href="{{ $whatsappUrl }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-mesuaka-cream px-7 py-4 font-semibold text-mesuaka-green hover:bg-white">
                    <x-icon name="external-link" class="h-5 w-5" />
                    Booking via WhatsApp
                </a>
            </div>
        </section>

        <section id="contact" class="mx-auto grid max-w-7xl gap-10 px-5 py-20 lg:grid-cols-[0.8fr_1.2fr]">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.25em] text-mesuaka-green">General inquiries</p>
                <h2 class="mt-3 font-serif text-4xl font-bold text-mesuaka-green">Have questions? Get in touch.</h2>
                <div class="mt-6 space-y-2 text-mesuaka-ink/75">
                    <p>{{ $setting->email }}</p>
                    <p>{{ $setting->phone }} (Call / WhatsApp)</p>
                    <p>{{ $setting->address }}</p>
                    <p>{{ $setting->instagram }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('contact.store') }}" class="grid gap-4 rounded-lg border border-mesuaka-green/15 bg-white p-5 shadow-sm">
                @csrf
                <div class="grid gap-4 md:grid-cols-2">
                    <input class="rounded-md border border-mesuaka-green/15 bg-mesuaka-cream px-4 py-3" name="name" placeholder="Name" required>
                    <input class="rounded-md border border-mesuaka-green/15 bg-mesuaka-cream px-4 py-3" type="email" name="email" placeholder="Email" required>
                    <input class="rounded-md border border-mesuaka-green/15 bg-mesuaka-cream px-4 py-3" name="phone" placeholder="WhatsApp">
                    <input class="rounded-md border border-mesuaka-green/15 bg-mesuaka-cream px-4 py-3" name="subject" placeholder="Bar / Kitchen / Custom Menu / Event">
                </div>
                <textarea class="min-h-32 rounded-md border border-mesuaka-green/15 bg-mesuaka-cream px-4 py-3" name="message" placeholder="Tell us your event date, location, guest count, drink preference, food preference, and custom menu request" required></textarea>
                <button class="inline-flex items-center justify-center gap-2 rounded-full bg-mesuaka-green px-6 py-3 font-semibold text-mesuaka-cream">
                    <x-icon name="mail" class="h-5 w-5" />
                    Send Inquiry to CMS
                </button>
            </form>
        </section>
    </main>

    <footer id="newsletter" class="border-t border-mesuaka-green/15 bg-mesuaka-green px-5 py-12 text-mesuaka-cream">
        <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[1fr_0.9fr]">
            <div class="grid gap-8">
                <div>
                    <img class="mb-4 h-16 w-16 rounded-full bg-mesuaka-cream object-contain" src="{{ $logo }}" alt="Mesuaka logo">
                    <h2 class="font-serif text-3xl font-bold">Leading Bali's New Hospitality Wave</h2>
                    <p class="mt-2 max-w-xl text-mesuaka-cream/75">Legal. Reliable. Innovative. Mesuaka brings custom bar and kitchen services for Bali's next chapter of celebrations.</p>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-lg border border-mesuaka-cream/15 bg-mesuaka-cream/10 p-4">
                        <x-icon name="mail" class="h-5 w-5 text-mesuaka-nude" />
                        <p class="mt-3 text-sm text-mesuaka-cream/60">Email</p>
                        <p class="font-semibold">{{ $setting->email }}</p>
                    </div>
                    <div class="rounded-lg border border-mesuaka-cream/15 bg-mesuaka-cream/10 p-4">
                        <x-icon name="external-link" class="h-5 w-5 text-mesuaka-nude" />
                        <p class="mt-3 text-sm text-mesuaka-cream/60">WhatsApp</p>
                        <a class="font-semibold hover:underline" href="{{ $whatsappUrl }}">{{ $setting->phone }}</a>
                    </div>
                    <div class="rounded-lg border border-mesuaka-cream/15 bg-mesuaka-cream/10 p-4">
                        <x-icon name="sparkles" class="h-5 w-5 text-mesuaka-nude" />
                        <p class="mt-3 text-sm text-mesuaka-cream/60">Office</p>
                        <p class="font-semibold">Pemogan, Denpasar Selatan</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('newsletter.store') }}" class="grid gap-3 sm:grid-cols-[1fr_auto]">
                    @csrf
                    <input type="hidden" name="source" value="footer">
                    <input class="min-w-0 rounded-full border border-mesuaka-cream/20 bg-mesuaka-cream px-5 py-3 text-mesuaka-ink" type="email" name="email" placeholder="Email newsletter" required>
                    <button class="inline-flex items-center justify-center gap-2 rounded-full bg-mesuaka-ink px-6 py-3 font-semibold text-mesuaka-cream">
                        <x-icon name="mail" class="h-5 w-5" />
                        Subscribe
                    </button>
                </form>

                <p class="text-sm text-mesuaka-cream/60">Mesuaka (c) PT Bali Aksara Rasa 2025. All Rights Reserved.</p>
            </div>

            <div class="overflow-hidden rounded-lg border border-mesuaka-cream/15 bg-mesuaka-cream/10 p-2">
                <iframe
                    class="h-80 w-full rounded-md"
                    src="{{ $mapsEmbed }}"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Mesuaka office location map"></iframe>
                <div class="flex flex-wrap items-center justify-between gap-3 px-2 py-4">
                    <p class="text-sm text-mesuaka-cream/75">{{ $setting->address }}</p>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($setting->address) }}" class="inline-flex items-center gap-2 rounded-full bg-mesuaka-cream px-4 py-2 text-sm font-semibold text-mesuaka-green">
                        <x-icon name="external-link" class="h-4 w-4" />
                        Open Maps
                    </a>
                </div>
            </div>
        </div>
    </footer>
</x-layouts.app>
