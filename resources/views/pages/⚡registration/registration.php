<?php

use App\Models\CategoryReg;
use App\Models\Registration;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Registration - ASMIUA 2027 x APSSM')]
class extends Component
{
    public $registrations=[];
    public $categories=[];

    public function mount()
    {
        $this->registrations = Registration::with('catReg')->where('is_active', true)->get();
        $this->categories = CategoryReg::all();
    }
};
