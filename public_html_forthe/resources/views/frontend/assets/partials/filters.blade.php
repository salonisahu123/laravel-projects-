<section class="premium-filter-section">

    <div class="main-container filter-wrapper">

        <form method="GET"
              action="{{ route('frontend.asset.marketplace') }}"
              class="filter-card">

            <input type="hidden"
                   name="search"
                   value="{{ request('search') }}">

            <div class="filter-item">

                <label for="asset_category_id">
                    Category
                </label>

                <div class="select-wrap">

                    <select id="asset_category_id"
                            name="asset_category_id">

                        <option value="">
                            All Categories
                        </option>

                        @foreach($assetCategories as $assetCategory)

                            <option value="{{ $assetCategory->id }}"
                                {{ request('asset_category_id') == $assetCategory->id
                                    ? 'selected'
                                    : '' }}>

                                {{ $assetCategory->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            <div class="filter-item">

                <label for="state_id">
                    State
                </label>

                <div class="select-wrap">

                    <select id="state_id"
                            name="state_id">

                        <option value="">
                            All States
                        </option>

                        @foreach($states as $state)

                            <option value="{{ $state->id }}"
                                {{ request('state_id') == $state->id
                                    ? 'selected'
                                    : '' }}>

                                {{ $state->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            <div class="filter-button-wrap">

                <button type="submit"
                        class="filter-button">

                    <i class="fa-solid fa-sliders"></i>

                    Apply Filters

                </button>

            </div>

            @if(
                request()->filled('search')
                || request()->filled('asset_category_id')
                || request()->filled('state_id')
            )

                <div class="filter-button-wrap">

                    <a href="{{ route('frontend.asset.marketplace') }}"
                       class="filter-button">

                        <i class="fa-solid fa-rotate-left"></i>

                        Reset

                    </a>

                </div>

            @endif

        </form>

    </div>

</section>