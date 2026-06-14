<x-layouts.app title="Demo CMS Login">
    <main class="grid min-h-screen place-items-center bg-mesuaka-cream px-5 text-mesuaka-ink">
        <section class="w-full max-w-md rounded-lg border border-mesuaka-green/15 bg-white p-6 shadow-2xl">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-mesuaka-green"><x-icon name="external-link" class="h-4 w-4" /> Back to site</a>
            <img class="mt-6 h-20 w-20 rounded-full bg-mesuaka-cream object-contain" src="{{ asset('images/mesuaka-logo.jpeg') }}" alt="Mesuaka logo">
            <h1 class="mt-5 font-serif text-4xl font-bold text-mesuaka-green">Mesuaka CMS</h1>
            <p class="mt-2 text-mesuaka-ink/60">Demo dashboard untuk redesign Mesuaka Bar Services.</p>

            <div class="mt-5 rounded-lg border border-mesuaka-green/15 bg-mesuaka-cream p-4 text-sm text-mesuaka-green">
                <p><strong>Email:</strong> admin@mesuaka.test</p>
                <p><strong>Password:</strong> password</p>
            </div>

            @if($errors->any())
                <div class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 grid gap-4">
                @csrf
                <label class="grid gap-2 text-sm">
                    Email
                    <input class="rounded-md border border-mesuaka-green/15 bg-mesuaka-cream px-4 py-3" type="email" name="email" value="{{ old('email', 'admin@mesuaka.test') }}" required autofocus>
                </label>
                <label class="grid gap-2 text-sm">
                    Password
                    <input class="rounded-md border border-mesuaka-green/15 bg-mesuaka-cream px-4 py-3" type="password" name="password" value="password" required>
                </label>
                <label class="flex items-center gap-2 text-sm text-mesuaka-ink/65">
                    <input class="rounded border-mesuaka-green/20 bg-mesuaka-cream" type="checkbox" name="remember" value="1">
                    Remember me
                </label>
                <button class="inline-flex items-center justify-center gap-2 rounded-full bg-mesuaka-green px-6 py-3 font-semibold text-mesuaka-cream"><x-icon name="layout" class="h-5 w-5" /> Masuk Dashboard</button>
            </form>
        </section>
    </main>
</x-layouts.app>
