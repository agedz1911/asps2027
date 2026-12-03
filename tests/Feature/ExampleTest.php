<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('the header switches logos when scrolled', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('assets/images/logo-light.png', false)
        ->assertSee('x-show="!scrolled"', false)
        ->assertSee('assets/images/logo-dark.png', false)
        ->assertSee('x-show="scrolled" style="display: none"', false);
});

test('the menu highlights the active route', function (string $activeRoute) {
    $response = $this->get(route($activeRoute))->assertOk();

    foreach (['homepage', 'faculties'] as $menuRoute) {
        $pattern = '/<a href="'.preg_quote(route($menuRoute), '/').'"[^>]*>/';
        expect(preg_match($pattern, $response->getContent(), $matches))->toBe(1);

        if ($menuRoute === $activeRoute) {
            expect($matches[0])->toContain('aria-current="page"', 'text-primary', 'after:w-full')
                ->not->toContain('after:w-0');
        } else {
            expect($matches[0])->toContain('after:w-0', 'hover:after:w-full')
                ->not->toContain('aria-current="page"', 'text-primary');
        }
    }
})->with(['homepage', 'faculties']);

test('the header overlays the page and provides a scroll to top button', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('fixed inset-x-0 top-0', false)
        ->assertSee('aria-label="Kembali ke atas"', false)
        ->assertSee('x-show="scrolled"', false)
        ->assertSee('window.scrollTo({ top: 0, behavior: \'smooth\' })', false);
});
