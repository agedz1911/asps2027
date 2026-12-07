<?php

use App\Models\GuidelineAbstract;
use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Abstract Submission - ASMIUA 2027 x APSSM')]
class extends Component
{
    public function render()
    {
        $guidelineAbstracts = GuidelineAbstract::where('category_id', 1)->orderBy('no_urut', 'asc')->get();
        $faqs = GuidelineAbstract::where('category_id', 2)->orderBy('no_urut', 'asc')->get();
        return view('pages.⚡submission-abstract.submission-abstract', [
            'guidelineAbstracts' => $guidelineAbstracts,
            'faqs' => $faqs,
        ]);
    }
};
