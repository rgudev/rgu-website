<div id="page" class="site site_wrapper">
    {{-- Mobile View (shown on screens <= 991.98px) --}}
    <div class="mobile" style="padding-top: 6rem; background-color: #20315e;">
        <div class="leadership-mobile-wrap">
            <section class="leadership-bg">
                <h1 class="mobile-headd1 fw-bold text-center pt-4 pb-2 text-white leadership-heading">
                    Leadership <span class="leadership-heading-accent">Team</span>
                </h1>

                <div class="container pb-5 pt-4">
                    <div class="row">
                        <div class="col-lg-12 pb-5">
                            <a href="/leadership-chancellor">
                                <img
                                    src="{{ asset('new-web/assets/leadership/mobile-dr-ak-pansari.png') }}"
                                    alt="Dr. A.K. Pansari — Chancellor"
                                    class="img-fluid leadership-card-img"
                                >
                            </a>
                        </div>
                        <hr>
                        <div class="col-lg-12 pb-5">
                            <a href="/leadership-anil-kumar">
                                <img
                                    src="{{ asset('new-web/assets/leadership/mobile-sri-anil-kumar-modi.png') }}"
                                    alt="Sri Anil Kumar Modi"
                                    class="img-fluid leadership-card-img"
                                >
                            </a>
                        </div>
                        <hr>
                        <div class="col-lg-12 pb-5">
                            <a href="#">
                                <img
                                    src="{{ asset('new-web/assets/leadership/vc-mob.png') }}"
                                    alt="Vice Chancellor"
                                    class="img-fluid leadership-card-img"
                                >
                            </a>
                        </div>
                        {{--
                        <hr>
                        <div class="col-lg-12">
                            <a href="/leadership-ankur-pansari">
                                <img
                                    src="{{ asset('new-web/assets/leadership/mobile-sri-ankur-pansari.png') }}"
                                    alt="Sri Ankur Pansari"
                                    class="img-fluid leadership-card-img"
                                >
                            </a>
                        </div>
                        --}}
                    </div>
                </div>
            </section>
        </div>
    </div>

    {{-- Website / Desktop View (shown on screens >= 992px) --}}
    <div class="website" style="padding-top: 12rem; background-color: #20315e;">
        <section class="leadership-bg leadership-website-wrap">
            <h1 class="headd1 fw-bold text-center pb-5 leadership-heading leadership-heading-web">
                Leadership <span class="leadership-heading-accent">Team</span>
            </h1>

            <div class="container pb-5">
                <div class="row text-center">
                    <div class="col-lg-12">
                        <a href="/leadership-chancellor">
                            <img
                                src="{{ asset('new-web/assets/leadership/1.png') }}"
                                alt="Dr. A.K. Pansari — Chancellor"
                                class="img-fluid leadership-card-img"
                            >
                        </a>
                    </div>
                    <div class="col-lg-12">
                        <a href="/leadership-anil-kumar">
                            <img
                                src="{{ asset('new-web/assets/leadership/2.png') }}"
                                alt="Sri Anil Kumar Modi"
                                class="img-fluid leadership-card-img"
                            >
                        </a>
                    </div>
                    <div class="col-lg-12">
                        <a href="#">
                            <img
                                src="{{ asset('new-web/assets/leadership/vc.png') }}"
                                alt="Vice Chancellor"
                                class="img-fluid leadership-card-img"
                            >
                        </a>
                    </div>
                    {{--
                    <div class="col-lg-12">
                        <a href="/leadership-ankur-pansari">
                            <img
                                src="{{ asset('new-web/assets/leadership/3.png') }}"
                                alt="Sri Ankur Pansari"
                                class="img-fluid leadership-card-img"
                            >
                        </a>
                    </div>
                    --}}
                </div>
            </div>
        </section>
    </div>
</div>

@push('styles')
<style>
    .leadership-bg {
        background-image: url('/new-web/assets/leadership/back.webp');
        background-size: cover;
        background-position: center;
    }

    .leadership-mobile-wrap {
        position: relative;
        padding-top: 90px;
    }

    .leadership-website-wrap {
        padding-top: 13rem;
    }

    .leadership-heading {
        color: #27467a;
        font-weight: 900;
    }

    .leadership-heading-web {
        font-size: 50px;
    }

    .leadership-heading-accent {
        color: #ff9a1e;
        font-weight: 500;
    }

    .leadership-card-img {
        max-width: 100%;
        height: auto;
    }
</style>
@endpush
