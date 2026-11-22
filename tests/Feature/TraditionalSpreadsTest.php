<?php

namespace Tests\Feature;

use App\Models\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TraditionalSpreadsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_traditional_spreads_are_installed_with_pictures(): void
    {
        /** @var list<array<string, mixed>> $spreads */
        $spreads = require database_path('data/traditional_spreads.php');

        $this->assertCount(14, $spreads);
        $this->assertSame(1, Game::query()->where('is_default', true)->count());

        $past = Game::query()->where('slug', 'mult-jelen-jovo')->firstOrFail();
        $this->assertSame('Past, Present, Future', $past->name_en);
        $this->assertSame(['FORECAST'], $past->spread_types);
        $this->assertSame([], $past->astro_data_modes);
        $this->assertSame('games/mult-jelen-jovo.webp', $past->icon);
        $this->assertNotNull($past->iconUrl());
        $this->assertCount(3, $past->rules);

        $cross = Game::query()->where('slug', 'kelta-kereszt-asztro')->firstOrFail();
        $this->assertSame('Celtic Cross (Astro)', $cross->name_en);
        $this->assertSame(['now', 'personal'], $cross->astro_data_modes);
        $this->assertCount(10, $cross->rules);
        $outcome = $cross->rules()->where('draw_order', 10)->firstOrFail();
        $this->assertSame('oracle', $outcome->pack_type);
        $this->assertSame('saturn', $outcome->celestial_helper);
        $this->assertSame('Final outcome', $outcome->title_en);

        $play = Game::query()->where('slug', 'kapcsolati-jatek-asztro')->firstOrFail();
        $this->assertSame(['now', 'personal', 'relations'], $play->astro_data_modes);
        $this->assertSame('venus', $play->rules()->where('draw_order', 1)->value('celestial_helper'));

        $catalog = Game::query()->where('slug', 'igen-nem-merleg')->firstOrFail();
        $this->assertSame('games/igen-nem-merleg.webp', $catalog->icon);
        $this->assertNotNull($catalog->iconUrl());
        $this->assertSame('Igen-Nem Mérleg', $catalog->name_hu);
    }
}
