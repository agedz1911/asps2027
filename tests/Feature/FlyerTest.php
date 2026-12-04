<?php

use App\Models\Flyer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('shows a message when no active flyers exist', function () {
    Flyer::create(['title' => 'Hidden', 'image' => 'hidden.png', 'is_active' => false, 'no_urut' => 1]);

    Livewire::test('flyer')->assertSee('No flyers available.')->assertDontSee('Hidden');
});

test('displays ordered active flyers and prepares safe modal descriptions', function () {
    Flyer::create(['title' => 'Second', 'image' => 'second.png', 'no_urut' => 2]);
    $first = Flyer::create([
        'title' => 'First "Flyer"',
        'image' => 'first.png',
        'description' => "**Details**\n\n<script>alert('unsafe')</script>\n\n[bad](javascript:alert(1))",
        'no_urut' => 1,
    ]);
    Flyer::create(['title' => 'Inactive', 'image' => 'inactive.png', 'is_active' => false, 'no_urut' => 0]);

    $component = Livewire::test('flyer')
        ->assertSeeInOrder(['First', 'Second'])
        ->assertDontSee('Inactive')
        ->assertSee('Read', false);

    $modalFlyers = $component->get('modalFlyers');

    expect($modalFlyers)->toHaveCount(1)
        ->and($modalFlyers[0]['id'])->toBe((string) $first->id)
        ->and($modalFlyers[0]['title'])->toBe('First "Flyer"')
        ->and($modalFlyers[0]['description'])->toContain('<strong>Details</strong>')
        ->not->toContain('<script', 'href="javascript:');
});
