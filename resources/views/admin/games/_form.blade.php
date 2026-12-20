{{-- Shared fields for the create and edit pages. Expects $game, $genres, $platforms. --}}
@php
    $selectedGenres = old('genres', $game->genres?->pluck('id')->all() ?? []);
    $selectedPlatforms = old('platforms', $game->platforms?->pluck('id')->all() ?? []);
@endphp

@if ($errors->any())
    <div class="gt-notice gt-notice--danger mb-5" role="alert">
        <x-icon name="alert" size="18" />
        <span>Some fields need another look. {{ $errors->count() === 1 ? 'The error is' : 'Errors are' }} marked below.</span>
    </div>
@endif

<div class="gt-admin-form">
    <div class="gt-admin-form__main">
        <section class="gt-panel">
            <div class="gt-panel__body gt-panel__body--roomy">
                <h2 class="gt-panel__title mb-4">Basics</h2>

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $game->title) }}"
                           class="form-control @error('title') is-invalid @enderror" required autofocus
                           @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                    @error('title')
                        <div id="title-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-8">
                        <label for="slug" class="form-label">Slug <span class="gt-optional">(optional)</span></label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $game->slug) }}"
                               class="form-control @error('slug') is-invalid @enderror" placeholder="made-from-the-title"
                               aria-describedby="slug-help @error('slug') slug-error @enderror"
                               @error('slug') aria-invalid="true" @enderror>
                        @error('slug')
                            <div id="slug-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="slug-help" class="form-text">Used in the URL: /games/<em>slug</em>. Leave empty to generate it.</div>
                    </div>
                    <div class="col-sm-4">
                        <label for="release_year" class="form-label">Release year</label>
                        <input id="release_year" type="number" name="release_year" min="1970" max="{{ date('Y') + 1 }}" inputmode="numeric"
                               value="{{ old('release_year', $game->release_year) }}"
                               class="form-control gt-num @error('release_year') is-invalid @enderror" required
                               @error('release_year') aria-invalid="true" aria-describedby="year-error" @enderror>
                        @error('release_year')
                            <div id="year-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label for="developer" class="form-label">Developer <span class="gt-optional">(optional)</span></label>
                        <input id="developer" type="text" name="developer" value="{{ old('developer', $game->developer) }}"
                               class="form-control @error('developer') is-invalid @enderror"
                               @error('developer') aria-invalid="true" aria-describedby="developer-error" @enderror>
                        @error('developer')
                            <div id="developer-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6">
                        <label for="publisher" class="form-label">Publisher <span class="gt-optional">(optional)</span></label>
                        <input id="publisher" type="text" name="publisher" value="{{ old('publisher', $game->publisher) }}"
                               class="form-control @error('publisher') is-invalid @enderror"
                               @error('publisher') aria-invalid="true" aria-describedby="publisher-error" @enderror>
                        @error('publisher')
                            <div id="publisher-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="5"
                              class="form-control @error('description') is-invalid @enderror" required
                              @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $game->description) }}</textarea>
                    @error('description')
                        <div id="description-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-3">
                    <label for="about" class="form-label">About <span class="gt-optional">(optional)</span></label>
                    <textarea id="about" name="about" rows="8"
                              class="form-control @error('about') is-invalid @enderror"
                              aria-describedby="about-help @error('about') about-error @enderror"
                              @error('about') aria-invalid="true" @enderror>{{ old('about', $game->about) }}</textarea>
                    @error('about')
                        <div id="about-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="about-help" class="form-text">The full write-up shown in Game info. The description above stays as the one-line summary.</div>
                </div>
            </div>
        </section>

        <section class="gt-panel">
            <div class="gt-panel__body gt-panel__body--roomy">
                <fieldset class="mb-4">
                    <legend class="gt-panel__title mb-3">Genres</legend>
                    <div class="gt-check-chips">
                        @foreach ($genres as $genre)
                            <div class="gt-check-chip">
                                <input id="genre-{{ $genre->id }}" type="checkbox" name="genres[]" value="{{ $genre->id }}"
                                       @checked(in_array($genre->id, $selectedGenres))>
                                <label for="genre-{{ $genre->id }}">{{ $genre->name }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('genres.*')
                        <div class="gt-error">{{ $message }}</div>
                    @enderror
                </fieldset>

                <fieldset>
                    <legend class="gt-panel__title mb-3">Platforms</legend>
                    <div class="gt-check-chips">
                        @foreach ($platforms as $platform)
                            <div class="gt-check-chip">
                                <input id="platform-{{ $platform->id }}" type="checkbox" name="platforms[]" value="{{ $platform->id }}"
                                       @checked(in_array($platform->id, $selectedPlatforms))>
                                <label for="platform-{{ $platform->id }}">{{ $platform->name }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('platforms.*')
                        <div class="gt-error">{{ $message }}</div>
                    @enderror
                </fieldset>
            </div>
        </section>
    </div>

    <aside class="gt-admin-form__side">
        <section class="gt-panel" data-cover-field>
            <div class="gt-panel__body">
                <h2 class="gt-panel__title mb-3">Cover</h2>
                <div id="cover-preview" class="gt-cover-preview">
                    @if ($game->cover_url)
                        <img src="{{ $game->cover_url }}" alt="Current cover of {{ $game->title }}">
                    @else
                        <div class="gt-cover-preview__empty">
                            <x-icon name="image" size="28" />
                            <span>No cover yet</span>
                        </div>
                    @endif
                </div>

                <label for="cover" class="form-label mt-3">{{ $game->cover_url ? 'Replace cover' : 'Upload a cover' }}</label>
                <input id="cover" type="file" name="cover" accept="image/jpeg,image/png,image/webp" data-cover-input="#cover-preview"
                       class="form-control form-control-sm @error('cover') is-invalid @enderror"
                       aria-describedby="cover-help @error('cover') cover-error @enderror"
                       @error('cover') aria-invalid="true" @enderror>
                @error('cover')
                    <div id="cover-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div id="cover-help" class="form-text">JPG, PNG or WebP, up to 2 MB. Portrait 2:3 (e.g. 600×900) looks best.</div>

                @if ($game->cover_image)
                    <div class="form-check mt-3">
                        <input id="remove_cover" type="checkbox" name="remove_cover" value="1" class="form-check-input">
                        <label for="remove_cover" class="form-check-label">Remove current cover</label>
                    </div>
                @endif
            </div>
        </section>
    </aside>
</div>
