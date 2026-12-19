{{-- Ten segments filled to $value (supports decimals, e.g. 7.3). Decorative: pair it with the number. --}}
@props(['value' => 0])
@php($value = max(0, min(10, (float) $value)))
<span {{ $attributes->merge(['class' => 'gt-meter']) }} aria-hidden="true">
    @for ($i = 1; $i <= 10; $i++)
        @if ($value >= $i)
            <span class="gt-meter__seg is-on"></span>
        @elseif ($value > $i - 1)
            <span class="gt-meter__seg is-part" style="--gt-part: {{ round(($value - ($i - 1)) * 100) }}%"></span>
        @else
            <span class="gt-meter__seg"></span>
        @endif
    @endfor
</span>
