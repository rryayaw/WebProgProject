{{-- Shared fields for the create and edit pages. Expects $game, $genres, $platforms. --}}
@php
    $selectedGenres = old('genres', $game->genres?->pluck('id')->all() ?? []);
    $selectedPlatforms = old('platforms', $game->platforms?->pluck('id')->all() ?? []);
@endphp

<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input id="title" type="text" name="title" value="{{ old('title', $game->title) }}"
                   class="form-control @error('title') is-invalid @enderror" required autofocus>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-sm-8 mb-3">
                <label for="slug" class="form-label">Slug <span class="text-muted small">(optional)</span></label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $game->slug) }}"
                       class="form-control @error('slug') is-invalid @enderror" placeholder="made from the title">
                @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Used in the URL: /games/<em>slug</em>. Leave empty to generate it.</div>
            </div>
            <div class="col-sm-4 mb-3">
                <label for="release_year" class="form-label">Release year</label>
                <input id="release_year" type="number" name="release_year" min="1970" max="{{ date('Y') + 1 }}"
                       value="{{ old('release_year', $game->release_year) }}"
                       class="form-control @error('release_year') is-invalid @enderror" required>
                @error('release_year')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="5"
                      class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $game->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <fieldset class="col-sm-6 mb-3">
                <legend class="form-label fs-6">Genres</legend>
                @foreach ($genres as $genre)
                    <div class="form-check">
                        <input id="genre-{{ $genre->id }}" type="checkbox" name="genres[]" value="{{ $genre->id }}"
                               class="form-check-input" @checked(in_array($genre->id, $selectedGenres))>
                        <label for="genre-{{ $genre->id }}" class="form-check-label">{{ $genre->name }}</label>
                    </div>
                @endforeach
                @error('genres.*')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </fieldset>

            <fieldset class="col-sm-6 mb-3">
                <legend class="form-label fs-6">Platforms</legend>
                @foreach ($platforms as $platform)
                    <div class="form-check">
                        <input id="platform-{{ $platform->id }}" type="checkbox" name="platforms[]" value="{{ $platform->id }}"
                               class="form-check-input" @checked(in_array($platform->id, $selectedPlatforms))>
                        <label for="platform-{{ $platform->id }}" class="form-check-label">{{ $platform->name }}</label>
                    </div>
                @endforeach
                @error('platforms.*')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </fieldset>
        </div>
    </div>

    <div class="col-lg-4">
        <label for="cover" class="form-label">Cover image</label>
        @if ($game->cover_url)
            <img src="{{ $game->cover_url }}" alt="Current cover of {{ $game->title }}"
                 class="img-fluid rounded border mb-2 d-block" style="max-height: 300px">
        @endif
        <input id="cover" type="file" name="cover" accept="image/*"
               class="form-control @error('cover') is-invalid @enderror">
        @error('cover')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">JPG, PNG or WebP, up to 2 MB. Portrait (2:3) looks best.</div>

        @if ($game->cover_image)
            <div class="form-check mt-2">
                <input id="remove_cover" type="checkbox" name="remove_cover" value="1" class="form-check-input">
                <label for="remove_cover" class="form-check-label">Remove current cover</label>
            </div>
        @endif
    </div>
</div>
