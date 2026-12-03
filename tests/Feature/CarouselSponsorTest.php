<?php

use App\Models\CategorySponsor;
use App\Models\Sponsor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('the carousel displays active sponsors in order', function () {
    $category = CategorySponsor::create(['name' => 'Gold']);

    Sponsor::create(['company' => 'Second Sponsor', 'category_id' => $category->id, 'no_urut' => 2, 'is_active' => true]);
    Sponsor::create(['company' => 'First Sponsor', 'category_id' => $category->id, 'no_urut' => 1, 'is_active' => true]);
    Sponsor::create(['company' => 'Inactive Sponsor', 'category_id' => $category->id, 'no_urut' => 3, 'is_active' => false]);

    $carousel = Livewire::test('carousel-sponsor')
        ->assertSeeInOrder(['First Sponsor', 'Second Sponsor'])
        ->assertDontSee('Inactive Sponsor')
        ->assertSee('Gold');

    expect($carousel->get('sponsors')->every->relationLoaded('catSponsor'))->toBeTrue();
});

test('the carousel renders without sponsors', function () {
    Livewire::test('carousel-sponsor')
        ->assertSee('Previous sponsors')
        ->assertSee('Next sponsors');
});
