<?php

namespace Tests\Feature;

use App\Models\Template;
use App\Models\User;
use App\Services\CardDrawProfileService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReadingFrontendContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_exposes_same_origin_reading_contract(): void
    {
        Template::factory()->create([
            'name' => 'Art Deco',
            'slug' => 'art-deco',
            'is_active' => true,
        ]);

        $this->mock(CardDrawProfileService::class, function ($mock) {
            $mock->shouldReceive('forNow')->once()->andReturn([
                'sun_sign' => 'leo',
                'element' => 'tűz',
                'modality' => 'fő',
                'tone' => 'pozitív',
                'variant' => 'positive',
                'tones' => ['pozitív', 'negatív', 'pozitív'],
                'variants' => ['positive', 'shadow', 'positive'],
                'slots' => ['leo', 'fire', 'cardinal'],
                'chart_mode' => 'now',
                'datetime_utc' => '2026-08-10T12:00:00Z',
            ]);
        });

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('<meta name="csrf-token"', false)
            ->assertSee('data-game-description', false)
            ->assertSee('data-spread-kicker', false)
            ->assertSee('data-spread-blurb', false)
            ->assertSee(__('messages.spread_change'), false)
            ->assertSee(__('messages.brand_mark'), false)
            ->assertSee(__('messages.scroll_left'), false)
            ->assertSee('data-question-wrap', false)
            ->assertSee('data-question-pick', false)
            ->assertSee('data-spread-picker', false)
            ->assertSee('data-pack-pick', false)
            ->assertSee('data-real-deck', false)
            ->assertSee('data-pack-picker', false)
            ->assertSee('Pakli választás', false)
            ->assertSee('Igazi pakli', false)
            ->assertDontSee('data-hint', false)
            ->assertDontSee('data-counter', false)
            ->assertSee('data-reading-followup-pick', false)
            ->assertSee('Kirakás választása', false)
            ->assertSee('Tedd fel a kérdésed, amire választ szeretnél kapni. Minél pontosabban leírod, annál pontosabb választ fogsz kapni.', false)
            ->assertSee('Ha csak általános kifejtést szeretnél, hagyd üresen, és kattints a Tovább gombra!', false)
            ->assertSee('>Tovább<', false)
            ->assertDontSee('Ha üresen hagyod, csak egy általános kifejtést fogsz kapni.', false)
            ->assertSee('data-pack-base=', false)
            ->assertSee('data-game=', false)
            ->assertSee('card-pack', false)
            ->assertSee('data-feature-access=', false)
            ->assertSee('data-llm-enabled="1"', false)
            ->assertSee('data-reset', false)
            ->assertSee('data-reading-followup-send', false)
            ->assertSee('data-reading-followup-expand', false)
            ->assertSee('data-reading-offer', false)
            ->assertSee('data-reading-offer-yes', false)
            ->assertSee('data-reading-feedback', false)
            ->assertSee('Adj visszajelzést a pontosabb válaszokért!', false);
    }

    public function test_reading_javascript_maps_backend_errors(): void
    {
        $js = (string) file_get_contents(public_path('templates/art-deco/app.js'));

        $this->assertStringContainsString('function featureState(', $js);
        $this->assertStringContainsString('data-game-description', $js);
        $this->assertStringContainsString('function gameDescription(', $js);
        $this->assertStringContainsString('packBase', $js);
        $this->assertStringContainsString('gameSlots', $js);
        $this->assertStringContainsString('scoring', $js);
        $this->assertStringContainsString('row:', $js);
        $this->assertStringContainsString('function slotRequestsAstroPolarity(', $js);
        $this->assertStringContainsString('function slotLightShadow(', $js);
        $this->assertStringContainsString('function resolveCelestialHelper(', $js);
        $this->assertStringContainsString('setInterval(tickPolarityPreview, 1000)', $js);
        $this->assertStringContainsString('fateAnalyzing', $js);
        $this->assertStringContainsString('light_shadow_request', $js);
        $this->assertStringContainsString('function packHasPolarFigures(', $js);
        $this->assertStringContainsString('polarFigures', $js);
        $this->assertStringContainsString('card_back', $js);
        $this->assertStringContainsString('reading.initial', $js);
        $this->assertStringContainsString('sessionExpired', $js);
        $this->assertStringContainsString('sourcePrefix', $js);
        $this->assertStringContainsString("credentials: 'same-origin'", $js);
        $this->assertStringContainsString('response.status === 419', $js);
        $this->assertStringContainsString("querySelectorAll('[data-reset]')", $js);
        $this->assertStringContainsString("mode === 'refine'", $js);
        $this->assertStringContainsString('function showReadingOffer(', $js);
        $this->assertStringContainsString('offerBirth', $js);
        $this->assertStringContainsString('function sendReadingFeedback(', $js);
        $this->assertStringContainsString('feedbackTitle', $js);
        $this->assertStringContainsString('cardLabel', $js);
        $this->assertStringContainsString('If you only want a general reading, leave this empty and click Continue.', $js);
        $this->assertStringContainsString('questionContinue', $js);
        $this->assertStringContainsString('function renderSpreadPicker(', $js);
        $this->assertStringContainsString('function choosePack(', $js);
        $this->assertStringContainsString('realDeck ? face : dealFigure(deckKey)', $js);
        $this->assertStringContainsString('Boolean(item.pickedFace) && item.figureId === figureId', $js);
        $this->assertStringContainsString('!item.pickedFace && item.backIndex === index', $js);
        $this->assertStringContainsString('function shuffleFigures(', $js);
        $this->assertStringContainsString('cryptoObj.getRandomValues', $js);
        $this->assertStringContainsString('packPick', $js);
        $this->assertStringContainsString('realDeck', $js);
        $this->assertStringContainsString('Itt választhatsz paklit ha nem az alapértelmezettet szeretnéd.', $js);
        $this->assertStringContainsString('Ha fizikai paklival rakod ki, itt tudod kiválasztani a húzott lapokat és az LLM kifejti.', $js);
        $this->assertStringContainsString('Choose a deck here if you would rather not use the default.', $js);
        $this->assertStringContainsString('If you lay the cards with a physical deck, select the cards you drew here and the LLM will interpret them.', $js);
        $this->assertStringContainsString('is-slot-face', $js);
        $this->assertStringContainsString('data-spread-blurb', $js);
        $this->assertStringContainsString('spreadPick', $js);
        $this->assertStringContainsString("readingCategory !== 'N/A'", $js);
        $this->assertStringNotContainsString('minQuestionChars', $js);
        $this->assertSame($this->copyKeys($js, 'hu'), $this->copyKeys($js, 'en'));
    }

    /**
     * @return list<string>
     */
    private function copyKeys(string $js, string $locale): array
    {
        $this->assertSame(1, preg_match('/const copy = \{\s*hu: \{([\s\S]*?)\n    \},\s*en: \{([\s\S]*?)\n    \},\s*\};/', $js, $blocks));
        $body = $locale === 'en' ? $blocks[2] : $blocks[1];
        preg_match_all('/^\s{6}([A-Za-z0-9]+):/m', $body, $keys);
        $names = $keys[1];
        sort($names);

        return $names;
    }
}
