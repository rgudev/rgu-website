<div>
    <section class="pg-hero">
        <div class="pg-hero-bg deans-hero-bg"></div>
        <div class="pg-hero-overlay"></div>

        <div class="pg-hero-inner">
            <h1 class="pg-hero-title">Deans’ Corner</h1>
            <div class="pg-hero-breadcrumb">
                Discover RGU / Leadership &amp; Governance / Deans’ Corner
            </div>
        </div>
    </section>

    <section class="board-m-cards-section">
        <div class="board-m-grid board-m-grid-4">
            @foreach($deans as $dean)
                <div class="board-m-card-mini" wire:key="dean-{{ $loop->index }}">
                    <div class="board-m-mini-img">
                        <img src="{{ $dean['image'] }}" alt="{{ $dean['name'] }}" loading="lazy">
                    </div>
                    <h4>{{ $dean['name'] }}</h4>
                    <p class="board-m-role">{{ $dean['role'] }}</p>

                    @if($dean['url'])
                        <a href="{{ $dean['url'] }}" class="board-m-profile-link">View Profile</a>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
</div>

@push('styles')
<style>
    .deans-hero-bg {
        background-image: url('/new-web/assets/img/discover-rgu-deans-corner/cover.png');
        filter: blur(2px);
    }

    /* ===== DEANS GRID SECTION ===== */
    .board-m-cards-section {
        padding: 60px 20px;
        background: #eef2f8;
    }

    .board-m-grid {
        max-width: 1400px;
        margin: auto;
        display: grid;
    }

    .board-m-grid-4 {
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    .board-m-card-mini {
        background: #fff;
        padding: 18px;
        border-radius: 14px;
        text-align: center;
        transition: all 0.3s ease;
        border: 1px solid transparent;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .board-m-card-mini:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        border-color: rgba(39, 70, 122, 0.2);
    }

    .board-m-mini-img {
        width: 100%;
        aspect-ratio: 1 / 1;
        max-width: 260px;
        margin: 0 auto 16px;
        border-radius: 12px;
        overflow: hidden;
        background: #163a6b;
        transition: transform 0.3s ease;
    }

    .board-m-mini-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .board-m-card-mini:hover .board-m-mini-img {
        transform: scale(1.03);
    }

    .board-m-card-mini h4 {
        font-size: 22px;
        font-weight: 600;
        color: #1d3557;
        margin-bottom: 10px;
        line-height: 1.35;
    }

    .board-m-card-mini .board-m-role {
        font-size: 16px;
        color: #6b7a90;
        line-height: 1.6;
        margin-bottom: 14px;
        flex-grow: 1;
    }

    .board-m-profile-link {
        display: inline-block;
        margin-top: 1.2rem;
        color: #f28c28;
        font-size: 1.4rem;
        font-weight: 700;
        text-decoration: none;
        position: relative;
        transition: all 0.3s ease;
    }

    .board-m-profile-link:hover {
        color: #1f3b75;
    }

    @media (max-width: 1199px) {
        .board-m-grid-4 {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 991px) {
        .board-m-grid-4 {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .board-m-grid-4 {
            grid-template-columns: 1fr;
        }

        .board-m-mini-img {
            max-width: 240px;
        }

        .board-m-card-mini h4 {
            font-size: 20px;
        }

        .board-m-card-mini .board-m-role {
            font-size: 15px;
        }
    }
</style>
@endpush
