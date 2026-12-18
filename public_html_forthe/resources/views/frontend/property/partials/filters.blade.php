<section class="premium-filter-section">

    <div class="main-container filter-wrapper">

        <form method="GET"
              action="{{ route('frontend.property.marketplace') }}"
              class="filter-card">

            <input type="hidden"
                   name="search"
                   value="{{ request('search') }}">

            <div class="filter-item">

                <label for="property_category_id">
                    Category
                </label>

                <div class="select-wrap">

                    <select id="property_category_id"
                            name="property_category_id">

                        <option value="">
                            All Categories
                        </option>

                        @foreach($propertyCategories as $propertyCategory)

                            <option value="{{ $propertyCategory->id }}"
                                {{ request('property_category_id') == $propertyCategory->id
                                    ? 'selected'
                                    : '' }}>

                                {{ $propertyCategory->name }}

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
                || request()->filled('property_category_id')
                || request()->filled('state_id')
            )

                <div class="filter-button-wrap">

                    <a href="{{ route('frontend.property.marketplace') }}"
                       class="filter-button">

                        <i class="fa-solid fa-rotate-left"></i>

                        Reset

                    </a>

                </div>

            @endif

        </form>

    </div>

</section>