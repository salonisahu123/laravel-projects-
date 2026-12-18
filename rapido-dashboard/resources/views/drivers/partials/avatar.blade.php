@php
    $size = (int) ($size ?? 40);
    $fontSize = $fontSize ?? '0.9rem';
    $bg = $bg ?? '#fee2e2';
    $color = $color ?? '#dc2626';
    $fallbackToSelfie = (bool) ($fallbackToSelfie ?? false);
    $avatarUrl = $driver?->profileImageUrl($fallbackToSelfie);
    $initial = strtoupper(substr($driver->name ?? 'D', 0, 1));
@endphp

<div class="position-relative d-inline-flex align-items-center justify-content-center flex-shrink-0 {{ $wrapperClass ?? '' }}"
     style="width: {{ $size }}px; height: {{ $size }}px; border-radius: 50%; overflow: hidden; background: {{ $bg }}; color: {{ $color }}; font-weight: 700; font-size: {{ $fontSize }}; border: 1px solid rgba(15, 23, 42, 0.08);">
    @if($avatarUrl)
        <img src="{{ $avatarUrl }}"
             alt="{{ $driver->name ?? 'Driver' }}"
             style="width: 100%; height: 100%; object-fit: cover; display: block;"
             onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
        <span style="display: none; width: 100%; height: 100%; align-items: center; justify-content: center;">{{ $initial }}</span>
    @else
        <span style="display: flex; width: 100%; height: 100%; align-items: center; justify-content: center;">{{ $initial }}</span>
    @endif
</div>
