<?php

declare(strict_types=1);

namespace App\Livewire\Frontend\DiscoverRgu\AboutTheUniversity;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Vision Mission : The Assam Royal Global University')]
class VisionMission extends Component
{
    public function render(): View
    {
        return view('frontend.discover_rgu.about_the_university.vision-mission')->layoutData([
            'metaDescription' => 'To achieve academic excellence through innovatively designed, research intensive, industry-oriented education',
            'metaKeywords' => 'Vision Mission',
        ]);
    }
}
