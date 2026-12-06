<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\GameRule;
use App\Models\LlmExchange;
use App\Models\ReadingSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ReadingChooseSpreadTest extends TestCase
{
    use RefreshDatabase;

    public function test_choosing_a_spread_does_not_classify_the_question(): void
    {
        $game = $this->game();
        Http::fake(function () {
            $this->fail('A chosen spread must not be sent to the classifier.');
        });

        $this->actingAs(User::factory()->create(['credits' => 10]))
            ->postJson(route('reading.choose-spread'), [
            'game_id' => $game->id,
            'question' => 'Mit hozzak a holnapi megbeszélésre?',
            'locale' => 'hu',
        ])->assertOk()
            ->assertJsonPath('status', 'ready')
            ->assertJsonPath('spread_chosen', true)
            ->assertJsonPath('game.id', $game->id);

        $session = ReadingSession::query()->first();
        $this->assertTrue((bool) $session?->spread_chosen);
        $this->assertNull($session?->category);
        $this->assertNull($session?->dimension);
        $this->assertSame($game->id, $session?->game_id);
        $this->assertSame(0, LlmExchange::query()->count());
    }

    public function test_a_chosen_spread_shapes_the_reading_from_its_own_category(): void
    {
        $game = $this->game();
        $session = ReadingSession::query()->create([
            'locale' => 'hu',
            'question' => 'Mit hozzak a holnapi megbeszélésre?',
            'game_id' => $game->id,
            'category' => null,
            'dimension' => null,
            'spread_chosen' => true,
            'cards' => [],
        ]);

        $sent = null;
        config([
            'services.openai.driver' => 'openai',
            'services.openai.api_key' => 'test-key',
            'services.openai.base_url' => 'https://api.openai.com/v1',
            'services.openai.model' => 'gpt-4o-mini',
        ]);
        Http::preventStrayRequests();
        Http::fake(function ($request) use (&$sent) {
            $sent = $request->data();

            return Http::response([
                'choices' => [
                    ['message' => ['content' => 'A kirakáshoz igazított olvasat.']],
                ],
            ]);
        });

        $user = User::factory()->create(['credits' => 10]);

        $this->actingAs($user)->postJson(route('reading'), [
            'question' => $session->question,
            'locale' => 'hu',
            'mode' => 'initial',
            'game_id' => $game->id,
            'session_id' => $session->public_id,
            'adapt' => true,
            'cards' => [[
                'figure_id' => '01-the-magician',
                'figure_name' => 'A Mágus',
                'deck' => 'tarot',
                'row' => 1,
                'place' => 1,
            ]],
        ])->assertOk()
            ->assertJsonPath('reading', 'A kirakáshoz igazított olvasat.');

        $prompt = (string) json_encode($sent, JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('Ezt a kirakást kövesd.', $prompt);
        $this->assertStringContainsString('A választ ehhez a kirakáshoz igazítsd.', $prompt);
        $this->assertStringContainsString('BINARY', $prompt);
        $this->assertStringContainsString('REL', $prompt);
    }

    private function game(): Game
    {
        $game = Game::factory()->create([
            'prompt_hu' => 'Ezt a kirakást kövesd.',
            'prompt_en' => 'Follow this spread.',
            'spread_types' => ['BINARY'],
            'spread_dimensions' => ['REL'],
            'astro_data_modes' => [],
        ]);
        GameRule::query()->create([
            'game_id' => $game->id,
            'pack_slug' => 'tarot',
            'pack_type' => 'tarot',
            'title_hu' => 'Lap',
            'title_en' => 'Card',
            'info_mode' => 'meaning',
            'row' => 1,
            'place' => 1,
            'draw_order' => 1,
        ]);
        GameRule::query()->create([
            'game_id' => $game->id,
            'pack_slug' => 'tarot',
            'pack_type' => 'tarot',
            'title_hu' => 'Második',
            'title_en' => 'Second',
            'info_mode' => 'meaning',
            'row' => 1,
            'place' => 2,
            'draw_order' => 2,
        ]);

        return $game;
    }
}
