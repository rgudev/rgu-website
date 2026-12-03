<?php

declare(strict_types=1);

namespace App\Livewire\Frontend\DiscoverRgu\LeadershipGovernance;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Chief Vigilance Officer (CVO) : The Assam Royal Global University')]
class ChiefVigilanceOfficer extends Component
{
    public function render(): View
    {
        return view('frontend.discover_rgu.leadership_governance.chief-vigilance-officer', [
            'officer' => [
                'name' => 'Prof. Diganta Munshi',
                'designation' => 'Professor and Registrar, Administration',
                'image' => '/new-web/assets/img/discover-rgu-cvo/Dr-Diganta-Munshi.png',
                'email' => 'registrar@rgu.ac',
                'phone' => '8158827035',
            ],
        ])->layoutData([
            'metaDescription' => 'Office of the Chief Vigilance Officer (CVO) at The Assam Royal Global University — promoting transparency, accountability, and integrity across all university functions.',
            'metaKeywords' => 'Chief Vigilance Officer, CVO, Royal Global University',
        ]);
    }
}
