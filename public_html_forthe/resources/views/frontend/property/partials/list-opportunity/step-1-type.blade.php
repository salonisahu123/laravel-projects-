<div class="listing-wrapper">

        <!-- Heading -->
        <div class="listing-header">
            <h2>What would you like to list?</h2>
            <p>
                Pick the closest match — we'll show only the form that fits it.
            </p>
        </div>

        <!-- Cards -->
        <div class="listing-grid">

    @forelse($propertyCategories as $category)

        <div class="listing-card"
             data-category-id="{{ $category->id }}"
             data-value="{{ $category->slug }}"
             data-category-name="{{ $category->name }}">

            <div class="listing-icon">
                <i class="fa-regular fa-building"></i>
            </div>

            <div class="listing-content">
                <h4>{{ $category->name }}</h4>

                <span>
                    {{ $category->description ?? 'Hospitality Opportunity' }}
                </span>
            </div>

        </div>

    @empty

        <div class="listing-empty">
            No active property categories available.
        </div>

    @endforelse

</div>

<input type="hidden"
       name="property_category_id"
       id="selectedPropertyCategoryId">

        <!-- Footer -->

        <div class="listing-footer">

            <div class="listing-step">
                <strong>Step 1 of 5</strong>
                <span>• What</span>
            </div>

            <button type="button"
                    class="listing-next-btn"
                    id="listingNextBtn">
                Continue
                <i class="fa-solid fa-arrow-right-long"></i>
            </button>

        </div>

    </div>