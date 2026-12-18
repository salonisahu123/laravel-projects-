@php
    $selectedRole = old(
        'listing_role',
        $propertyListing->listing_role
            ?? $listingRole
            ?? ''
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
                The role associated with this property is selected below.
            </p>

        </div>

        <!-- Role Grid -->
        <div class="role-grid">

            @foreach($roles as $role)

                @php
                    $isSelected = $selectedRole === $role;
                    $isOtherDisabled = !empty($selectedRole) && !$isSelected;
                @endphp

                <div class="role-card {{ $isSelected ? 'active' : '' }} {{ $isOtherDisabled ? 'role-card-disabled' : '' }}"
                     data-role="{{ $role }}"
                     style="cursor:default;">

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

        <input type="hidden"
               name="listing_role"
               id="selectedListingRole"
               value="{{ $selectedRole }}">

        @error('listing_role')
            <small class="text-danger">
                {{ $message }}
            </small>
        @enderror

        <!-- Footer -->
        <div class="role-footer">

            <button type="button"
                    class="role-back-btn"
                    id="roleBackBtn">

                <i class="fa-solid fa-arrow-left"></i>
                Back

            </button>

            <button type="button"
                    class="role-next-btn"
                    id="roleNextBtn"
                    {{ empty($selectedRole) ? 'disabled' : '' }}>

                Continue

                <i class="fa-solid fa-arrow-right"></i>

            </button>

        </div>

    </div>

</div>