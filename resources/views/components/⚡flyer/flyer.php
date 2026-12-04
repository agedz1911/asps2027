<?php

use App\Models\Flyer;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Livewire\Component;

new class extends Component
{
    public Collection $flyers;

    public array $modalFlyers = [];

    public function mount(): void
    {
        $this->flyers = Flyer::query()->where('is_active', true)->orderBy('no_urut')->get();

        $this->modalFlyers = $this->flyers
            ->filter(fn (Flyer $flyer): bool => filled($flyer->description))
            ->map(fn (Flyer $flyer): array => [
                'id' => (string) $flyer->id,
                'title' => $flyer->title,
                'description' => Str::markdown($flyer->description, [
                    'html_input' => 'strip',
                    'allow_unsafe_links' => false,
                ]),
            ])
            ->values()
            ->all();
    }
};