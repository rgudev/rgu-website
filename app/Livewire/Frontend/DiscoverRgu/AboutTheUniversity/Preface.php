<?php

declare(strict_types=1);

namespace App\Livewire\Frontend\DiscoverRgu\AboutTheUniversity;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Preface : The Assam Royal Global University')]
class Preface extends Component
{
    /**
     * Discover RGU quick-navigation cards grouped to match the 3-column `.dg-container` layout.
     *
     * @return array{
     *     left: list<array{label: string, href: string, icon: string, navigate?: bool}>,
     *     centerTop: list<array{label: string, href: string, icon: string, navigate?: bool}>,
     *     centerBottom: list<array{label: string, href: string, icon: string, navigate?: bool}>,
     *     right: list<array{label: string, href: string, icon: string, external?: bool}>
     * }
     */
    private function discoverCards(): array
    {
        return [
            'left' => [
                [
                    'label' => 'VISION AND MISSION',
                    'href' => '/vision-mission',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/vision-mission.svg',
                    'navigate' => true,
                ],
                [
                    'label' => 'AWARDS AND HONORS',
                    'href' => '/award',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/awards-honors.svg',
                ],
                [
                    'label' => 'PHILANTHROPY',
                    'href' => '/social-outreach',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/philantrophy.svg',
                ],
                [
                    'label' => 'KNOWLEDGE BASE',
                    'href' => '/knowledge',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/knowledge-base.svg',
                ],
            ],
            'centerTop' => [
                [
                    'label' => 'RECOGNITION AND ACCREDITATION',
                    'href' => '/recognition-accreditation',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/recignition.svg',
                ],
                [
                    'label' => 'WORLD OF OPPORTUNITIES',
                    'href' => '/leadership-chancellor',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/world-of.svg',
                ],
                [
                    'label' => 'FACILITIES',
                    'href' => '/facilities',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/facilities.svg',
                ],
                [
                    'label' => 'LEADERSHIP TEAM',
                    'href' => '/leadership',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/leadership-team.svg',
                ],
            ],
            'centerBottom' => [
                [
                    'label' => 'PRIVACY AND DATA PROTECTION',
                    'href' => '/privacy-security',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/privacy.svg',
                ],
                [
                    'label' => 'SCHOLARSHIP AND FUNDING',
                    'href' => '/scholarship&funding',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/scholarship.svg',
                ],
                [
                    'label' => 'TIE UPS AND ASSOCIATION',
                    'href' => '/association-tieup',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/association-tieups.svg',
                ],
            ],
            'right' => [
                [
                    'label' => 'STRATEGIC LOCATION',
                    'href' => '/strategic-location',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/stre-location.svg',
                ],
                [
                    'label' => 'JOBS AND VACANCY',
                    'href' => '/jobs-vacancies',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/job-vacancy.svg',
                ],
                [
                    'label' => 'RESEARCH AND PUBLICATION',
                    'href' => '/research-publication-overview',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/research.svg',
                ],
                [
                    'label' => 'ALUMNI',
                    'href' => 'https://alumni.rgu.ac/',
                    'icon' => 'new-web/assets/img/discover-rgu-preface/card-icons/alumni.svg',
                    'external' => true,
                ],
            ],
        ];
    }

    public function render(): View
    {
        return view('frontend.discover_rgu.about_the_university.preface', [
            'cards' => $this->discoverCards(),
        ])->layoutData([
            'metaDescription' => 'The Assam Royal Global University (RGU), one of the premier universities in India, aligns industries, entrepreneurs, and youth since 2017.',
            'metaKeywords' => 'RGU Preface, About Royal Global University, Best University in Assam',
        ]);
    }
}
