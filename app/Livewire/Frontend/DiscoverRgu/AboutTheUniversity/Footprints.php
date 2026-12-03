<?php

declare(strict_types=1);

namespace App\Livewire\Frontend\DiscoverRgu\AboutTheUniversity;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Royal Footprints : The Assam Royal Global University')]
class Footprints extends Component
{
    public string $activeTab = 'Bharat Ratna';

    /** @var array<string, int> */
    public array $pages = [
        'Bharat Ratna' => 1,
        'Padma Vibhushan' => 1,
        'Padma Bhushan' => 1,
        'Padma Shri' => 1,
        'Arjuna Award' => 1,
        'Other Luminaries' => 1,
    ];

    public int $perPage = 2;

    public function selectTab(string $tab): void
    {
        if (array_key_exists($tab, $this->footprintsData())) {
            $this->activeTab = $tab;
            $this->pages[$tab] ??= 1;
            unset($this->currentPage, $this->totalPages, $this->visiblePeople, $this->pageWindow);
        }
    }

    public function goToPage(int $page): void
    {
        $total = $this->totalPages;
        $this->pages[$this->activeTab] = max(1, min($page, $total));
        unset($this->currentPage, $this->totalPages, $this->visiblePeople, $this->pageWindow);
    }

    public function previousPage(): void
    {
        $this->goToPage($this->currentPage - 1);
    }

    public function nextPage(): void
    {
        $this->goToPage($this->currentPage + 1);
    }

    /**
     * @return list<string>
     */
    #[Computed]
    public function tabs(): array
    {
        return array_keys($this->footprintsData());
    }

    #[Computed]
    public function currentPage(): int
    {
        return $this->pages[$this->activeTab] ?? 1;
    }

    #[Computed]
    public function totalPages(): int
    {
        $people = $this->footprintsData()[$this->activeTab] ?? [];

        return max(1, (int) ceil(count($people) / $this->perPage));
    }

    /**
     * @return list<array{name: string, image: string}>
     */
    #[Computed]
    public function visiblePeople(): array
    {
        $people = $this->footprintsData()[$this->activeTab] ?? [];
        $offset = ($this->currentPage - 1) * $this->perPage;

        return array_slice($people, $offset, $this->perPage);
    }

    /**
     * Smart 5-page pagination window matching the original layout.
     *
     * @return array{start: int, end: int}
     */
    #[Computed]
    public function pageWindow(): array
    {
        $maxVisible = 5;
        $total = $this->totalPages;
        $current = $this->currentPage;

        if ($total <= $maxVisible) {
            return ['start' => 1, 'end' => $total];
        }

        $start = $current - 2;
        $end = $current + 2;

        if ($start < 1) {
            $start = 1;
            $end = $maxVisible;
        }

        if ($end > $total) {
            $end = $total;
            $start = $total - $maxVisible + 1;
        }

        return ['start' => $start, 'end' => $end];
    }

    /**
     * Complete Royal Footprints luminaries catalog.
     *
     * @return array<string, list<array{name: string, image: string}>>
     */
    private function footprintsData(): array
    {
        return [
            'Bharat Ratna' => [
                ['name' => 'Dr. A.P.J. Abdul Kalam', 'image' => '/home-banner/footprint-list/apjabdulkalam.jpeg'],
            ],
            'Padma Vibhushan' => [
                ['name' => 'Sri Sri Ravi Shankar', 'image' => '/home-banner/footprint-list/Gurudev-Sri-Sri-Ravi-Shankar.png'],
                ['name' => 'Dr. Sonal Mansingh', 'image' => '/home-banner/footprint-list/Dr.%20Sonal%20Mansingh.jpg'],
            ],
            'Padma Bhushan' => [
                ['name' => 'Ruskin Bond', 'image' => '/home-banner/footprint-list/rgu-visitors2.010.jpeg'],
                ['name' => 'Shyama Chona', 'image' => '/home-banner/footprint-list/rgu-visitors2.006.jpeg'],
                ['name' => 'Meghnad Desai', 'image' => '/home-banner/footprint-list/rgu-visitors2.008.jpeg'],
                ['name' => 'Kapil Dev', 'image' => '/home-banner/footprint-list/rgu-visitors2.007.jpeg'],
            ],
            'Padma Shri' => [
                ['name' => 'Patricia Mukhim', 'image' => '/home-banner/footprint-list/rgu-visitors2.020.jpeg'],
                ['name' => 'Jadav Payeng', 'image' => '/home-banner/footprint-list/rgu-visitors2.016.jpeg'],
                ['name' => 'Geeta Dharmarajan', 'image' => '/home-banner/footprint-list/rgu-visitors2.014.jpeg'],
                ['name' => 'Ileana Citaristi', 'image' => '/home-banner/footprint-list/rgu-visitors2.015.jpeg'],
                ['name' => 'Mamang Dai', 'image' => '/home-banner/footprint-list/rgu-visitors2.018.jpeg'],
                ['name' => 'Shekhar Sen', 'image' => '/home-banner/footprint-list/rgu-visitors2.023.jpeg'],
                ['name' => 'Shovana Narayan', 'image' => '/home-banner/footprint-list/rgu-visitors2.024.jpeg'],
                ['name' => 'Nirupam Bajpai', 'image' => '/home-banner/footprint-list/rgu-visitors2.011.jpeg'],
                ['name' => 'Soma Ghosh', 'image' => '/home-banner/footprint-list/rgu-visitors2.013.jpeg'],
                ['name' => 'Ravi Kannan R', 'image' => '/home-banner/footprint-list/rgu-visitors2.017.jpeg'],
                ['name' => 'Uddhab Bharali', 'image' => '/home-banner/footprint-list/rgu-visitors2.027.jpeg'],
                ['name' => 'Dr. Kiran Seth', 'image' => '/home-banner/footprint-list/footprint-seth.jpg'],
                ['name' => 'Prof. Anil Kumar Boro', 'image' => '/home-banner/footprint-list/prof-anil-boro.jpg'],
            ],
            'Arjuna Award' => [
                ['name' => 'Hima Das', 'image' => '/home-banner/footprint-list/rgu-visitors2.001.jpeg'],
                ['name' => 'Suresh Kumar Mishra', 'image' => '/home-banner/footprint-list/rgu-visitors2.003.jpeg'],
                ['name' => 'Lovlina Borgohain', 'image' => '/home-banner/footprint-list/footprint072024.026.jpeg'],
            ],
            'Other Luminaries' => [
                ['name' => 'Jagdeep Dhankhar Ji', 'image' => '/home-banner/footprint-list/Jagdeep-Dhankhar.jpg'],
                ['name' => 'Justice Ranjan Gogoi', 'image' => '/home-banner/footprint-list/Ranjan-Gogoi.png'],
                ['name' => 'Zubeen Garg', 'image' => '/home-banner/footprint-list/rgu-visitors.049.jpeg'],
                ['name' => 'Sri Sri Ravi Shankar', 'image' => '/home-banner/footprint-list/ashoksinghal-footprints.jpg'],
                ['name' => 'Subhash Ghai', 'image' => '/home-banner/footprint-list/rgu-visitors.045.jpeg'],
                ['name' => 'Subhash Chandra', 'image' => '/home-banner/footprint-list/rgu-visitors.044.jpeg'],
                ['name' => 'Siddharth Mohan', 'image' => '/home-banner/footprint-list/rgu-visitors.029.jpeg'],
                ['name' => 'Adil Hussain', 'image' => '/home-banner/footprint-list/rgu-visitors.002.jpeg'],
                ['name' => 'Prof. Jagdish Mukhi', 'image' => '/home-banner/footprint-list/rgu-visitors.026.jpeg'],
                ['name' => 'Bickram Ghosh', 'image' => '/home-banner/footprint-list/rgu-visitors.005.jpeg'],
                ['name' => 'Rima Das', 'image' => '/home-banner/footprint-list/rgu-visitors.028.jpeg'],
                ['name' => 'Navin Chawla', 'image' => '/home-banner/footprint-list/rgu-visitors.024.jpeg'],
                ['name' => 'Maxwell Pereira', 'image' => '/home-banner/footprint-list/rgu-visitors.021.jpeg'],
                ['name' => 'Lou Majaw', 'image' => '/home-banner/footprint-list/rgu-visitors.020.jpeg'],
                ['name' => 'Sarbananda Sonowal', 'image' => '/home-banner/footprint-list/rgu-visitors.050.jpeg'],
                ['name' => 'Shiv Khera', 'image' => '/home-banner/footprint-list/rgu-visitors.043.jpeg'],
                ['name' => 'Subramanian Swamy', 'image' => '/home-banner/footprint-list/rgu-visitors.046.jpeg'],
                ['name' => 'Tarun Gogoi', 'image' => '/home-banner/footprint-list/rgu-visitors.019.jpeg'],
                ['name' => 'Jerry Pinto', 'image' => '/home-banner/footprint-list/rgu-visitors.018.jpeg'],
                ['name' => 'Shashi Tharoor', 'image' => '/home-banner/footprint-list/rgu-visitors.013.jpeg'],
                ['name' => 'Jatin Bora', 'image' => '/home-banner/footprint-list/rgu-visitors.017.jpeg'],
                ['name' => 'Arnab Goswami', 'image' => '/home-banner/footprint-list/rgu-visitors.030.jpeg'],
                ['name' => 'Mani Shankar Aiyar', 'image' => '/home-banner/footprint-list/rgu-visitors.037.jpeg'],
                ['name' => 'Deepak Vohra', 'image' => '/home-banner/footprint-list/rgu-visitors.007.jpeg'],
                ['name' => 'Prafulla Kumar Mahanta', 'image' => '/home-banner/footprint-list/rgu-visitors.039.jpeg'],
                ['name' => 'Chetan Bhagat', 'image' => '/home-banner/footprint-list/rgu-visitors.033.jpeg'],
                ['name' => 'Dipak C. Jain', 'image' => '/home-banner/footprint-list/rgu-visitors.034.jpeg'],
                ['name' => 'Himanshu Rai', 'image' => '/home-banner/footprint-list/rgu-visitors.015.jpeg'],
                ['name' => 'Baba Ramdev', 'image' => '/home-banner/footprint-list/rgu-visitors.003.jpeg'],
                ['name' => 'Dr. Himanta Biswa Sarma', 'image' => '/home-banner/footprint-list/rgu-visitors.010.jpeg'],
                ['name' => 'Binita Jain', 'image' => '/home-banner/footprint-list/rgu-visitors.006.jpeg'],
                ['name' => 'Chungsik Yong', 'image' => '/home-banner/footprint-list/rgu-visitors.008.jpeg'],
                ['name' => 'Dr. Easterine Kire', 'image' => '/home-banner/footprint-list/rgu-visitors.009.jpeg'],
                ['name' => 'Dr. N C Talukdar', 'image' => '/home-banner/footprint-list/rgu-visitors.011.jpeg'],
                ['name' => 'Pawan Agarwal', 'image' => '/home-banner/footprint-list/rgu-visitors.012.jpeg'],
                ['name' => 'Haseeb A Drabu', 'image' => '/home-banner/footprint-list/rgu-visitors.014.jpeg'],
                ['name' => 'Kazi M Murshed', 'image' => '/home-banner/footprint-list/rgu-visitors.022.jpeg'],
                ['name' => 'Sunita Menon', 'image' => '/home-banner/footprint-list/rgu-visitors.023.jpeg'],
                ['name' => 'Anil Sahasrabudhe', 'image' => '/home-banner/footprint-list/rgu-visitors.025.jpeg'],
                ['name' => 'Dr. Ved Prakash', 'image' => '/home-banner/footprint-list/rgu-visitors.027.jpeg'],
                ['name' => 'Badruddin Ajmal', 'image' => '/home-banner/footprint-list/rgu-visitors.031.jpeg'],
                ['name' => 'Bhubaneswar Kalita', 'image' => '/home-banner/footprint-list/rgu-visitors.032.jpeg'],
                ['name' => 'Mahesh Bhatt', 'image' => '/home-banner/footprint-list/rgu-visitors.036.jpeg'],
                ['name' => 'Pijush Hazarika', 'image' => '/home-banner/footprint-list/rgu-visitors.038.jpeg'],
                ['name' => 'Ram Madhav', 'image' => '/home-banner/footprint-list/rgu-visitors.040.jpeg'],
                ['name' => 'Ranjit S. Mooshahary', 'image' => '/home-banner/footprint-list/rgu-visitors.041.jpeg'],
                ['name' => 'Shiv Charan Mathur', 'image' => '/home-banner/footprint-list/footprint072024.002.jpeg'],
                ['name' => 'Gulab Chand Kataria', 'image' => '/home-banner/footprint-list/footprint072024.017.jpeg'],
                ['name' => 'Vikram Doraiswami', 'image' => '/home-banner/footprint-list/footprint072024.005.jpeg'],
                ['name' => 'Janaki Ballabh Patnaik', 'image' => '/home-banner/footprint-list/footprint072024.016.jpeg'],
                ['name' => 'Bhushan Patwardhan', 'image' => '/home-banner/footprint-list/footprint072024.022.jpeg'],
                ['name' => 'Prof. C. Raj Kumar', 'image' => '/home-banner/footprint-list/footprint072024.011.jpeg'],
                ['name' => 'Sheel Vardhan Singh', 'image' => '/home-banner/footprint-list/footprint072024.007.jpeg'],
                ['name' => 'Ashneer Grover', 'image' => '/home-banner/footprint-list/footprint072024.023.jpeg'],
                ['name' => 'Aman Gupta', 'image' => '/home-banner/footprint-list/footprint072024.025.jpeg'],
                ['name' => 'Justice Ujjal Bhuyan', 'image' => '/home-banner/footprint-list/footprint072024.006.jpeg'],
                ['name' => 'Prof. D.P. Agrawal', 'image' => '/home-banner/footprint-list/footprint072024.021.jpeg'],
                ['name' => 'Justice V. Ramasubramanian', 'image' => '/home-banner/footprint-list/footprint072024.015.jpeg'],
                ['name' => 'Digvijaya Singh', 'image' => '/home-banner/footprint-list/footprint072024.019.jpeg'],
                ['name' => 'Sanjeev Sanyal', 'image' => '/home-banner/footprint-list/footprint072024.003.jpeg'],
                ['name' => 'Devdutt Pattnaik', 'image' => '/home-banner/footprint-list/footprint072024.020.jpeg'],
                ['name' => 'Barry O’Brien', 'image' => '/home-banner/footprint-list/footprint072024.004.jpeg'],
                ['name' => 'Nitin Gadkari', 'image' => '/home-banner/footprint-list/footprint072024.013.jpeg'],
                ['name' => 'Sonu Sharma', 'image' => '/home-banner/footprint-list/footprint072024.001.jpeg'],
                ['name' => 'Ranoj Pegu', 'image' => '/home-banner/footprint-list/footprint072024.009.jpeg'],
                ['name' => 'Om Birla', 'image' => '/home-banner/footprint-list/footprint072024.012.jpeg'],
                ['name' => 'Nandita Garlosa', 'image' => '/home-banner/footprint-list/footprint072024.014.jpeg'],
                ['name' => 'Dr. Malabika Mitra', 'image' => '/home-banner/footprint-list/footprint072024.018.jpeg'],
                ['name' => 'Pt. Rakesh Chaurasia', 'image' => '/home-banner/footprint-list/footprint072024.010.jpeg'],
                ['name' => 'Riyan Parag', 'image' => '/home-banner/footprint-list/footprint072024.008.jpeg'],
                ['name' => 'Armaan Malik', 'image' => '/home-banner/footprint-list/Armaan-Malik.jpg'],
                ['name' => 'Prof. Prabuddha Ganguli', 'image' => '/home-banner/footprint-list/Prof-Prabuddha-Ganguli.jpg'],
                ['name' => 'Temjen Imna Along', 'image' => '/home-banner/footprint-list/Temjen-Imna-Along.jpg'],
                ['name' => 'Pradeep Purohit', 'image' => '/home-banner/footprint-list/Pradeep-Purohit.jpg'],
                ['name' => 'Prof. Amarjyoti Choudhury', 'image' => '/home-banner/footprint-list/Prof-Amarjyoti-Choudhury.jpg'],
                ['name' => 'Maj. Gen. Rajesh Kumar Jha', 'image' => '/home-banner/footprint-list/Maj-Gen-Rajesh-Kumar-Jha.jpg'],
                ['name' => 'Mushtaq Ahmed Anfar Ali', 'image' => '/home-banner/footprint-list/Mushtaq-Ahmed-Anfar-Ali.jpg'],
                ['name' => 'Conrad K Sangma', 'image' => '/home-banner/footprint-list/Conrad-K-Sangma.jpg'],
                ['name' => 'Dr. Arup Kumar Misra', 'image' => '/home-banner/footprint-list/Dr-Arup-Kumar-Misra.jpg'],
                ['name' => 'Lt. Gen. Rana Pratap Kalita', 'image' => '/home-banner/footprint-list/Lt-Gen-Rana-Pratap-Kalita.jpg'],
                ['name' => 'Bubagra Pradyot Bikram Manikya', 'image' => '/home-banner/footprint-list/Bubagra-Pradyot-Bikram-Manikya.jpg'],
                ['name' => 'Chaitali Panmei', 'image' => '/home-banner/footprint-list/Chaitali-Panmei.jpg'],
                ['name' => 'Barsha Rani Bishaya', 'image' => '/home-banner/footprint-list/Barsha-Rani-Bishaya.jpg'],
                ['name' => 'Shillong Chamber Choir', 'image' => '/home-banner/footprint-list/rgu-visitor-group.001.jpeg'],
            ],
        ];
    }

    public function render(): View
    {
        return view('frontend.discover_rgu.about_the_university.footprints')->layoutData([
            'metaDescription' => 'Follow the royal footprints of success with Royal Global University Royal Footprints.',
            'metaKeywords' => 'Royal Footprints',
        ]);
    }
}
