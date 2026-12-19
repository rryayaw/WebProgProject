{{-- Initials on a colour picked from the name, so each person is recognisable. Decorative. --}}
@props(['name', 'size' => null])
@php
    $words = preg_split('/\s+/', trim($name)) ?: [''];
    $initials = mb_substr($words[0], 0, 1).(count($words) > 1 ? mb_substr(end($words), 0, 1) : '');
    $hue = crc32($name) % 360;
@endphp
<span {{ $attributes->merge(['class' => 'gt-avatar'.($size ? " gt-avatar--{$size}" : '')]) }}
      style="--gt-avatar-hue: {{ $hue }}" aria-hidden="true">{{ $initials }}</span>
