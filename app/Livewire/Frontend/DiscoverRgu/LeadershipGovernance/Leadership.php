<?php

declare(strict_types=1);

namespace App\Livewire\Frontend\DiscoverRgu\LeadershipGovernance;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Leadership Team : The Assam Royal Global University')]
class Leadership extends Component
{
    public function render(): View
    {
        return view('frontend.discover_rgu.leadership_governance.leadership')->layoutData([
            'metaDescription' => 'Meet the visionary leadership team driving excellence at Royal Global University. Comprised of seasoned professionals and industry experts, our leadership team is dedicated to fostering innovation, academic excellence, and holistic development.',
            'metaKeywords' => 'leadership team',
        ]);
    }
}
