<div>
    <section class="pg-hero">
        <div class="pg-hero-bg tour-hero-bg"></div>
        <div class="pg-hero-overlay"></div>

        <div class="pg-hero-inner">
            <h1 class="pg-hero-title">360° Virtual Tour</h1>
            <div class="pg-hero-breadcrumb">
                Discover RGU / About the University / 360° Tour
            </div>
        </div>
    </section>

    <section class="rgu-tour-section">
        <div class="container">
            <div class="rgu-tour-header">
                <h2 class="rgu-tour-heading">Explore Our Campus Virtually</h2>
                <p class="rgu-tour-subtext">
                    Experience The Assam Royal Global University’s lush green campus, modern academic blocks,
                    laboratories, and student spaces in interactive 360° view.
                </p>
            </div>

            <div class="rgu-tour-frame-wrap">
                <iframe
                    src="{{ $tourUrl }}"
                    title="360° Virtual Campus Tour of The Assam Royal Global University"
                    class="rgu-tour-iframe"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>
    </section>
</div>

@push('styles')
<style>
    .tour-hero-bg {
        background-image: url('/new-web/assets/img/discover-rgu-preface/hero-img.jpg');
        filter: blur(2px);
    }

    .rgu-tour-section {
        background: #eef2f6;
        padding: 6rem 1.5rem 8rem;
    }

    .rgu-tour-header {
        text-align: center;
        max-width: 820px;
        margin: 0 auto 3.5rem;
    }

    .rgu-tour-heading {
        font-family: 'Playfair Display', serif;
        font-size: 3.8rem;
        font-weight: 700;
        color: #20315f;
        margin-bottom: 1.2rem;
    }

    .rgu-tour-subtext {
        font-size: 1.7rem;
        line-height: 1.7;
        color: #4a4a4a;
        margin: 0;
    }

    .rgu-tour-frame-wrap {
        border-radius: 2rem;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 18px 45px rgba(32, 49, 95, 0.14);
        border: 1px solid rgba(32, 49, 95, 0.1);
    }

    .rgu-tour-iframe {
        display: block;
        width: 100%;
        height: 620px;
        border: 0;
    }

    @media (max-width: 767.98px) {
        .rgu-tour-section {
            padding: 4rem 1.2rem 5rem;
        }

        .rgu-tour-heading {
            font-size: 2.6rem;
        }

        .rgu-tour-subtext {
            font-size: 1.5rem;
        }

        .rgu-tour-iframe {
            height: 440px;
        }
    }
</style>
@endpush
