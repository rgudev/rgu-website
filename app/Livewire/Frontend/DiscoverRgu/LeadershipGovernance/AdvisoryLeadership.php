<?php

declare(strict_types=1);

namespace App\Livewire\Frontend\DiscoverRgu\LeadershipGovernance;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Advisory Leadership : The Assam Royal Global University')]
class AdvisoryLeadership extends Component
{
    /**
     * @return array{
     *     topRow: list<array{name: string, designation: string, image: string, url: ?string}>,
     *     middleRow: list<array{name: string, designation: string, image: string, url: ?string}>,
     *     bottomRow: list<array{name: string, designation: string, image: string, url: ?string}>
     * }
     */
    private function advisors(): array
    {
        return [
            'topRow' => [
                [
                    'name' => 'Sri Ranjit Barthakur',
                    'designation' => 'Founding Trustee, Balipara Foundation, and Chairperson | Advisor, Governing Body.',
                    'image' => 'https://media.rgu.ac/advisor-leadership/Sri-Ranjit-Barthakur.png',
                    'url' => '/advisor-sri-ranjit-barthakur',
                ],
                [
                    'name' => 'Prof. (Dr.) Dhruba Jyoti Borah',
                    'designation' => 'Chief Advisor to the Chancellor and Author-in-residence.',
                    'image' => '/mobile-assets/updated-faculty-img/chief-advisor-pic.png',
                    'url' => '/advisory-prof-dr-dhruba-jyoti-borah',
                ],
            ],
            'middleRow' => [
                [
                    'name' => 'Prof. Prabuddha Ganguli',
                    'designation' => 'Global Voice in IPR | National Champion of Innovation, Emeritus Professor and Adviser, Royal School of Law and Administration',
                    'image' => 'https://media.rgu.ac/advisor-leadership/Professor-Dr-Prabuddha-Ganguli.png',
                    'url' => '/advisor-prof-prabuddha-ganguli',
                ],
                [
                    'name' => 'Sri Ravi Kant',
                    'designation' => 'Former Managing Director and Vice Chairman of Tata Motors | Strategic Leader | Nation Builder | Member of Advisory Board, The Assam Royal Global University',
                    'image' => 'https://media.rgu.ac/advisor-leadership/Sri-Ravi-Kant.png',
                    'url' => '/advisor-sri-ravi-kant',
                ],
                [
                    'name' => 'Sri Subramanian Ramadorai',
                    'designation' => 'Former CEO & MD of Tata Consultancy Services and Former Chairperson of NSDC and NSDA | Member of Governing Body, The Assam Royal Global University',
                    'image' => 'https://media.rgu.ac/advisor-leadership/sri-subramanian-ramadorai.jpg',
                    'url' => null,
                ],
            ],
            'bottomRow' => [
                [
                    'name' => 'Prof. (Dr.) Amarjyoti Choudhury',
                    'designation' => 'Professor Emeritus & Chair Professor, Dr. Bhupen Hazarika Centre for Creativity, The Assam Royal Global University',
                    'image' => 'https://media.rgu.ac/advisor-leadership/Amarjyoti.jpeg',
                    'url' => '/advisor-dr-amarjyoti-choudhury',
                ],
                [
                    'name' => 'Prof. Prasanta Jyoti Baruah',
                    'designation' => 'Distinguished Professor, Royal School of Communication and Media (RSCOM)',
                    'image' => 'https://media.rgu.ac/advisor-leadership/Prasanta.jpeg',
                    'url' => '/faculty-prasanta-jyoti-baruah',
                ],
            ],
        ];
    }

    public function render(): View
    {
        return view('frontend.discover_rgu.leadership_governance.advisory-leadership', [
            'advisors' => $this->advisors(),
        ])->layoutData([
            'metaDescription' => 'Meet the distinguished Advisory Leadership guiding strategic vision, academic excellence, and global innovation at The Assam Royal Global University.',
            'metaKeywords' => 'Advisory Leadership, RGU Advisors, Royal Global University',
        ]);
    }
}
