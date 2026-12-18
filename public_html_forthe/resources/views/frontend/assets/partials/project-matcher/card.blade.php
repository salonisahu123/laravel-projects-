<div class="matcher-card">

    <div class="matcher-card-top">

        <span class="matcher-badge">
            {{ $badge }}
        </span>

        <div class="matcher-icon">
            <i class="fa-solid {{ $icon }}"></i>
        </div>

    </div>

    <h3>{{ $title }}</h3>

    <ul class="matcher-meta">

        <li>
            <i class="fa-solid fa-location-dot"></i>
            {{ $location }}
        </li>

        <li>
            <i class="fa-solid fa-building"></i>
            {{ $keys }}
        </li>

        <li>
            <i class="fa-solid fa-circle-check"></i>
            {{ $condition }}
        </li>

    </ul>

    <div class="matcher-price">

        {{ $price }}

    </div>

    <div class="matcher-card-footer">

        <a href="#" class="matcher-view">

            View Details

        </a>

        <a href="#" class="matcher-enquiry">

            Enquire

        </a>

    </div>

</div>