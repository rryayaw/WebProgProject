{{-- Dense games table for Top and the catalog list view. --}}
@props(['games', 'rankFrom' => null, 'sortedBy' => null, 'caption'])

<div class="gt-panel gt-gtable-wrap">
    <table class="gt-table gt-gtable">
        <caption class="visually-hidden">{{ $caption }}</caption>
        <thead>
            <tr>
                @if ($rankFrom !== null)
                    <th scope="col" class="gt-gtable__rank">Rank</th>
                @endif
                <th scope="col">Game</th>
                <th scope="col" class="is-num d-none d-md-table-cell" @if ($sortedBy === 'score') aria-sort="descending" @endif>Score</th>
                <th scope="col" class="is-num d-none d-md-table-cell">Reviews</th>
                <th scope="col" class="is-num d-none d-md-table-cell" @if ($sortedBy === 'members') aria-sort="descending" @endif>Members</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($games as $game)
                @php
                    $rank = $rankFrom === null ? null : $rankFrom + $loop->index;
                    $average = $game->reviews_count > 0 ? round((float) $game->reviews_avg_rating, 1) : null;
                @endphp
                <tr @if ($rank) id="rank-{{ $rank }}" @endif>
                    @if ($rank)
                        <td class="gt-gtable__rank"><span class="gt-gtable__rank-num gt-num">{{ $rank }}</span></td>
                    @endif
                    <td>
                        <div class="gt-gtable__game">
                            <x-cover :game="$game" size="sm" decorative sizes="48px" class="gt-gtable__cover" />
                            <div class="min-w-0">
                                <a href="{{ route('games.show', $game) }}" class="gt-gtable__title">{{ $game->title }}</a>
                                <p class="gt-gtable__meta">
                                    <span class="gt-num">{{ $game->release_year }}</span>
                                    @if ($game->genres->isNotEmpty())
                                        <span aria-hidden="true">·</span> {{ $game->genres->pluck('name')->join(', ') }}
                                    @endif
                                </p>
                                {{-- Phones only: the numbers from the hidden cells. --}}
                                <p class="gt-gtable__mstats d-md-none">
                                    @if ($average !== null)
                                        <x-score :value="$average" label="Average score" />
                                    @else
                                        <span class="gt-score gt-score--none">No score</span>
                                    @endif
                                    <span><span class="gt-num">{{ $game->reviews_count }}</span> {{ Str::plural('review', $game->reviews_count) }}</span>
                                    <span><span class="gt-num">{{ $game->members_count }}</span> {{ Str::plural('member', $game->members_count) }}</span>
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="is-num d-none d-md-table-cell">
                        @if ($average !== null)
                            <span class="gt-gtable__score gt-num">{{ number_format($average, 1) }}</span>
                        @else
                            <span class="gt-subtle">–<span class="visually-hidden">no score</span></span>
                        @endif
                    </td>
                    <td class="is-num d-none d-md-table-cell gt-num">{{ $game->reviews_count }}</td>
                    <td class="is-num d-none d-md-table-cell gt-num">{{ $game->members_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
