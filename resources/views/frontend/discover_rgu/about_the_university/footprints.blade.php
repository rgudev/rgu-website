<div>
    <section class="pg-hero">
        <div class="pg-hero-bg rf-hero-bg"></div>
        <div class="pg-hero-overlay"></div>

        <div class="pg-hero-inner">
            <h1 class="pg-hero-title">Royal Footprints</h1>
            <div class="pg-hero-breadcrumb">
                Discover RGU / About the University / Royal Footprints
            </div>
        </div>
    </section>

    {{-- ROYAL FOOTPRINTS --}}
    <section class="rgu-rf-section">
        <div class="container">
            {{-- Quote Section --}}
            <div class="rgu-rf-quote-wrap">
                <div class="rgu-rf-quote-icon" aria-hidden="true">
                    <i class="fa fa-quote-left"></i>
                </div>

                <blockquote class="rgu-rf-quote">
                    We want that education by which character is formed,
                    strength of mind is increased, the intellect is expanded,
                    and by which one can stand on one's own feet.
                </blockquote>

                <div class="rgu-rf-quote-author">
                    Swami Vivekananda
                </div>
            </div>
        </div>

        {{-- Blue Showcase Section --}}
        <div class="rgu-rf-showcase">
            <div class="container">
                <div class="row">
                    {{-- Left Tabs (Livewire Reactive) --}}
                    <div class="col-lg-3">
                        <div class="rgu-rf-tabs" role="tablist" aria-label="Royal Footprints Categories">
                            @foreach($this->tabs as $tab)
                                <button
                                    type="button"
                                    role="tab"
                                    wire:key="rf-tab-{{ $loop->index }}"
                                    wire:click="selectTab('{{ $tab }}')"
                                    aria-selected="{{ $activeTab === $tab ? 'true' : 'false' }}"
                                    class="rgu-rf-tab {{ $activeTab === $tab ? 'active' : '' }}"
                                >
                                    {{ $tab }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Right Content --}}
                    <div class="col-lg-9">
                        <div class="rgu-rf-content" role="tabpanel" aria-live="polite">
                            {{-- Cards --}}
                            @php($people = $this->visiblePeople)
                            <div class="row g-4 {{ count($people) === 1 ? 'justify-content-center' : '' }}">
                                @foreach($people as $person)
                                    <div
                                        class="{{ count($people) === 1 ? 'col-lg-6 col-md-8' : 'col-lg-6 col-md-6' }}"
                                        wire:key="rf-card-{{ $activeTab }}-{{ $this->currentPage }}-{{ $loop->index }}"
                                    >
                                        <div class="rgu-rf-card">
                                            <div class="rgu-rf-card-image">
                                                <img
                                                    src="{{ $person['image'] }}"
                                                    alt="{{ $person['name'] }}"
                                                    loading="lazy"
                                                >
                                            </div>
                                            <h4 class="rgu-rf-card-name">{{ $person['name'] }}</h4>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Smart Window Pagination (Livewire Reactive) --}}
                            @if($this->totalPages > 1)
                                @php($window = $this->pageWindow)
                                <nav class="rgu-rf-pagination-wrap" aria-label="Luminaries Pagination">
                                    <div class="rgu-rf-pagination">
                                        {{-- Previous --}}
                                        <button
                                            type="button"
                                            class="rgu-rf-page-btn {{ $this->currentPage === 1 ? 'is-disabled' : '' }}"
                                            wire:click="previousPage"
                                            @disabled($this->currentPage === 1)
                                            aria-label="Previous page"
                                        >
                                            &laquo;
                                        </button>

                                        {{-- First Page --}}
                                        @if($window['start'] > 1)
                                            <span class="rgu-rf-page-divider" aria-hidden="true">|</span>
                                            <button
                                                type="button"
                                                class="rgu-rf-page-btn {{ $this->currentPage === 1 ? 'active' : '' }}"
                                                wire:click="goToPage(1)"
                                            >
                                                01
                                            </button>

                                            @if($window['start'] > 2)
                                                <span class="rgu-rf-page-divider" aria-hidden="true">...</span>
                                            @endif
                                        @endif

                                        {{-- Visible Window Pages --}}
                                        @for($i = $window['start']; $i <= $window['end']; $i++)
                                            <span class="rgu-rf-page-divider" aria-hidden="true">|</span>
                                            <button
                                                type="button"
                                                wire:key="rf-page-{{ $i }}"
                                                class="rgu-rf-page-btn {{ $i === $this->currentPage ? 'active' : '' }}"
                                                wire:click="goToPage({{ $i }})"
                                                @if($i === $this->currentPage) aria-current="page" @endif
                                            >
                                                {{ str_pad((string) $i, 2, '0', STR_PAD_LEFT) }}
                                            </button>
                                        @endfor

                                        {{-- Last Page --}}
                                        @if($window['end'] < $this->totalPages)
                                            @if($window['end'] < $this->totalPages - 1)
                                                <span class="rgu-rf-page-divider" aria-hidden="true">...</span>
                                            @endif

                                            <span class="rgu-rf-page-divider" aria-hidden="true">|</span>
                                            <button
                                                type="button"
                                                class="rgu-rf-page-btn {{ $this->currentPage === $this->totalPages ? 'active' : '' }}"
                                                wire:click="goToPage({{ $this->totalPages }})"
                                            >
                                                {{ str_pad((string) $this->totalPages, 2, '0', STR_PAD_LEFT) }}
                                            </button>
                                        @endif

                                        {{-- Next --}}
                                        <span class="rgu-rf-page-divider" aria-hidden="true">|</span>
                                        <button
                                            type="button"
                                            class="rgu-rf-page-btn {{ $this->currentPage === $this->totalPages ? 'is-disabled' : '' }}"
                                            wire:click="nextPage"
                                            @disabled($this->currentPage === $this->totalPages)
                                            aria-label="Next page"
                                        >
                                            &raquo;
                                        </button>
                                    </div>
                                </nav>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('styles')
<style>
    .rf-hero-bg {
        background-image: url('/new-web/assets/img/Discover-RGU-About-the-University-Royal-Footprints/cover.png');
        filter: blur(2px);
    }

    .rgu-rf-page-btn.is-disabled {
        opacity: 0.35;
        cursor: not-allowed;
    }

    /*======================================
    ROYAL FOOTPRINTS
    ======================================*/
    .rgu-rf-section {
        background: #eef3f8;
    }

    .rgu-rf-quote-wrap {
        max-width: 1000px;
        margin: 0 auto;
        text-align: center;
        padding: 7rem 0 9rem;
    }

    .rgu-rf-quote-icon {
        margin-bottom: 2rem;
    }

    .rgu-rf-quote-icon i {
        color: #d95b28;
        font-size: 5rem;
    }

    .rgu-rf-quote {
        max-width: 850px;
        margin: 0 auto 3rem;
        font-family: 'Playfair Display', serif;
        font-size: 3.8rem;
        font-weight: 700;
        line-height: 1.5;
        font-style: normal;
        color: #2f4e89;
    }

    .rgu-rf-quote-author {
        font-family: 'Times New Roman', Times, serif;
        font-size: 1.8rem;
        font-weight: 600;
        color: #4b4b4b;
    }

    .rgu-rf-showcase {
        background: linear-gradient(135deg, #254274 0%, #17335e 100%);
        border-radius: 8rem 8rem 0 0;
        padding: 8rem 0;
        overflow: hidden;
    }

    .rgu-rf-tabs {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        padding-right: 4rem;
    }

    .rgu-rf-tab {
        width: 100%;
        background: rgba(255, 255, 255, .02);
        border: 1px solid rgba(255, 255, 255, .14);
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .03);
        color: #ffffff;
        text-align: left;
        font-family: 'Times New Roman', Times, serif;
        font-size: 1.8rem;
        font-weight: 600;
        text-transform: uppercase;
        padding: 2.2rem 2rem;
        border-radius: 1.5rem;
        cursor: pointer;
        transition: all .35s ease;
    }

    .rgu-rf-tab:hover {
        background: rgba(255, 255, 255, .04);
        border-color: rgba(255, 255, 255, .22);
        transform: translateX(6px);
    }

    .rgu-rf-tab.active {
        background: #d95b28;
        border-color: rgba(255, 255, 255, .12);
        color: #ffffff;
        box-shadow: 0 15px 30px rgba(0, 0, 0, .18);
    }

    .rgu-rf-tab.active:hover {
        transform: none;
    }

    .rgu-rf-content {
        padding-left: 2rem;
    }

    .rgu-rf-card {
        text-align: center;
    }

    .rgu-rf-card-image {
        overflow: hidden;
        border-radius: 2.8rem;
        background: #ffffff;
        margin-bottom: 2rem;
    }

    .rgu-rf-card-image img {
        width: 100%;
        aspect-ratio: 1/1;
        object-fit: cover;
        display: block;
        transition: transform .45s ease;
    }

    .rgu-rf-card:hover .rgu-rf-card-image img {
        transform: scale(1.05);
    }

    .rgu-rf-card-name {
        margin: 0;
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        line-height: 1.4;
        color: #ffffff;
    }

    .rgu-rf-pagination-wrap {
        margin-top: 5rem;
        display: flex;
        justify-content: center;
    }

    .rgu-rf-pagination {
        display: flex;
        align-items: center;
        gap: 1.4rem;
    }

    .rgu-rf-page-btn {
        background: none;
        border: none;
        color: rgba(255, 255, 255, .55);
        font-family: 'Times New Roman', Times, serif;
        font-size: 1.6rem;
        font-weight: 600;
        cursor: pointer;
        transition: .3s;
    }

    .rgu-rf-page-btn:hover {
        color: #ffffff;
    }

    .rgu-rf-page-btn.active {
        color: #ffffff;
    }

    .rgu-rf-page-divider {
        color: rgba(255, 255, 255, .35);
        font-size: 1.5rem;
    }

    @media(max-width:991px) {
        .rgu-rf-tabs {
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
            gap: 1.2rem;
            padding-right: 0;
            margin-bottom: 4rem;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .rgu-rf-tabs::-webkit-scrollbar {
            display: none;
        }

        .rgu-rf-tab {
            flex: 0 0 auto;
            width: auto;
            min-width: unset;
            padding: 1.4rem 2rem;
            border-radius: 1.6rem;
            font-size: 1.4rem;
            line-height: 1.2;
            white-space: nowrap;
            transform: none !important;
        }

        .rgu-rf-tab:hover {
            transform: none;
        }

        .rgu-rf-content {
            padding-left: 0;
        }
    }

    @media(max-width:767px) {
        .rgu-rf-quote-wrap {
            padding: 5rem 0;
        }

        .rgu-rf-quote {
            font-size: 2.4rem;
        }

        .rgu-rf-quote-icon i {
            font-size: 4rem;
        }

        .rgu-rf-quote-author {
            font-size: 1.6rem;
        }

        .rgu-rf-showcase {
            border-radius: 3rem 3rem 0 0;
            padding: 5rem 0;
        }

        .rgu-rf-tab {
            min-width: 190px;
            padding: 1.8rem 2.2rem;
            font-size: 1.4rem;
            border-radius: 1.6rem;
        }

        .rgu-rf-card-image {
            border-radius: 2rem;
        }

        .rgu-rf-card-name {
            font-size: 1.8rem;
        }

        .rgu-rf-page-btn {
            font-size: 1.4rem;
        }
    }
</style>
@endpush
