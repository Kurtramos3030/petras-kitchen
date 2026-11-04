@extends('layouts.app')

@php
    $hero = config('petras.photos.hero');
@endphp

@section('content')

<section class="relative w-full min-h-screen flex items-center overflow-hidden border-b border-stone-200">
    <div class="absolute inset-0 z-0">
        <img 
            src="{{ asset('images/' . $hero['file']) }}" 
            alt="{{ $hero['alt'] }}" 
            class="w-full h-full object-cover object-center"
        >
    </div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-10 pt-28 sm:pt-40 pb-16 sm:pb-28">
        <div class="max-w-2xl space-y-6 sm:space-y-8">
            <h1 class="text-4xl sm:text-6xl lg:text-7xl xl:text-8xl font-extrabold text-white tracking-tight leading-[1.04] sm:leading-[1.02] font-display drop-shadow-[0_4px_14px_rgba(0,0,0,0.85)]">
                WELCOME TO KITCHEN CAFE
            </h1>

            <p class="text-white/95 text-base sm:text-xl font-medium max-w-xl leading-relaxed drop-shadow-[0_2px_8px_rgba(0,0,0,0.85)]">
                Good food, warm coffee, and moments that connect us.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 pt-2 w-full sm:w-auto">
                <a href="#menu" class="btn-artisan-primary text-center justify-center px-8 py-3.5 sm:py-4 rounded-full text-xs font-bold uppercase tracking-widest gap-2.5 group">
                    <span>View Menu</span>
                    <span class="arrow-y-bounce inline-block text-sm leading-none">&darr;</span>
                </a>
                <a href="#events" class="btn-artisan-glass text-center justify-center px-8 py-3.5 sm:py-4 rounded-full text-xs font-bold uppercase tracking-widest gap-2.5 group">
                    <span>Private Events</span>
                    <span class="arrow-icon-x inline-block text-sm leading-none">&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>

<section id="about" class="py-24 sm:py-32 border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-6 sm:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20">
            <div class="lg:col-span-4 lg:sticky lg:top-32 self-start space-y-6 reveal">
                <span class="text-xs font-bold uppercase tracking-widest text-stone-400 block">01 / The Space</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1f1d1a] tracking-tight font-display leading-tight">
                    A quiet sanctuary in the Bulacan hills
                </h2>
                <div class="space-y-4 text-stone-600 text-base leading-relaxed">
                    <p>
                        Petra's Kitchen and Cafe was born out of a love for honest home cooking, fresh coffee, and the soothing breeze of the Sierra Madre.
                    </p>
                    <p>
                        We designed our space with natural warm wood, airy open seating, and lush garden greenery &mdash; creating an unhurried atmosphere for slow mornings, relaxed meriendas, and evening family dinners.
                    </p>
                </div>

                <div class="pt-4">
                    <a href="#visit" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-black hover:text-[#dc692f] transition">
                        <span>Find us in Norzagaray</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-8">
                <div class="w-full aspect-[16/10] overflow-hidden rounded-2xl bg-stone-200 reveal reveal-delay-1">
                    <img 
                        src="{{ asset('images/view-1.jpg') }}" 
                        alt="View of Petra's Kitchen" 
                        loading="lazy"
                        class="w-full h-full object-cover hover:scale-103 transition duration-700 ease-out"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div class="space-y-3 reveal reveal-delay-1">
                        <div class="w-full aspect-[4/3] overflow-hidden rounded-2xl bg-stone-200">
                            <img 
                                src="{{ asset('images/coffee-1.jpg') }}" 
                                alt="Craft Coffee" 
                                loading="lazy"
                                class="w-full h-full object-cover hover:scale-105 transition duration-700 ease-out"
                            >
                        </div>
                        <p class="text-xs text-stone-500 italic">Handcrafted espresso &amp; iced lattes.</p>
                    </div>

                    <div class="space-y-3 reveal reveal-delay-2">
                        <div class="w-full aspect-[4/3] overflow-hidden rounded-2xl bg-stone-200">
                            <img 
                                src="{{ asset('images/food-1.jpg') }}" 
                                alt="Filipino Comfort Dish" 
                                loading="lazy"
                                class="w-full h-full object-cover hover:scale-105 transition duration-700 ease-out"
                            >
                        </div>
                        <p class="text-xs text-stone-500 italic">Home-cooked rice meals and specialties.</p>
                    </div>
                </div>

                <div class="w-full aspect-[16/9] overflow-hidden rounded-2xl bg-stone-200 reveal reveal-delay-1">
                    <img 
                        src="{{ asset('images/view-3.jpg') }}" 
                        alt="Evening at Petra's" 
                        loading="lazy"
                        class="w-full h-full object-cover hover:scale-103 transition duration-700 ease-out"
                    >
                </div>
            </div>
        </div>
    </div>
</section>

<section id="menu" class="py-24 sm:py-32 border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-6 sm:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20">
            <div class="lg:col-span-4 lg:sticky lg:top-32 self-start space-y-6 reveal">
                <span class="text-xs font-bold uppercase tracking-widest text-stone-400 block">02 / To Eat &amp; To Drink</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1f1d1a] tracking-tight font-display leading-tight">
                    Our Menu
                </h2>
                <p class="text-stone-600 text-base leading-relaxed">
                    Prepared daily using fresh Bulacan ingredients. Comforting home-style Filipino staples alongside refreshing handcrafted cafe drinks.
                </p>

                <nav class="space-y-1.5 pt-4 border-t border-stone-200">
                    <a href="#cat-rice" class="group flex items-center justify-between text-xs sm:text-sm font-bold uppercase tracking-wider text-stone-600 hover:text-black py-2.5 px-3 rounded-xl hover:bg-black/5 transition-all duration-200 btn-tactile w-full">
                        <span class="flex items-center gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-stone-300 group-hover:bg-black group-hover:scale-150 transition-all duration-300"></span>
                            <span>01 &mdash; Rice Meals</span>
                        </span>
                        <span class="text-xs text-stone-400 group-hover:text-black arrow-icon-x">&rarr;</span>
                    </a>
                    <a href="#cat-pasta" class="group flex items-center justify-between text-xs sm:text-sm font-bold uppercase tracking-wider text-stone-600 hover:text-black py-2.5 px-3 rounded-xl hover:bg-black/5 transition-all duration-200 btn-tactile w-full">
                        <span class="flex items-center gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-stone-300 group-hover:bg-black group-hover:scale-150 transition-all duration-300"></span>
                            <span>02 &mdash; Pasta &amp; Snacks</span>
                        </span>
                        <span class="text-xs text-stone-400 group-hover:text-black arrow-icon-x">&rarr;</span>
                    </a>
                    <a href="#cat-drinks" class="group flex items-center justify-between text-xs sm:text-sm font-bold uppercase tracking-wider text-stone-600 hover:text-black py-2.5 px-3 rounded-xl hover:bg-black/5 transition-all duration-200 btn-tactile w-full">
                        <span class="flex items-center gap-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-stone-300 group-hover:bg-black group-hover:scale-150 transition-all duration-300"></span>
                            <span>03 &mdash; Coffee &amp; Drinks</span>
                        </span>
                        <span class="text-xs text-stone-400 group-hover:text-black arrow-icon-x">&rarr;</span>
                    </a>
                </nav>
            </div>

            <div class="lg:col-span-8 space-y-20">
                <div id="cat-rice" class="space-y-8 reveal reveal-delay-1">
                    <div class="pb-4 border-b-2 border-stone-900 flex items-baseline justify-between">
                        <h3 class="text-2xl font-extrabold font-display uppercase tracking-wide text-stone-950">Rice Meals</h3>
                        <span class="text-xs font-bold text-stone-400 uppercase tracking-widest">Served with Garlic / Java Rice</span>
                    </div>

                    <div class="divide-y divide-stone-200">
                        @foreach (config('petras.menu')['Rice Meals'] as $item)
                            <div class="py-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 group">
                                <div class="flex-1 space-y-2">
                                    <div class="flex items-baseline gap-3">
                                        <h4 class="text-xl font-bold font-display text-stone-900 group-hover:text-black transition">{{ $item['name'] }}</h4>
                                        @if (!empty($item['tag']))
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#dc692f] bg-[#dc692f]/10 px-2.5 py-0.5 rounded-full">
                                                {{ $item['tag'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-stone-600 text-sm leading-relaxed max-w-lg">{{ $item['desc'] }}</p>

                                    @if (!empty($item['calories']))
                                        <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-stone-500 font-medium pt-0.5">
                                            <span class="font-bold text-stone-900">{{ $item['calories'] }}</span>
                                            <span class="text-stone-300">&bull;</span>
                                            <span>{{ $item['protein'] }} Protein</span>
                                            <span class="text-stone-300">&bull;</span>
                                            <span>{{ $item['fats'] }} Fats</span>
                                            <span class="text-stone-300">&bull;</span>
                                            <span>{{ $item['carbs'] }} Carbs</span>
                                            @if (!empty($item['serving']))
                                                <span class="text-stone-300">&bull;</span>
                                                <span class="text-[11px] font-semibold text-stone-600 bg-stone-100 px-2 py-0.5 rounded">Serving: {{ $item['serving'] }}</span>
                                            @endif
                                        </div>
                                    @endif

                                    @if (!empty($item['ingredients']))
                                        <p class="text-xs text-stone-500 leading-relaxed max-w-lg pt-0.5">
                                            <span class="font-semibold text-stone-700">Ingredients:</span> {{ $item['ingredients'] }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between sm:justify-start w-full sm:w-auto gap-4 sm:gap-6 pt-2 sm:pt-0 border-t sm:border-t-0 border-stone-200/60">
                                    <span class="text-xl font-extrabold text-stone-900 font-display">&#8369;{{ number_format($item['price']) }}</span>
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden bg-stone-100 flex-shrink-0">
                                        <img src="{{ asset('images/' . $item['image']) }}" alt="{{ $item['name'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div id="cat-pasta" class="space-y-8 reveal reveal-delay-1">
                    <div class="pb-4 border-b-2 border-stone-900 flex items-baseline justify-between">
                        <h3 class="text-2xl font-extrabold font-display uppercase tracking-wide text-stone-950">Pasta &amp; Snacks</h3>
                        <span class="text-xs font-bold text-stone-400 uppercase tracking-widest">Afternoon Snacks &amp; Savory Plates</span>
                    </div>

                    <div class="divide-y divide-stone-200">
                        @foreach (config('petras.menu')['Pasta & Snacks'] as $item)
                            <div class="py-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 group">
                                <div class="flex-1 space-y-2">
                                    <div class="flex items-baseline gap-3">
                                        <h4 class="text-xl font-bold font-display text-stone-900 group-hover:text-black transition">{{ $item['name'] }}</h4>
                                        @if (!empty($item['tag']))
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#dc692f] bg-[#dc692f]/10 px-2.5 py-0.5 rounded-full">
                                                {{ $item['tag'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-stone-600 text-sm leading-relaxed max-w-lg">{{ $item['desc'] }}</p>

                                    @if (!empty($item['calories']))
                                        <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-stone-500 font-medium pt-0.5">
                                            <span class="font-bold text-stone-900">{{ $item['calories'] }}</span>
                                            <span class="text-stone-300">&bull;</span>
                                            <span>{{ $item['protein'] }} Protein</span>
                                            <span class="text-stone-300">&bull;</span>
                                            <span>{{ $item['fats'] }} Fats</span>
                                            <span class="text-stone-300">&bull;</span>
                                            <span>{{ $item['carbs'] }} Carbs</span>
                                            @if (!empty($item['serving']))
                                                <span class="text-stone-300">&bull;</span>
                                                <span class="text-[11px] font-semibold text-stone-600 bg-stone-100 px-2 py-0.5 rounded">Serving: {{ $item['serving'] }}</span>
                                            @endif
                                        </div>
                                    @endif

                                    @if (!empty($item['ingredients']))
                                        <p class="text-xs text-stone-500 leading-relaxed max-w-lg pt-0.5">
                                            <span class="font-semibold text-stone-700">Ingredients:</span> {{ $item['ingredients'] }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between sm:justify-start w-full sm:w-auto gap-4 sm:gap-6 pt-2 sm:pt-0 border-t sm:border-t-0 border-stone-200/60">
                                    <span class="text-xl font-extrabold text-stone-900 font-display">&#8369;{{ number_format($item['price']) }}</span>
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden bg-stone-100 flex-shrink-0">
                                        <img src="{{ asset('images/' . $item['image']) }}" alt="{{ $item['name'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div id="cat-drinks" class="space-y-8 reveal reveal-delay-1">
                    <div class="pb-4 border-b-2 border-stone-900 flex items-baseline justify-between">
                        <h3 class="text-2xl font-extrabold font-display uppercase tracking-wide text-stone-950">To Drink</h3>
                        <span class="text-xs font-bold text-stone-400 uppercase tracking-widest">Espresso, Lattes &amp; Shakes</span>
                    </div>

                    <div class="divide-y divide-stone-200">
                        @foreach (config('petras.menu')['Coffee & Drinks'] as $item)
                            <div class="py-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 group">
                                <div class="flex-1 space-y-2">
                                    <div class="flex items-baseline gap-3">
                                        <h4 class="text-xl font-bold font-display text-stone-900 group-hover:text-black transition">{{ $item['name'] }}</h4>
                                        @if (!empty($item['tag']))
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#dc692f] bg-[#dc692f]/10 px-2.5 py-0.5 rounded-full">
                                                {{ $item['tag'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-stone-600 text-sm leading-relaxed max-w-lg">{{ $item['desc'] }}</p>

                                    @if (!empty($item['calories']))
                                        <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-stone-500 font-medium pt-0.5">
                                            <span class="font-bold text-stone-900">{{ $item['calories'] }}</span>
                                            <span class="text-stone-300">&bull;</span>
                                            <span>{{ $item['protein'] }} Protein</span>
                                            <span class="text-stone-300">&bull;</span>
                                            <span>{{ $item['fats'] }} Fats</span>
                                            <span class="text-stone-300">&bull;</span>
                                            <span>{{ $item['carbs'] }} Carbs</span>
                                            @if (!empty($item['serving']))
                                                <span class="text-stone-300">&bull;</span>
                                                <span class="text-[11px] font-semibold text-stone-600 bg-stone-100 px-2 py-0.5 rounded">Serving: {{ $item['serving'] }}</span>
                                            @endif
                                        </div>
                                    @endif

                                    @if (!empty($item['ingredients']))
                                        <p class="text-xs text-stone-500 leading-relaxed max-w-lg pt-0.5">
                                            <span class="font-semibold text-stone-700">Ingredients:</span> {{ $item['ingredients'] }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between sm:justify-start w-full sm:w-auto gap-4 sm:gap-6 pt-2 sm:pt-0 border-t sm:border-t-0 border-stone-200/60">
                                    <span class="text-xl font-extrabold text-stone-900 font-display">&#8369;{{ number_format($item['price']) }}</span>
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden bg-stone-100 flex-shrink-0">
                                        <img src="{{ asset('images/' . $item['image']) }}" alt="{{ $item['name'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="events" class="py-24 sm:py-32 border-b border-stone-200 reveal">
    <div class="max-w-7xl mx-auto px-6 sm:px-10">
        <livewire:event-booking-form />
    </div>
</section>

<section id="visit" x-data="petrasLocationMap" class="py-24 sm:py-32">
    <div class="max-w-7xl mx-auto px-6 sm:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <div class="lg:col-span-5 space-y-8 reveal">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-stone-400 block mb-2">04 / Location &amp; Hours</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#1f1d1a] tracking-tight font-display leading-tight">
                        Visit Us
                    </h2>
                </div>

                <div class="space-y-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400 block">Address</span>
                    <p class="text-stone-900 text-lg font-semibold leading-snug">
                        {{ config('petras.address') }}
                    </p>
                    <p class="text-stone-500 text-xs">Norzagaray, Bulacan &middot; Overlooking Sierra Madre</p>
                </div>

                <div class="space-y-3 pt-6 border-t border-stone-200">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400 block">Operating Hours</span>
                    <div class="space-y-2">
                        @foreach (config('petras.hours') as [$days, $time])
                            <div class="flex items-baseline justify-between text-sm sm:text-base">
                                <span class="font-bold text-stone-900">{{ $days }}</span>
                                <span class="text-stone-600 font-medium">{{ $time }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-6 border-t border-stone-200 space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400 block">Contact &amp; Table Inquiries</span>
                    <div class="space-y-2">
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', config('petras.phone')) }}" class="group inline-flex items-center gap-3 text-lg font-bold text-black hover:text-[#dc692f] transition btn-tactile">
                            <div class="w-10 h-10 rounded-full bg-black/10 text-black group-hover:bg-[#dc692f]/10 group-hover:text-[#dc692f] flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <span>{{ config('petras.phone') }}</span>
                        </a>
                        <p class="text-stone-500 text-xs">Tap to call or message directly.</p>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <a href="{{ config('petras.social.Facebook') }}" target="_blank" rel="noopener" class="btn-tactile inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-full bg-[#1877F2]/10 hover:bg-[#1877F2]/20 text-[#1877F2] transition border border-[#1877F2]/20" aria-label="Facebook">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="{{ config('petras.social.Instagram') }}" target="_blank" rel="noopener" class="btn-tactile inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-700 transition border border-rose-200" aria-label="Instagram">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-5 reveal reveal-delay-1">
                <div class="flex flex-wrap items-center justify-between gap-3 text-xs font-bold text-stone-500 uppercase tracking-wider">
                    <span class="text-stone-800">Sitio Lingunan, Brgy. Partida, Norzagaray, Bulacan</span>
                    <div class="flex items-center gap-4">
                        <a :href="getMapsUrl('kotse')" target="_blank" rel="noopener" class="artisan-link-underline text-black font-bold group">
                            <span>Google Maps</span>
                            <span class="arrow-icon-x">&rarr;</span>
                        </a>
                        <span>&bull;</span>
                        <a href="https://waze.com/ul?ll={{ config('petras.coordinates.lat', 14.9150) }},{{ config('petras.coordinates.lng', 121.0550) }}&navigate=yes" target="_blank" rel="noopener" class="artisan-link-underline text-cyan-700 font-bold group">
                            <span>Waze</span>
                            <span class="arrow-icon-x">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="relative w-full h-[360px] sm:h-[400px] lg:h-[420px] rounded-2xl overflow-hidden bg-stone-200 border border-stone-300 shadow-sm z-0">
                    <div id="petras-interactive-map" class="w-full h-full"></div>
                </div>

                <div class="pt-5 border-t border-stone-200 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-[#dc692f] block">
                                Travel Time Estimator
                            </span>
                            <h3 class="text-xl sm:text-2xl font-extrabold font-display text-stone-900 leading-tight">
                                Travel Time to Petra's Kitchen
                            </h3>
                            <p class="text-stone-500 text-xs mt-0.5">
                                Estimated from: <strong class="text-stone-800">San Jose Del Monte, Bulacan</strong>
                            </p>
                        </div>

                        <div class="px-4 py-2 rounded-full bg-black text-white flex items-center gap-2 shadow-[inset_0_1px_0_rgba(255,255,255,0.25),0_4px_12px_rgba(0,0,0,0.4)] border border-stone-700/50">
                            <span class="text-[11px] font-semibold text-stone-300 uppercase tracking-wider">Distance:</span>
                            <span class="text-base font-extrabold font-display" x-text="distanceKm + ' km'"></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
                        <div class="card-tactile group p-3 sm:p-4 rounded-xl border border-stone-300/80 bg-[#f5f0e6]/70 hover:border-black hover:bg-[#f5f0e6] transition duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-600">Drive / Car</span>
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-black/10 text-black group-hover:bg-black group-hover:text-white flex items-center justify-center flex-shrink-0 transition-colors duration-300">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                                    </div>
                                </div>
                                <span class="text-base sm:text-2xl font-extrabold font-display text-stone-900 block truncate" x-text="carTime"></span>
                                <span class="text-[10px] sm:text-[11px] text-stone-500 block mt-0.5">Private / Grab</span>
                            </div>
                            <div class="pt-2.5 sm:pt-3 mt-2.5 sm:mt-3 border-t border-stone-200">
                                <a :href="getMapsUrl('kotse')" target="_blank" rel="noopener" class="group/link inline-flex items-center gap-1 sm:gap-1.5 text-xs font-bold text-black hover:text-[#dc692f] transition btn-tactile">
                                    <span>Google Maps</span>
                                    <span class="arrow-icon-x text-sm leading-none">&rarr;</span>
                                </a>
                            </div>
                        </div>

                        <div class="card-tactile group p-3 sm:p-4 rounded-xl border border-stone-300/80 bg-[#f5f0e6]/70 hover:border-[#dc692f] hover:bg-[#f5f0e6] transition duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-600">Motorcycle</span>
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#dc692f]/10 text-[#dc692f] group-hover:bg-[#dc692f] group-hover:text-white flex items-center justify-center flex-shrink-0 transition-colors duration-300">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                </div>
                                <span class="text-base sm:text-2xl font-extrabold font-display text-stone-900 block truncate" x-text="motorTime"></span>
                                <span class="text-[10px] sm:text-[11px] text-stone-500 block mt-0.5">Motorcycle / Ride</span>
                            </div>
                            <div class="pt-2.5 sm:pt-3 mt-2.5 sm:mt-3 border-t border-stone-200">
                                <a :href="getMapsUrl('motor')" target="_blank" rel="noopener" class="group/link inline-flex items-center gap-1 sm:gap-1.5 text-xs font-bold text-black hover:text-[#dc692f] transition btn-tactile">
                                    <span>Google Maps</span>
                                    <span class="arrow-icon-x text-sm leading-none">&rarr;</span>
                                </a>
                            </div>
                        </div>

                        <div class="card-tactile group p-3 sm:p-4 rounded-xl border border-stone-300/80 bg-[#f5f0e6]/70 hover:border-blue-600 hover:bg-[#f5f0e6] transition duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-600">Transit</span>
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-blue-100 text-blue-700 group-hover:bg-blue-600 group-hover:text-white flex items-center justify-center flex-shrink-0 transition-colors duration-300">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                    </div>
                                </div>
                                <span class="text-base sm:text-2xl font-extrabold font-display text-stone-900 block truncate" x-text="commuteTime"></span>
                                <span class="text-[10px] sm:text-[11px] text-stone-500 block mt-0.5">Bus / Jeep / Trike</span>
                            </div>
                            <div class="pt-2.5 sm:pt-3 mt-2.5 sm:mt-3 border-t border-stone-200">
                                <a :href="getMapsUrl('commute')" target="_blank" rel="noopener" class="group/link inline-flex items-center gap-1 sm:gap-1.5 text-xs font-bold text-black hover:text-[#dc692f] transition btn-tactile">
                                    <span>Transit Guide</span>
                                    <span class="arrow-icon-x text-sm leading-none">&rarr;</span>
                                </a>
                            </div>
                        </div>

                        <div class="card-tactile group p-3 sm:p-4 rounded-xl border border-stone-300/80 bg-[#f5f0e6]/70 hover:border-black hover:bg-[#f5f0e6] transition duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-600">Walking</span>
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-stone-200 text-stone-900 group-hover:bg-black group-hover:text-white flex items-center justify-center flex-shrink-0 transition-colors duration-300">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                    </div>
                                </div>
                                <span class="text-base sm:text-2xl font-extrabold font-display text-stone-900 block truncate" x-text="walkTime"></span>
                                <span class="text-[10px] sm:text-[11px] text-stone-500 block mt-0.5">Walking / Hiking</span>
                            </div>
                            <div class="pt-2.5 sm:pt-3 mt-2.5 sm:mt-3 border-t border-stone-200">
                                <a :href="getMapsUrl('walk')" target="_blank" rel="noopener" class="group/link inline-flex items-center gap-1 sm:gap-1.5 text-xs font-bold text-black hover:text-[#dc692f] transition btn-tactile">
                                    <span>Walk Route</span>
                                    <span class="arrow-icon-x text-sm leading-none">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('petrasLocationMap', () => ({
        cafeLat: {{ config('petras.coordinates.lat', 14.9150) }},
        cafeLng: {{ config('petras.coordinates.lng', 121.0550) }},
        map: null,
        cafeMarker: null,
        distanceKm: '18.4',
        carTime: '~32 mins',
        motorTime: '~25 mins',
        commuteTime: '~1 hr 15 mins',
        walkTime: '~4 hrs',

        init() {
            this.$nextTick(() => {
                this.initMap();
            });
        },

        initMap() {
            if (typeof L === 'undefined') {
                setTimeout(() => this.initMap(), 150);
                return;
            }

            this.map = L.map('petras-interactive-map', {
                scrollWheelZoom: false,
                zoomControl: true
            }).setView([this.cafeLat, this.cafeLng], 14);

            const streetTiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
            });

            const satelliteTiles = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: 'Tiles &copy; Esri &mdash; Sierra Madre Satellite'
            });

            streetTiles.addTo(this.map);

            L.control.layers({
                "Street Map": streetTiles,
                "Satellite View": satelliteTiles
            }, null, { position: 'topright' }).addTo(this.map);

            const cafeIcon = L.divIcon({
                className: 'cafe-custom-marker',
                html: `
                    <div class="flex items-center gap-2 px-3.5 py-2 rounded-full bg-black text-white shadow-xl border-2 border-stone-500 text-xs font-bold tracking-wide transform -translate-x-1/2 -translate-y-full whitespace-nowrap cursor-pointer">
                        <span class="w-2 h-2 rounded-full bg-[#dc692f]"></span>
                        <span>Petra's Kitchen &amp; Cafe</span>
                    </div>
                `,
                iconSize: [0, 0]
            });

            this.cafeMarker = L.marker([this.cafeLat, this.cafeLng], { icon: cafeIcon })
                .addTo(this.map)
                .bindPopup(`
                    <div class="p-1">
                        <h4 class="font-extrabold text-stone-900 text-sm font-display">Petra's Kitchen &amp; Cafe</h4>
                        <p class="text-xs text-stone-600 mt-1 leading-snug">Sitio Lingunan, Brgy. Partida, Norzagaray, Bulacan</p>
                        <p class="text-[11px] text-[#dc692f] font-bold mt-1.5">Overlooking Sierra Madre Range</p>
                    </div>
                `)
                .openPopup();
        },

        getMapsUrl(mode) {
            const m = mode === 'kotse' ? 'driving' 
                    : (mode === 'motor' ? 'two_wheeler' 
                    : (mode === 'commute' ? 'transit' : 'walking'));
            return `https://www.google.com/maps/dir/?api=1&destination=Petra%27s+Kitchen+and+Cafe+Norzagaray+Bulacan&travelmode=${m}`;
        }
    }));
});
</script>

@endsection
