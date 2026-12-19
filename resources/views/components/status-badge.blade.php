{{-- A backlog status as a coloured pill. Colours come from the status tokens. --}}
@props(['status'])
<span {{ $attributes->merge(['class' => "gt-status gt-s-{$status} gt-status--{$status}"]) }}>
    <span class="gt-status__dot" aria-hidden="true"></span>{{ ucfirst($status) }}
</span>
