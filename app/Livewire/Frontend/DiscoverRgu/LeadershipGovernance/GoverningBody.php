<?php

declare(strict_types=1);

namespace App\Livewire\Frontend\DiscoverRgu\LeadershipGovernance;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('RGU Governing Body: Meet Chancellor Dr. A.K. Pansari & Chairman')]
class GoverningBody extends Component
{
    /**
     * @return array{
     *     pairedRows: list<list<array{name: string, designation: string, role: string, image: string, height: int, smallText?: bool}>>,
     *     gridRow: list<array{name: string, designation: string, role: string, image: string, height: int, smallText?: bool}>
     * }
     */
    private function members(): array
    {
        return [
            'pairedRows' => [
                [
                    [
                        'name' => 'Dr. A.K. Pansari',
                        'designation' => 'Chancellor, The Assam Royal Global University',
                        'role' => 'Chairman',
                        'image' => '/mobile-assets/governing-body/ashok-kumar-pansari.png',
                        'height' => 530,
                    ],
                    [
                        'name' => 'Sri Anil Kumar Modi',
                        'designation' => 'Pro-Chancellor, The Assam Royal Global University',
                        'role' => 'Member',
                        'image' => '/mobile-assets/governing-body/anil-kumar-modi.png',
                        'height' => 560,
                    ],
                ],
                [
                    [
                        'name' => 'Sri Ankur Pansari',
                        'designation' => 'Pro-Chancellor, RGU',
                        'role' => 'Member',
                        'image' => '/mobile-assets/governing-body/ankur-pansari.png',
                        'height' => 560,
                    ],
                    [
                        'name' => 'Sri Ranjit Barthakur',
                        'designation' => 'Executive Chairman, Royal Multisport Pvt. Ltd, Guwahati, Assam',
                        'role' => 'Advisor, Governing Body',
                        'image' => '/mobile-assets/governing-body/ranjit-borthakur.png',
                        'height' => 530,
                    ],
                ],
                [
                    [
                        'name' => 'Prof. (Dr.) Dhruba Jyoti Borah',
                        'designation' => 'Chief Advisor to the Chancellor and Author in Residence',
                        'role' => 'Two Eminent Educationists nominated by Gyan Sagar Foundation',
                        'image' => '/mobile-assets/updated-faculty-img/chief-advisor-pic.png',
                        'height' => 560,
                        'smallText' => true,
                    ],
                    [
                        'name' => 'Prof. (Dr.) A.K. Buragohain',
                        'designation' => 'Vice-Chancellor (Interim), The Assam Royal Global University; Former Chancellor, Girijananda Chowdhury University; Former Vice-Chancellor, Dibrugarh University',
                        'role' => 'Member',
                        'image' => '/mobile-assets/governing-body/ak-buragohain.png',
                        'height' => 560,
                        'smallText' => true,
                    ],
                ],
                [
                    [
                        'name' => 'Prof. (Dr.) Amarjyoti Choudhury',
                        'designation' => 'Professor Emeritus & Chair Professor, Dr. Bhupen Hazarika Centre for Creativity',
                        'role' => 'Two Eminent Educationists nominated by Gyan Sagar Foundation',
                        'image' => 'https://media.rgu.ac/advisor-leadership/Amarjyoti.jpeg',
                        'height' => 580,
                    ],
                    [
                        'name' => 'Sri Subramanian Ramadorai',
                        'designation' => 'Former CEO & MD of Tata Consultancy Services and Former Chairperson of NSDC and NSDA',
                        'role' => 'Member',
                        'image' => '/mobile-assets/governing-body/Subramanian-Ramadorai.png',
                        'height' => 580,
                    ],
                ],
            ],
            'gridRow' => [
                [
                    'name' => 'Sr. Adv. Angshuman Bora',
                    'designation' => 'Sr. Advocate, Gauhati High Court Guwahati',
                    'role' => 'Member',
                    'image' => '/mobile-assets/governing-body/angshuman-bora.png',
                    'height' => 530,
                ],
                [
                    'name' => 'Ms. Harsha Pansari',
                    'designation' => 'Member of Gyan Sagar Foundation',
                    'role' => 'Member',
                    'image' => 'https://media.rgu.ac/governing-body/Harsha.jpeg',
                    'height' => 530,
                ],
                [
                    'name' => 'Ms. Sikha Modi Pansari',
                    'designation' => 'Member of Gyan Sagar Foundation',
                    'role' => 'Member',
                    'image' => 'https://media.rgu.ac/governing-body/Sikha.jpg',
                    'height' => 530,
                ],
                [
                    'name' => 'Dr. Diganta Munshi',
                    'designation' => 'Registrar – Administration, Director IQAC and Dean RSET & RSIT, The Assam Royal Global University, Guwahati',
                    'role' => 'Member Secretary',
                    'image' => 'https://media.rgu.ac/governing-body/12.png',
                    'height' => 530,
                    'smallText' => true,
                ],
            ],
        ];
    }

    public function render(): View
    {
        return view('frontend.discover_rgu.leadership_governance.governing-body', [
            'members' => $this->members(),
        ])->layoutData([
            'metaDescription' => 'The official Governing Body of Royal Global University. View profiles for Dr. A.K. Pansari (Chancellor), Sri Ranjit Barthakur (Chairman), and all Foundation Members. Check Leadership!',
            'metaKeywords' => 'Governing Body',
        ]);
    }
}
