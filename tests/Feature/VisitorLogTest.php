<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VisitorPageView;
use App\Services\PersonalDataService;
use App\Support\VisitorPageLabel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class VisitorLogTest extends TestCase
{
    use RefreshDatabase;

    private string $chrome = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';

    public function test_a_human_visit_records_the_path_device_and_click_chain(): void
    {
        Http::fake();

        $this->withHeader('User-Agent', $this->chrome)
            ->withHeader('Referer', 'https://www.google.com/search?q=tarot')
            ->get('/howto')
            ->assertOk()
            ->assertSee('visitor-pulse', false);

        $first = VisitorPageView::query()->firstOrFail();
        $this->assertFalse($first->is_bot);
        $this->assertSame('/howto', $first->path);
        $this->assertSame('noname', $first->plan);
        $this->assertNull($first->email);
        $this->assertSame('Chrome', $first->browser);
        $this->assertSame('131', $first->browser_version);
        $this->assertSame('Windows', $first->os);
        $this->assertSame('10/11', $first->os_version);
        $this->assertSame('https://www.google.com/search?q=tarot', $first->referrer);
        Http::assertNothingSent();

        $this->withCookie('visitor_visit', $first->visit_id)
            ->withHeader('User-Agent', $this->chrome)
            ->get('/')
            ->assertOk();

        $first->refresh();
        $this->assertNotNull($first->left_at);
        $second = VisitorPageView::query()->where('path', '/')->firstOrFail();
        $this->assertSame('/howto', $second->from_path);
        $this->assertSame($first->visit_id, $second->visit_id);

        $this->postJson(route('visitor.pulse'), [
            'id' => $second->id,
            'token' => $second->pulseToken(),
            'event' => 'screen',
            'screen' => '1920x1080',
        ])->assertOk();
        $this->postJson(route('visitor.pulse'), [
            'id' => $second->id,
            'token' => $second->pulseToken(),
            'event' => 'leave',
            'screen' => '1920x1080',
        ])->assertOk();

        $second->refresh();
        $this->assertSame('1920x1080', $second->screen);
        $this->assertNotNull($second->left_at);

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->get(route('admin.visitors.index'))
            ->assertOk()
            ->assertSee(__('admin.visitors.human'), false)
            ->assertSee(__('admin.visitors.pages.howto'), false)
            ->assertSee(__('admin.visitors.pages.home'), false)
            ->assertSee('https://www.google.com/search?q=tarot', false)
            ->assertSee('Chrome 131', false)
            ->assertSee('Windows 10/11', false)
            ->assertSee('1920x1080', false)
            ->assertSee(__('admin.visitors.plans.noname'), false);

        $this->actingAs($admin)
            ->get(route('admin.visitors.show', $first->visit_id))
            ->assertOk()
            ->assertSee(__('admin.visitors.pages.howto'), false)
            ->assertSee(__('admin.visitors.pages.home'), false);

        $this->assertSame(2, VisitorPageView::query()->count());
    }

    public function test_a_logged_in_member_is_stored_with_email_and_plan(): void
    {
        $member = User::factory()->create([
            'email' => 'anna@example.com',
            'plan' => 'premium',
        ]);

        $this->actingAs($member)
            ->withHeader('User-Agent', $this->chrome)
            ->get('/howto')
            ->assertOk();

        $this->assertDatabaseHas('visitor_page_views', [
            'user_id' => $member->id,
            'email' => 'anna@example.com',
            'plan' => 'pro',
            'path' => '/howto',
        ]);

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->get(route('admin.visitors.index'))
            ->assertOk()
            ->assertSee('anna@example.com', false)
            ->assertSee(__('admin.visitors.plans.pro'), false);
    }

    public function test_robots_are_marked_and_can_be_filtered(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)')
            ->get('/howto')
            ->assertOk();

        $bot = VisitorPageView::query()->firstOrFail();
        $this->assertTrue($bot->is_bot);
        $this->assertSame('Googlebot', $bot->bot_name);

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->get(route('admin.visitors.index', ['kind' => 'bot']))
            ->assertOk()
            ->assertSee('Googlebot', false)
            ->assertSee(__('admin.visitors.bot'), false);

        $this->actingAs($admin)
            ->get(route('admin.visitors.index', ['kind' => 'human']))
            ->assertOk()
            ->assertDontSee('Googlebot', false);
    }

    public function test_place_comes_from_the_edge_headers_or_a_lookup(): void
    {
        Http::fake([
            '*ip-api.com/*' => Http::response([
                'status' => 'success',
                'country' => 'Hungary',
                'regionName' => 'Budapest',
                'city' => 'Budapest',
            ]),
        ]);
        $this->withHeader('User-Agent', $this->chrome)
            ->withHeader('CF-IPCountry', 'HU')
            ->withHeader('CF-IPCity', 'Budapest')
            ->get('/howto')
            ->assertOk();
        Http::assertNothingSent();
        $this->assertDatabaseHas('visitor_page_views', [
            'country' => 'HU',
            'city' => 'Budapest',
        ]);
        $this->withHeader('User-Agent', $this->chrome)
            ->call('GET', '/blog', [], [], [], ['REMOTE_ADDR' => '8.8.8.8']);

        $this->assertDatabaseHas('visitor_page_views', [
            'path' => '/blog',
            'ip' => '8.8.8.8',
            'country' => 'Hungary',
            'region' => 'Budapest',
            'city' => 'Budapest',
        ]);
    }

    public function test_pulse_rejects_a_foreign_token_and_admin_pages_are_not_logged(): void
    {
        $this->get(route('admin.visitors.index'))->assertRedirect(route('login'));

        $this->withHeader('User-Agent', $this->chrome)->get('/howto')->assertOk();
        $view = VisitorPageView::query()->firstOrFail();

        $this->postJson(route('visitor.pulse'), [
            'id' => $view->id,
            'token' => str_repeat('a', 64),
            'event' => 'leave',
        ])->assertNotFound();
        $this->assertNull($view->fresh()->left_at);

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('admin.visitors.index'))->assertOk();
        $this->assertSame(1, VisitorPageView::query()->count());

        $this->actingAs(User::factory()->create())->get(route('admin.visitors.index'))->assertForbidden();
    }

    public function test_anonymizing_a_user_clears_the_visitor_email(): void
    {
        $user = User::factory()->create(['email' => 'gone@example.com']);
        VisitorPageView::query()->create([
            'visit_id' => '11111111-1111-1111-1111-111111111111',
            'user_id' => $user->id,
            'email' => 'gone@example.com',
            'plan' => 'base',
            'ip' => '203.0.113.8',
            'is_bot' => false,
            'url' => 'http://localhost/howto',
            'path' => '/howto',
            'arrived_at' => now(),
        ]);

        app(PersonalDataService::class)->anonymizeUser($user);

        $this->assertDatabaseHas('visitor_page_views', [
            'path' => '/howto',
            'user_id' => null,
            'email' => null,
            'ip' => '203.0.113.8',
        ]);
    }

    public function test_known_pages_have_readable_names(): void
    {
        $this->assertSame(__('admin.visitors.pages.history'), VisitorPageLabel::name('/my-readings'));
        $this->assertSame(__('admin.visitors.pages.blog'), VisitorPageLabel::name('/blog/valami-cikk'));
        $this->assertSame(__('admin.visitors.pages.howto'), VisitorPageLabel::name('/howto'));
    }
}
