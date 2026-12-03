<div>
    <section class="pg-hero">
        <div class="pg-hero-bg pf-hero-bg"></div>
        <div class="pg-hero-overlay"></div>

        <div class="pg-hero-inner">
            <h1 class="pg-hero-title">Preface</h1>
            <div class="pg-hero-breadcrumb">
                Discover RGU / About the University / Preface
            </div>
        </div>
    </section>

    <section class="pf-sec">
        <div class="pf-container">
            <div class="pf-content">
                <p class="pf-text">
                    The Assam Royal Global University (RGU), one of the premium
                    Universities in India, has continuously acted as a
                    leadership Platform that aligns interests of industries,
                    entrepreneurs, and The youth since its establishment in
                    2017. Aimed at creating and Sustaining an environment
                    wherein employment and Entrepreneurship can flourish with
                    collaborative Efforts amongst an extensive network of
                    influential corporates, Individual members, and academic
                    institutes, royal global University has been able to provide
                    necessary resources, Knowledge, and support to create
                    effective employment and Entrepreneurship opportunities.
                </p>
            </div>
        </div>
    </section>

    <section aria-hidden="true">
        <img
            style="width: 100%; display: block;"
            src="{{ asset('new-web/assets/img/discover-rgu-preface/curve1.svg') }}"
            alt=""
        >
    </section>

    <section class="dg-sec">
        <div class="dg-container">
            {{-- LEFT COLUMN --}}
            <div class="dg-col">
                @foreach($cards['left'] as $card)
                    <a
                        href="{{ $card['href'] }}"
                        @if(!empty($card['navigate'])) wire:navigate @endif
                        class="dg-card"
                        wire:key="pf-left-{{ $loop->index }}"
                    >
                        <div class="dg-icon">
                            <img src="{{ asset($card['icon']) }}" alt="" aria-hidden="true">
                        </div>
                        <span>{{ $card['label'] }}</span>
                    </a>
                @endforeach
            </div>

            {{-- CENTER GRID --}}
            <div class="dg-grid">
                @foreach($cards['centerTop'] as $card)
                    <a
                        href="{{ $card['href'] }}"
                        @if(!empty($card['navigate'])) wire:navigate @endif
                        class="dg-card"
                        wire:key="pf-center-top-{{ $loop->index }}"
                    >
                        <div class="dg-icon">
                            <img src="{{ asset($card['icon']) }}" alt="" aria-hidden="true">
                        </div>
                        <span>{{ $card['label'] }}</span>
                    </a>
                @endforeach

                {{-- IMAGE CARD --}}
                <div class="dg-card dg-image">
                    <img
                        src="{{ asset('new-web/assets/img/discover-rgu-preface/img2.jpg') }}"
                        alt="The Assam Royal Global University Campus"
                        loading="lazy"
                    >
                </div>

                @foreach($cards['centerBottom'] as $card)
                    <a
                        href="{{ $card['href'] }}"
                        @if(!empty($card['navigate'])) wire:navigate @endif
                        class="dg-card"
                        wire:key="pf-center-bottom-{{ $loop->index }}"
                    >
                        <div class="dg-icon">
                            <img src="{{ asset($card['icon']) }}" alt="" aria-hidden="true">
                        </div>
                        <span>{{ $card['label'] }}</span>
                    </a>
                @endforeach
            </div>

            {{-- RIGHT COLUMN --}}
            <div class="dg-col">
                @foreach($cards['right'] as $card)
                    <a
                        href="{{ $card['href'] }}"
                        @if(!empty($card['external'])) target="_blank" rel="noopener noreferrer" @endif
                        class="dg-card"
                        wire:key="pf-right-{{ $loop->index }}"
                    >
                        <div class="dg-icon">
                            <img src="{{ asset($card['icon']) }}" alt="" aria-hidden="true">
                        </div>
                        <span>{{ $card['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section aria-hidden="true">
        <img
            style="width: 100%; display: block;"
            src="{{ asset('new-web/assets/img/discover-rgu-preface/curve2.svg') }}"
            alt=""
        >
    </section>
</div>

@push('styles')
<style>
    .pf-hero-bg {
        background-image: url('/new-web/assets/img/discover-rgu-preface/hero-img.jpg');
    }

    /* ================= PREFACE SECTION (ISOLATED) ================= */
    .pf-sec {
        background: #eef2f6;
        padding: 8rem 2rem 0rem 2rem;
    }

    .pf-container {
        max-width: 1300px;
        margin: auto;
        display: grid;
        grid-template-columns: 1fr;
        gap: 6rem;
        align-items: center;
    }

    .pf-img-wrap {
        border-radius: 2rem;
        overflow: hidden;
    }

    .pf-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .pf-content {
        color: #2f4b77;
    }

    .pf-title {
        font-family: "Playfair Display", serif;
        font-size: 5rem;
        margin-bottom: 2rem;
        letter-spacing: 1px;
    }

    .pf-text {
        font-size: 1.7rem;
        line-height: 1.9;
        color: #4a4a4a;
        text-align: justify;
    }

    @media (max-width: 900px) {
        .pf-container {
            grid-template-columns: 1fr;
            gap: 3rem;
        }

        .pf-title {
            font-size: 3.2rem;
            text-align: center;
        }

        .pf-content {
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .pf-sec {
            padding: 5rem 1.5rem;
        }

        .pf-title {
            font-size: 2.6rem;
        }

        .pf-text {
            font-size: 1.5rem;
        }
    }

    /* ================= DG SECTION ================= */
    .dg-sec {
        padding: 6rem 2rem;
        background: #27467a;
    }

    .dg-container {
        max-width: 1350px;
        margin: auto;
        display: grid;
        grid-template-columns: 200px 1fr 200px;
        gap: 2rem;
    }

    .dg-col {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .dg-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        grid-auto-flow: dense;
    }

    .dg-card {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        background: #eef2f7;
        color: #2f4b77;
        border-radius: 14px;
        font-size: 1.4rem;
        font-weight: 600;
        text-decoration: none;
        position: relative;
        overflow: hidden;
        min-height: 140px;
        transition: all 0.3s ease;
    }

    .dg-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #0000000f;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
    }

    .dg-icon img {
        width: 36px;
        height: 36px;
        object-fit: contain;
    }

    .dg-card span {
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .dg-card:hover {
        background: #e15825;
        color: #fff;
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
    }

    .dg-card::after {
        content: "↗";
        position: absolute;
        bottom: 10px;
        right: 12px;
        opacity: 0;
        transition: 0.3s;
    }

    .dg-card:hover::after {
        opacity: 1;
        transform: translate(4px, -4px);
    }

    .dg-image {
        grid-column: span 2;
        border-radius: 14px;
        overflow: hidden;
        height: 240px;
    }

    .dg-image::after {
        display: none;
    }

    .dg-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .dg-image:hover img {
        transform: scale(1.05);
    }

    @media (max-width: 1100px) {
        .dg-container {
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }

        .dg-col,
        .dg-grid {
            display: contents;
        }

        .dg-image {
            grid-column: span 2;
            height: 200px;
        }
    }

    @media (max-width: 600px) {
        .dg-sec {
            padding: 4rem 1.5rem;
        }

        .dg-container {
            gap: 12px;
        }

        .dg-card {
            min-height: 130px;
            height: auto;
            padding: 1.2rem;
            font-size: 1.2rem;
        }

        .dg-icon {
            width: 48px;
            height: 48px;
        }

        .dg-icon img {
            width: 28px;
            height: 28px;
        }

        .dg-image {
            grid-column: span 2;
            height: 160px;
        }
    }
</style>
@endpush
