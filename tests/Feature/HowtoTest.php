<?php

namespace Tests\Feature;

use App\Models\Template;
use App\Services\AppSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HowtoTest extends TestCase
{
    use RefreshDatabase;

    public function test_howto_page_explains_the_main_features(): void
    {
        $this->get(route('howto'))
            ->assertOk()
            ->assertSee(__('howto.title'), false)
            ->assertSee(__('howto.lead'), false)
            ->assertSee(__('howto.test'), false)
            ->assertSee(__('howto.question_title'), false)
            ->assertSee(__('howto.spread_title'), false)
            ->assertSee(__('howto.draw_title'), false)
            ->assertSee(__('howto.packs_title'), false)
            ->assertSee(__('howto.real_title'), false)
            ->assertSee(__('howto.reading_title'), false)
            ->assertSee(asset('images/howto/question.jpg'), false)
            ->assertSee(asset('images/howto/spread.jpg'), false)
            ->assertSee(asset('images/howto/draw.jpg'), false)
            ->assertSee(asset('images/howto/packs.jpg'), false)
            ->assertSee(asset('images/howto/real-deck.jpg'), false)
            ->assertSee(route('home', ['draw' => 1]), false)
            ->assertSee(route('login', ['register' => 1]), false)
            ->assertSee(route('account.introduction'), false)
            ->assertSee(route('account.astro'), false)
            ->assertSee(route('readings.history'), false)
            ->assertSee(route('blog.index'), false);
    }

    public function test_howto_page_follows_the_english_locale(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get(route('howto'))
            ->assertOk()
            ->assertSee('How it works', false)
            ->assertSee('This is a test period, so every registered user receives Pro access.', false)
            ->assertSee('Physical deck', false)
            ->assertSee(asset('images/howto/en/question.jpg'), false)
            ->assertSee(asset('images/howto/en/spread.jpg'), false)
            ->assertSee(asset('images/howto/en/draw.jpg'), false)
            ->assertSee(asset('images/howto/en/packs.jpg'), false)
            ->assertSee(asset('images/howto/en/real-deck.jpg'), false)
            ->assertDontSee(asset('images/howto/question.jpg'), false);
    }

    public function test_howto_stays_open_when_registration_is_closed(): void
    {
        app(AppSettings::class)->putMany([
            AppSettings::REGISTRATION_ENABLED => '0',
        ]);

        $this->get(route('howto'))->assertOk();
    }

    public function test_home_and_landing_link_to_howto(): void
    {
        Template::factory()->create([
            'slug' => 'art-deco',
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('howto'), false)
            ->assertSee(__('messages.footer_howto'), false);
    }
}
