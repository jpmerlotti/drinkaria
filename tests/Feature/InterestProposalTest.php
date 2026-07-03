<?php

use Livewire\Livewire;
use App\Models\InterestProposal;
use Illuminate\Foundation\Testing\RefreshDatabase;

it('renders the landing page successfully', function () {
    $response = $this->get('/');

    $response->assertSuccessful();
    $response->assertSee('DRINK');
    $response->assertSee('ARIA');
});

it('can submit waitlist interest proposal', function () {
    Livewire::test('pages::event-landing')
        ->set('name', 'John Doe')
        ->set('email', 'john@example.com')
        ->set('phone', '123456789')
        ->set('activeTab', 'waitlist')
        ->call('submitProposal')
        ->assertHasNoErrors()
        ->assertSet('submitted', true);

    $this->assertDatabaseHas('interest_proposals', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '123456789',
        'is_event_request' => false,
    ]);
});

it('can submit date pool interest proposal with hosting', function () {
    Livewire::test('pages::event-landing')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('phone', '987654321')
        ->set('activeTab', 'date_pool')
        ->set('selectedDates', ['2026-06-05', '2026-06-06'])
        ->set('offersHosting', true)
        ->set('hostingAddress', '123 Premium St')
        ->set('hostingCapacity', 20)
        ->call('submitProposal')
        ->assertHasNoErrors()
        ->assertSet('submitted', true);

    $proposal = InterestProposal::where('email', 'jane@example.com')->first();
    expect($proposal)->not->toBeNull();
    expect($proposal->voted_dates)->toEqual(['2026-06-05', '2026-06-06']);
    expect($proposal->offers_hosting)->toBeTrue();
    expect($proposal->hosting_address)->toBe('123 Premium St');
    expect($proposal->hosting_capacity)->toBe(20);
});

it('can submit private event request proposal', function () {
    Livewire::test('pages::event-landing')
        ->set('name', 'Bob Smith')
        ->set('email', 'bob@example.com')
        ->set('phone', '55551234')
        ->set('activeTab', 'request')
        ->set('requestedDate', '2026-07-10')
        ->set('requestedDetails', 'A sophisticated birthday party with 30 guests.')
        ->call('submitProposal')
        ->assertHasNoErrors()
        ->assertSet('submitted', true);

    $this->assertDatabaseHas('interest_proposals', [
        'name' => 'Bob Smith',
        'email' => 'bob@example.com',
        'phone' => '55551234',
        'is_event_request' => true,
        'requested_event_date' => '2026-07-10',
        'requested_event_details' => 'A sophisticated birthday party with 30 guests.',
    ]);
});
