<section class="af-section">
    <div class="af-container">
        <div class="af-box">

            {{-- ── Row 1 : Dropdowns ── --}}
            <div class="af-row">

                {{-- State --}}
                <div class="af-group">
                    <label class="af-label" for="af_state">STATE</label>
                    <div class="af-select-wrap">
                        <select id="af_state" class="af-select" name="state_id">
                            <option value="">All States</option>
                            @foreach($states as $state)
                                <option value="{{ $state->id }}"
                                    {{ request('state_id') == $state->id ? 'selected' : '' }}>
                                    {{ $state->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="af-select-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                </div>

                {{-- District --}}
                <div class="af-group">
                    <label class="af-label" for="af_district">DISTRICT</label>
                    <div class="af-select-wrap">
                        <select id="af_district" class="af-select" name="district_id">
                            <option value="">All Districts</option>
                            @foreach($districts as $district)
                                <option value="{{ $district->id }}"
                                    {{ request('district_id') == $district->id ? 'selected' : '' }}>
                                    {{ $district->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="af-select-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                </div>

                {{-- Price Range --}}
                <div class="af-group">
                    <label class="af-label" for="af_price">PRICE RANGE</label>
                    <div class="af-select-wrap">
                        <select id="af_price" class="af-select" name="price_range">
                            <option value="">Any</option>
                            <option value="under_2"    {{ request('price_range') === 'under_2'    ? 'selected' : '' }}>&lt; ₹2 L</option>
                            <option value="2_10"       {{ request('price_range') === '2_10'       ? 'selected' : '' }}>₹2 – 10 L</option>
                            <option value="10_25"      {{ request('price_range') === '10_25'      ? 'selected' : '' }}>₹10 – 25 L</option>
                            <option value="25_plus"    {{ request('price_range') === '25_plus'    ? 'selected' : '' }}>₹25 L +</option>
                            <option value="on_request" {{ request('price_range') === 'on_request' ? 'selected' : '' }}>On Request</option>
                        </select>
                        <span class="af-select-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                </div>

                {{-- Asset Age --}}
                <div class="af-group">
                    <label class="af-label" for="af_age">ASSET AGE</label>
                    <div class="af-select-wrap">
                        <select id="af_age" class="af-select" name="asset_age">
                            <option value="">Any</option>
                            <option value="under_2" {{ request('asset_age') === 'under_2' ? 'selected' : '' }}>&lt; 2 yrs</option>
                            <option value="2_5"     {{ request('asset_age') === '2_5'     ? 'selected' : '' }}>2 – 5 yrs</option>
                            <option value="5_8"     {{ request('asset_age') === '5_8'     ? 'selected' : '' }}>5 – 8 yrs</option>
                            <option value="8_plus"  {{ request('asset_age') === '8_plus'  ? 'selected' : '' }}>8 yrs +</option>
                        </select>
                        <span class="af-select-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                </div>

            </div>{{-- /af-row --}}

            {{-- ── CATEGORY chips ── --}}
            <div class="af-chip-section">
                <span class="af-chip-label">CATEGORY</span>
                <div class="af-chips">
                    <button type="button"
                        class="af-chip {{ !request('asset_category_id') ? 'af-chip--active' : '' }}"
                        data-param="asset_category_id" data-value="">All</button>
                    @foreach($assetCategories as $cat)
                        <button type="button"
                            class="af-chip {{ request('asset_category_id') == $cat->id ? 'af-chip--active' : '' }}"
                            data-param="asset_category_id" data-value="{{ $cat->id }}">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- ── CONDITION + SHOW chips ── --}}
            <div class="af-chip-section af-chip-section--inline">

                <span class="af-chip-label">CONDITION</span>
                <div class="af-chips">
                    @foreach(['', 'New', 'Excellent', 'Good', 'Fair', 'Needs Repair'] as $cond)
                        <button type="button"
                            class="af-chip {{ request('condition', '') === $cond ? 'af-chip--active' : '' }}"
                            data-param="condition" data-value="{{ $cond }}">
                            {{ $cond === '' ? 'Any' : $cond }}
                        </button>
                    @endforeach
                </div>

                <span class="af-chip-label af-chip-label--show">SHOW</span>
                <div class="af-chips">
                    <button type="button"
                        class="af-chip {{ request('show_filter') === 'verified' ? 'af-chip--active' : '' }}"
                        data-param="show_filter" data-value="verified">Verified only</button>
                    <button type="button"
                        class="af-chip {{ request('show_filter') === 'inspection' ? 'af-chip--active' : '' }}"
                        data-param="show_filter" data-value="inspection">Inspection available</button>
                    <button type="button"
                        class="af-chip {{ request('show_filter') === 'bulk' ? 'af-chip--active' : '' }}"
                        data-param="show_filter" data-value="bulk">Bulk / Packages</button>
                </div>

            </div>

            {{-- ── Footer ── --}}
            <div class="af-footer">
                <span class="af-count" id="af-count">
                    <strong>{{ $assetListings->total() }}</strong> assets shown
                </span>
                <button type="button" class="af-reset" id="af-reset-btn">
                    <i class="fa-solid fa-rotate-left"></i> Reset Filters
                </button>
            </div>

        </div>{{-- /af-box --}}
    </div>{{-- /af-container --}}
</section>

<script>
(function () {
    /* ── Current filter state ── */
    const params = {
        state_id:          '{{ request("state_id", "") }}',
        district_id:       '{{ request("district_id", "") }}',
        price_range:       '{{ request("price_range", "") }}',
        asset_age:         '{{ request("asset_age", "") }}',
        asset_category_id: '{{ request("asset_category_id", "") }}',
        condition:         '{{ request("condition", "") }}',
        show_filter:       '{{ request("show_filter", "") }}',
    };

    const baseUrl = '{{ route("frontend.asset.marketplace") }}';

    /* ── AJAX fetch ── */
    function applyFilters() {
        const qs = new URLSearchParams();
        Object.entries(params).forEach(([k, v]) => { if (v !== '') qs.set(k, v); });

        fetch(baseUrl + (qs.toString() ? '?' + qs.toString() : ''), {
            headers: { 'X-Asset-Filter': '1', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            const grid = document.getElementById('assetOpportunityResults');
            const pag  = document.getElementById('assetPagination');
            const cnt  = document.getElementById('af-count');
            if (grid) grid.innerHTML = data.html;
            if (pag)  pag.innerHTML  = data.pagination;
            if (cnt)  cnt.innerHTML  = '<strong>' + data.count + '</strong> assets shown';
            history.replaceState(null, '', baseUrl + (qs.toString() ? '?' + qs.toString() : ''));
        })
        .catch(() => {});
    }

    /* ── Dropdowns ── */
    const dropMap = {
        af_state:    'state_id',
        af_district: 'district_id',
        af_price:    'price_range',
        af_age:      'asset_age',
    };
    Object.keys(dropMap).forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('change', function () {
            params[dropMap[id]] = this.value;
            if (id === 'af_state') {
                params.district_id = '';
                loadDistricts(this.value);
            }
            applyFilters();
        });
    });

    /* ── Chip buttons ── */
    document.querySelectorAll('.af-chip[data-param]').forEach(btn => {
        btn.addEventListener('click', function () {
            const p = this.dataset.param;
            const v = this.dataset.value;

            document.querySelectorAll('.af-chip[data-param="' + p + '"]')
                .forEach(s => s.classList.remove('af-chip--active'));

            if (params[p] === v && v !== '') {
                params[p] = '';
                /* re-activate "All" chip in this group if present */
                const allBtn = document.querySelector('.af-chip[data-param="' + p + '"][data-value=""]');
                if (allBtn) allBtn.classList.add('af-chip--active');
            } else {
                this.classList.add('af-chip--active');
                params[p] = v;
            }
            applyFilters();
        });
    });

    /* ── Reset ── */
    document.getElementById('af-reset-btn')?.addEventListener('click', function () {
        Object.keys(params).forEach(k => params[k] = '');

        ['af_state', 'af_district', 'af_price', 'af_age'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });

        const distSel = document.getElementById('af_district');
        if (distSel) distSel.innerHTML = '<option value="">All Districts</option>';

        document.querySelectorAll('.af-chip[data-param]').forEach(btn => {
            btn.classList.remove('af-chip--active');
            if (btn.dataset.value === '') btn.classList.add('af-chip--active');
        });

        applyFilters();
    });

    /* ── Dynamic district load ── */
    function loadDistricts(stateId) {
        const distSel = document.getElementById('af_district');
        if (!distSel) return;
        distSel.innerHTML = '<option value="">All Districts</option>';
        if (!stateId) return;

        fetch('{{ url("/asset-registration/districts") }}/' + stateId, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            (data.districts || data || []).forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.id;
                opt.textContent = d.name;
                distSel.appendChild(opt);
            });
        })
        .catch(() => {});
    }
})();
</script>