<?php

use App\Models\CategorySponsor;
use App\Models\Sponsor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('pages render their content inside the shared fade up container', function (string $route, string $content) {
    $html = $this->get(route($route))->assertOk()->getContent();

    $document = new DOMDocument;
    $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    expect($xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' page-fade-up ')]//*[contains(text(), '$content')]")->length)->toBeGreaterThan(0);
})->with([
    ['homepage', '19th ASEAN Society'],
    ['venue', 'Venue'],
    ['sponsors', 'Sponsors'],
]);

test('displays active sponsors by category and order with progressively smaller cards', function () {
    $first = CategorySponsor::create(['name' => 'First tier', 'is_active' => true]);
    $second = CategorySponsor::create(['name' => 'Second tier', 'is_active' => true]);
    $third = CategorySponsor::create(['name' => 'Third tier', 'is_active' => true]);
    $fourth = CategorySponsor::create(['name' => 'Fourth tier', 'is_active' => true]);
    $inactive = CategorySponsor::create(['name' => 'Inactive tier', 'is_active' => false]);
    CategorySponsor::create(['name' => 'Empty tier', 'is_active' => true]);

    Sponsor::create(['company' => 'Second sponsor', 'category_id' => $first->id, 'no_urut' => 2, 'is_active' => true]);
    Sponsor::create(['company' => 'First sponsor', 'category_id' => $first->id, 'no_urut' => 1, 'is_active' => true, 'logo' => 'sponsor/first.png']);
    Sponsor::create(['company' => 'Inactive sponsor', 'category_id' => $first->id, 'no_urut' => 3, 'is_active' => false]);
    Sponsor::create(['company' => 'Second tier sponsor', 'category_id' => $second->id, 'no_urut' => 1, 'is_active' => true]);
    Sponsor::create(['company' => 'Third tier sponsor', 'category_id' => $third->id, 'no_urut' => 1, 'is_active' => true]);
    Sponsor::create(['company' => 'Fourth tier sponsor', 'category_id' => $fourth->id, 'no_urut' => 1, 'is_active' => true]);
    Sponsor::create(['company' => 'Hidden sponsor', 'category_id' => $inactive->id, 'no_urut' => 1, 'is_active' => true]);

    $page = Livewire::test('pages::sponsor')
        ->assertSeeInOrder(['First tier', 'First sponsor', 'Second sponsor', 'Second tier', 'Third tier', 'Fourth tier'])
        ->assertDontSee('Inactive tier')
        ->assertDontSee('Inactive sponsor')
        ->assertDontSee('Hidden sponsor')
        ->assertDontSee('Empty tier')
        ->assertSee('storage/sponsor/first.png');

    $html = $page->html();

    expect($html)->toMatch('/First tier.*?sm:w-96.*?Second tier.*?sm:w-72.*?Third tier.*?sm:w-60.*?Fourth tier.*?sm:w-48/s');
});

test('shows an empty state when there are no active sponsors', function () {
    $category = CategorySponsor::create(['name' => 'Empty tier', 'is_active' => true]);
    Sponsor::create(['company' => 'Inactive sponsor', 'category_id' => $category->id, 'no_urut' => 1, 'is_active' => false]);

    Livewire::test('pages::sponsor')
        ->assertSee('Sponsor information is not available yet.')
        ->assertDontSee('Empty tier');
});

test('animates sponsor cards with staggered delays and supports reduced motion', function () {
    $category = CategorySponsor::create(['name' => 'Partners', 'is_active' => true]);
    Sponsor::create(['company' => 'First sponsor', 'category_id' => $category->id, 'no_urut' => 1, 'is_active' => true]);
    Sponsor::create(['company' => 'Second sponsor', 'category_id' => $category->id, 'no_urut' => 2, 'is_active' => true]);

    $html = Livewire::test('pages::sponsor')->html();

    expect($html)->toMatch('/animate-fade-up motion-reduce:animate-none! motion-reduce:opacity-100"\\s+style="animation-delay: 0ms".*?First sponsor.*?animate-fade-up motion-reduce:animate-none! motion-reduce:opacity-100"\\s+style="animation-delay: 80ms".*?Second sponsor/s');
});

test('links only valid sponsor websites and escapes sponsor names', function () {
    $category = CategorySponsor::create(['name' => 'Partners', 'is_active' => true]);
    Sponsor::create(['company' => 'Valid sponsor', 'category_id' => $category->id, 'no_urut' => 1, 'is_active' => true, 'website' => 'https://example.com']);
    Sponsor::create(['company' => '<script>alert(1)</script>', 'category_id' => $category->id, 'no_urut' => 2, 'is_active' => true, 'website' => 'javascript:alert(1)']);

    $html = Livewire::test('pages::sponsor')->html();

    expect($html)->toContain('href="https://example.com"', 'rel="noopener noreferrer"', '&lt;script&gt;')
        ->not->toContain('href="javascript:', '<script>alert(1)</script>');
});
