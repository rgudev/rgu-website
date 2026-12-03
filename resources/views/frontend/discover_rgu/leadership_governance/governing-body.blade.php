<div>
    <section class="gb-section">
        <h1 class="headd1 fw-bold text-center kd-title-ani kd-split-text pt-5 pb-5 gb-heading">
            Governing <span class="gb-heading-accent">Body</span>
        </h1>

        <div class="gb-wrapper">
            {{-- Paired Highlight Rows --}}
            @foreach($members['pairedRows'] as $row)
                <div class="row gb-paired-row {{ $loop->first ? '' : 'pt-3' }}" wire:key="gb-pair-row-{{ $loop->index }}">
                    @foreach($row as $member)
                        <div class="col-lg-3 col-md-6 mb-4" wire:key="gb-pair-{{ $loop->parent->index }}-{{ $loop->index }}">
                            <div class="card rounded d-flex flex-column gb-card gb-card-h-{{ $member['height'] }}">
                                <div class="p-3">
                                    <img
                                        src="{{ $member['image'] }}"
                                        alt="{{ $member['name'] }}"
                                        class="img-fluid rounded gb-card-img"
                                        loading="lazy"
                                    >
                                </div>
                                <div class="card-body d-flex flex-column flex-grow-1">
                                    <h5 class="card-title headd2 pb-2 gb-member-name">{{ $member['name'] }}</h5>
                                    <p class="para1 gb-member-desig {{ !empty($member['smallText']) ? 'gb-member-desig-sm' : '' }}">
                                        {{ $member['designation'] }}
                                    </p>
                                    <p class="card-text para1 half-underline mt-auto fw-bold gb-member-role">
                                        {{ $member['role'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach

            {{-- 4-Column Row --}}
            <div class="row pt-3">
                @foreach($members['gridRow'] as $member)
                    <div class="col-lg-3 col-md-6 mb-4" wire:key="gb-grid-{{ $loop->index }}">
                        <div class="card rounded d-flex flex-column gb-card gb-card-h-{{ $member['height'] }}">
                            <div class="p-3">
                                <img
                                    src="{{ $member['image'] }}"
                                    alt="{{ $member['name'] }}"
                                    class="img-fluid rounded gb-card-img"
                                    loading="lazy"
                                >
                            </div>
                            <div class="card-body d-flex flex-column flex-grow-1">
                                <h5 class="card-title headd2 pb-2 gb-member-name">{{ $member['name'] }}</h5>
                                <p class="para1 gb-member-desig {{ !empty($member['smallText']) ? 'gb-member-desig-sm' : '' }}">
                                    {{ $member['designation'] }}
                                </p>
                                <p class="card-text para1 half-underline mt-auto fw-bold gb-member-role">
                                    {{ $member['role'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>

@push('styles')
<style>
    .gb-section {
        background-image: url('https://media.rgu.ac/governing-body/bg.svg');
        background-size: cover;
        padding-top: 13rem;
        padding-bottom: 4rem;
    }

    .gb-heading {
        color: #27467a;
        font-weight: 900;
        font-size: 5rem;
    }

    .gb-heading-accent {
        color: #ff9a1e;
        font-weight: 500;
    }

    .gb-wrapper {
        padding: 20px 80px;
    }

    .gb-paired-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 230px;
    }

    .gb-card {
        position: relative;
        background-color: #ffffff;
        border: none;
        border-radius: 10px;
        box-shadow: -1px 3px 5px 0px rgba(0, 0, 0, 0.25);
        overflow: hidden;
    }

    .gb-card::after {
        content: "";
        position: absolute;
        bottom: 0;
        right: 0;
        width: 40px;
        height: 40px;
        background: #e8a015;
        clip-path: polygon(100% 0, 0 100%, 100% 100%);
    }

    .gb-card-h-530 {
        min-height: 530px;
    }

    .gb-card-h-560 {
        min-height: 560px;
    }

    .gb-card-h-580 {
        min-height: 580px;
    }

    .gb-card-img {
        height: 290px;
        width: 100%;
        object-fit: cover;
    }

    .gb-member-name {
        font-weight: 700;
        color: #27467a;
    }

    .gb-member-desig {
        color: #27467a;
        line-height: 1.3;
    }

    .gb-member-desig-sm {
        font-size: 15px;
    }

    .gb-member-role {
        color: #ff9a1e;
    }

    @media (max-width: 1199.98px) {
        .gb-paired-row {
            gap: 40px;
        }
    }

    @media (max-width: 991.98px) {
        .gb-section {
            padding-top: 9rem;
        }

        .gb-wrapper {
            padding: 20px 24px;
        }

        .gb-paired-row {
            gap: 0;
        }

        .gb-heading {
            font-size: 3.4rem;
        }
    }
</style>
@endpush

@push('scripts')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "EducationalOrganization",
  "name": "The Assam Royal Global University (RGU) Governing Body",
  "url": "/governing-body",
  "description": "The official governing and decision-making body of Royal Global University, led by the Chancellor, Pro-Chancellor, and esteemed Members.",
  "sameAs": "/",
  "founder": {
    "@type": "Person",
    "name": "Dr. A.K. Pansari",
    "jobTitle": "Chancellor & Chairman of the Governing Body"
  },
  "member": [
    {
      "@type": "Person",
      "name": "Dr. A.K. Pansari",
      "jobTitle": "Chancellor"
    },
    {
      "@type": "Person",
      "name": "Sri Ranjit Barthakur",
      "jobTitle": "Advisor, Governing Body",
      "description": "Founding Trustee, Balipara Foundation, and Chairperson, Royal Rajasthan Foundation"
    },
    {
      "@type": "Person",
      "name": "Sri Anil Kumar Modi",
      "jobTitle": "Pro-Chancellor"
    },
    {
      "@type": "Person",
      "name": "Sri Subramanian Ramadorai",
      "jobTitle": "Member",
      "description": "Former CEO & MD of Tata Consultancy Services and Former Chairperson of NSDC and NSDA"
    },
    {
      "@type": "Person",
      "name": "Prof. (Dr.) A.K. Buragohain",
      "jobTitle": "Member",
      "description": "Vice-Chancellor (Interim), The Assam Royal Global University; Former VC, Dibrugarh University"
    },
    {
      "@type": "Person",
      "name": "Sri Ankur Pansari",
      "jobTitle": "Member",
      "description": "Executive Vice-President, Gyan Sagar Foundation"
    },
    {
      "@type": "Person",
      "name": "Sr. Adv. Angshuman Bora",
      "jobTitle": "Member",
      "description": "Sr. Advocate, Gauhati High Court Guwahati"
    },
    {
      "@type": "Person",
      "name": "Prof. (Dr) S. P. Singh",
      "jobTitle": "Member",
      "description": "Director General (Vice Chancellor), Kaushalya The Skill University, Ahmedabad"
    },
    {
      "@type": "Person",
      "name": "Ms. Harsha Pansari",
      "jobTitle": "Member, Gyan Sagar Foundation"
    },
    {
      "@type": "Person",
      "name": "Ms. Sikha Modi Pansari",
      "jobTitle": "Member, Gyan Sagar Foundation"
    },
    {
      "@type": "Person",
      "name": "Prof. (Dr.) Diganta Munshi",
      "jobTitle": "Member Secretary (Registrar – Administration)"
    }
  ]
}
</script>
@endverbatim
@endpush
