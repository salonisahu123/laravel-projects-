
<link rel="stylesheet" href="{{ asset('admin/assets/css/my-profile/achievementpage.css') }}">

<section id="candidateAchievements" class="achievement-page">

    <div class="achievement-wrapper">

        <!--====================================-->
        <!-- Left Form -->
        <!--====================================-->

        <div class="achievement-form-card">

            <div class="achievement-card-header">

                <h3>Add an achievement</h3>

            </div>

            <!-- Achievement Suggestions -->

            <div class="achievement-chip-group">

                <button type="button" class="achievement-chip">
                    Increased ARR
                </button>

                <button type="button" class="achievement-chip">
                    Improved guest reviews
                </button>

                <button type="button" class="achievement-chip">
                    Reduced food cost
                </button>

                <button type="button" class="achievement-chip">
                    Reduced attrition
                </button>

                <button type="button" class="achievement-chip">
                    Managed pre-opening
                </button>

                <button type="button" class="achievement-chip">
                    Built SOPs
                </button>

                <button type="button" class="achievement-chip">
                    Improved OTA ranking
                </button>

                <button type="button" class="achievement-chip">
                    Stabilised team
                </button>

            </div>

            <!--===============================-->
            <!-- Form -->
            <!--===============================-->

            <form class="achievement-form">

                <!-- Title -->

                <div class="achievement-field">

                    <label>Title</label>

                    <input
                        type="text"
                        placeholder="">

                </div>


                <!-- Area -->

                <div class="achievement-row">

                    <div class="achievement-field">

                        <label>Area</label>

                        <input
                            type="text"
                            placeholder="">

                    </div>

                    <div class="achievement-field">

                        <label>Property type</label>

                        <select>

                            <option>Select...</option>

                            <option>Hotel</option>

                            <option>Resort</option>

                            <option>Business Hotel</option>

                            <option>Boutique Resort</option>

                        </select>

                    </div>

                </div>


                <!-- Problem Before -->

                <div class="achievement-field">

                    <label>Problem before</label>

                    <textarea
                        rows="3"></textarea>

                </div>


                <!-- Personal Role -->

                <div class="achievement-field">

                    <label>Your personal role</label>

                    <textarea
                        rows="3"></textarea>

                </div>


                <!-- Action Taken -->

                <div class="achievement-field">

                    <label>Action taken</label>

                    <textarea
                        rows="3"></textarea>

                </div>


                <!-- Measurable Result -->

                <div class="achievement-field">

                    <label>Measurable result</label>

                    <textarea
                        rows="3"
                        placeholder="e.g. Review 4.1 → 4.5 in 6 months"></textarea>

                </div>

                <!--================================-->
                <!-- Bottom Fields -->
                <!--================================-->

                <div class="achievement-row">

                    <div class="achievement-field">

                        <label>Period</label>

                        <input
                            type="text"
                            placeholder="">

                    </div>

                    <div class="achievement-field">

                        <label>Who can corroborate?</label>

                        <input
                            type="text"
                            placeholder="">

                    </div>

                </div>


                <div class="achievement-row">

                    <div class="achievement-field">

                        <label>Proof available?</label>

                        <input
                            type="text"
                            placeholder="">

                    </div>

                    <div class="achievement-field">

                        <label>What you learned</label>

                        <input
                            type="text"
                            placeholder="">

                    </div>

                </div>


                <!--================================-->
                <!-- Add Button -->
                <!--================================-->

                <div class="achievement-submit">

                    <button
                        type="button"
                        class="achievement-add-btn">

                        <i class="fa-solid fa-plus"></i>

                        Add

                    </button>

                </div>

            </form>

        </div>


        <!--====================================-->
        <!-- Right Side Evidence -->
        <!--====================================-->

        <div class="achievement-sidebar">

            <div class="achievement-sidebar-header">

                <h3>

                    Your evidence

                    <span class="achievement-count" id="achievementsCount">

                        {{ $achievements->count() }}

                    </span>

                </h3>

            </div>

            <div id="achievementsList">
                @forelse($achievements as $ach)
                    <div class="evidence-card" id="achievementCard{{ $ach->id }}" data-id="{{ $ach->id }}">

                        <div class="evidence-top">

                            <h4>

                                {{ $ach->title }}

                            </h4>

                            @if($ach->is_measurable)
                                <span class="evidence-badge">

                                    <i class="fa-solid fa-circle-check"></i>

                                    Measurable

                                </span>
                            @else
                                <span class="evidence-metric">

                                    Add metric

                                </span>
                            @endif

                        </div>

                        <p>

                            {{ $ach->area ?? $jobSeeker->department ?? 'Front Office' }} · {{ $ach->property_type ?? 'Hotel' }}

                        </p>

                        @if($ach->context || $ach->metric_value)
                            <small>

                                {{ $ach->context ?: $ach->metric_value }}

                            </small>
                        @endif

                        <button
                            type="button"
                            class="evidence-delete"
                            onclick="handleDeleteAchievement({{ $ach->id }})">

                            <i class="fa-regular fa-trash-can"></i>

                        </button>

                    </div>
                @empty
                    <div class="text-center py-4 text-muted" id="noAchievementsMsg" style="padding: 25px 15px; border: 1px dashed #e2d6c8; border-radius: 14px;">
                        <i class="fa-solid fa-award fa-2x mb-2 text-muted"></i>
                        <p class="mb-0">No achievements added yet. Fill the form to add your evidence.</p>
                    </div>
                @endforelse
            </div>

        </div>

    </div>

</section>
<script src="{{ asset('admin/assets/js/achievementpage.js') }}"></script>

