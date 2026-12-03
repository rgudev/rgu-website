    @sectionMissing('hide_top_bar')
    <div class="top-bar">
        <div class="top-bar-inner">
            <div class="top-links">
                <a href="/apply-phd-programme">Ph.D. Admission Open (Jan 2027) | </a>
                <a href="/nirf">NIRF | </a>
                <a id="phdTrackerLink" href="javascript:void(0)"> Track the status of your Ph.D. thesis | </a>
                <a href="/jobs-vacancies">Jobs Vacancies</a>
            </div>
        </div>
    </div>
    @endif
    <header class="header">
        <div class="header-inner">

            <div class="logo">
                <a href="/"><img src="/new-web/assets/logo/light-logo.png"
                        alt="Royal Global University Logo"></a>
            </div>

            <div class="header-actions-mobile">
                <a href="https://admissions.rgu.ac/" class="mobile-apply-btn">APPLY NOW</a>
                <!-- <div class="mobile-icon-btn" onclick="openSearch()">
                    <i class="bi bi-search"></i>
                </div> -->
                <div class="mobile-icon-btn" id="mobileMenuBtn">
                    <i class="bi bi-list"></i>
                </div>
            </div>

            <nav class="glass-nav" id="mainNav">
                <ul class="nav-list">
                    <li class="nav-item has-mega" data-mega="about">DISCOVER RGU <span
                            style="margin-left: 3px;">+</span>
                    </li>
                    <li class="nav-item has-mega" data-mega="academics">ACADEMICS <span
                            style="margin-left: 3px;">+</span>
                    </li>
                    <li class="nav-item has-mega" data-mega="admission">ADMISSION <span
                            style="margin-left: 3px;">+</span>
                    </li>
                    <li class="nav-item has-mega" data-mega="international">INTERNATIONAL <span
                            style="margin-left: 3px;">+</span></li>
                    <li class="nav-item has-mega" data-mega="campus">CAMPUS <span style="margin-left: 3px;">+</span>
                    </li>

                    <!-- <li class="icon" id="searchToggleBtn"><i class="bi bi-search"></i></li> -->
                    <li class="icon" id="menuToggle"><i class="bi bi-list"></i></li>
                </ul>

                <a href="https://admissions.rgu.ac/" class="apply-btn">
                    <i class="bi bi-envelope-open"></i> APPLY NOW
                </a>
            </nav>

        </div>

        {{-- mobile header --}}

        <div class="mobile-drawer" id="mobileDrawer">
            <div class="mobile-drawer-card">

                <!-- ABOUT RGU -->
                <div class="m-acc-item">
                    <div class="m-acc-header">ABOUT RGU <i class="bi bi-chevron-right"></i></div>
                    <div class="m-acc-content-wrapper">
                        <div class="m-acc-content">

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">ABOUT THE UNIVERSITY <i class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/preface" class="m-sub-acc-link">Preface</a>
                                        <a href="/vision-mission" class="m-sub-acc-link">Vision and
                                            Mission</a>
                                        <a href="/footprints" class="m-sub-acc-link">Royal Footprints</a>
                                        <a href="/360-tour" class="m-sub-acc-link">360° Tour</a>
                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">LEADERSHIP & GOVERNANCE <i class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/leadership" class="m-sub-acc-link">Leadership Team</a>
                                        <a href="/advisory-leadership" class="m-sub-acc-link">Advisory
                                            Leadership</a>
                                        <a href="/deans" class="m-sub-acc-link">Deans’ Corner</a>
                                        <a href="/chief-vigilance-officer" class="m-sub-acc-link">Chief
                                            Vigilance Officer</a>
                                        <a href="/governing-body" class="m-sub-acc-link">Governing
                                            Body</a>
                                        <a href="/board-of-management" class="m-sub-acc-link">Board of
                                            Management</a>
                                        <a href="/academic-council" class="m-sub-acc-link">Academic
                                            Council</a>
                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">STATUTORY COMMITTEES <i class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/internal-complaints-committee" class="m-sub-acc-link">Internal
                                            Complaints Committee</a>
                                        <a href="/university-research-committee" class="m-sub-acc-link">University
                                            Research Committee</a>
                                        <a href="/institutional-ethical-committee"
                                            class="m-sub-acc-link">Institutional Ethical Committee</a>
                                        <a href="/nss-advisory-committee" class="m-sub-acc-link">NSS
                                            Advisory Committee</a>
                                        <a href="/anti-ragging" class="m-sub-acc-link">Anti Ragging
                                            Committee</a>
                                        <a href="/proctorial" class="m-sub-acc-link">Proctorial
                                            Board</a>
                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">POLICIES & ADMINISTRATION <i
                                        class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/statutes-ordinance-policies" class="m-sub-acc-link">Statutes,
                                            Ordinance and Policies</a>
                                        <a href="/organogram-planning" class="m-sub-acc-link">Organogram
                                            and Planning</a>
                                        <a href="/self-disclosure" class="m-sub-acc-link">Public Self
                                            Disclosure</a>
                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">EXCELLENCE & COLLABORATIONS <i
                                        class="bi bi-chevron-down"></i></div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/recognition-accreditation" class="m-sub-acc-link">Recognition and
                                            Accreditation</a>
                                        <a href="/association-tieup" class="m-sub-acc-link">Associations
                                            and Tie Ups</a>
                                        <a href="/award" class="m-sub-acc-link">Awards and Honors</a>
                                        <a href="/top-recruiters" class="m-sub-acc-link">Top
                                            Recruiters</a>
                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">CAMPUS & STUDENT LIFE <i class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/facilities" class="m-sub-acc-link">Facilities</a>
                                        <a href="/social-outreach" class="m-sub-acc-link">Social
                                            Outreach</a>
                                        <a href="/diversity-inclusion" class="m-sub-acc-link">Diversity
                                            and Inclusion</a>
                                        <a href="/diversechoices" class="m-sub-acc-link">Diverse
                                            Choices</a>
                                        <a href="/strategic-location" class="m-sub-acc-link">Strategic
                                            Location</a>
                                        <a href="/success" class="m-sub-acc-link">Success Stories</a>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                <!-- ACADEMICS -->
                <div class="m-acc-item">
                    <div class="m-acc-header">ACADEMICS <i class="bi bi-chevron-right"></i></div>
                    <div class="m-acc-content-wrapper">
                        <div class="m-acc-content">

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">ACADEMICS <i class="bi bi-chevron-down"></i></div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/schools-rgu" class="m-sub-acc-link">Our Schools and
                                            Faculties</a>
                                        <a href="/phd" class="m-sub-acc-link">Doctoral Programme</a>
                                        <a href="/multi-disciplinary" class="m-sub-acc-link">Multidisciplinary
                                            Courses</a>
                                        <a href="/cisr" class="m-sub-acc-link">Centre for Interdisciplinary Study and Research (CISR)</a>
                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">STUDENT SUPPORT & DEVELOPMENT <i
                                        class="bi bi-chevron-down"></i></div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/net-set-gate-coaching" class="m-sub-acc-link">NET/SET/GATE
                                            Coaching</a>
                                        <a href="/workshops-guest-lectures" class="m-sub-acc-link">Guest
                                            Lectures/ Workshops</a>
                                        <a href="/teaching-practice" class="m-sub-acc-link">Teaching
                                            Practices</a>
                                        <a href="/human-resource-development-centre" class="m-sub-acc-link">RCHRD</a>
                                        <a href="/library-Resources" class="m-sub-acc-link">Library</a>
                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">RESEARCH & INNOVATION <i class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/innovation" class="m-sub-acc-link">Institution's Innovation Council (IIC-RGU)</a>
                                        <a href="/laboratories" class="m-sub-acc-link">Laboratories</a>
                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">GENERAL INFORMATION <i class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/achievements" class="m-sub-acc-link">Achievements</a>
                                        <a href="/academic-calendar" class="m-sub-acc-link">Academic
                                            Calendar</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- ADMISSIONS -->
                <div class="m-acc-item">
                    <div class="m-acc-header">ADMISSIONS <i class="bi bi-chevron-right"></i></div>
                    <div class="m-acc-content-wrapper">
                        <div class="m-acc-content">

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">ADMISSION OVERVIEW <i class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/faq" class="m-sub-acc-link">Admission FAQs</a>
                                        <a href="https://admissions.rgu.ac/" class="m-sub-acc-link">Apply Now</a>
                                        <a href="/admission-programs-fees-structure" class="m-sub-acc-link">Course
                                            Fee</a>
                                        <a href="/how-to-apply" class="m-sub-acc-link">How to Apply</a>
                                        <a href="/general-elective" class="m-sub-acc-link">General
                                            Elective</a>
                                        <a href="/schemes-differently-abled" class="m-sub-acc-link">Schemes for
                                            Differently-Abled</a>
                                        <a href="/programs" class="m-sub-acc-link">RGU Admission
                                            Eligibility & Selection
                                            Criteria</a>
                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">SCHOLARSHIP & FUNDING <i class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/scholarship&funding" class="m-sub-acc-link">Scholarships</a>
                                        <a href="/deans-listers" class="m-sub-acc-link">Dean's
                                            Lister</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- INTERNATIONAL -->
                <div class="m-acc-item">
                    <div class="m-acc-header">INTERNATIONAL <i class="bi bi-chevron-right"></i></div>
                    <div class="m-acc-content-wrapper">
                        <div class="m-acc-content">
                            <div class="m-sub-acc-content">
                                <a href="/international-faq" class="m-sub-acc-link">International
                                    FAQs</a>
                                <a href="/international-admission-guidelines" class="m-sub-acc-link">Admission
                                    Guidelines</a>
                                <a href="/frro-process" class="m-sub-acc-link">FRRO Process</a>
                                <a href="/how-to-apply-international" class="m-sub-acc-link">How to
                                    Apply</a>
                                <a href="/international-student-helpline" class="m-sub-acc-link">Student
                                    Helpline</a>
                                <a href="/campus-job" class="m-sub-acc-link">On Campus Job</a>
                                <a href="/pre-arrival" class="m-sub-acc-link">Pre/Post Arrival</a>
                                <a href="/scholarships-international" class="m-sub-acc-link">Scholarship
                                    for International Students</a>
                                <a href="/visa-information" class="m-sub-acc-link">Visa Information</a>
                                <a href="/why-india" class="m-sub-acc-link">Why India</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EXTRA MENU ITEMS (ADD BELOW EXISTING SECTIONS INSIDE mobile-drawer-card) -->
                <!-- CAMPUS -->
                <div class="m-acc-item">
                    <div class="m-acc-header">CAMPUS <i class="bi bi-chevron-right"></i></div>
                    <div class="m-acc-content-wrapper">
                        <div class="m-acc-content">

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">CAMPUS FACILITIES <i class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/banking-services" class="m-sub-acc-link">Banking
                                            Service</a>
                                        <a href="/department-store" class="m-sub-acc-link">Departmental
                                            Store</a>
                                        <a href="/hangout" class="m-sub-acc-link">Hangout</a>
                                        <a href="/medical-facility" class="m-sub-acc-link">Medical
                                            Facility</a>
                                        <a href="/laundry" class="m-sub-acc-link">Laundry</a>
                                        <a href="/salon" class="m-sub-acc-link">Salon</a>
                                        <a href="/stationary-store" class="m-sub-acc-link">Stationary
                                            Store</a>
                                        <a href="/guest-house" class="m-sub-acc-link">Guest House</a>

                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">STUDENT LIFE & ENGAGEMENT <i
                                        class="bi bi-chevron-down"></i></div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/clubs" class="m-sub-acc-link">Clubs</a>
                                        <a href="/student-affairs" class="m-sub-acc-link">Student
                                            Affairs</a>
                                        <a href="/student-gallery" class="m-sub-acc-link">Student
                                            Gallery</a>
                                        <a href="/happy-happening" class="m-sub-acc-link">Happy and
                                            Happening Campus</a>
                                        <a href="/royal-fests" class="m-sub-acc-link">Royal Fest</a>
                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">HOSTEL & ACCOMODATION <i class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/infrastructure" class="m-sub-acc-link">Infrastructure</a>
                                        <a href="/hostel-life" class="m-sub-acc-link">Hostel Life</a>
                                        <a target="_blank" href="/assets/img/pdf/Hostel%20Policy%20Rules%202024.pdf"
                                            class="m-sub-acc-link">Hostel Policy</a>
                                        <a target="_blank" href="/games&sports"
                                            class="m-sub-acc-link">Games And Sports</a>
                                    </div>
                                </div>
                            </div>

                            <div class="m-sub-acc-item">
                                <div class="m-sub-acc-header">NCC & NSS <i
                                        class="bi bi-chevron-down"></i>
                                </div>
                                <div class="m-sub-acc-content-wrapper">
                                    <div class="m-sub-acc-content">
                                        <a href="/national-cadet-corps" class="m-sub-acc-link">National
                                            Cadet Corps (NCC)</a>
                                        <a href="/national-service-scheme" class="m-sub-acc-link">National Service
                                            Scheme (NSS)</a>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- PLACEMENT -->
                <div class="m-acc-item">
                    <div class="m-acc-header">PLACEMENT <i class="bi bi-chevron-right"></i></div>
                    <div class="m-acc-content-wrapper">
                        <div class="m-acc-content">

                            <div class="m-sub-acc-content">
                                <a href="/placements-introduction" class="m-sub-acc-link">Introduction</a>
                                <a href="/placements-activities" class="m-sub-acc-link">Activities
                                    Undertaken</a>
                                <a href="/placements-facilities" class="m-sub-acc-link">Facilities
                                    Available</a>
                                <a href="/placements-process" class="m-sub-acc-link">Placement
                                    Process</a>
                                <a href="/placements-job-fairs" class="m-sub-acc-link">Job Fairs</a>
                                <a href="/placements-events" class="m-sub-acc-link">RCCR Events</a>
                                <a href="/top-recruiters" class="m-sub-acc-link">Recruiters</a>
                                <a href="/success" class="m-sub-acc-link">Testimonial</a>
                                <a href="/placement-contacts" class="m-sub-acc-link">Contacts</a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- CONVOCATION -->
                <div class="m-acc-item">
                    <div class="m-acc-header">CONVOCATION <i class="bi bi-chevron-right"></i></div>
                    <div class="m-acc-content-wrapper">
                        <div class="m-acc-content">

                            <div class="m-sub-acc-content">
                                <a href="/six-convocation" class="m-sub-acc-link">6th Convocation</a>
                                <a href="/convocation-fifth" class="m-sub-acc-link">5th Convocation</a>
                                <a href="/convocation-fourth" class="m-sub-acc-link">4th Convocation</a>
                                <a href="/convocation-third" class="m-sub-acc-link">3rd Convocation</a>
                                <a href="/convocation-second" class="m-sub-acc-link">2nd Convocation</a>
                                <a href="/convocation-first" class="m-sub-acc-link">1st Convocation</a>
                                <a href="/honoris-causa" class="m-sub-acc-link">Honoris Causa - Hall of
                                    Fame</a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- RESEARCH -->
                <div class="m-acc-item">
                    <a style="text-decoration: none;" href="/research-devlopment" class="m-acc-header">
                        RESEARCH
                    </a>
                </div>
                <div class="m-acc-item">
                    <a style="text-decoration: none;" href="/examinations" class="m-acc-header">
                        EXAMINATION
                    </a>
                </div>
                <div class="m-acc-item mb-5">
                    <a style="text-decoration: none;" href="/jobs-vacancies" class="m-acc-header">
                        JOBS VACANCIES
                    </a>
                </div>


                <a href="https://rgu.renocampus.com/hr/staff" class="erp-btn m-5 ">ERP LOGIN</a>

            </div>
        </div>
        {{-- end mobile header --}}

    </header>

    <div class="mega-menu" id="mega-about">
        <div class="mega-inner">

            <div class="mega-column mega-left">
                <ul>
                    <li class="mega-trigger active" data-target="about-1">
                        <a href="#">ABOUT THE UNIVERSITY <span>→</span></a>
                    </li>
                    <li class="mega-trigger" data-target="about-2">
                        <a href="#">LEADERSHIP & GOVERNANCE <span>→</span></a>
                    </li>
                    <li class="mega-trigger" data-target="about-3">
                        <a href="#">STATUTORY COMMITTEES <span>→</span></a>
                    </li>
                    <li class="mega-trigger" data-target="about-4">
                        <a href="#">POLICIES & ADMINISTRATION <span>→</span></a>
                    </li>
                    <li class="mega-trigger" data-target="about-5">
                        <a href="#">EXCELLENCE & COLLABORATIONS <span>→</span></a>
                    </li>
                    <li class="mega-trigger" data-target="about-6">
                        <a href="#">CAMPUS & STUDENT LIFE <span>→</span></a>
                    </li>
                </ul>
            </div>

            <div class="mega-right">

                <div class="mega-content active" data-content="about-1">
                    <ul>
                        <li><a href="/preface">Preface</a></li>
                        <li><a href="/vision-mission">Vision and Mission</a></li>
                        <li><a href="/footprints">Royal Footprints</a></li>
                        <li><a href="/360-tour">360° Tour</a></li>
                    </ul>
                </div>

                <div class="mega-content" data-content="about-2">
                    <ul>
                        <li><a href="/leadership">Leadership Team</a></li>
                        <li><a href="/advisory-leadership">Advisory Leadership</a></li>
                        <li><a href="/deans">Deans’ Corner</a></li>
                        <li><a href="/chief-vigilance-officer">Chief Vigilance Officer</a></li>
                        <li><a href="/governing-body">Governing Body</a></li>
                        <li><a href="/board-of-management">Board of Management</a></li>
                        <li><a href="/academic-council">Academic Council</a></li>
                    </ul>
                </div>

                <div class="mega-content" data-content="about-3">
                    <ul>
                        <li><a href="/internal-complaints-committee">Internal Complaints Committee</a>
                        </li>
                        <li><a href="/university-research-committee">University Research Committee</a>
                        </li>
                        <li><a href="/institutional-ethical-committee">Institutional Ethical
                                Committee</a>
                        </li>
                        <li><a href="/nss-advisory-committee">NSS Advisory Committee</a></li>
                        <li><a href="/anti-ragging">Anti Ragging Committee</a></li>
                        <li><a href="/proctorial">Proctorial Board</a></li>
                    </ul>
                </div>

                <div class="mega-content" data-content="about-4">
                    <ul>
                        <li><a href="/statutes-ordinance-policies">Statutes, Ordinance and Policies</a>
                        </li>
                        <li><a href="/organogram-planning">Organogram and Planning</a></li>
                        <li><a href="/self-disclosure">Public Self Disclosure</a></li>
                    </ul>
                </div>

                <div class="mega-content" data-content="about-5">
                    <ul>
                        <li><a href="/recognition-accreditation">Recognition and Accreditation</a></li>
                        <li><a href="/association-tieup">Associations and Tie Ups</a></li>
                        <li><a href="/bhupen-hazarika-CFC">Dr. Bhupen Hazarika Centre for Creativity</a></li>
                        <li><a href="/award">Awards and Honors</a></li>
                        <li><a href="/top-recruiters">Top Recruiters</a></li>
                    </ul>
                </div>

                <div class="mega-content" data-content="about-6">
                    <ul>
                        <li><a href="/facilities">Facilities</a></li>
                        <li><a href="/social-outreach">Social Outreach</a></li>
                        <li><a href="/diversity-inclusion">Diversity and Inclusion</a></li>
                        <li><a href="/diversechoices">Diverse Choices</a></li>
                        <li><a href="/strategic-location">Strategic Location</a></li>
                        <li><a href="/success">Success Stories</a></li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="mega-bottom">
            <div class="mega-bottom-inner">
                <h2>Get Amazing Experience With Us</h2>
                <a href="/admission-programs-fees-structure" class="mega-cta">EXPLORE COURSES</a>
            </div>
        </div>
    </div>

    <div class="mega-menu" id="mega-academics">
        <div class="mega-inner">

            <!-- LEFT -->
            <div class="mega-column mega-left">
                <ul>
                    <li class="mega-trigger active" data-target="acad-1">
                        <a href="#">ACADEMICS <span>→</span></a>
                    </li>
                    <li class="mega-trigger" data-target="acad-2">
                        <a href="#">STUDENT SUPPORT & DEVELOPMENT <span>→</span></a>
                    </li>
                    <li class="mega-trigger" data-target="acad-3">
                        <a href="#">RESEARCH & INNOVATION <span>→</span></a>
                    </li>

                    <li class="mega-trigger" data-target="acad-5">
                        <a href="#">GENERAL INFORMATION <span>→</span></a>
                    </li>
                </ul>
            </div>

            <!-- RIGHT -->
            <div class="mega-right">

                <div class="mega-content active" data-content="acad-1">
                    <ul>
                        <li><a href="/schools-rgu">Our Schools and Faculties</a></li>
                        <li><a href="/phd">Doctoral Programme</a></li>
                        <li><a href="/multi-disciplinary">Multidisciplinary/ Interdisciplinary
                                Courses</a>
                        </li>
                        <li><a href="/cisr">Centre for Interdisciplinary Study and Research (CISR)</a>
                        </li>
                    </ul>
                </div>

                <div class="mega-content" data-content="acad-2">
                    <ul>
                        <li><a href="/net-set-gate-coaching">NET/SET/GATE Coaching</a></li>
                        <li><a href="/workshops-guest-lectures">Guest Lectures/ Workshops</a></li>
                        <li><a href="/teaching-practice">Teaching Practices</a></li>
                        <li><a href="/library-Resources">Library</a></li>
                        <li><a href="/human-resource-development-centre">Royal Centre For Human Resource
                                Development (RCHRD)</a></li>
                    </ul>
                </div>

                <div class="mega-content" data-content="acad-3">
                    <ul>
                        <li><a href="/laboratories">Laboratories</a></li>
                        <li><a href="/innovation">Institution's Innovation Council (IIC-RGU)</a></li>

                    </ul>
                </div>


                <div class="mega-content" data-content="acad-5">
                    <ul>
                        <li><a href="/achievements">Achievements</a></li>
                        <li><a href="/academic-calendar">Academic Calendar</a></li>
                    </ul>
                </div>

            </div>
        </div>

        <!-- BOTTOM -->
        <div class="mega-bottom">
            <div class="mega-bottom-inner">
                <h2>Shape Your Future With Us</h2>
                <a href="/admission-programs-fees-structure" class="mega-cta">VIEW ALL PROGRAMS</a>
            </div>
        </div>
    </div>

    <div class="mega-menu" id="mega-admission">
        <div class="mega-inner">

            <!-- LEFT -->
            <div class="mega-column mega-left">
                <ul>
                    <li class="mega-trigger active" data-target="res-1">
                        <a href="#">ADMISSION OVERVIEW <span>→</span></a>
                    </li>
                    <li class="mega-trigger" data-target="res-2">
                        <a href="#">SCHOLARSHIP & FUNDING <span>→</span></a>
                    </li>

                </ul>
            </div>

            <!-- RIGHT -->
            <div class="mega-right">

                <div class="mega-content active" data-content="res-1">
                    <ul>
                        <li><a href="/faq">Admission FAQs</a></li>
                        <li><a href="https://admissions.rgu.ac/">Apply Now!</a></li>
                        <li><a href="/admission-programs-fees-structure">Course Fee</a></li>
                        <li><a href="/how-to-apply">How to Apply?</a></li>
                        <li><a href="/general-elective">General Elective</a></li>
                        <li><a href="/schemes-differently-abled">Schemes for Differently-Abled</a></li>
                        <li><a href="/programs">RGU Admission Eligibility & Selection Criteria</a></li>
                    </ul>
                </div>

                <div class="mega-content" data-content="res-2">
                    <ul>
                        <li><a href="/scholarship&funding">Scholarships</a></li>
                        <li><a href="/deans-listers">Dean's Lister</a></li>
                    </ul>
                </div>

            </div>
        </div>

        <!-- BOTTOM -->
        <div class="mega-bottom">
            <div class="mega-bottom-inner">
                <h2>Join the Best University!</h2>
                <a href="https://admissions.rgu.ac/" class="mega-cta">APPLY NOW</a>
            </div>
        </div>
    </div>

    <div class="mega-menu" id="mega-international">
        <div class="mega-inner">
            <!-- <div class="mega-column mega-left">
                <ul>
                    <li class="mega-trigger active" data-target="intl-1">INTERNATIONAL <span>→</span></li>
                </ul>
            </div> -->
            <div class="mega-right">
                <div class="mega-content active" data-content="intl-1">
                    <ul>
                        <li><a href="/international-faq">International FAQs</a></li>
                        <li><a href="/international-admission-guidelines">International Admission
                                Guidelines</a></li>
                        <li><a href="/frro-process">FRRO Process</a></li>
                        <li><a href="/how-to-apply-international">How to Apply?</a></li>
                        <li><a href="/international-student-helpline">International Student Helpline</a>
                        </li>
                        <li><a href="/campus-job">On Campus Job</a></li>
                        <li><a href="/pre-arrival">Pre-Arrival, Post-Arrival</a></li>
                        <li><a href="/scholarships-international">Scholarship for International
                                Students</a>
                        </li>
                        <li><a href="/visa-information">Visa Information</a></li>
                        <li><a href="/why-india">Why India?</a></li>
                    </ul>
                </div>

            </div>
        </div>
        <div class="mega-bottom">
            <div class="mega-bottom-inner">
                <h2>Go Global With RGU</h2>
                <a href="https://admissions.rgu.ac/" class="mega-cta">EXPLORE OPPORTUNITIES</a>
            </div>
        </div>
    </div>

    <div class="mega-menu" id="mega-campus">
        <div class="mega-inner">
            <!-- LEFT -->
            <div class="mega-column mega-left">
                <ul>

                    <li class="mega-trigger active" data-target="camp-1">
                        <a href="#">CAMPUS FACILITIES <span>→</span></a>
                    </li>

                    <li class="mega-trigger" data-target="camp-2">
                        <a href="#">STUDENT LIFE & ENGAGEMENT <span>→</span></a>
                    </li>

                    <li class="mega-trigger" data-target="camp-3">
                        <a href="#">HOSTEL & ACCOMMODATION <span>→</span></a>
                    </li>

                    <li class="mega-trigger" data-target="camp-4">
                        <a href="#">NCC & NSS <span>→</span></a>
                    </li>

                </ul>
            </div>

            <div class="mega-right">
                <div class="mega-content active" data-content="camp-1">
                    <ul>
                        <li><a href="/banking-services">Banking Service</a></li>
                        <li><a href="/department-store">Departmental Store</a></li>
                        <li><a href="/hangout">Hangout</a></li>
                        <li><a href="/medical-facility">Medical Facility</a></li>
                        <li><a href="/laundry">Laundry</a></li>
                        <li><a href="/salon">Salon</a></li>
                        <li><a href="/stationary-store">Stationary Store</a></li>
                        <li><a href="/guest-house">Guest House</a></li>
                    </ul>
                </div>

                <div class="mega-content" data-content="camp-2">
                    <ul>
                        <li><a href="/clubs">Clubs</a></li>
                        <li><a href="/student-affairs">Student Affairs</a></li>
                        <li><a href="/student-gallery">Student Gallery</a></li>
                        <li><a href="/happy-happening">Happy And Happening Campus</a></li>
                        <li><a href="/royal-fests">Royal Fest</a></li>
                    </ul>
                </div>

                <div class="mega-content" data-content="camp-3">
                    <ul>
                        <li><a href="/infrastructure">Infrastructure</a></li>
                        <li><a href="/hostel-life">Hostel Life</a></li>
                        <li><a href="/assets/img/pdf/Hostel%20Policy%20Rules%202024.pdf">Hostel
                                Policy</a>
                        </li>
                        <li><a href="/games&sports">Games And Sports</a></li>
                    </ul>
                </div>

                <div class="mega-content" data-content="camp-4">
                    <ul>
                        <li><a href="/national-cadet-corps">National Cadet Corps (NCC)</a></li>
                        <li><a href="/national-service-scheme">National Service Scheme (NSS)</a></li>
                    </ul>
                </div>

            </div>
        </div>
        <div class="mega-bottom">
            <div class="mega-bottom-inner">
                <h2>Experience The Best Campus Life</h2>
                <a href="/360-tour" class="mega-cta">TAKE A VIRTUAL TOUR</a>
            </div>
        </div>
    </div>

    <div class="menu-dropdown" id="menuDropdown">
        <ul class="dropdown-links">

             <!-- Ph.D. Cell -->
            <li>
                <a href="/phd">
                    DOCTORAL PROGRAMME <span>↗</span>
                </a>
            </li>

            <!-- RESEARCH -->
            <li>
                <a href="/research-devlopment">
                    RESEARCH <span>↗</span>
                </a>
            </li>

            <!-- Examination -->
            <li>
                <a href="/examinations">
                    EXAMINATION <span>↗</span>
                </a>
            </li>

            <!-- PLACEMENT -->
            <li class="dropdown-item">
                <a href="#" class="dropdown-toggle">
                    PLACEMENT
                </a>
                <ul class="dropdown-submenu">
                    <li><a href="/placements-introduction">Introduction</a></li>
                    <li><a href="/placements-activities">Activities Undertaken</a></li>
                    <li><a href="/placements-facilities">Facilities Available</a></li>
                    <li><a href="/placements-process">Placement Process</a></li>
                    <li><a href="/placements-job-fairs">Job Fairs</a></li>
                    <li><a href="/placements-events">RCCR Events</a></li>
                    <li><a href="/top-recruiters">Recruiters</a></li>
                    <li><a href="/success">Testimonial</a></li>
                    <li><a href="/placement-contacts">Contacts</a></li>
                </ul>
            </li>

            <!-- CONVOCATION -->
            <li class="dropdown-item">
                <a href="#" class="dropdown-toggle">
                    CONVOCATION
                </a>
                <ul class="dropdown-submenu">
                    <li><a href="/six-convocation">6th Convocation</a></li>
                    <li><a href="/convocation-fifth">5th Convocation</a></li>
                    <li><a href="/convocation-fourth">4th Convocation</a></li>
                    <li><a href="/convocation-third">3rd Convocation</a></li>
                    <li><a href="/convocation-second">2nd Convocation</a></li>
                    <li><a href="/convocation-first">1st Convocation</a></li>
                    <li><a href="/honoris-causa">Honoris Causa - Hall of Fame</a></li>
                </ul>
            </li>

        </ul>

        <div class="dropdown-buttons">
            <a href="https://rgu.renocampus.com/hr/staff" class="erp-btn">ERP LOGIN</a>
            <a href="https://m365.cloud.microsoft/?auth=2" class="staff-btn">STAFF LOGIN</a>
        </div>
    </div>
