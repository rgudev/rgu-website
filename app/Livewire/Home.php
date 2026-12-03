<?php

declare(strict_types=1);

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('The Assam Royal Global University | Best University in Assam, India')]
class Home extends Component
{
    public function render(): View
    {
        return view('livewire.home')->layoutData([
            'metaDescription' => 'Discover Royal Global University, the best private university in Assam offering world-class education, top-ranked faculty, modern infrastructure & 50+ UG & PG programs.',
            'metaKeywords' => 'Best University in Assam',
        ]);
    }
}
