<x-layouts.app title="CMS Dashboard - Mesuaka">
    @php
        $statMeta = [
            'menus' => ['label' => 'Packages', 'hint' => 'Service items live on site', 'tone' => 'bg-mesuaka-nude text-mesuaka-green', 'icon' => 'package'],
            'events' => ['label' => 'Events', 'hint' => 'Previous and upcoming activations', 'tone' => 'bg-mesuaka-nude text-mesuaka-green', 'icon' => 'calendar'],
            'leads' => ['label' => 'Leads', 'hint' => 'Contact form submissions', 'tone' => 'bg-mesuaka-nude text-mesuaka-green', 'icon' => 'users'],
            'subscribers' => ['label' => 'Subscribers', 'hint' => 'Newsletter database', 'tone' => 'bg-mesuaka-nude text-mesuaka-green', 'icon' => 'mail'],
            'testimonials' => ['label' => 'Testimonials', 'hint' => 'Client stories shown on site', 'tone' => 'bg-mesuaka-nude text-mesuaka-green', 'icon' => 'sparkles'],
        ];
        $fieldClass = 'w-full rounded-lg border border-mesuaka-green/15 bg-mesuaka-cream px-4 py-3 text-sm text-mesuaka-ink outline-none transition placeholder:text-mesuaka-ink/40 focus:border-mesuaka-green focus:ring-4 focus:ring-mesuaka-green/10';
        $darkButton = 'inline-flex items-center justify-center gap-2 rounded-lg bg-mesuaka-green px-4 py-3 text-sm font-semibold text-mesuaka-cream transition hover:bg-mesuaka-ink';
        $softButton = 'inline-flex items-center justify-center gap-2 rounded-lg border border-mesuaka-green/20 bg-mesuaka-cream px-4 py-2 text-sm font-semibold text-mesuaka-green transition hover:border-mesuaka-green';
        $dangerButton = 'rounded-md px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-50';
    @endphp

    <div class="min-h-screen bg-mesuaka-cream text-mesuaka-ink" data-dashboard-shell>
        <div class="fixed inset-0 z-30 hidden bg-neutral-950/40 lg:hidden" data-dashboard-overlay></div>

        <aside class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-mesuaka-green/20 bg-mesuaka-green text-mesuaka-cream transition lg:translate-x-0" data-dashboard-sidebar>
            <div class="flex items-center justify-between border-b border-mesuaka-cream/15 px-5 py-5">
                <div class="flex min-w-0 items-center gap-3" data-sidebar-label>
                    <img class="h-12 w-12 rounded-full bg-mesuaka-cream object-contain" src="{{ asset('images/mesuaka-logo.jpeg') }}" alt="Mesuaka logo">
                    <div class="min-w-0">
                    <p class="text-xs uppercase tracking-[0.28em] text-mesuaka-nude">Mesuaka CMS</p>
                    <h1 class="mt-2 truncate font-serif text-3xl font-bold">{{ $setting->brand_name }}</h1>
                    </div>
                </div>
                <button type="button" class="rounded-lg border border-mesuaka-cream/15 px-3 py-2 text-sm text-mesuaka-nude hover:bg-mesuaka-cream/10 lg:hidden" data-sidebar-close aria-label="Close sidebar"><x-icon name="x" class="h-5 w-5" /></button>
                <button type="button" class="hidden rounded-lg border border-mesuaka-cream/15 px-3 py-2 text-sm text-mesuaka-nude hover:bg-mesuaka-cream/10 lg:block" data-sidebar-collapse aria-label="Toggle sidebar"><x-icon name="menu" class="h-5 w-5" /></button>
            </div>

            <nav class="flex-1 space-y-1 px-4 py-5 text-sm">
                <button type="button" data-dashboard-tab="overview" class="dashboard-nav flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-mesuaka-cream/75 hover:bg-mesuaka-cream/10 hover:text-mesuaka-cream">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md bg-mesuaka-cream/10"><x-icon name="layout" class="h-5 w-5" /></span>
                    <span data-sidebar-label>Overview</span>
                </button>
                <button type="button" data-dashboard-tab="content" class="dashboard-nav flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-mesuaka-cream/75 hover:bg-mesuaka-cream/10 hover:text-mesuaka-cream">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md bg-mesuaka-cream/10"><x-icon name="file-text" class="h-5 w-5" /></span>
                    <span data-sidebar-label>Brand Content</span>
                </button>
                <button type="button" data-dashboard-tab="packages" class="dashboard-nav flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-mesuaka-cream/75 hover:bg-mesuaka-cream/10 hover:text-mesuaka-cream">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md bg-mesuaka-cream/10"><x-icon name="package" class="h-5 w-5" /></span>
                    <span data-sidebar-label>Packages</span>
                </button>
                <button type="button" data-dashboard-tab="events" class="dashboard-nav flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-mesuaka-cream/75 hover:bg-mesuaka-cream/10 hover:text-mesuaka-cream">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md bg-mesuaka-cream/10"><x-icon name="calendar" class="h-5 w-5" /></span>
                    <span data-sidebar-label>Events</span>
                </button>
                <button type="button" data-dashboard-tab="gallery" class="dashboard-nav flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-mesuaka-cream/75 hover:bg-mesuaka-cream/10 hover:text-mesuaka-cream">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md bg-mesuaka-cream/10"><x-icon name="image" class="h-5 w-5" /></span>
                    <span data-sidebar-label>Gallery</span>
                </button>
                <button type="button" data-dashboard-tab="testimonials" class="dashboard-nav flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-mesuaka-cream/75 hover:bg-mesuaka-cream/10 hover:text-mesuaka-cream">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md bg-mesuaka-cream/10"><x-icon name="sparkles" class="h-5 w-5" /></span>
                    <span data-sidebar-label>Testimonials</span>
                </button>
                <button type="button" data-dashboard-tab="newsletter" class="dashboard-nav flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-mesuaka-cream/75 hover:bg-mesuaka-cream/10 hover:text-mesuaka-cream">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md bg-mesuaka-cream/10"><x-icon name="mail" class="h-5 w-5" /></span>
                    <span data-sidebar-label>Newsletter</span>
                </button>
                <button type="button" data-dashboard-tab="leads" class="dashboard-nav flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-mesuaka-cream/75 hover:bg-mesuaka-cream/10 hover:text-mesuaka-cream">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md bg-mesuaka-cream/10"><x-icon name="users" class="h-5 w-5" /></span>
                    <span data-sidebar-label>Leads</span>
                </button>
            </nav>

            <div class="space-y-2 border-t border-mesuaka-cream/15 p-4">
                <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 rounded-lg bg-mesuaka-cream px-4 py-3 text-center text-sm font-semibold text-mesuaka-green" data-sidebar-label><x-icon name="external-link" class="h-4 w-4" /> View Website</a>
            </div>
        </aside>

        <div class="transition-all lg:pl-72" data-dashboard-content>
            <header class="sticky top-0 z-20 border-b border-mesuaka-green/15 bg-mesuaka-cream/90 backdrop-blur">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <button type="button" class="{{ $softButton }} lg:hidden" data-sidebar-open>Menu</button>
                        <button type="button" class="{{ $softButton }} hidden lg:inline-flex" data-sidebar-collapse>Toggle Nav</button>
                        <div>
                            <p class="text-xs uppercase tracking-[0.24em] text-mesuaka-green/70">Dashboard</p>
                            <h2 class="mt-1 font-serif text-3xl font-bold text-mesuaka-green" data-dashboard-title>Overview</h2>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('home') }}" class="{{ $softButton }}"><x-icon name="external-link" class="h-4 w-4" /> View Site</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="{{ $darkButton }}"><x-icon name="log-out" class="h-4 w-4" /> Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-5 py-8">
                @if(session('success'))
                    <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">{{ $errors->first() }}</div>
                @endif

                <section data-dashboard-panel="overview">
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        @foreach($stats as $label => $value)
                            @php($meta = $statMeta[$label] ?? ['label' => ucfirst($label), 'hint' => 'CMS data', 'tone' => 'bg-mesuaka-nude text-mesuaka-green', 'icon' => 'sparkles'])
                            <article class="rounded-lg border border-mesuaka-green/15 bg-white p-5 shadow-sm">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="grid h-11 w-11 place-items-center rounded-full bg-mesuaka-green text-mesuaka-cream">
                                            <x-icon :name="$meta['icon']" class="h-5 w-5" />
                                        </div>
                                        <p class="mt-4 text-sm font-medium text-mesuaka-green/70">{{ $meta['label'] }}</p>
                                        <p class="mt-2 text-4xl font-bold tracking-tight text-mesuaka-green">{{ $value }}</p>
                                    </div>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $meta['tone'] }}">Live</span>
                                </div>
                                <p class="mt-4 text-sm text-mesuaka-ink/55">{{ $meta['hint'] }}</p>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-6 grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
                        <section class="rounded-lg border border-mesuaka-green/15 bg-mesuaka-green p-6 text-mesuaka-cream shadow-sm">
                            <p class="text-xs uppercase tracking-[0.2em] text-mesuaka-nude">Publishing status</p>
                            <h3 class="mt-3 font-serif text-3xl font-bold">Ready for demo</h3>
                            <p class="mt-3 text-sm leading-6 text-mesuaka-cream/75">Dashboard sudah dipisah per modul. Form contact dan newsletter tetap masuk database.</p>
                            <div class="mt-6 grid gap-2 text-sm">
                                <div class="flex justify-between border-t border-mesuaka-cream/15 pt-3"><span>Login</span><span>admin@mesuaka.test</span></div>
                                <div class="flex justify-between border-t border-mesuaka-cream/15 pt-3"><span>Database</span><span>SQLite demo</span></div>
                                <div class="flex justify-between border-t border-mesuaka-cream/15 pt-3"><span>Frontend</span><span>Mesuaka redesign</span></div>
                            </div>
                        </section>

                        <section class="rounded-lg border border-mesuaka-green/15 bg-white p-6 shadow-sm">
                            <p class="text-xs uppercase tracking-[0.2em] text-mesuaka-green/70">Quick view</p>
                            <h3 class="mt-2 font-serif text-3xl font-bold text-mesuaka-green">Recent leads</h3>
                            <div class="mt-4 space-y-3">
                                @forelse($contacts->take(4) as $contact)
                                    <div class="rounded-lg bg-mesuaka-cream p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-3">
                                            <p class="font-semibold">{{ $contact->name }}</p>
                                            <span class="text-xs text-neutral-500">{{ $contact->created_at->format('d M Y H:i') }}</span>
                                        </div>
                                        <p class="mt-1 text-sm text-neutral-500">{{ $contact->subject ?: 'General inquiry' }} - {{ $contact->email }}</p>
                                    </div>
                                @empty
                                    <p class="rounded-lg bg-mesuaka-cream p-4 text-sm text-mesuaka-ink/55">Belum ada lead.</p>
                                @endforelse
                            </div>
                        </section>
                    </div>
                </section>

                <section data-dashboard-panel="content" class="hidden">
                    <form method="POST" action="{{ route('dashboard.settings.update') }}" class="rounded-lg border border-mesuaka-green/15 bg-white shadow-sm">
                        @csrf
                        @method('PUT')
                        <div class="border-b border-neutral-100 p-5">
                            <p class="text-xs uppercase tracking-[0.2em] text-mesuaka-green/70">Website identity</p>
                            <h3 class="mt-2 font-serif text-2xl font-bold text-mesuaka-green">Brand Content</h3>
                        </div>
                        <div class="grid gap-4 p-5 md:grid-cols-2">
                            <label class="grid gap-2 text-sm font-medium">Brand name<input class="{{ $fieldClass }}" name="brand_name" value="{{ old('brand_name', $setting->brand_name) }}" required></label>
                            <label class="grid gap-2 text-sm font-medium">Tagline<input class="{{ $fieldClass }}" name="tagline" value="{{ old('tagline', $setting->tagline) }}" required></label>
                            <label class="grid gap-2 text-sm font-medium">Address<input class="{{ $fieldClass }}" name="address" value="{{ old('address', $setting->address) }}"></label>
                            <label class="grid gap-2 text-sm font-medium">Availability<input class="{{ $fieldClass }}" name="opening_hours" value="{{ old('opening_hours', $setting->opening_hours) }}"></label>
                            <label class="grid gap-2 text-sm font-medium">Phone<input class="{{ $fieldClass }}" name="phone" value="{{ old('phone', $setting->phone) }}"></label>
                            <label class="grid gap-2 text-sm font-medium">Email<input class="{{ $fieldClass }}" type="email" name="email" value="{{ old('email', $setting->email) }}"></label>
                            <label class="grid gap-2 text-sm font-medium md:col-span-2">Instagram<input class="{{ $fieldClass }}" name="instagram" value="{{ old('instagram', $setting->instagram) }}"></label>
                            <label class="grid gap-2 text-sm font-medium md:col-span-2">Hero copy<textarea class="{{ $fieldClass }} min-h-28" name="hero_copy">{{ old('hero_copy', $setting->hero_copy) }}</textarea></label>
                            <label class="grid gap-2 text-sm font-medium md:col-span-2">About copy<textarea class="{{ $fieldClass }} min-h-36" name="about_copy">{{ old('about_copy', $setting->about_copy) }}</textarea></label>
                        </div>
                        <div class="flex justify-end border-t border-neutral-100 p-5">
                            <button class="{{ $darkButton }}"><x-icon name="file-text" class="h-4 w-4" /> Save Brand Content</button>
                        </div>
                    </form>
                </section>

                <section data-dashboard-panel="packages" class="hidden">
                    <div class="grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">
                        <form method="POST" action="{{ route('dashboard.menu.store') }}" class="rounded-lg border border-mesuaka-green/15 bg-white p-5 shadow-sm">
                            @csrf
                            <p class="text-xs uppercase tracking-[0.2em] text-mesuaka-green/70">Service catalog</p>
                            <h3 class="mt-2 font-serif text-2xl font-bold text-mesuaka-green">Add Package</h3>
                            <div class="mt-5 grid gap-3">
                                <input class="{{ $fieldClass }}" name="name" placeholder="Package / service name" required>
                                <input class="{{ $fieldClass }}" name="category" placeholder="Category" required>
                                <input class="{{ $fieldClass }}" type="number" name="price" placeholder="Price, use 0 for quote" required>
                                <textarea class="{{ $fieldClass }} min-h-24" name="description" placeholder="Description"></textarea>
                                <label class="flex items-center gap-2 text-sm font-medium text-neutral-700"><input class="rounded border-neutral-300" type="checkbox" name="is_featured" value="1"> Show on homepage</label>
                                <button class="{{ $darkButton }}"><x-icon name="plus" class="h-4 w-4" /> Add Package</button>
                            </div>
                        </form>
                        <div class="rounded-lg border border-mesuaka-green/15 bg-white shadow-sm">
                            <div class="border-b border-mesuaka-green/10 p-5"><h3 class="font-serif text-2xl font-bold text-mesuaka-green">Package List</h3></div>
                            <div class="divide-y divide-neutral-100">
                                @foreach($menuItems as $item)
                                    <div class="flex items-start justify-between gap-4 p-5">
                                        <div>
                                            <p class="font-semibold">{{ $item->name }}</p>
                                            <p class="mt-1 text-sm text-neutral-500">{{ $item->category }} - {{ $item->price > 0 ? 'Rp ' . number_format($item->price, 0, ',', '.') : 'Custom quote' }}</p>
                                            <p class="mt-2 text-sm leading-6 text-neutral-600">{{ $item->description }}</p>
                                        </div>
                                        <form method="POST" action="{{ route('dashboard.menu.destroy', $item) }}">
                                            @csrf @method('DELETE')
                                            <button class="{{ $dangerButton }}"><x-icon name="trash" class="h-4 w-4" /></button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>

                <section data-dashboard-panel="events" class="hidden">
                    <div class="grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">
                        <form method="POST" action="{{ route('dashboard.events.store') }}" class="rounded-lg border border-mesuaka-green/15 bg-white p-5 shadow-sm">
                            @csrf
                            <p class="text-xs uppercase tracking-[0.2em] text-mesuaka-green/70">Activation history</p>
                            <h3 class="mt-2 font-serif text-2xl font-bold text-mesuaka-green">Add Event</h3>
                            <div class="mt-5 grid gap-3">
                                <input class="{{ $fieldClass }}" name="title" placeholder="Event name" required>
                                <input class="{{ $fieldClass }}" type="date" name="event_date" required>
                                <input class="{{ $fieldClass }}" name="starts_at" placeholder="Location or time" required>
                                <textarea class="{{ $fieldClass }} min-h-24" name="description" placeholder="Event description"></textarea>
                                <button class="{{ $darkButton }}"><x-icon name="plus" class="h-4 w-4" /> Add Event</button>
                            </div>
                        </form>
                        <div class="rounded-lg border border-mesuaka-green/15 bg-white shadow-sm">
                            <div class="border-b border-mesuaka-green/10 p-5"><h3 class="font-serif text-2xl font-bold text-mesuaka-green">Event List</h3></div>
                            <div class="divide-y divide-neutral-100">
                                @foreach($events as $event)
                                    <div class="flex items-start justify-between gap-4 p-5">
                                        <div>
                                            <p class="font-semibold">{{ $event->title }}</p>
                                            <p class="mt-1 text-sm text-neutral-500">{{ $event->starts_at }} - {{ $event->event_date->format('d M Y') }}</p>
                                            <p class="mt-2 text-sm leading-6 text-neutral-600">{{ $event->description }}</p>
                                        </div>
                                        <form method="POST" action="{{ route('dashboard.events.destroy', $event) }}">
                                            @csrf @method('DELETE')
                                            <button class="{{ $dangerButton }}"><x-icon name="trash" class="h-4 w-4" /></button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>

                <section data-dashboard-panel="gallery" class="hidden">
                    <div class="grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">
                        <form method="POST" action="{{ route('dashboard.gallery.store') }}" class="rounded-lg border border-mesuaka-green/15 bg-white p-5 shadow-sm">
                            @csrf
                            <p class="text-xs uppercase tracking-[0.2em] text-mesuaka-green/70">Visual library</p>
                            <h3 class="mt-2 font-serif text-2xl font-bold text-mesuaka-green">Add Image</h3>
                            <div class="mt-5 grid gap-3">
                                <input class="{{ $fieldClass }}" name="title" placeholder="Image title" required>
                                <input class="{{ $fieldClass }}" type="url" name="image_url" placeholder="https://..." required>
                                <input class="{{ $fieldClass }}" name="caption" placeholder="Caption">
                                <button class="{{ $darkButton }}"><x-icon name="plus" class="h-4 w-4" /> Add Image</button>
                            </div>
                        </form>
                        <div class="grid gap-4 md:grid-cols-2">
                            @foreach($galleryImages as $image)
                                <div class="rounded-lg border border-mesuaka-green/15 bg-white p-3 shadow-sm">
                                    <img class="h-44 w-full rounded-md object-cover" src="{{ $image->image_url }}" alt="{{ $image->title }}">
                                    <div class="mt-3 flex items-start justify-between gap-3">
                                        <div>
                                            <p class="font-semibold">{{ $image->title }}</p>
                                            <p class="mt-1 text-sm text-neutral-500">{{ $image->caption }}</p>
                                        </div>
                                        <form method="POST" action="{{ route('dashboard.gallery.destroy', $image) }}">
                                            @csrf @method('DELETE')
                                            <button class="{{ $dangerButton }}"><x-icon name="trash" class="h-4 w-4" /></button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section data-dashboard-panel="testimonials" class="hidden">
                    <div class="grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">
                        <form method="POST" action="{{ route('dashboard.testimonials.store') }}" class="rounded-lg border border-mesuaka-green/15 bg-white p-5 shadow-sm">
                            @csrf
                            <p class="text-xs uppercase tracking-[0.2em] text-mesuaka-green/70">Client stories</p>
                            <h3 class="mt-2 font-serif text-2xl font-bold text-mesuaka-green">Add Testimonial</h3>
                            <div class="mt-5 grid gap-3">
                                <input class="{{ $fieldClass }}" name="name" placeholder="Client name" required>
                                <input class="{{ $fieldClass }}" name="role" placeholder="Role / event / location">
                                <input class="{{ $fieldClass }}" type="url" name="image_url" placeholder="Photo URL, optional">
                                <input class="{{ $fieldClass }}" type="number" name="rating" min="1" max="5" value="5" required>
                                <textarea class="{{ $fieldClass }} min-h-28" name="quote" placeholder="Testimonial message" required></textarea>
                                <label class="flex items-center gap-2 text-sm font-medium text-mesuaka-ink/70"><input class="rounded border-mesuaka-green/20" type="checkbox" name="is_featured" value="1" checked> Show on homepage</label>
                                <button class="{{ $darkButton }}"><x-icon name="plus" class="h-4 w-4" /> Add Testimonial</button>
                            </div>
                        </form>
                        <div class="grid gap-4 md:grid-cols-2">
                            @forelse($testimonials as $testimonial)
                                <div class="rounded-lg border border-mesuaka-green/15 bg-white p-5 shadow-sm">
                                    <div class="flex items-start gap-4">
                                        @if($testimonial->image_url)
                                            <img class="h-14 w-14 rounded-full object-cover" src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}">
                                        @else
                                            <div class="grid h-14 w-14 place-items-center rounded-full bg-mesuaka-green text-mesuaka-cream"><x-icon name="users" class="h-6 w-6" /></div>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-start justify-between gap-3">
                                                <div>
                                                    <p class="font-semibold text-mesuaka-green">{{ $testimonial->name }}</p>
                                                    <p class="text-sm text-mesuaka-ink/55">{{ $testimonial->role ?: 'Client' }}</p>
                                                </div>
                                                <form method="POST" action="{{ route('dashboard.testimonials.destroy', $testimonial) }}">
                                                    @csrf @method('DELETE')
                                                    <button class="{{ $dangerButton }}"><x-icon name="trash" class="h-4 w-4" /></button>
                                                </form>
                                            </div>
                                            <p class="mt-3 text-sm leading-6 text-mesuaka-ink/70">{{ $testimonial->quote }}</p>
                                            <p class="mt-3 text-sm font-semibold text-mesuaka-green">{{ str_repeat('*', $testimonial->rating) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="rounded-lg border border-mesuaka-green/15 bg-white p-5 text-sm text-mesuaka-ink/60">Belum ada testimonial.</p>
                            @endforelse
                        </div>
                    </div>
                </section>

                <section data-dashboard-panel="newsletter" class="hidden">
                    <div class="rounded-lg border border-mesuaka-green/15 bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mesuaka-green/10 p-5">
                            <div>
                                <p class="text-xs uppercase tracking-[0.2em] text-mesuaka-green/70">Newsletter</p>
                                <h3 class="mt-2 font-serif text-2xl font-bold text-mesuaka-green">Subscriber Database</h3>
                            </div>
                            <span class="rounded-full bg-mesuaka-nude px-3 py-1 text-sm font-semibold text-mesuaka-green">{{ $stats['subscribers'] ?? 0 }} total</span>
                        </div>
                        <div class="overflow-auto">
                            <table class="w-full min-w-[620px] text-left text-sm">
                                <thead class="bg-mesuaka-cream text-xs uppercase tracking-[0.12em] text-mesuaka-green/70">
                                    <tr><th class="px-5 py-3">Email</th><th class="px-5 py-3">Source</th><th class="px-5 py-3">Date</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($subscribers as $subscriber)
                                        <tr class="border-t border-neutral-100">
                                            <td class="px-5 py-4 font-semibold">{{ $subscriber->email }}</td>
                                            <td class="px-5 py-4 text-neutral-500">{{ $subscriber->source }}</td>
                                            <td class="px-5 py-4 text-neutral-500">{{ $subscriber->created_at->format('d M Y H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td class="px-5 py-6 text-neutral-500" colspan="3">Belum ada subscriber.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section data-dashboard-panel="leads" class="hidden">
                    <div class="rounded-lg border border-mesuaka-green/15 bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mesuaka-green/10 p-5">
                            <div>
                                <p class="text-xs uppercase tracking-[0.2em] text-mesuaka-green/70">Inbound inquiries</p>
                                <h3 class="mt-2 font-serif text-2xl font-bold text-mesuaka-green">Contact Leads</h3>
                            </div>
                            <span class="rounded-full bg-mesuaka-nude px-3 py-1 text-sm font-semibold text-mesuaka-green">{{ $stats['leads'] ?? 0 }} total</span>
                        </div>
                        <div class="overflow-auto">
                            <table class="w-full min-w-[900px] text-left text-sm">
                                <thead class="bg-mesuaka-cream text-xs uppercase tracking-[0.12em] text-mesuaka-green/70">
                                    <tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Contact</th><th class="px-5 py-3">Subject</th><th class="px-5 py-3">Message</th><th class="px-5 py-3">Date</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($contacts as $contact)
                                        <tr class="border-t border-neutral-100 align-top">
                                            <td class="px-5 py-4 font-semibold">{{ $contact->name }}</td>
                                            <td class="px-5 py-4"><p>{{ $contact->email }}</p><p class="mt-1 text-neutral-500">{{ $contact->phone ?: '-' }}</p></td>
                                            <td class="px-5 py-4">{{ $contact->subject ?: '-' }}</td>
                                            <td class="max-w-md px-5 py-4 leading-6 text-neutral-600">{{ $contact->message }}</td>
                                            <td class="px-5 py-4 text-neutral-500">{{ $contact->created_at->format('d M Y H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td class="px-5 py-6 text-neutral-500" colspan="5">Belum ada lead.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-layouts.app>
