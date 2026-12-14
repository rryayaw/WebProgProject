<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeds the 8 genres, 5 platforms and 30 games of the catalog.
 *
 * Covers live in public/images/covers/{slug}.jpg and are committed, so they
 * survive redeploys on hosts that wipe storage/. Uploaded covers go to the
 * public storage disk instead (see Game::coverUrl()).
 */
class CatalogSeeder extends Seeder
{
    private const GENRES = [
        'Action', 'Adventure', 'RPG', 'Shooter', 'Strategy', 'Platformer', 'Puzzle', 'Simulation',
    ];

    private const PLATFORMS = [
        'PC', 'PlayStation', 'Xbox', 'Nintendo Switch', 'Mobile',
    ];

    /**
     * [title, release year, genres, platforms, description]
     */
    private const GAMES = [
        ['The Legend of Zelda: Breath of the Wild', 2017, ['Action', 'Adventure'], ['Nintendo Switch'],
            'Explore a vast open Hyrule at your own pace, climbing, gliding and experimenting your way toward Calamity Ganon.'],
        ['Elden Ring', 2022, ['Action', 'RPG'], ['PC', 'PlayStation', 'Xbox'],
            'A challenging open-world action RPG set in the Lands Between, full of hidden dungeons and demanding bosses.'],
        ['Hollow Knight', 2017, ['Action', 'Platformer'], ['PC', 'Nintendo Switch', 'PlayStation', 'Xbox'],
            'A hand-drawn metroidvania about a small knight descending into the ruined insect kingdom of Hallownest.'],
        ['Stardew Valley', 2016, ['Simulation', 'RPG'], ['PC', 'Nintendo Switch', 'PlayStation', 'Xbox', 'Mobile'],
            'Inherit your grandfather\'s farm, grow crops, raise animals and become part of a small-town community.'],
        ['Celeste', 2018, ['Platformer'], ['PC', 'Nintendo Switch', 'PlayStation', 'Xbox'],
            'A tight, precise platformer about climbing a mountain and dealing with anxiety along the way.'],
        ['Hades', 2020, ['Action', 'RPG'], ['PC', 'Nintendo Switch', 'PlayStation', 'Xbox'],
            'A roguelike dungeon crawler where the son of Hades fights his way out of the Underworld, again and again.'],
        ['Portal 2', 2011, ['Puzzle'], ['PC', 'PlayStation', 'Xbox'],
            'Solve physics puzzles with a portal gun, solo or in co-op, under the watchful eye of GLaDOS.'],
        ['The Witcher 3: Wild Hunt', 2015, ['RPG', 'Action'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Geralt of Rivia searches a war-torn open world for his adopted daughter, taking on monster contracts along the way.'],
        ['Red Dead Redemption 2', 2018, ['Action', 'Adventure'], ['PC', 'PlayStation', 'Xbox'],
            'An outlaw epic following Arthur Morgan and the Van der Linde gang at the end of the Wild West era.'],
        ['Minecraft', 2011, ['Simulation', 'Adventure'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch', 'Mobile'],
            'Mine, craft and build anything you can imagine in an endless world made of blocks.'],
        ['Baldur\'s Gate 3', 2023, ['RPG', 'Strategy'], ['PC', 'PlayStation', 'Xbox'],
            'A party-based RPG built on Dungeons & Dragons rules, with turn-based combat and choices that matter.'],
        ['Cyberpunk 2077', 2020, ['RPG', 'Shooter'], ['PC', 'PlayStation', 'Xbox'],
            'An open-world action RPG set in Night City, a megalopolis obsessed with power, glamour and body modification.'],
        ['Super Mario Odyssey', 2017, ['Platformer', 'Adventure'], ['Nintendo Switch'],
            'Mario travels across colourful kingdoms with Cappy, his sentient hat, to rescue Princess Peach.'],
        ['Doom Eternal', 2020, ['Shooter', 'Action'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Fast, aggressive first-person combat as the Doom Slayer battles demon hordes across Earth and beyond.'],
        ['Sid Meier\'s Civilization VI', 2016, ['Strategy'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch', 'Mobile'],
            'Build an empire to stand the test of time in this turn-based strategy game, one more turn at a time.'],
        ['Disco Elysium', 2019, ['RPG'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'A detective RPG with no combat, where your skills argue with you as you solve a murder in a decaying city.'],
        ['Among Us', 2018, ['Strategy'], ['PC', 'Mobile', 'Nintendo Switch', 'PlayStation', 'Xbox'],
            'A social deduction party game: complete tasks on a spaceship while finding the impostors among the crew.'],
        ['Overwatch 2', 2022, ['Shooter'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'A free-to-play, team-based hero shooter with a large cast of characters and objective-based matches.'],
        ['Valorant', 2020, ['Shooter', 'Strategy'], ['PC', 'PlayStation', 'Xbox'],
            'A tactical 5v5 shooter that mixes precise gunplay with agents who each have unique abilities.'],
        ['Genshin Impact', 2020, ['RPG', 'Action'], ['PC', 'PlayStation', 'Mobile'],
            'A free-to-play open-world action RPG with elemental combat, set in the fantasy world of Teyvat.'],
        ['Animal Crossing: New Horizons', 2020, ['Simulation'], ['Nintendo Switch'],
            'Move to a deserted island and turn it into a home, at a relaxed pace that follows the real-world clock.'],
        ['The Witness', 2016, ['Puzzle', 'Adventure'], ['PC', 'PlayStation', 'Xbox', 'Mobile'],
            'Explore a mysterious island filled with hundreds of line puzzles that slowly teach you their rules.'],
        ['Ori and the Will of the Wisps', 2020, ['Platformer', 'Adventure'], ['PC', 'Xbox', 'Nintendo Switch'],
            'A beautiful, emotional metroidvania about a forest spirit\'s journey to discover its destiny.'],
        ['God of War', 2018, ['Action', 'Adventure'], ['PlayStation', 'PC'],
            'Kratos and his son Atreus journey through the realms of Norse mythology to fulfil a final wish.'],
        ['Halo Infinite', 2021, ['Shooter'], ['PC', 'Xbox'],
            'Master Chief returns in a semi-open-world campaign, alongside free-to-play multiplayer.'],
        ['Cities: Skylines', 2015, ['Simulation', 'Strategy'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Design and manage a growing city, from road layouts and zoning to traffic, budgets and public services.'],
        ['XCOM 2', 2016, ['Strategy'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Lead the resistance against an alien occupation in tense, turn-based tactical battles.'],
        ['Tetris Effect', 2018, ['Puzzle'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Classic Tetris wrapped in music, light and particle effects that react to every move you make.'],
        ['Persona 5 Royal', 2019, ['RPG'], ['PlayStation', 'PC', 'Xbox', 'Nintendo Switch'],
            'Balance high-school life in Tokyo with turn-based heists into the hearts of corrupt adults.'],
        ['Sekiro: Shadows Die Twice', 2019, ['Action', 'Adventure'], ['PC', 'PlayStation', 'Xbox'],
            'A demanding action game about a shinobi in Sengoku-era Japan, built around precise sword parries.'],
    ];

    public function run(): void
    {
        $genres = collect(self::GENRES)
            ->mapWithKeys(fn ($name) => [$name => Genre::create(['name' => $name])->id]);

        $platforms = collect(self::PLATFORMS)
            ->mapWithKeys(fn ($name) => [$name => Platform::create(['name' => $name])->id]);

        foreach (self::GAMES as [$title, $year, $gameGenres, $gamePlatforms, $description]) {
            $slug = Str::slug($title);
            $cover = "images/covers/{$slug}.jpg";

            $game = Game::create([
                'title' => $title,
                'slug' => $slug,
                'description' => $description,
                'cover_image' => file_exists(public_path($cover)) ? $cover : null,
                'release_year' => $year,
            ]);

            $game->genres()->attach($genres->only($gameGenres)->values());
            $game->platforms()->attach($platforms->only($gamePlatforms)->values());
        }
    }
}
