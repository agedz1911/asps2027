<?php

use App\Models\Topic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('topics are displayed only under their category', function () {
    Topic::create(['category' => 'First category', 'name' => 'First topic', 'no_urut' => 1]);
    Topic::create(['category' => 'Second category', 'name' => 'Second topic', 'no_urut' => 2]);

    $html = Livewire::test('pages::topics')->html();

    expect(substr_count($html, 'First topic'))->toBe(1)
        ->and(substr_count($html, 'Second topic'))->toBe(1)
        ->and(strpos($html, 'First category'))->toBeLessThan(strpos($html, 'First topic'))
        ->and(strpos($html, 'First topic'))->toBeLessThan(strpos($html, 'Second category'))
        ->and(strpos($html, 'Second category'))->toBeLessThan(strpos($html, 'Second topic'));
});
