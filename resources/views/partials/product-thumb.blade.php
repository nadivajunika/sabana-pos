@php
    $imageUrl = $product?->image_url ?? null;
    $nameLower = strtolower($product->name ?? ($name ?? ''));
    $categoryLower = strtolower($product?->category?->name ?? '');
    $isDrink = str_contains($categoryLower, 'minum') || str_contains($nameLower, 'teh') || str_contains($nameLower, 'jeruk') || str_contains($nameLower, 'es ') || str_contains($nameLower, 'kopi') || str_contains($nameLower, 'air');
    $isRice = str_contains($nameLower, 'nasi');
    $sizeClass = $size ?? 'md';
@endphp
<div class="product-visual {{ $sizeClass }} {{ $imageUrl ? 'has-photo' : 'is-placeholder' }}">
    @if($imageUrl)
        <img src="{{ $imageUrl }}" alt="{{ $product->name ?? $name ?? 'Menu Sabana' }}" loading="lazy">
    @elseif($isDrink)
        <div class="placeholder-icon drink" aria-hidden="true">
            <svg viewBox="0 0 40 40" fill="none">
                <path d="M12 13H28L25.8 32C25.6 33.1 24.7 34 23.6 34H16.4C15.3 34 14.4 33.1 14.2 32L12 13Z" fill="#FFE6B8" stroke="#D97706" stroke-width="1.8"/>
                <path d="M10 13H30" stroke="#D97706" stroke-width="2" stroke-linecap="round"/>
                <path d="M23 13L25.5 6.5L29 6" stroke="#CF2028" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M14.5 21H25.5" stroke="#F59E0B" stroke-width="1.6" stroke-dasharray="2 2"/>
            </svg>
        </div>
    @elseif($isRice)
        <div class="placeholder-icon rice" aria-hidden="true">
            <svg viewBox="0 0 40 40" fill="none">
                <path d="M10 21C10 15.5 14.5 11 20 11C25.5 11 30 15.5 30 21H10Z" fill="#FFFDF7" stroke="#D97706" stroke-width="1.8"/>
                <path d="M8 21H32L29.5 28.5C29 30 27.6 31 26 31H14C12.4 31 11 30 10.5 28.5L8 21Z" fill="#FDE68A" stroke="#D97706" stroke-width="1.8"/>
            </svg>
        </div>
    @else
        <div class="placeholder-icon food" aria-hidden="true">
            <svg viewBox="0 0 40 40" fill="none">
                <path d="M27.5 11.5C24.2 8.2 18.8 8.4 15.5 11.7C12.6 14.6 12.1 19.1 14.1 22.5L9.8 26.8C8.8 27.8 8.8 29.4 9.8 30.4C10.8 31.4 12.4 31.4 13.4 30.4L17.7 26.1C21.1 28.1 25.6 27.6 28.5 24.7C31.8 21.4 31.8 14.8 27.5 11.5Z" fill="#FDE2B8" stroke="#CF2028" stroke-width="1.8" stroke-linejoin="round"/>
                <circle cx="22.5" cy="17.5" r="2" fill="#CF2028" opacity="0.25"/>
            </svg>
        </div>
    @endif
</div>
