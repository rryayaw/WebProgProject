{{-- A designed empty state: icon, title, text and optional actions. --}}
@props(['icon' => 'info', 'title', 'compact' => false])
<div {{ $attributes->merge(['class' => 'gt-empty'.($compact ? ' gt-empty--compact' : '')]) }}>
    <span class="gt-empty__icon"><x-icon :name="$icon" size="26" /></span>
    <p class="gt-empty__title">{{ $title }}</p>
    @if ($slot->isNotEmpty())
        <p class="gt-empty__text">{{ $slot }}</p>
    @endif
    @isset($actions)
        <div class="gt-empty__actions">{{ $actions }}</div>
    @endisset
</div>
