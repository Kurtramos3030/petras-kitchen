<?php

use Livewire\Component;
use App\Models\EventBooking;

new class extends Component
{
    public string $name = '';
    public string $phone = '';
    public string $email = '';
    public string $event_date = '';
    public string $event_time = 'Evening (5:30 PM - 9:30 PM)';
    public int $guests = 20;
    public string $event_type = 'Sunset Deck & Golden Hour Gathering';
    public string $selected_design = 'sunset-deck';
    public string $notes = '';

    public bool $submitted = false;

    protected array $rules = [
        'name'            => 'required|string|min:2|max:100',
        'phone'           => 'required|string|min:7|max:30',
        'email'           => 'nullable|email|max:100',
        'event_date'      => 'required|date',
        'event_time'      => 'nullable|string',
        'guests'          => 'required|integer|min:1|max:200',
        'event_type'      => 'required|string',
        'selected_design' => 'nullable|string',
        'notes'           => 'nullable|string|max:1000',
    ];

    protected array $messages = [
        'name.required'       => 'Please enter your full name.',
        'phone.required'      => 'Please enter your contact number.',
        'event_date.required' => 'Please select an event date.',
        'guests.required'     => 'Please specify the estimated number of guests.',
    ];

    public function mount()
    {
        $designs = config('petras.event_designs', []);
        if (!empty($designs)) {
            $this->selected_design = $designs[0]['id'];
            $this->event_type = $designs[0]['name'];
            $this->guests = 20;
        }
    }

    public function selectDesign(string $designId)
    {
        $this->selected_design = $designId;
        $designs = config('petras.event_designs', []);
        foreach ($designs as $design) {
            if ($design['id'] === $designId) {
                $this->event_type = $design['name'];
                if ($designId === 'candlelight') {
                    $this->guests = 15;
                } elseif ($designId === 'cafe-buyout') {
                    $this->guests = 50;
                } elseif ($designId === 'boho-garden') {
                    $this->guests = 30;
                } else {
                    $this->guests = 20;
                }
                break;
            }
        }
    }

    public function updatedEventType($value)
    {
        $designs = config('petras.event_designs', []);
        foreach ($designs as $design) {
            if ($design['name'] === $value) {
                $this->selected_design = $design['id'];
                return;
            }
        }
        $this->selected_design = '';
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function submit()
    {
        $validated = $this->validate();

        $selectedDesignName = '';
        $selectedDesignPrice = null;
        if (!empty($this->selected_design)) {
            $matched = collect(config('petras.event_designs', []))->firstWhere('id', $this->selected_design);
            if ($matched) {
                $selectedDesignName = $matched['name'];
                $selectedDesignPrice = $matched['price'];
            }
        }

        $formattedNotes = '';
        if ($selectedDesignName) {
            $formattedNotes .= "Selected Theme: {$selectedDesignName}";
            if ($selectedDesignPrice) {
                $formattedNotes .= " (₱" . number_format($selectedDesignPrice) . ")";
            }
            $formattedNotes .= "\n";
        }
        if (!empty($this->notes)) {
            $formattedNotes .= "Special Requests: {$this->notes}";
        }

        EventBooking::create([
            'name'       => $validated['name'],
            'phone'      => $validated['phone'],
            'email'      => $validated['email'] ?? null,
            'event_date' => $validated['event_date'],
            'event_time' => $validated['event_time'] ?? null,
            'guests'     => $validated['guests'],
            'event_type' => $validated['event_type'],
            'notes'      => $formattedNotes ?: null,
        ]);

        $this->reset(['name', 'phone', 'email', 'notes']);
        $this->submitted = true;
    }

    public function newInquiry()
    {
        $this->submitted = false;
    }
};
?>

<div class="w-full space-y-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
        <div class="lg:col-span-5 space-y-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-stone-400 block mb-2">03 / Private Events &amp; Celebrations</span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#1f1d1a] tracking-tight font-display leading-tight">
                    Host your gathering in Norzagaray
                </h2>
            </div>

            <p class="text-stone-600 text-base sm:text-lg leading-relaxed">
                From intimate family dinners and weddings to full private cafe buyouts &mdash; select a curated setup below to preview packages, inclusions, and rates:
            </p>

            <div class="divide-y divide-stone-200 border-y border-stone-200">
                @foreach (config('petras.event_designs', []) as $index => $design)
                    @php
                        $isActive = ($selected_design === $design['id']);
                    @endphp
                    <button 
                        wire:key="theme-btn-{{ $design['id'] }}"
                        wire:click="selectDesign('{{ $design['id'] }}')" 
                        type="button"
                        class="theme-selector-btn btn-tactile w-full text-left py-3.5 sm:py-5 px-3 sm:px-3.5 transition-all duration-200 flex items-center justify-between gap-3 sm:gap-4 cursor-pointer {{ $isActive ? 'bg-black/10 border-l-4 border-black pl-4 sm:pl-5 shadow-sm text-black rounded-r-xl' : 'hover:bg-stone-100/70 hover:translate-x-1 border-l-4 border-transparent text-stone-600 hover:text-stone-900' }} group"
                    >
                        <div class="space-y-1 min-w-0 flex-1">
                            <div class="flex items-center gap-2 sm:gap-3">
                                <span class="text-xs font-mono font-bold transition-colors {{ $isActive ? 'text-black' : 'text-stone-400 group-hover:text-stone-700' }}">0{{ $index + 1 }}</span>
                                <h3 class="text-sm sm:text-lg font-bold font-display leading-snug break-words transition-colors {{ $isActive ? 'text-black' : 'text-stone-800 group-hover:text-stone-950' }}">
                                    {{ $design['name'] }}
                                </h3>
                            </div>
                            <div class="flex flex-wrap items-center gap-x-2 text-xs text-stone-500 pl-5 sm:pl-7">
                                <span>{{ $design['tag'] }}</span>
                                <span>&bull;</span>
                                <span>{{ $design['capacity'] }}</span>
                                <span>&bull;</span>
                                <span class="font-extrabold text-stone-950 font-display text-sm">&#8369;{{ number_format($design['price']) }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 flex-shrink-0 self-start sm:self-center pt-0.5 sm:pt-0">
                            @if ($isActive)
                                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-white bg-black px-2.5 sm:px-3 py-1 rounded-full flex items-center gap-1.5 sm:gap-2 shadow-[0_0_12px_rgba(0,0,0,0.2)] border border-stone-800">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-stone-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                                    </span>
                                    <span>Active</span>
                                </span>
                            @else
                                <span class="text-xs font-semibold text-stone-400 group-hover:text-black transition flex items-center gap-1">
                                    <span>View</span>
                                    <span class="arrow-icon-x text-sm leading-none">&rarr;</span>
                                </span>
                            @endif
                        </div>
                    </button>
                @endforeach
            </div>

            <div class="pt-2 flex flex-wrap items-center gap-4 text-xs font-bold uppercase tracking-wider text-stone-500">
                <span>Need a custom arrangement?</span>
                <a href="tel:{{ preg_replace('/[^0-9]/', '', config('petras.phone')) }}" class="text-black hover:text-[#dc692f] transition inline-flex items-center gap-1">
                    <span>Call: {{ config('petras.phone') }}</span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-7 space-y-6">
            @php
                $activeDesign = collect(config('petras.event_designs', []))->firstWhere('id', $selected_design) ?? config('petras.event_designs')[0];
            @endphp

            <div class="relative w-full aspect-[16/10] sm:aspect-[16/9] rounded-2xl overflow-hidden bg-stone-200 border border-stone-300 shadow-sm group">
                <img 
                    wire:key="theme-photo-{{ $activeDesign['id'] }}"
                    src="{{ asset('images/' . $activeDesign['image']) }}" 
                    alt="{{ $activeDesign['name'] }}" 
                    loading="lazy" 
                    class="w-full h-full object-cover transition duration-500 ease-out group-hover:scale-105"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>

                <div class="absolute top-3 left-3 right-3 sm:top-4 sm:left-4 sm:right-4 flex flex-wrap items-center justify-between gap-1.5 sm:gap-2">
                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white/95 text-stone-900 backdrop-blur-sm shadow-sm">
                        {{ $activeDesign['tag'] }}
                    </span>
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <span class="text-[11px] sm:text-xs font-black uppercase tracking-wider px-2.5 sm:px-3.5 py-0.5 sm:py-1 rounded-full bg-black text-white shadow-md border border-stone-700">
                            &#8369;{{ number_format($activeDesign['price']) }}
                        </span>
                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-[#1f1d1a]/85 text-white backdrop-blur-sm shadow-sm">
                            {{ $activeDesign['capacity'] }}
                        </span>
                    </div>
                </div>

                <div class="absolute bottom-3 left-3 right-3 sm:bottom-4 sm:left-4 sm:right-4 text-white">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-stone-300 block mb-0.5 sm:mb-1">
                        Currently Selected Theme
                    </span>
                    <h3 class="text-lg sm:text-2xl font-extrabold font-display leading-tight">
                        {{ $activeDesign['name'] }}
                    </h3>
                </div>
            </div>

            <div class="space-y-4 pt-2">
                <div class="flex flex-wrap items-baseline gap-3">
                    <span class="text-2xl sm:text-3xl font-black font-display text-stone-900">&#8369;{{ number_format($activeDesign['price']) }}</span>
                    <span class="text-xs text-stone-500 font-semibold">{{ $activeDesign['price_note'] ?? 'Starting package rate' }}</span>
                </div>

                <p class="text-stone-700 text-sm sm:text-base leading-relaxed">
                    {{ $activeDesign['desc'] }}
                </p>

                <div class="flex flex-wrap gap-2 pt-1">
                    @foreach ($activeDesign['inclusions'] as $inc)
                        <span class="inline-flex items-center gap-1.5 text-xs text-stone-700 bg-stone-100 px-3 py-1.5 rounded-full border border-stone-200">
                            <span class="text-[#dc692f] font-bold">&mdash;</span>
                            <span>{{ $inc }}</span>
                        </span>
                    @endforeach
                </div>

                <div class="pt-2">
                    <a href="#reservation-inquiry-form" class="artisan-link-underline text-xs font-bold uppercase tracking-wider text-black hover:text-[#dc692f] group">
                        <span>Reserve this setup in the inquiry form below</span>
                        <span class="arrow-y-bounce inline-block text-sm leading-none">&darr;</span>
                    </a>
                </div>
            </div>

        </div>

    </div>

    <div id="reservation-inquiry-form" class="pt-16 border-t border-stone-200">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-start">
            
            <div class="lg:col-span-5 space-y-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-stone-400 block mb-2">Reservation &amp; Event Inquiry</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-[#1f1d1a] tracking-tight font-display leading-tight">
                        Gathering Details
                    </h3>
                </div>

                @php
                    $appliedDesign = collect(config('petras.event_designs', []))->firstWhere('id', $selected_design);
                @endphp
                @if ($appliedDesign)
                    <div class="p-4 rounded-xl bg-black/5 border border-stone-300 flex items-center gap-4">
                        <div class="w-14 h-14 rounded-lg overflow-hidden flex-shrink-0 bg-stone-200">
                            <img src="{{ asset('images/' . $appliedDesign['image']) }}" alt="{{ $appliedDesign['name'] }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-black block">Applied Setup:</span>
                            <div class="font-bold text-stone-900 text-sm font-display truncate">{{ $appliedDesign['name'] }}</div>
                            <div class="flex items-center gap-2 text-xs text-stone-600 mt-0.5">
                                <span class="font-black text-stone-950 font-display text-sm">&#8369;{{ number_format($appliedDesign['price']) }}</span>
                                <span>&bull;</span>
                                <span>{{ $appliedDesign['capacity'] }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="space-y-3.5 pt-2 text-sm text-stone-700">
                    <div class="flex items-start gap-3">
                        <span class="text-[#dc692f] font-bold">&mdash;</span>
                        <span>Customized family-style dining platters &amp; dessert tables</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-[#dc692f] font-bold">&mdash;</span>
                        <span>Dedicated barista coffee bar service (Spanish Lattes, Brewed)</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-[#dc692f] font-bold">&mdash;</span>
                        <span>Scenic overlooking Sierra Madre backdrop for photos</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-stone-200 space-y-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-stone-400 block">Need immediate confirmation?</span>
                    <div class="flex flex-wrap gap-4">
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', config('petras.phone')) }}" class="inline-flex items-center gap-2 text-sm font-bold text-black hover:text-[#dc692f] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>Call: {{ config('petras.phone') }}</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 pt-2">
                @if ($submitted)
                    <div class="py-12 px-8 rounded-2xl bg-black/5 border border-stone-300 text-stone-900">
                        <span class="text-xs font-bold text-[#dc692f] uppercase tracking-widest block mb-2">Inquiry Confirmed</span>
                        <h4 class="text-3xl font-bold font-display text-black mb-3">Thank You for Your Inquiry</h4>
                        <p class="text-stone-600 leading-relaxed max-w-lg mb-6">
                            We have received your reservation request for <strong>{{ $event_type }}</strong>. Our team will get in touch with you within 24 hours to coordinate venue arrangements and menu options.
                        </p>
                        <button 
                            wire:click="newInquiry" 
                            type="button" 
                            class="btn-artisan-primary px-7 py-3.5 rounded-full text-white text-xs font-bold uppercase tracking-wider gap-2 group"
                        >
                            <span>Submit Another Inquiry</span>
                            <span class="arrow-icon-x text-sm leading-none">&rarr;</span>
                        </button>
                    </div>
                @else
                    <form wire:submit.prevent="submit" class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">Full Name *</label>
                                <input 
                                    wire:model.blur="name" 
                                    type="text" 
                                    placeholder="Maria Santos"
                                    class="w-full py-3.5 px-4 bg-transparent border-b-2 border-stone-300 focus:border-black text-stone-900 placeholder:text-stone-400 focus:outline-none transition text-base"
                                >
                                @error('name') <span class="text-xs text-rose-600 font-semibold block">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">Contact Number *</label>
                                <input 
                                    wire:model.blur="phone" 
                                    type="tel" 
                                    placeholder="0929 703 7066"
                                    class="w-full py-3.5 px-4 bg-transparent border-b-2 border-stone-300 focus:border-black text-stone-900 placeholder:text-stone-400 focus:outline-none transition text-base"
                                >
                                @error('phone') <span class="text-xs text-rose-600 font-semibold block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">Event Date *</label>
                                <input 
                                    wire:model.blur="event_date" 
                                    type="date" 
                                    min="{{ date('Y-m-d') }}"
                                    class="w-full py-3.5 px-4 bg-transparent border-b-2 border-stone-300 focus:border-black text-stone-900 focus:outline-none transition text-base"
                                >
                                @error('event_date') <span class="text-xs text-rose-600 font-semibold block">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">Estimated Guests (Pax) *</label>
                                <input 
                                    wire:model.blur="guests" 
                                    type="number" 
                                    min="1" 
                                    max="200"
                                    class="w-full py-3.5 px-4 bg-transparent border-b-2 border-stone-300 focus:border-black text-stone-900 focus:outline-none transition text-base"
                                >
                                @error('guests') <span class="text-xs text-rose-600 font-semibold block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">Selected Setup / Occasion *</label>
                                <select 
                                    wire:model.live="event_type" 
                                    class="w-full py-3.5 px-4 bg-transparent border-b-2 border-stone-300 focus:border-black text-stone-900 focus:outline-none transition text-base cursor-pointer"
                                >
                                    <optgroup label="Curated Aesthetic Setups">
                                        @foreach (config('petras.event_designs', []) as $d)
                                            <option value="{{ $d['name'] }}">
                                                {{ $d['name'] }} &mdash; &#8369;{{ number_format($d['price']) }} ({{ $d['capacity'] }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Other Occasions">
                                        <option value="Birthday Celebration">Birthday Celebration</option>
                                        <option value="Family Gathering">Family Gathering / Reunion</option>
                                        <option value="Meeting / Workshop">Meeting / Workshop</option>
                                        <option value="Intimate Reception">Intimate Reception / Dinner</option>
                                        <option value="Exclusive Cafe Rental">Exclusive Cafe Rental</option>
                                        <option value="Other Occasion">Other Occasion</option>
                                    </optgroup>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">Preferred Time Slot</label>
                                <select 
                                    wire:model="event_time" 
                                    class="w-full py-3.5 px-4 bg-transparent border-b-2 border-stone-300 focus:border-black text-stone-900 focus:outline-none transition text-base cursor-pointer"
                                >
                                    <option value="Morning (8:00 AM - 12:00 PM)">Morning (8:00 AM - 12:00 PM)</option>
                                    <option value="Afternoon (1:00 PM - 5:00 PM)">Afternoon (1:00 PM - 5:00 PM)</option>
                                    <option value="Evening (5:30 PM - 9:30 PM)">Evening (5:30 PM - 9:30 PM)</option>
                                    <option value="All-Day Rental">All-Day Buyout</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">Message or Special Requests</label>
                            <textarea 
                                wire:model="notes" 
                                rows="3" 
                                placeholder="Tell us about your celebration, menu preferences, dietary needs, or questions..."
                                class="w-full py-3.5 px-4 bg-transparent border-b-2 border-stone-300 focus:border-black text-stone-900 placeholder:text-stone-400 focus:outline-none transition text-base resize-none"
                            ></textarea>
                        </div>

                        <div class="pt-4 flex flex-col sm:flex-row sm:items-center gap-4">
                            <button 
                                type="submit" 
                                class="btn-artisan-primary w-full sm:w-auto px-10 py-4 rounded-full text-white font-bold text-sm uppercase tracking-wider flex items-center justify-center gap-3 cursor-pointer disabled:opacity-70 group"
                                wire:loading.attr="disabled"
                            >
                                <span wire:loading.remove wire:target="submit" class="flex items-center gap-2.5">
                                    <span>Send Reservation Inquiry</span>
                                    <span class="arrow-icon-x text-base leading-none">&rarr;</span>
                                </span>
                                <span wire:loading wire:target="submit" class="flex items-center gap-2">
                                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    <span>Sending Inquiry...</span>
                                </span>
                            </button>
                            <span class="text-xs text-stone-400">No deposit required to inquire. Our team will contact you to confirm date availability.</span>
                        </div>
                    </form>
                @endif
            </div>

        </div>
    </div>

</div>
