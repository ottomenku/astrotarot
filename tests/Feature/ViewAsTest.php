<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Template;
use App\Models\User;
use App\Services\ViewAs;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewAsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Template::factory()->create([
            'name' => 'Art Deco',
            'slug' => 'art-deco',
            'is_active' => true,
        ]);
    }

    public function test_the_admin_menu_offers_a_role_switch_instead_of_logout(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('name="view_as"', false)
            ->assertSee('>Noname<', false)
            ->assertSee('>Base<', false)
            ->assertSee('>Pro<', false)
            ->assertSee('>Expert<', false)
            ->assertSee('>'.__('messages.logout').'<', false)
            ->assertDontSee('action="'.route('logout').'"', false);
    }

    public function test_a_non_admin_cannot_switch_roles(): void
    {
        $user = User::factory()->role(Role::Pro)->create();

        $this->actingAs($user)
            ->post(route('view-as'), ['view_as' => 'admin'])
            ->assertForbidden();

        $this->post(route('view-as'), ['view_as' => 'user'])->assertForbidden();
    }

    public function test_previewing_another_role_keeps_the_admin_account_and_the_admin_menu(): void
    {
        $admin = User::factory()->admin()->create(['plan' => 'expert']);

        $this->actingAs($admin)
            ->post(route('view-as'), ['view_as' => 'user'])
            ->assertRedirect(route('home'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('value="user" selected', false)
            ->assertSee(route('admin.ephemeris.index'), false)
            ->assertDontSee('action="'.route('logout').'"', false);

        $this->assertSame(Role::Admin, $admin->fresh()->role);
        $this->assertSame('expert', $admin->fresh()->plan);
        $this->assertSame('user', session(ViewAs::SESSION_KEY));

        $this->get(route('admin.users.index'))->assertOk();
    }

    public function test_noname_preview_shows_the_guest_site_with_the_admin_switch(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('view-as'), ['view_as' => 'noname'])
            ->assertRedirect(route('home'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-deck-slider', false)
            ->assertSee('value="noname" selected', false)
            ->assertSee(route('admin.ephemeris.index'), false)
            ->assertDontSee(__('messages.landing_title'), false);

        $this->assertSame(1, User::query()->count());

        $this->assertSame(Role::Admin, $admin->fresh()->role);
        $this->assertSame(ViewAs::NONAME, session(ViewAs::SESSION_KEY));
        $this->get(route('admin.users.index'))->assertOk();
    }

    public function test_the_logout_choice_signs_the_admin_out(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('view-as'), ['view_as' => 'logout'])
            ->assertRedirect(route('home'));

        $this->assertGuest();
        $this->assertSame(Role::Admin, $admin->fresh()->role);
    }
}
