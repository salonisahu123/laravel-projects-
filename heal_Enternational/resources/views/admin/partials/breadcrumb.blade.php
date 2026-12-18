<div class="d-flex justify-content-between align-items-center mb-3">

    {{-- PAGE TITLE --}}
    <h4 class="mb-0 fw-bold" style="color:#53a92c;">
        {{ $title ?? 'Page' }}
    </h4>

    {{-- BREADCRUMB --}}
    <nav aria-label="breadcrumb">

        <ol class="breadcrumb mb-0"
            style="background: transparent; padding: 0;">

            @foreach($breadcrumb as $item)

                @if(isset($item['url']))

                    <li class="breadcrumb-item">

                        <a href="{{ $item['url'] }}"
                           style="color:#6c757d; text-decoration:none;">

                            {{ $item['name'] }}

                        </a>

                    </li>

                @else

                    <li class="breadcrumb-item active"
                        aria-current="page">

                        <span style="color:#53a92c; font-weight:600;">

                            {{ $item['name'] }}

                        </span>

                    </li>

                @endif

            @endforeach

        </ol>

    </nav>

</div>