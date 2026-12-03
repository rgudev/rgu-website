{{-- Global Search Modal --}}
<div class="search-modal" id="searchModal" role="dialog" aria-modal="true" aria-label="Global site search">
    <div class="search-modal-bg" id="searchModalBg"></div>
    <div class="search-modal-content">
        <button type="button" class="search-close-btn" id="searchCloseBtn" aria-label="Close Search">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
        <search>
            <div class="search-input-wrapper">
                <i class="bi bi-search search-modal-icon" aria-hidden="true"></i>
                <label for="globalSearchInput" class="visually-hidden">Search Royal Global University</label>
                <input
                    type="search"
                    placeholder="What are you looking for?"
                    id="globalSearchInput"
                    autocomplete="off"
                    autocorrect="off"
                    spellcheck="false"
                >
            </div>
        </search>
        <div class="search-suggestions">
            <span>Quick Links:</span>
            <a href="https://admissions.rgu.ac/">Admissions 2026</a>
            <a href="/admission-programs-fees-structure">Fee Structure</a>
            <a href="/placements-introduction">Placements</a>
            <a href="/hostel-life">Hostel Facilities</a>
        </div>
    </div>
</div>
