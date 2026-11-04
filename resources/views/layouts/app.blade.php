<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ config('petras.name') }} &mdash; {{ config('petras.tagline') }}</title>
    <meta name="description" content="{{ config('petras.tagline') }} {{ config('petras.intro') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Figtree:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-[#fbf8f3] text-[#1f1d1a] font-sans antialiased selection:bg-black selection:text-white overflow-x-hidden">

    <header 
        x-data="{ isScrolled: false, mobileOpen: false }"
        x-init="window.addEventListener('scroll', () => { isScrolled = window.scrollY > 40 })"
        :class="(isScrolled || mobileOpen) 
            ? 'bg-[#fbf8f3] shadow-sm border-b border-stone-200 py-3.5 sm:py-4 text-[#1f1d1a]' 
            : 'bg-transparent border-b border-white/10 py-4 sm:py-5 text-white'"
        class="fixed top-0 left-0 w-full z-50 transition-all duration-300"
    >
        <div class="max-w-7xl mx-auto px-5 sm:px-10 flex items-center justify-between">
            <a href="#top" class="font-extrabold text-xl sm:text-2xl tracking-tight font-display flex items-baseline gap-1.5 sm:gap-2 transition"
               :class="(isScrolled || mobileOpen) ? 'text-[#1f1d1a]' : 'text-white drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)]'">
                Petra's <span :class="(isScrolled || mobileOpen) ? 'text-stone-500' : 'text-white/90 drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)]'" class="text-xs sm:text-sm font-semibold uppercase tracking-widest font-sans transition">Kitchen &amp; Cafe</span>
            </a>

            <nav class="hidden md:flex items-center gap-10">
                <a href="#about" 
                   :class="isScrolled ? 'text-stone-600 hover:text-black' : 'text-white hover:text-white drop-shadow-[0_2px_6px_rgba(0,0,0,0.85)] font-extrabold'"
                   class="text-xs uppercase tracking-widest transition">About</a>
                <a href="#menu" 
                   :class="isScrolled ? 'text-stone-600 hover:text-black' : 'text-white hover:text-white drop-shadow-[0_2px_6px_rgba(0,0,0,0.85)] font-extrabold'"
                   class="text-xs uppercase tracking-widest transition">Menu</a>
                <a href="#events" 
                   :class="isScrolled ? 'text-stone-600 hover:text-black' : 'text-white hover:text-white drop-shadow-[0_2px_6px_rgba(0,0,0,0.85)] font-extrabold'"
                   class="text-xs uppercase tracking-widest transition">Private Events</a>
                <a href="#visit" 
                   :class="isScrolled ? 'text-stone-600 hover:text-black' : 'text-white hover:text-white drop-shadow-[0_2px_6px_rgba(0,0,0,0.85)] font-extrabold'"
                   class="text-xs uppercase tracking-widest transition">Visit</a>
                
                <a href="#events" 
                   :class="isScrolled 
                       ? 'btn-artisan-primary text-white shadow-sm' 
                       : 'btn-artisan-glass text-white shadow-lg'"
                   class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-widest gap-2 group">
                    <span>Inquire / Book</span>
                    <span class="arrow-icon-x text-sm leading-none">&rarr;</span>
                </a>
            </nav>

            <button @click="mobileOpen = !mobileOpen" type="button" 
                    :class="(isScrolled || mobileOpen) ? 'text-stone-800' : 'text-white'"
                    class="md:hidden p-2 focus:outline-none transition active:scale-90 rounded-lg cursor-pointer" aria-label="Toggle Menu">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div x-show="mobileOpen" x-cloak @click.away="mobileOpen = false" x-transition class="md:hidden bg-[#fbf8f3] border-b border-stone-200 px-6 py-6 flex flex-col gap-4 shadow-lg text-stone-900">
            <a @click="mobileOpen = false" href="#about" class="text-sm font-bold uppercase tracking-wider text-stone-800 py-1">About</a>
            <a @click="mobileOpen = false" href="#menu" class="text-sm font-bold uppercase tracking-wider text-stone-800 py-1">Menu</a>
            <a @click="mobileOpen = false" href="#events" class="text-sm font-bold uppercase tracking-wider text-stone-800 py-1">Private Events</a>
            <a @click="mobileOpen = false" href="#visit" class="text-sm font-bold uppercase tracking-wider text-stone-800 py-1">Visit &amp; Hours</a>
            <a @click="mobileOpen = false" href="#events" class="btn-artisan-primary text-center py-3 rounded-full text-white font-bold text-xs uppercase tracking-wider gap-2 group">
                <span>Inquire / Book an Event</span>
                <span class="arrow-icon-x text-sm">&rarr;</span>
            </a>
        </div>
    </header>

    <main id="top">
        @yield('content')
    </main>

    <footer class="bg-[#111111] text-stone-400 py-16 border-t border-stone-800">
        <div class="max-w-7xl mx-auto px-6 sm:px-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-stone-800">
                <div class="md:col-span-5">
                    <span class="font-extrabold text-2xl tracking-tight text-white font-display block mb-2">Petra's Kitchen &amp; Cafe</span>
                    <p class="text-stone-400 text-sm max-w-sm leading-relaxed mb-6">{{ config('petras.intro') }}</p>
                    <p class="text-xs text-stone-500 uppercase tracking-widest">{{ config('petras.address') }}</p>
                </div>

                <div class="md:col-span-3 space-y-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-stone-300 block mb-3">Hours</span>
                    @foreach (config('petras.hours') as [$days, $time])
                        <div class="text-sm">
                            <span class="text-stone-200 font-medium block">{{ $days }}</span>
                            <span class="text-stone-500 text-xs">{{ $time }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="md:col-span-4 space-y-3">
                    <span class="text-xs font-bold uppercase tracking-widest text-stone-300 block mb-3">Connect</span>
                    <div>
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', config('petras.phone')) }}" class="text-white hover:text-amber-400 text-sm font-semibold transition block">
                            {{ config('petras.phone') }}
                        </a>
                        <a href="mailto:{{ config('petras.email') }}" class="text-stone-400 hover:text-white text-xs transition block mt-1">
                            {{ config('petras.email') }}
                        </a>
                    </div>
                    <div class="flex items-center gap-4 pt-2">
                        <a href="{{ config('petras.social.Facebook') }}" target="_blank" rel="noopener" class="text-stone-400 hover:text-white transition" aria-label="Facebook">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="{{ config('petras.social.Instagram') }}" target="_blank" rel="noopener" class="text-stone-400 hover:text-white transition" aria-label="Instagram">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-500 text-center sm:text-left">
                <p>&copy; {{ date('Y') }} {{ config('petras.name') }}. All rights reserved.</p>
                <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-6">
                    <p>Sitio Lingunan, Brgy. Partida, Norzagaray, Bulacan</p>
                    <a href="#top" class="artisan-link-underline text-stone-400 hover:text-white uppercase tracking-widest text-[11px] font-bold group">
                        <span>Back to top</span>
                        <span class="arrow-y-bounce">&uarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                rootMargin: '0px 0px -40px 0px',
                threshold: 0.05
            });

            const observeAll = () => {
                document.querySelectorAll('.reveal:not(.is-revealed)').forEach(el => observer.observe(el));
            };

            observeAll();

            document.addEventListener('livewire:navigated', observeAll);
            document.addEventListener('livewire:init', () => {
                if (window.Livewire) {
                    Livewire.hook('commit', () => {
                        setTimeout(observeAll, 50);
                    });
                }
            });
        });
    </script>

    @livewireScripts
</body>
</html>
