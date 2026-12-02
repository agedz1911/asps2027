<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('the header overlays the page and provides a scroll to top button', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('fixed inset-x-0 top-0', false)
        ->assertSee('aria-label="Kembali ke atas"', false)
        ->assertSee('x-show="scrolled"', false)
        ->assertSee('window.scrollTo({ top: 0, behavior: \'smooth\' })', false);
});
