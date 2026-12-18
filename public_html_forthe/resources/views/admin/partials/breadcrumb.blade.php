<div class="ib-page-header">

    <div>
        <span class="ib-page-kicker">Admin Panel</span>

        <h4 class="ib-page-title">
            {{ $title ?? 'Page' }}
        </h4>
    </div>

    <nav aria-label="breadcrumb" class="ib-breadcrumb-wrap">
        <ol class="breadcrumb ib-breadcrumb mb-0">

            @foreach($breadcrumb as $item)

                @if(isset($item['url']))

                    <li class="breadcrumb-item">
                        <a href="{{ $item['url'] }}">
                            {{ $item['name'] }}
                        </a>
                    </li>

                @else

                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $item['name'] }}
                    </li>

                @endif

            @endforeach

        </ol>
    </nav>

</div>