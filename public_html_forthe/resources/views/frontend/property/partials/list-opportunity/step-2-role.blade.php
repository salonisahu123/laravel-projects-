@php
    $selectedRole = old(
        'listing_role',
        $listingRole ?? ''
    );

    $roles = [
        'Owner',
        'Buyer',
        'Broker',
        'Consultant',
        'Operator',
        'Investor',
        'Landowner',
        'Developer',
        'Vendor',
    ];
@endphp

<div class="listing-step-two"
     id="listingStepTwo"
     style="display:none;">

    <div class="role-wrapper">

        <!-- Heading -->
        <div class="role-header">

            <h2>
                What role are you playing?
            </h2>

            <p>
                Your active login role is automatically selected.
            </p>

        </div>

<style>
.role-card.role-card-disabled {
    opacity: 0.55 !important;
    background-color: #f7f5f0 !important;
    border-color: #e2ddd3 !important;
    filter: grayscale(35%) !important;
    cursor: default !important;
}
.role-card.active {
    opacity: 1 !important;
    filter: none !important;
    border-color: #17362f !important;
    background-color: #ffffff !important;
    box-shadow: 0 4px 15px rgba(23, 54, 47, 0.15) !important;
}
</style>

        <!-- Role Grid -->
        @if($isPropertyRoleEligible)

    <div class="role-grid">

        @foreach($roles as $role)

            @php
                $isSelected = $selectedRole === $role;
                $isOtherDisabled = !empty($selectedRole) && !$isSelected;
            @endphp

            <div class="role-card {{ $isSelected ? 'active' : '' }} {{ $isOtherDisabled ? 'role-card-disabled' : '' }}"
                 data-role="{{ $role }}">

                <div class="role-icon">
                    <i class="fa-regular fa-user"></i>
                </div>

                <div class="role-text">
                    <h4>
                        @if($role === 'Vendor')
                            Vendor / Asset Buyer
                        @elseif($role === 'Buyer')
                            Buyer / Property Buyer
                        @else
                            {{ $role }}
                        @endif
                    </h4>
                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="role-ineligible-box">

        <h4>
            Your current role cannot create a property listing.
        </h4>

        <p>
            Complete property registration or switch to an eligible account.
        </p>

        <div class="role-ineligible-actions">

            <a href="{{ route('frontend.property.registration') }}"
               class="role-registration-btn">
        
                Complete Property Registration
        
            </a>
        
         <button type="button"
        class="role-switch-btn"
        onclick="document.getElementById('switchAccountLogoutForm').submit();">

    Switch Account

</button>
        
            <button type="button"
                    class="role-go-back-btn"
                    id="roleIneligibleGoBackBtn"
                    onclick="
                        const stepTwo = document.getElementById('listingStepTwo');
                        const header = document.querySelector('.listing-header');
                        const grid = document.querySelector('.listing-grid');
                        const footer = document.querySelector('.listing-footer');
                        if (stepTwo) stepTwo.style.display = 'none';
                        if (header) header.style.display = 'block';
                        if (grid) grid.style.display = 'grid';
                        if (footer) footer.style.display = 'flex';
                        document.getElementById('list-opportunity')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    ">
        
                Go Back
        
            </button>
        
        </div>

    </div>

@endif

        <input type="hidden"
               name="listing_role"
               id="selectedListingRole"
               value="{{ $selectedRole }}">

        @error('listing_role')
            <small class="text-danger">
                {{ $message }}
            </small>
        @enderror

        @guest
            <p class="text-danger mt-3 mb-0">
                Please login to continue.
            </p>
        @endguest

        <!-- Footer -->
        @if($isPropertyRoleEligible)

    <div class="role-footer">

        <button type="button"
                class="role-back-btn"
                id="roleBackBtn">

            <i class="fa-solid fa-arrow-left"></i>
            Back

        </button>

        <button type="button"
                class="role-next-btn"
                id="roleNextBtn">

            Continue

            <i class="fa-solid fa-arrow-right"></i>

        </button>

    </div>

@endif

    </div>

</div>