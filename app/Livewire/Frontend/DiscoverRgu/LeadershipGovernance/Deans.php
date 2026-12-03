<?php

declare(strict_types=1);

namespace App\Livewire\Frontend\DiscoverRgu\LeadershipGovernance;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title("Deans' Corner : The Assam Royal Global University")]
class Deans extends Component
{
    /**
     * @return list<array{name: string, role: string, image: string, url: ?string}>
     */
    private function deansList(): array
    {
        return [
            [
                'name' => 'Prof. (Dr.) Nandana Dutta',
                'role' => 'Dean Academics, Professor of English & I/c Dean, Royal School of Law and Administration',
                'image' => '/mobile-assets/updated-faculty-img/Nandana.jpeg',
                'url' => '/Dr-Nandana-Dutta',
            ],
            [
                'name' => 'Prof. (Dr.) Hari Prasad Agarwal',
                'role' => 'Dean, Royal School of Architecture; Dean, Royal School of Design; Dean, Royal School of Fashion Design & Technology; Dean, Royal School of Fine Arts',
                'image' => '/mobile-assets/all-faculty/rsa/1.jpeg',
                'url' => '/faculty-hari-prasad-agarwal',
            ],
            [
                'name' => 'Prof. (Dr.) Aniruddha Chatterjee',
                'role' => 'Professor & Dean, RSAPS, The Assam Royal Global University',
                'image' => '/mobile-assets/updated-faculty-img/chatterjee.png',
                'url' => '/faculty-aniruddha-chatterjee',
            ],
            [
                'name' => 'Prof. George AP',
                'role' => 'Professor & Dean, Royal School of Commerce; Professor & Dean, Royal School of Business',
                'image' => '/mobile-assets/updated-faculty-img/Prof-George-AP-RSB.png',
                'url' => '/faculty-george-ap',
            ],
            [
                'name' => 'Prof. Shiela Bora',
                'role' => 'Professor & Dean, Royal School of Humanities and Social Sciences (RSHSS) & Royal School of Behavioural & Allied Sciences (RSBAS)',
                'image' => '/mobile-assets/updated-faculty-img/Shiela-Bora-RSHSS.png',
                'url' => '/faculty-shiela-bora',
            ],
            [
                'name' => 'Prof. Prasanta Jyoti Baruah',
                'role' => 'Distinguished Professor & Dean, RSCOM',
                'image' => 'https://media.rgu.ac/advisor-leadership/Prasanta.jpeg',
                'url' => '/faculty-prasanta-jyoti-baruah',
            ],
            [
                'name' => 'Prof. Anupam Chatterjee',
                'role' => 'Dean & Professor, Royal School of Bio-Sciences',
                'image' => '/mobile-assets/all-faculty/rsbsc/2.jpeg',
                'url' => '/faculty-anupam-chatterjee',
            ],
            [
                'name' => 'Prof. Debendra Kumar Nayak',
                'role' => 'Professor & Dean, Royal School of Environmental & Earth Sciences',
                'image' => '/mobile-assets/updated-faculty-img/Debendra-Kumar-Nayak.png',
                'url' => '/faculty-debendra-kumar-nayak',
            ],
            [
                'name' => 'Prof. Diganta Munshi',
                'role' => 'Professor & Registrar (Administration); Director, IQAC; Dean, Royal School of Engineering & Technology; Dean, Royal School of Information Technology',
                'image' => '/mobile-assets/all-faculty/rset/diganta-munshi.jpeg',
                'url' => '/faculty-diganta-munshi',
            ],
            [
                'name' => 'Prof. Nikhil Kumar Chrungo',
                'role' => 'Professor & Dean, Royal School of Life Sciences; I/c Dean, Royal School of Agriculture',
                'image' => '/mobile-assets/all-faculty/rslsc/nikhilkumar.jpeg',
                'url' => null,
            ],
            [
                'name' => 'Prof. Abhijit Dutta',
                'role' => 'Professor & Dean, Royal School of Medical & Allied Science',
                'image' => '/mobile-assets/all-faculty/rsmas/Abhijit.jpg',
                'url' => null,
            ],
            [
                'name' => 'Prof. Yeduru Krishna Reddy',
                'role' => 'Professor & Dean, RSP',
                'image' => '/mobile-assets/updated-faculty-img/dean-rsp.jpeg',
                'url' => null,
            ],
            [
                'name' => 'Prof. (Dr.) Kaberi Saikia',
                'role' => 'Professor & Dean, RSN',
                'image' => '/mobile-assets/updated-faculty-img/Dr-Kaberi-Saikia-RSN.png',
                'url' => '/faculty-kaberi-saikia',
            ],
        ];
    }

    public function render(): View
    {
        return view('frontend.discover_rgu.leadership_governance.deans', [
            'deans' => $this->deansList(),
        ])->layoutData([
            'metaDescription' => "Meet the Deans leading academic schools and faculties at The Assam Royal Global University, Guwahati.",
            'metaKeywords' => "Deans' Corner, RGU Deans, Royal Global University Faculty Leadership",
        ]);
    }
}
