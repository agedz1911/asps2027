<?php

use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('displays each venue picture once using the stored image path', function () {
    $venue = Venue::create(['name' => 'Venue']);
    $venue->pictures()->createMany([
        ['title' => 'Main picture', 'image' => 'Venues/main.jpg'],
        ['title' => 'Second picture', 'image' => 'Venues/second.jpg'],
        ['title' => 'Third picture', 'image' => 'Venues/third.jpg'],
    ]);

    $html = Livewire::test('pages::venue')->html();

    foreach (['main.jpg', 'second.jpg', 'third.jpg'] as $image) {
        expect(substr_count($html, 'storage/Venues/'.$image))->toBe(1);
    }

    expect($html)->toContain('Main picture', 'Second picture', 'Third picture')
        ->not->toContain('photo-1596402184320-417e7178b2cd', 'photo-1566073771259-6a8506099945');
});

test('renders a venue without pictures', function () {
    Venue::create(['name' => 'Venue without pictures']);

    Livewire::test('pages::venue')
        ->assertSee('Venue without pictures');
});

test('displays a message when no venue exists', function () {
    Livewire::test('pages::venue')
        ->assertOk()
        ->assertSee('Venue information is not available yet.')
        ->assertDontSee('The Perfect Place with Everything You Need to Relax');
});
