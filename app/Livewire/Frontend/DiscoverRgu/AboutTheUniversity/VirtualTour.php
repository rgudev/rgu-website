<?php

declare(strict_types=1);

namespace App\Livewire\Frontend\DiscoverRgu\AboutTheUniversity;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('360° Virtual Tour : The Assam Royal Global University')]
class VirtualTour extends Component
{
    public string $tourUrl = 'https://tourmkr.com/F1frQvpkMz/';

    public function render(): View
    {
        return view('frontend.discover_rgu.about_the_university.360-tour')->layoutData([
            'metaDescription' => 'Take a 360° virtual tour of Royal Global University and experience our vibrant campus, modern infrastructure, and state-of-the-art facilities from the comfort of your home.',
            'metaKeywords' => '360° Virtual Tour, Royal Global University Campus Tour, RGU Guwahati',
        ]);
    }
}
