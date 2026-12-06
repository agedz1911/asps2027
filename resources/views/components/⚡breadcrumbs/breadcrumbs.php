<?php

use Livewire\Component;

new class extends Component
{
    public string $title;

    public ?string $category = null;

    /** @var array<int, array{label: string, url: string}> */
    public array $items = [];
};