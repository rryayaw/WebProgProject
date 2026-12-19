{{--
    A rating number. $value is an int 1-10 or an average (shown with one
    decimal); null means "not rated yet". $max prints the "/10" suffix.
    Screen readers hear "<label> 7 out of 10".
--}}
@props(['value' => null, 'max' => false, 'solid' => false, 'size' => null, 'label' => 'Rated'])

@php
    $text = is_int($value) ? (string) $value : ($value === null ? null : number_format((float) $value, 1));
    $classes = 'gt-score'.($solid ? ' gt-score--solid' : '').($size === 'lg' ? ' gt-score--lg' : '');
@endphp

@if ($text === null)
    <span {{ $attributes->merge(['class' => 'gt-score gt-score--none']) }}>Not rated</span>
@else
    <span {{ $attributes->merge(['class' => $classes]) }}><span class="visually-hidden">{{ $label }} </span>{{ $text }}@if ($max)<span class="gt-score__max">/10</span>@else<span class="visually-hidden"> out of 10</span>@endif</span>
@endif
