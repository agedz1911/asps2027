<?php

use App\Models\Sponsor;
use Livewire\Component;

new class extends Component
{
    public $sponsors = [];

    public function mount(): void
    {
        $this->sponsors = Sponsor::with('catSponsor')->where('is_active', true)->orderBy('no_urut', 'asc')->get();
    }
};
