<?php

use Livewire\Livewire;

test('breadcrumbs render the supplied title, category and parent links', function () {
    $component = Livewire::test('breadcrumbs', [
        'title' => 'Schedule & Events',
        'category' => 'Scientific Program',
        'items' => [
            ['label' => 'Faculties', 'url' => route('faculties')],
            ['label' => 'Program', 'url' => '/program'],
        ],
    ]);

    $component->assertSeeInOrder(['Home', 'Faculties', 'Program', 'Schedule & Events'])
        ->assertSee('Scientific Program')
        ->assertSee('href="'.route('homepage').'"', false)
        ->assertSee('href="'.route('faculties').'"', false)
        ->assertSee('href="/program"', false)
        ->assertSee('aria-label="Breadcrumb"', false)
        ->assertSee('aria-current="page"', false)
        ->assertSee('Schedule &amp; Events', false);
});

test('breadcrumbs support a title without a category or parent links', function () {
    Livewire::test('breadcrumbs', ['title' => 'Registration'])
        ->assertSeeInOrder(['Home', 'Registration'])
        ->assertDontSee('Congress Information')
        ->assertDontSee('Faculties');
});

test('the faculties page supplies its breadcrumb details', function () {
    $this->get(route('faculties'))
        ->assertOk()
        ->assertSee('Congress Information')
        ->assertSee('Faculties')
        ->assertSee('aria-label="Breadcrumb"', false);
});
