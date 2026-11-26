@php
    $uid = 'k2_' . substr(md5($attributes->get('id', microtime())), 0, 8);
@endphp

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" fill="none" {{ $attributes->merge(['class' => 'shrink-0', 'aria-hidden' => 'true']) }}>
    <defs>
        <!-- Gold Coin Gradients -->
        <linearGradient id="{{ $uid }}_gold" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#FDE68A"/>
            <stop offset="40%" stop-color="#F59E0B"/>
            <stop offset="100%" stop-color="#D97706"/>
        </linearGradient>

        <!-- Emerald Ribbon Gradient -->
        <linearGradient id="{{ $uid }}_emerald" x1="0%" y1="100%" x2="100%" y2="0%">
            <stop offset="0%" stop-color="#047857"/>
            <stop offset="45%" stop-color="#059669"/>
            <stop offset="100%" stop-color="#10B981"/>
        </linearGradient>

        <!-- Midnight Navy Pillar Gradient -->
        <linearGradient id="{{ $uid }}_navy" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stop-color="#1E293B"/>
            <stop offset="100%" stop-color="#0F172A"/>
        </linearGradient>

        <!-- Drop Shadows -->
        <filter id="{{ $uid }}_coinShadow" x="-30%" y="-30%" width="160%" height="160%" filterUnits="userSpaceOnUse">
            <feDropShadow dx="1" dy="3" stdDeviation="2.5" flood-color="#0F172A" flood-opacity="0.22"/>
        </filter>
        <filter id="{{ $uid }}_markShadow" x="-20%" y="-20%" width="140%" height="140%" filterUnits="userSpaceOnUse">
            <feDropShadow dx="0" dy="2.5" stdDeviation="3" flood-color="#0F172A" flood-opacity="0.14"/>
        </filter>
    </defs>

    <g filter="url(#{{ $uid }}_markShadow)">
        <!-- 1. Left Vertical Pillar (Midnight Navy: Kawal) -->
        <rect x="20" y="14" width="18" height="92" rx="4.5" fill="url(#{{ $uid }}_navy)" />

        <!-- 2. Lower Slot Leg (Emerald Floor Ramp) -->
        <path d="M38 68 
                 L78 106 
                 H98 
                 C100.5 106 102 103.5 100.5 101.5 
                 L88 86 
                 L64 56 
                 C54 62 45 66 38 68 Z" 
              fill="url(#{{ $uid }}_emerald)" />

        <!-- 3. Upper Arm Ribbon & Sweep Over Pillar -->
        <path d="M14 80 
                 C14 74 20 62 34 50 
                 C48 38 68 25 96 14.5 
                 C99 13.5 101.5 16 100.5 18.5 
                 L94 32 
                 C93 34 91 35 89 36 
                 C72 43 56 53 46 64 
                 C36 75 26 83 18 84 
                 C15.5 84 14 82.5 14 80 Z" 
              fill="url(#{{ $uid }}_emerald)" />

        <!-- Ribbon fold shadow -->
        <path d="M20 70 C26 62 32 55 38 50 L38 68 C32 73 26 78 20 82 Z" fill="#044E36" opacity="0.32"/>

        <!-- 4. Gold Savings Coin with Sprout (Duit) -->
        <g filter="url(#{{ $uid }}_coinShadow)">
            <circle cx="82" cy="64" r="18" fill="url(#{{ $uid }}_gold)" stroke="#B45309" stroke-width="1.2"/>
            <circle cx="82" cy="64" r="15" fill="none" stroke="#FDE68A" stroke-width="1" stroke-dasharray="2.2 1.5"/>
            <path d="M82 73 C82 69 81.5 65 82 60" stroke="#92400E" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M82 66 C77.5 64 73.5 65 72.5 69.5 C75.5 70.5 79.5 68.5 82 66 Z" fill="#92400E"/>
            <path d="M82 62 C86.5 59 90.5 60 91.5 64.5 C88.5 66.5 84.5 64.5 82 62 Z" fill="#92400E"/>
        </g>
    </g>
</svg>