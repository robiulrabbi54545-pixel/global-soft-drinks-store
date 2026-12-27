@props([
    'product',
    'variant' => 'card',
])

@php
    $imageUrl = $product->image_url;
    $uid = 'dv_' . preg_replace('/[^a-z0-9]/i', '', $product->slug) . '_' . $variant . '_' . substr(md5((string) spl_object_id($product) . $variant), 0, 5);
    $accent = $product->accent_hex ?: '#FF3B00';
    $secondary = $product->accent_secondary_hex ?: '#FBE3D6';
    $labelAccent = $product->label_accent_hex ?: '#1B3BF5';
    $isHero = $variant === 'hero';
    $titleLines = explode(' ', strtoupper($product->name));
    $shortTitle = count($titleLines) > 2
        ? implode(' ', array_slice($titleLines, 0, 2))
        : strtoupper($product->name);
    $subTitle = mb_strimwidth($product->flavor_subtitle, 0, 24, '…');
    $isDarkAccent = in_array(strtolower($accent), ['#4b1d0e', '#451a03', '#5c2d0c', '#7f1d1d', '#78350f', '#701a3c', '#6b21a8', '#991b1b', '#92400e', '#b91c1c', '#1d4ed8'], true);
    $labelTextColor = strtolower($labelAccent) === '#ffffff' ? '#1A1A1A' : $accent;
    $fruitFill = $accent;
    $leafFill = in_array(strtolower($accent), ['#059669', '#15803d', '#16a34a', '#65a30d'], true) ? '#064E3B' : '#15803D';
@endphp

@if ($imageUrl)
    <img
        @if ($variant === 'hero') id="product-main-image" @endif
        src="{{ $imageUrl }}"
        alt="{{ $product->name }} — {{ $product->origin_country }} {{ $product->volume_ml }}ml {{ $product->container_label }}"
        referrerpolicy="no-referrer"
        @if (! $isHero) loading="lazy" @endif
        class="{{ $isHero ? 'img-fluid mx-auto d-block' : 'img-fluid mx-auto d-block' }}"
        style="{{ $isHero ? 'max-height: 460px; object-fit: contain; filter: drop-shadow(0 22px 32px rgba(26,26,26,0.22));' : 'max-height: 240px; object-fit: contain; filter: drop-shadow(0 12px 18px rgba(26,26,26,0.12));' }}"
    >
@else
    <svg
        viewBox="0 0 320 460"
        role="img"
        aria-label="{{ $product->name }} ({{ $product->origin_country }}, {{ $product->volume_ml }}ml {{ $product->container_label }})"
        class="mx-auto d-block"
        style="{{ $isHero ? 'max-height: 440px; width: auto;' : 'max-height: 240px; width: auto;' }}"
        xmlns="http://www.w3.org/2000/svg"
    >
        <defs>
            <linearGradient id="{{ $uid }}_body" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0%" stop-color="{{ $accent }}" stop-opacity="0.96"/>
                <stop offset="22%" stop-color="{{ $secondary }}" stop-opacity="0.92"/>
                <stop offset="48%" stop-color="#FFFFFF" stop-opacity="0.82"/>
                <stop offset="78%" stop-color="{{ $secondary }}" stop-opacity="0.90"/>
                <stop offset="100%" stop-color="{{ $accent }}" stop-opacity="0.88"/>
            </linearGradient>

            <linearGradient id="{{ $uid }}_neck" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="{{ $accent }}" stop-opacity="0.98"/>
                <stop offset="65%" stop-color="{{ $accent }}" stop-opacity="0.55"/>
                <stop offset="100%" stop-color="{{ $secondary }}" stop-opacity="0.90"/>
            </linearGradient>

            <linearGradient id="{{ $uid }}_cap" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0%" stop-color="#8A929A"/>
                <stop offset="30%" stop-color="#F1F5F9"/>
                <stop offset="62%" stop-color="#B8C0C8"/>
                <stop offset="100%" stop-color="#6B7280"/>
            </linearGradient>

            <linearGradient id="{{ $uid }}_paper" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#FCFAF7"/>
                <stop offset="100%" stop-color="#ECE7E1"/>
            </linearGradient>

            <radialGradient id="{{ $uid }}_fruit" cx="38%" cy="34%" r="65%">
                <stop offset="0%" stop-color="{{ $secondary }}" stop-opacity="0.85"/>
                <stop offset="36%" stop-color="{{ $fruitFill }}"/>
                <stop offset="100%" stop-color="{{ $fruitFill }}" stop-opacity="0.85"/>
            </radialGradient>

            <filter id="{{ $uid }}_shadow" x="-20%" y="-10%" width="140%" height="130%">
                <feDropShadow dx="0" dy="18" stdDeviation="14" flood-color="#1A1A1A" flood-opacity="0.18"/>
            </filter>
        </defs>

        {{-- Soft grounded contact shadow --}}
        <ellipse cx="164" cy="432" rx="76" ry="12" fill="#1A1A1A" opacity="0.14"/>

        @if ($product->container_type === 'can')
            {{-- Sleek 330/350ml Beverage Can --}}
            <g filter="url(#{{ $uid }}_shadow)">
                {{-- Top metallic rim --}}
                <path d="M104 92 Q160 80 216 92 L222 104 Q160 94 98 104 Z" fill="url(#{{ $uid }}_cap)"/>
                <ellipse cx="160" cy="91" rx="56" ry="8" fill="#E2E8F0" stroke="#94A3B8" stroke-width="1"/>
                <ellipse cx="160" cy="91" rx="44" ry="4.5" fill="#CBD5E1"/>

                {{-- Can body --}}
                <path d="M98 104 L222 104 L222 398 Q222 416 206 420 Q160 430 114 420 Q98 416 98 398 Z" fill="url(#{{ $uid }}_body)"/>

                {{-- Lower metallic base rim --}}
                <path d="M106 413 Q160 426 214 413 L210 422 Q160 434 110 422 Z" fill="url(#{{ $uid }}_cap)"/>

                {{-- Specular condensation streaks --}}
                <rect x="114" y="108" width="12" height="296" rx="6" fill="#FFFFFF" opacity="0.32"/>
                <rect x="200" y="112" width="6" height="284" rx="3" fill="#FFFFFF" opacity="0.22"/>

                {{-- Editorial wrap label --}}
                <rect x="102" y="176" width="116" height="206" rx="2" fill="url(#{{ $uid }}_paper)"/>
                <text x="160" y="206" text-anchor="middle" font-family="'Cormorant Garamond', Georgia, serif" font-size="24" font-weight="600" fill="{{ $labelTextColor }}" letter-spacing="-0.5">{{ strtolower(config('store.name', 'soif')) }}</text>

                {{-- Signature cobalt / contrast color block echoing reference bottle --}}
                <rect x="110" y="216" width="100" height="90" fill="{{ $labelAccent }}"/>
                <circle cx="152" cy="264" r="31" fill="url(#{{ $uid }}_fruit)"/>
                <path d="M150 236 C168 226 188 232 194 248 C176 254 158 248 150 236 Z" fill="{{ $leafFill }}"/>

                {{-- Label title & origin micro-text --}}
                <text x="160" y="330" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-size="10.5" font-weight="700" fill="{{ $isDarkAccent ? $accent : '#1A1A1A' }}" letter-spacing="0.8">{{ mb_strimwidth($shortTitle, 0, 14, '') }}</text>
                <text x="160" y="346" text-anchor="middle" font-family="'Cormorant Garamond', Georgia, serif" font-size="11" fill="#4B4440">{{ $product->origin_country }} · {{ $product->volume_ml }}ml</text>

                {{-- Origin code seal --}}
                <rect x="184" y="356" width="24" height="16" rx="1.5" fill="{{ $accent }}"/>
                <text x="196" y="367.5" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-size="8" font-weight="700" fill="#FFFFFF" letter-spacing="0.5">{{ $product->origin_code }}</text>
                <text x="112" y="367.5" font-family="'Plus Jakarta Sans', sans-serif" font-size="7" font-weight="600" fill="#78716C" letter-spacing="0.5">CHILLED</text>
            </g>
        @else
            {{-- Tall Glass Bottle or Sleek Contour Bottle --}}
            <g filter="url(#{{ $uid }}_shadow)">
                {{-- Metallic crown cap --}}
                <rect x="135" y="28" width="50" height="15" rx="3" fill="url(#{{ $uid }}_cap)"/>
                <path d="M135 42 L185 42 L182 47 L138 47 Z" fill="#64748B"/>
                <line x1="141" y1="30" x2="141" y2="42" stroke="#475569" stroke-width="1" opacity="0.45"/>
                <line x1="148" y1="30" x2="148" y2="42" stroke="#475569" stroke-width="1" opacity="0.45"/>
                <line x1="155" y1="30" x2="155" y2="42" stroke="#475569" stroke-width="1" opacity="0.45"/>
                <line x1="162" y1="30" x2="162" y2="42" stroke="#475569" stroke-width="1" opacity="0.45"/>
                <line x1="169" y1="30" x2="169" y2="42" stroke="#475569" stroke-width="1" opacity="0.45"/>
                <line x1="176" y1="30" x2="176" y2="42" stroke="#475569" stroke-width="1" opacity="0.45"/>

                {{-- Bottle silhouette --}}
                @if ($product->slug === 'ramune-original')
                    {{-- Iconic pinched Codd-neck Ramune silhouette --}}
                    <path d="M138 47 L182 47 L184 92 Q188 124 176 142 Q166 154 178 168 Q210 198 214 234 L214 402 Q214 422 192 426 L128 426 Q106 422 106 402 L106 234 Q110 198 142 168 Q154 154 144 142 Q132 124 136 92 Z" fill="url(#{{ $uid }}_body)"/>
                    {{-- Glass marble inside neck --}}
                    <circle cx="160" cy="126" r="10.5" fill="#E0F2FE" stroke="#FFFFFF" stroke-width="1.5" opacity="0.92"/>
                    <circle cx="156" cy="122" r="3" fill="#FFFFFF" opacity="0.95"/>
                @else
                    {{-- Classic editorial longneck glass bottle --}}
                    <path d="M138 47 L182 47 L185 118 C187 156 218 182 218 228 L218 400 Q218 422 194 426 L126 426 Q102 422 102 400 L102 228 C102 182 133 156 135 118 Z" fill="url(#{{ $uid }}_body)"/>
                @endif

                {{-- Translucent liquid fill tint in neck --}}
                <path d="M139 58 L181 58 L183 118 C184 148 206 168 212 196 L108 196 C114 168 136 148 137 118 Z" fill="url(#{{ $uid }}_neck)" opacity="0.72"/>

                {{-- Glass reflections --}}
                <path d="M142 64 L148 64 L146 122 C144 158 118 186 118 226 L118 400" stroke="#FFFFFF" stroke-width="6" stroke-linecap="round" opacity="0.34" fill="none"/>
                <path d="M204 226 L204 398" stroke="#FFFFFF" stroke-width="3.5" stroke-linecap="round" opacity="0.22" fill="none"/>

                {{-- Fine cold condensation beads --}}
                <circle cx="122" cy="176" r="2.2" fill="#FFFFFF" opacity="0.65"/>
                <circle cx="196" cy="148" r="1.8" fill="#FFFFFF" opacity="0.6"/>
                <circle cx="128" cy="212" r="2.5" fill="#FFFFFF" opacity="0.55"/>
                <circle cx="206" cy="242" r="2" fill="#FFFFFF" opacity="0.5"/>
                <circle cx="116" cy="348" r="2" fill="#FFFFFF" opacity="0.45"/>

                {{-- Textured cream paper label --}}
                <rect x="108" y="214" width="104" height="174" rx="2" fill="url(#{{ $uid }}_paper)"/>
                <text x="160" y="242" text-anchor="middle" font-family="'Cormorant Garamond', Georgia, serif" font-size="25" font-weight="600" fill="{{ $labelTextColor }}" letter-spacing="-0.6">{{ strtolower(config('store.name', 'soif')) }}</text>

                {{-- High-contrast cobalt/accent fruit poster block --}}
                <rect x="114" y="250" width="92" height="78" fill="{{ $labelAccent }}"/>
                <circle cx="148" cy="292" r="27" fill="url(#{{ $uid }}_fruit)"/>
                <path d="M148 267 C166 258 184 264 190 278 C172 284 156 279 148 267 Z" fill="{{ $leafFill }}"/>

                {{-- Crisp product name & origin --}}
                <text x="160" y="346" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-size="9.5" font-weight="700" fill="{{ $isDarkAccent ? $accent : '#1A1A1A' }}" letter-spacing="0.6">{{ mb_strimwidth($shortTitle, 0, 15, '') }}</text>
                <text x="160" y="360" text-anchor="middle" font-family="'Cormorant Garamond', Georgia, serif" font-size="10.5" fill="#4B4440">{{ $product->origin_country }}</text>

                {{-- Mini seal badge --}}
                <rect x="180" y="366" width="24" height="15" rx="1.5" fill="{{ $accent }}"/>
                <text x="192" y="376.5" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-size="7.5" font-weight="700" fill="#FFFFFF">{{ $product->origin_code }}</text>
                <text x="114" y="376.5" font-family="'Plus Jakarta Sans', sans-serif" font-size="7" font-weight="600" fill="#78716C">{{ $product->volume_ml }}ml</text>
            </g>
        @endif

        {{-- Signature foreground fruit/garnish accent overlapping lower-left bottle edge --}}
        <g>
            <ellipse cx="96" cy="390" rx="44" ry="40" fill="url(#{{ $uid }}_fruit)"/>
            <ellipse cx="82" cy="374" rx="12" ry="8" fill="#FFFFFF" opacity="0.22"/>
            {{-- Stem --}}
            <path d="M90 352 Q82 326 68 308" stroke="#4D7C0F" stroke-width="4" stroke-linecap="round" fill="none"/>
            {{-- Crisp glossy leaf --}}
            <path d="M92 344 C64 338 38 362 36 402 C68 398 94 374 92 344 Z" fill="{{ $leafFill }}"/>
            <path d="M88 348 C68 364 52 380 40 398" stroke="#86EFAC" stroke-width="1.2" opacity="0.55" fill="none"/>
        </g>
    </svg>
@endif
