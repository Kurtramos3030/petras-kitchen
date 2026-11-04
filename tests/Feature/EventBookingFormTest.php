<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;
use App\Models\EventBooking;

class EventBookingFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_component_mounts_with_default_event_design(): void
    {
        Livewire::test('event-booking-form')
            ->assertSet('selected_design', 'sunset-deck')
            ->assertSet('event_type', 'Sunset Deck & Golden Hour Gathering')
            ->assertSee('Host your gathering in Norzagaray')
            ->assertSee('Sunset Deck &amp; Golden Hour Gathering', false)
            ->assertSee('Rustic Garden &amp; Bohemian Chic', false)
            ->assertSee('Intimate Minimalist Candlelight Dining', false)
            ->assertSee('Exclusive Cafe Buyout &amp; Barista Espresso Bar', false);
    }

    public function test_can_switch_event_design_interactively(): void
    {
        Livewire::test('event-booking-form')
            ->call('selectDesign', 'boho-garden')
            ->assertSet('selected_design', 'boho-garden')
            ->assertSet('event_type', 'Rustic Garden & Bohemian Chic')
            ->assertSet('guests', 30)
            ->call('selectDesign', 'candlelight')
            ->assertSet('selected_design', 'candlelight')
            ->assertSet('event_type', 'Intimate Minimalist Candlelight Dining')
            ->assertSet('guests', 15)
            ->call('selectDesign', 'cafe-buyout')
            ->assertSet('selected_design', 'cafe-buyout')
            ->assertSet('event_type', 'Exclusive Cafe Buyout & Barista Espresso Bar')
            ->assertSet('guests', 50);
    }

    public function test_can_submit_inquiry_with_selected_design(): void
    {
        Livewire::test('event-booking-form')
            ->call('selectDesign', 'sunset-deck')
            ->set('name', 'Juan Dela Cruz')
            ->set('phone', '09171234567')
            ->set('event_date', '2026-12-25')
            ->set('guests', 25)
            ->set('notes', 'Looking for a sunset cocktail setup')
            ->call('submit')
            ->assertSet('submitted', true)
            ->assertSee('Thank You for Your Inquiry');

        $this->assertDatabaseHas('event_bookings', [
            'name'       => 'Juan Dela Cruz',
            'phone'      => '09171234567',
            'event_type' => 'Sunset Deck & Golden Hour Gathering',
            'guests'     => 25,
        ]);
    }
}
