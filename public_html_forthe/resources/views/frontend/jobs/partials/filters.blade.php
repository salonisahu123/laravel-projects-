<section class="premium-filter-section">

    <div class="main-container filter-wrapper">

        <form method="GET"
              action="{{ route('frontend.job.marketplace') }}"
              class="filter-card">

            <input type="hidden"
                   name="search"
                   value="{{ request('search') }}">

            <div class="filter-item">

                <label for="job_category_id">
                    Category
                </label>

                <div class="select-wrap">

                    <select id="job_category_id"
                            name="job_category_id">

                        <option value="">
                            All Categories
                        </option>

                        @foreach($jobCategories as $jobCategory)

                            <option value="{{ $jobCategory->id }}"
                                {{ request('job_category_id') == $jobCategory->id
                                    ? 'selected'
                                    : '' }}>

                                {{ $jobCategory->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            <div class="filter-item">

                <label for="location">
                    Location
                </label>

                <div class="select-wrap">

                    <input type="text"
                           id="location"
                           name="location"
                           value="{{ request('location') }}"
                           placeholder="City or state">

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
                || request()->filled('job_category_id')
                || request()->filled('job_type')
                || request()->filled('location')
            )

                <div class="filter-button-wrap">

                    <a href="{{ route('frontend.job.marketplace') }}"
                       class="filter-button">

                        <i class="fa-solid fa-rotate-left"></i>

                        Reset

                    </a>

                </div>

            @endif

        </form>

    </div>

</section>