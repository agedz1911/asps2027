<?php

use App\Models\CategoryVisiting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('visiting items are displayed under their matching category section', function () {
    $firstCategory = CategoryVisiting::create(['title' => 'Nature']);
    $secondCategory = CategoryVisiting::create(['title' => 'Heritage']);

    $firstCategory->visitings()->create(['title' => 'Forest']);
    $secondCategory->visitings()->create(['title' => 'Palace']);

    $html = Livewire::test('pages::visiting')->html();
    $sectionFor = function (int $categoryId) use ($html): string {
        preg_match(
            '/<section id="visiting-category-'.$categoryId.'"[^>]*>(.*?)<\/section>/s',
            $html,
            $matches,
        );

        return $matches[1] ?? '';
    };

    expect($html)
        ->toContain('href="#visiting-category-'.$firstCategory->id.'"')
        ->toContain('href="#visiting-category-'.$secondCategory->id.'"')
        ->and($sectionFor($firstCategory->id))->toContain('Nature', 'Forest')
        ->not->toContain('Palace')
        ->and($sectionFor($secondCategory->id))->toContain('Heritage', 'Palace')
        ->not->toContain('Forest');
});
