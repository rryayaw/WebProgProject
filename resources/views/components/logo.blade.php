{{-- The Game Tracker mark: a small stack of game cases, the front one lit. --}}
@props(['size' => 28])
<svg {{ $attributes->merge(['class' => 'gt-logo']) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 32 32" aria-hidden="true" focusable="false">
    <rect x="11" y="3" width="17" height="22" rx="3" fill="none" stroke="#3a4256" stroke-width="2"/>
    <rect x="7.5" y="5.5" width="17" height="22" rx="3" fill="#0b0d12" stroke="#a3abbd" stroke-width="2"/>
    <rect x="4" y="8" width="17" height="22" rx="3" fill="#ff7a3d"/>
    <path d="M9.5 19.5l2.5 2.5 5-5.5" fill="none" stroke="#1a0c04" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
