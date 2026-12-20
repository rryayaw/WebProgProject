<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeds the 8 genres, 5 platforms and 40 games of the catalog.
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
     * [title, release year, genres, platforms, developer, publisher, description]
     */
    private const GAMES = [
        ['The Legend of Zelda: Breath of the Wild', 2017, ['Action', 'Adventure'], ['Nintendo Switch'],
            'Nintendo EPD', 'Nintendo',
            'Explore a vast open Hyrule at your own pace, climbing, gliding and experimenting your way toward Calamity Ganon.'],
        ['Elden Ring', 2022, ['Action', 'RPG'], ['PC', 'PlayStation', 'Xbox'],
            'FromSoftware', 'Bandai Namco Entertainment',
            'A challenging open-world action RPG set in the Lands Between, full of hidden dungeons and demanding bosses.'],
        ['Hollow Knight', 2017, ['Action', 'Platformer'], ['PC', 'Nintendo Switch', 'PlayStation', 'Xbox'],
            'Team Cherry', 'Team Cherry',
            'A hand-drawn metroidvania about a small knight descending into the ruined insect kingdom of Hallownest.'],
        ['Stardew Valley', 2016, ['Simulation', 'RPG'], ['PC', 'Nintendo Switch', 'PlayStation', 'Xbox', 'Mobile'],
            'ConcernedApe', 'ConcernedApe',
            'Inherit your grandfather\'s farm, grow crops, raise animals and become part of a small-town community.'],
        ['Celeste', 2018, ['Platformer'], ['PC', 'Nintendo Switch', 'PlayStation', 'Xbox'],
            'Maddy Makes Games', 'Maddy Makes Games',
            'A tight, precise platformer about climbing a mountain and dealing with anxiety along the way.'],
        ['Hades', 2020, ['Action', 'RPG'], ['PC', 'Nintendo Switch', 'PlayStation', 'Xbox'],
            'Supergiant Games', 'Supergiant Games',
            'A roguelike dungeon crawler where the son of Hades fights his way out of the Underworld, again and again.'],
        ['Portal 2', 2011, ['Puzzle'], ['PC', 'PlayStation', 'Xbox'],
            'Valve', 'Valve',
            'Solve physics puzzles with a portal gun, solo or in co-op, under the watchful eye of GLaDOS.'],
        ['The Witcher 3: Wild Hunt', 2015, ['RPG', 'Action'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'CD Projekt Red', 'CD Projekt',
            'Geralt of Rivia searches a war-torn open world for his adopted daughter, taking on monster contracts along the way.'],
        ['Red Dead Redemption 2', 2018, ['Action', 'Adventure'], ['PC', 'PlayStation', 'Xbox'],
            'Rockstar Games', 'Rockstar Games',
            'An outlaw epic following Arthur Morgan and the Van der Linde gang at the end of the Wild West era.'],
        ['Minecraft', 2011, ['Simulation', 'Adventure'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch', 'Mobile'],
            'Mojang Studios', 'Mojang Studios',
            'Mine, craft and build anything you can imagine in an endless world made of blocks.'],
        ['Baldur\'s Gate 3', 2023, ['RPG', 'Strategy'], ['PC', 'PlayStation', 'Xbox'],
            'Larian Studios', 'Larian Studios',
            'A party-based RPG built on Dungeons & Dragons rules, with turn-based combat and choices that matter.'],
        ['Cyberpunk 2077', 2020, ['RPG', 'Shooter'], ['PC', 'PlayStation', 'Xbox'],
            'CD Projekt Red', 'CD Projekt',
            'An open-world action RPG set in Night City, a megalopolis obsessed with power, glamour and body modification.'],
        ['Super Mario Odyssey', 2017, ['Platformer', 'Adventure'], ['Nintendo Switch'],
            'Nintendo EPD', 'Nintendo',
            'Mario travels across colourful kingdoms with Cappy, his sentient hat, to rescue Princess Peach.'],
        ['Doom Eternal', 2020, ['Shooter', 'Action'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'id Software', 'Bethesda Softworks',
            'Fast, aggressive first-person combat as the Doom Slayer battles demon hordes across Earth and beyond.'],
        ['Sid Meier\'s Civilization VI', 2016, ['Strategy'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch', 'Mobile'],
            'Firaxis Games', '2K',
            'Build an empire to stand the test of time in this turn-based strategy game, one more turn at a time.'],
        ['Disco Elysium', 2019, ['RPG'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'ZA/UM', 'ZA/UM',
            'A detective RPG with no combat, where your skills argue with you as you solve a murder in a decaying city.'],
        ['Among Us', 2018, ['Strategy'], ['PC', 'Mobile', 'Nintendo Switch', 'PlayStation', 'Xbox'],
            'Innersloth', 'Innersloth',
            'A social deduction party game: complete tasks on a spaceship while finding the impostors among the crew.'],
        ['Overwatch 2', 2022, ['Shooter'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Blizzard Entertainment', 'Blizzard Entertainment',
            'A free-to-play, team-based hero shooter with a large cast of characters and objective-based matches.'],
        ['Valorant', 2020, ['Shooter', 'Strategy'], ['PC', 'PlayStation', 'Xbox'],
            'Riot Games', 'Riot Games',
            'A tactical 5v5 shooter that mixes precise gunplay with agents who each have unique abilities.'],
        ['Genshin Impact', 2020, ['RPG', 'Action'], ['PC', 'PlayStation', 'Mobile'],
            'HoYoverse', 'HoYoverse',
            'A free-to-play open-world action RPG with elemental combat, set in the fantasy world of Teyvat.'],
        ['Animal Crossing: New Horizons', 2020, ['Simulation'], ['Nintendo Switch'],
            'Nintendo EPD', 'Nintendo',
            'Move to a deserted island and turn it into a home, at a relaxed pace that follows the real-world clock.'],
        ['The Witness', 2016, ['Puzzle', 'Adventure'], ['PC', 'PlayStation', 'Xbox', 'Mobile'],
            'Thekla, Inc.', 'Thekla, Inc.',
            'Explore a mysterious island filled with hundreds of line puzzles that slowly teach you their rules.'],
        ['Ori and the Will of the Wisps', 2020, ['Platformer', 'Adventure'], ['PC', 'Xbox', 'Nintendo Switch'],
            'Moon Studios', 'Xbox Game Studios',
            'A beautiful, emotional metroidvania about a forest spirit\'s journey to discover its destiny.'],
        ['God of War', 2018, ['Action', 'Adventure'], ['PlayStation', 'PC'],
            'Santa Monica Studio', 'Sony Interactive Entertainment',
            'Kratos and his son Atreus journey through the realms of Norse mythology to fulfil a final wish.'],
        ['Halo Infinite', 2021, ['Shooter'], ['PC', 'Xbox'],
            '343 Industries', 'Xbox Game Studios',
            'Master Chief returns in a semi-open-world campaign, alongside free-to-play multiplayer.'],
        ['Cities: Skylines', 2015, ['Simulation', 'Strategy'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Colossal Order', 'Paradox Interactive',
            'Design and manage a growing city, from road layouts and zoning to traffic, budgets and public services.'],
        ['XCOM 2', 2016, ['Strategy'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Firaxis Games', '2K',
            'Lead the resistance against an alien occupation in tense, turn-based tactical battles.'],
        ['Tetris Effect', 2018, ['Puzzle'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Monstars and Resonair', 'Enhance',
            'Classic Tetris wrapped in music, light and particle effects that react to every move you make.'],
        ['Persona 5 Royal', 2019, ['RPG'], ['PlayStation', 'PC', 'Xbox', 'Nintendo Switch'],
            'Atlus', 'Atlus',
            'Balance high-school life in Tokyo with turn-based heists into the hearts of corrupt adults.'],
        ['Sekiro: Shadows Die Twice', 2019, ['Action', 'Adventure'], ['PC', 'PlayStation', 'Xbox'],
            'FromSoftware', 'Activision',
            'A demanding action game about a shinobi in Sengoku-era Japan, built around precise sword parries.'],
        ['Dark Souls III', 2016, ['Action', 'RPG'], ['PC', 'PlayStation', 'Xbox'],
            'FromSoftware', 'Bandai Namco Entertainment',
            'Travel a dying kingdom as the Ashen One, learning every enemy\'s patterns in punishing but fair combat.'],
        ['Terraria', 2011, ['Action', 'Adventure'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch', 'Mobile'],
            'Re-Logic', 'Re-Logic',
            'Dig, fight, build and explore a 2D sandbox world full of biomes, bosses and hundreds of items to craft.'],
        ['Slay the Spire', 2019, ['Strategy'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch', 'Mobile'],
            'MegaCrit', 'Humble Games',
            'A roguelike deck-builder: draft cards and relics as you climb a spire that changes on every run.'],
        ['It Takes Two', 2021, ['Platformer', 'Adventure'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Hazelight Studios', 'Electronic Arts',
            'A co-op-only adventure about a couple, shrunk into dolls, who have to work together to get home.'],
        ['Monster Hunter: World', 2018, ['Action', 'RPG'], ['PC', 'PlayStation', 'Xbox'],
            'Capcom', 'Capcom',
            'Track and hunt huge monsters across living ecosystems, then craft better gear from what they leave behind.'],
        ['Inside', 2016, ['Puzzle', 'Platformer'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch', 'Mobile'],
            'Playdead', 'Playdead',
            'A wordless, dark puzzle-platformer about a boy drawn into the heart of a sinister project.'],
        ['Resident Evil 4', 2023, ['Action', 'Shooter'], ['PC', 'PlayStation', 'Xbox'],
            'Capcom', 'Capcom',
            'Leon S. Kennedy searches a hostile rural village for the president\'s daughter in this remake of the survival-horror classic.'],
        ['Outer Wilds', 2019, ['Adventure', 'Puzzle'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Mobius Digital', 'Annapurna Interactive',
            'Explore a small solar system caught in a 22-minute time loop, where the only progress is what you learn.'],
        ['Factorio', 2020, ['Strategy', 'Simulation'], ['PC', 'Nintendo Switch'],
            'Wube Software', 'Wube Software',
            'Crash-land on an alien planet and build ever-growing automated factories to launch a rocket home.'],
        ['Hollow Knight: Silksong', 2025, ['Action', 'Platformer'], ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch'],
            'Team Cherry', 'Team Cherry',
            'Hornet, princess-protector of Hallownest, is captured and taken to a strange kingdom she must climb to escape.'],
    ];

    /**
     * The full write-up for each game's Game info, by title.
     */
    private const ABOUT = [
        'The Legend of Zelda: Breath of the Wild' =>
            'Link wakes from a hundred-year sleep to find Hyrule in ruins and Calamity Ganon coiled around Hyrule Castle. Once you leave the Great Plateau, almost every mountain, shrine and village on the horizon can be reached in any order. Climbing, gliding, cooking and a physics-driven chemistry system let you solve problems your own way, and the four Divine Beasts can be tackled in any order, or skipped entirely if you are brave enough to head straight for the castle.',
        'Elden Ring' =>
            'Elden Ring is FromSoftware\'s first open-world game, with world-building by George R. R. Martin. As one of the Tarnished, you cross the Lands Between to claim the shattered Elden Ring, riding the spectral steed Torrent between ruins, catacombs and sprawling castles. Bosses are as demanding as in Dark Souls, but the open map means you can always leave, explore elsewhere and come back stronger, helped by Spirit Ashes and a huge range of builds.',
        'Hollow Knight' =>
            'Beneath the quiet town of Dirtmouth lies Hallownest, a vast underground kingdom of insects brought low by a mysterious infection. You explore it as a silent knight armed with a nail, buying maps and filling them in yourself, collecting charms that change how you play, and unlocking abilities that open new paths through earlier areas. Combat is precise, the bosses are tough, and the many optional areas reward players who explore every corner.',
        'Stardew Valley' =>
            'Tired of office life, you move to Pelican Town to take over your late grandfather\'s overgrown farm. Each day is a choice between planting and harvesting, fishing, mining the caves for ore, and getting to know the town\'s residents, several of whom you can marry. Restoring the Community Center, or siding with the JojaMart corporation, gives the seasons a long-term goal, and friends can join you on the same farm in co-op.',
        'Celeste' =>
            'Madeline sets out to climb Celeste Mountain, and the mountain fights back. Each screen is a tight platforming challenge built around a jump, a climb and a single mid-air dash, with instant respawns that make failing hundreds of times feel fine. Underneath the precision is a heartfelt story about anxiety and self-acceptance, plus optional strawberries, B-side chapters and an assist mode that lets anyone tune the difficulty.',
        'Hades' =>
            'Zagreus, son of Hades, wants out of the Underworld, and every escape attempt is a run through chambers guarded by the dead. The Olympian gods send him boons that reshape his weapons and abilities, so no two runs play the same. Dying sends you back to the House of Hades, where the story moves forward through fully voiced conversations, so every failure is also a chance to learn something new.',
        'Portal 2' =>
            'Chell wakes in a decaying Aperture Science facility and is reunited with GLaDOS, the AI who tried to kill her in the first game. Armed with the portal gun, you solve test chambers using momentum, light bridges, tractor beams and paint-like gels. The single-player story, with the personality core Wheatley, is one of gaming\'s funniest, and a separate co-op campaign follows two robots, Atlas and P-Body, through puzzles built for two portal guns.',
        'The Witcher 3: Wild Hunt' =>
            'Geralt of Rivia, a monster hunter for hire, searches for Ciri, his adopted daughter, who is being pursued by the spectral Wild Hunt. The world stretches from war-torn Velen and the city of Novigrad to the Skellige Isles, and its side quests often turn into moral dilemmas with no clear right answer. The two expansions, Hearts of Stone and Blood and Wine, are widely considered as good as the main game.',
        'Red Dead Redemption 2' =>
            'In 1899 the age of outlaws is ending, and Arthur Morgan rides with the Van der Linde gang as the law closes in after a robbery gone wrong. The story follows the gang across a huge, detailed American frontier, from snowy mountains to swamps and a growing industrial city. Hunting, fishing, camp life and countless chance encounters fill the world between missions, and Red Dead Online lets you ride with other players.',
        'Minecraft' =>
            'Minecraft drops you into a generated world made of blocks that you can mine, gather and place. In Survival mode you collect resources, craft tools and fend off monsters at night, working towards the Nether and the Ender Dragon; in Creative mode you have unlimited blocks to build whatever you can imagine. Redstone circuits, multiplayer servers and a huge modding scene have made it one of the best-selling games of all time.',
        'Baldur\'s Gate 3' =>
            'A mind flayer\'s parasite has been planted behind your eye, and you have little time to remove it before it transforms you. Built on the Dungeons & Dragons 5th edition rules, Baldur\'s Gate 3 lets you create your own hero or play as one of its companions, then fight turn-based battles where the environment can be set alight, collapsed or used for cover. Dice rolls, dialogue choices and companion relationships lead to very different outcomes, and up to four players can play the campaign together.',
        'Cyberpunk 2077' =>
            'You play V, a mercenary in Night City who ends up with a prototype chip carrying the digital ghost of rockstar Johnny Silverhand, played by Keanu Reeves. Missions can be handled through hacking, stealth or gunfights, using cybernetic implants that change how you move and fight. After a troubled launch, major updates and the Phantom Liberty expansion reworked many of its systems.',
        'Super Mario Odyssey' =>
            'Bowser has kidnapped Princess Peach and is planning a wedding, so Mario sets off aboard the Odyssey airship with Cappy, a living hat. Throwing Cappy at enemies and objects lets Mario capture them, from Goombas and frogs to a T-Rex, and use their abilities. Each kingdom is a dense sandbox packed with Power Moons to find, and a second player can join as Cappy.',
        'Doom Eternal' =>
            'The Doom Slayer returns to an Earth overrun by Hell\'s armies. Combat is built around constant movement: the chainsaw refills ammo, glory kills restore health and the flame belch drops armour, so standing still is never an option. A wide arsenal, a grappling Meat Hook on the Super Shotgun and Mick Gordon\'s heavy metal soundtrack make every arena a puzzle solved at high speed.',
        'Sid Meier\'s Civilization VI' =>
            'Lead a civilization from a single settler in the ancient era to the space race, competing with famous world leaders on a hex map. Cities spread out into districts built on separate tiles, so terrain and planning matter, and the science and culture trees advance side by side. Victory can come through science, culture, religion, diplomacy or conquest, and the expansions add loyalty, climate change and more.',
        'Disco Elysium' =>
            'You wake up in a trashed hostel room with no memory of who you are, and learn that you are a police detective sent to solve a hanging in the run-down district of Martinaise. There is no traditional combat: your 24 skills are voices in your head that comment on what you see, argue with you and sometimes lead you astray. Conversations, dice checks and the ideas you take on in your Thought Cabinet shape the kind of detective, and person, you become.',
        'Among Us' =>
            'A crew shares a spaceship, a headquarters or a planet base. Crewmates complete small tasks around the map, while one or more Impostors secretly sabotage systems and eliminate crew members. When a body is found, everyone meets to discuss, accuse and vote someone off, so winning depends as much on lying convincingly and reading other players as on finishing tasks.',
        'Overwatch 2' =>
            'Two teams of heroes fight over objectives such as escorting a payload, capturing points or pushing a robot forward. Each hero has a role, tank, damage or support, and a set of abilities from healing beams to shield barriers and powerful ultimates. Overwatch 2 replaced the original game in 2022, moving to free-to-play with seasons that add new heroes, maps and modes over time.',
        'Valorant' =>
            'Valorant is a tactical 5v5 shooter where one team attacks to plant the Spike while the other defends. Precise aim and careful positioning decide most fights, but each player also picks an agent with abilities like smokes, flashes, walls or healing to set up plays. An economy between rounds decides which weapons and abilities each side can afford.',
        'Genshin Impact' =>
            'You play a Traveller separated from their twin who lands in Teyvat, a world of seven nations each tied to an elemental god. Exploration is free-roaming, with climbing, gliding and swimming, and combat lets you switch between four characters to combine elements, such as freezing an enemy you have just soaked. It is free to play, with new characters, regions and story chapters added in regular updates.',
        'Animal Crossing: New Horizons' =>
            'You buy a getaway package from Tom Nook and move to a deserted island, which you slowly turn into a thriving community. Fishing, bug catching, crafting furniture and decorating happen at your own pace, and the island follows the real-world clock and seasons. Later you can reshape the land itself, invite new animal villagers to move in, and visit friends\' islands online or locally.',
        'The Witness' =>
            'You wake up alone on a beautiful, abandoned island covered with panels showing mazes to be traced with a line. There is no text or tutorial: each area teaches its own rule purely through its puzzles, and later puzzles combine those rules in surprising ways. Some of the island\'s best secrets are hidden in the environment itself, for players who learn to see the world differently.',
        'Ori and the Will of the Wisps' =>
            'Ori, a small guardian spirit, travels beyond the forest of Nibel to the land of Niwen, which is being consumed by a spreading decay. The game pairs tight platforming with more flexible combat than its predecessor, built on Spirit Shards and weapons such as a light sword and a bow. Hand-painted environments, a moving orchestral score and dramatic escape sequences make it one of the best-looking metroidvanias.',
        'God of War' =>
            'Years after his war on Olympus, Kratos lives quietly in the realm of Midgard with his son Atreus. When his wife dies, the two set out to scatter her ashes from the highest peak in all the realms. The camera follows Kratos in one continuous shot, and combat is built around the Leviathan Axe, which can be thrown and called back, while Atreus supports from a distance with his bow.',
        'Halo Infinite' =>
            'Master Chief wakes on the ringworld Zeta Halo after the UNSC fleet has been defeated by the Banished. The campaign opens into a larger, semi-open world where you retake outposts, rescue marines and get around with the new Grappleshot. Multiplayer is free to play, with arena and Big Team Battle modes, seasonal updates and the Forge map editor.',
        'Cities: Skylines' =>
            'Starting from a patch of land beside a highway, you zone residential, commercial and industrial areas, lay out roads, and provide water, power and public services. As the city grows you unlock new buildings and can split it into districts with their own policies. Traffic simulation is at its heart, and the Steam Workshop adds thousands of player-made buildings and tools.',
        'XCOM 2' =>
            'Twenty years after the aliens won the war, XCOM is a resistance force operating from the Avenger, a captured alien ship. Missions are turn-based tactical battles where soldiers use cover, flanking and concealment, and a soldier who dies is gone for good. Between missions you research technology, build facilities and race to stop the aliens\' Avatar Project before time runs out.',
        'Tetris Effect' =>
            'The classic falling-block puzzle is set to music and visuals that react to every rotation, drop and line clear. Journey mode takes you through more than 30 stages, each with its own theme, soundtrack and changes of speed. The Zone mechanic lets you stop time to stack up extra lines, and the Connected edition adds co-op and competitive multiplayer.',
        'Persona 5 Royal' =>
            'A transfer student in Tokyo discovers he can enter the Metaverse, a world shaped by people\'s distorted desires. By day you go to school, work part-time jobs and build friendships that unlock new abilities; by night, as the Phantom Thieves of Hearts, you raid Palaces to change the hearts of corrupt adults. Royal expands the original with a new party member, an extra semester of story and many quality-of-life improvements.',
        'Sekiro: Shadows Die Twice' =>
            'In a fictional late Sengoku-era Japan, you play Wolf, a shinobi whose young lord has been kidnapped. Combat revolves around posture: deflecting attacks at the right moment breaks an enemy\'s guard and opens them up for a deathblow. A prosthetic arm adds a grappling hook and tools like firecrackers and a shield-breaking axe, and the power to come back from death is part of both the gameplay and the story.',
        'Dark Souls III' =>
            'As the Ashen One, you must return the Lords of Cinder to their thrones and link the fading First Flame. The kingdom of Lothric is full of interconnected areas, hidden shortcuts and bonfires that restore your health but bring every enemy back. Combat is faster than in earlier Souls games, with Weapon Arts adding special moves, and online play lets other players help you, or invade your world.',
        'Terraria' =>
            'Terraria is a 2D sandbox where you dig, fight, explore and build in a generated world. Mining ore, crafting gear and building homes for NPCs leads into a series of increasingly dangerous bosses, and defeating the Wall of Flesh turns the world into the much harder Hardmode. With thousands of items and years of free updates, it plays just as well alone as with friends.',
        'Slay the Spire' =>
            'Pick one of four characters and climb the Spire\'s three acts, choosing your route on a branching map. Battles are turn-based card fights: you draw a hand each turn, spend energy to attack or block, and can see what each enemy intends to do next. After every fight you add cards to your deck and collect relics, and building a deck that works together is the key to reaching the top.',
        'It Takes Two' =>
            'Cody and May, a married couple on the verge of divorce, are turned into dolls by their daughter\'s wish and must work together to get back into their bodies. The game can only be played in co-op, online or split-screen, and a friend can join for free with the Friend\'s Pass. Every chapter brings new abilities and play styles, so you might be solving hammer-and-nail puzzles one moment and fighting an army of wasps the next.',
        'Monster Hunter: World' =>
            'As part of the Research Commission, you sail to the New World to hunt giant monsters living in detailed ecosystems. You track your target with scoutflies, learn its attack patterns and choose from 14 weapon types, each with its own style. Carving materials from defeated monsters lets you craft better armour and weapons, and up to four hunters can team up on a hunt.',
        'Inside' =>
            'A boy runs through a dark, wordless world of forests, farms and factories, chased by guards and dogs. Puzzles grow out of the environment, involving water, machinery and people under strange control, and the game never explains what is going on. From the creators of Limbo, it is short but carefully paced, and its ending is still debated today.',
        'Resident Evil 4' =>
            'Six years after Raccoon City, agent Leon S. Kennedy is sent to a remote village in Europe to rescue the president\'s kidnapped daughter, Ashley. This remake of the 2005 classic rebuilds the game with modern visuals, a knife that can parry attacks and a reworked story, while keeping its mix of horror and action. Scarce ammunition, weapon upgrades from the Merchant and keeping Ashley safe make every encounter tense.',
        'Outer Wilds' =>
            'You are the newest astronaut of a small space program, and 22 minutes after you wake up, the sun goes supernova. Then you wake up again. Each loop you fly your fragile ship to planets that change as time passes, reading the writings of an ancient race to work out what is happening. Nothing is unlocked by items or upgrades: the only thing you carry from one loop to the next is what you have learned.',
        'Factorio' =>
            'Stranded on an alien world, you mine resources and build machines to make the parts for a rocket home. Crafting by hand soon gives way to automation, with conveyor belts, inserters and assembling machines feeding each other in sprawling production lines you keep redesigning. The planet\'s natives attack factories that pollute their land, so defences matter too, and multiplayer lets friends build together.',
        'Hollow Knight: Silksong' =>
            'Hornet, princess-protector of Hallownest from Hollow Knight, is captured and taken to Pharloom, a kingdom ruled by silk and song. She has to climb to the shining citadel at its peak, fighting her way through a host of new enemies with fast, acrobatic needle combat. Silk powers her healing and special skills, and the kingdom is full of quests, secrets and new tools to find.',
    ];

    public function run(): void
    {
        $genres = collect(self::GENRES)
            ->mapWithKeys(fn ($name) => [$name => Genre::create(['name' => $name])->id]);

        $platforms = collect(self::PLATFORMS)
            ->mapWithKeys(fn ($name) => [$name => Platform::create(['name' => $name])->id]);

        foreach (self::GAMES as [$title, $year, $gameGenres, $gamePlatforms, $developer, $publisher, $description]) {
            $slug = Str::slug($title);
            $cover = "images/covers/{$slug}.jpg";

            $game = Game::create([
                'title' => $title,
                'slug' => $slug,
                'description' => $description,
                'about' => self::ABOUT[$title],
                'developer' => $developer,
                'publisher' => $publisher,
                'cover_image' => file_exists(public_path($cover)) ? $cover : null,
                'release_year' => $year,
            ]);

            $game->genres()->attach($genres->only($gameGenres)->values());
            $game->platforms()->attach($platforms->only($gamePlatforms)->values());
        }
    }
}
