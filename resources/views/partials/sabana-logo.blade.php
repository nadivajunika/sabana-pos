@props(['size' => 'md', 'showSubtext' => true, 'centered' => false])
<span class="sabana-brand {{ $size }} {{ $centered ? 'centered' : '' }}">
    <span class="sabana-crest" aria-hidden="true">
        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="sabanaRedGrad" x1="8" y1="6" x2="56" y2="58" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#E62E35"/>
                    <stop offset="100%" stop-color="#A8131A"/>
                </linearGradient>
                <linearGradient id="sabanaGoldGrad" x1="12" y1="10" x2="52" y2="54" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FFE074"/>
                    <stop offset="55%" stop-color="#F8B427"/>
                    <stop offset="100%" stop-color="#DF8B10"/>
                </linearGradient>
            </defs>
            <!-- Outer gold & red seal -->
            <circle cx="32" cy="32" r="30" fill="url(#sabanaRedGrad)" stroke="url(#sabanaGoldGrad)" stroke-width="3"/>
            <circle cx="32" cy="32" r="25.5" stroke="rgba(255,244,214,0.45)" stroke-width="1.2" stroke-dasharray="3 2.5"/>
            <!-- Rooster Comb (Jengger) -->
            <path d="M24 18C24 14.5 27 12 30 13.5C31.2 11 35 11 36.5 13.8C39.2 13 41.5 15.2 40.5 18.2L38 22H25.5L24 18Z" fill="url(#sabanaGoldGrad)"/>
            <!-- Chicken Head & Breast Silhouette -->
            <path d="M21 30C21 23.8 25.8 19 32 19C37.5 19 41.8 22.8 42.6 28.2L47 30.2L42.5 33.2C41.8 39.2 37.2 43.5 31.2 43.5C25.2 43.5 21 38.2 21 30Z" fill="#FFF8EC"/>
            <!-- Eye -->
            <circle cx="36.2" cy="27.2" r="2" fill="#A8131A"/>
            <circle cx="36.8" cy="26.6" r="0.7" fill="#FFFFFF"/>
            <!-- Golden Beak -->
            <path d="M42.2 28.2L48.5 30.2L42.2 32.5V28.2Z" fill="#F8B427"/>
            <!-- Crispy Wing / Flame Accent -->
            <path d="M22.5 32.5C25.5 31 29.5 32.2 31.2 35.2C28.8 37.8 25.2 38.2 22.5 36.5C21.6 35.2 21.6 33.6 22.5 32.5Z" fill="#F8B427"/>
            <!-- Bottom Banner Ribbon -->
            <path d="M14 45.5H50L47.5 52.5C47 53.6 45.9 54.2 44.7 54.2H19.3C18.1 54.2 17 53.6 16.5 52.5L14 45.5Z" fill="url(#sabanaGoldGrad)"/>
            <text x="32" y="51.8" text-anchor="middle" fill="#8D1117" font-family="Inter, Arial, sans-serif" font-size="6.8" font-weight="900" letter-spacing="0.8">SABANA</text>
        </svg>
    </span>
    @if(! $centered)
        <span class="sabana-wordmark">
            <strong>Sabana</strong>
            @if($showSubtext)
                <small>POS MANAGEMENT</small>
            @endif
        </span>
    @endif
</span>
