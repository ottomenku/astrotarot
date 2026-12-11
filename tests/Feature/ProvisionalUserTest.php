<?php

namespace Tests\Feature;

use App\Models\ReadingLog;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProvisionalUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_keeps_the_same_temporary_user(): void
    {
        $user = $this->temporaryUser();

        $this->actingAs($user)->post(route('register'), [
            'name' => 'Anna',
            'email' => 'anna@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
            'privacy' => '1',
        ])->assertRedirect(route('home'));

        $this->assertSame(1, User::query()->count());
        $fresh = User::query()->first();
        $this->assertSame($user->id, $fresh->id);
        $this->assertSame('Anna', $fresh->name);
        $this->assertSame('anna@example.com', $fresh->email);
        $this->assertNull($fresh->provisional_at);
        $this->assertSame(10, $fresh->credits);
        $this->assertTrue(Hash::check('password123', $fresh->password));
        $this->assertAuthenticatedAs($fresh);
    }

    public function test_login_moves_the_temporary_readings_onto_the_existing_account(): void
    {
        $temporary = $this->temporaryUser();
        $real = User::factory()->create([
            'email' => 'real@example.com',
            'credits' => 4,
        ]);
        $log = ReadingLog::query()->create([
            'user_id' => $temporary->id,
            'locale' => 'hu',
            'question' => 'Ideiglenes kérdés',
            'cards' => [],
            'astro' => [],
            'system_prompt' => 'sys',
            'user_prompt' => 'user',
            'response' => 'Válasz',
            'model' => 'test',
            'status' => 'success',
        ]);

        $this->actingAs($temporary)->post(route('login'), [
            'email' => 'real@example.com',
            'password' => 'password',
        ])->assertRedirect(route('home'));

        $this->assertDatabaseMissing('users', ['id' => $temporary->id]);
        $this->assertSame($real->id, $log->fresh()->user_id);
        $this->assertAuthenticatedAs($real);
        $this->assertGreaterThanOrEqual(14, $real->fresh()->credits);
    }

    public function test_a_temporary_user_can_open_login_and_a_member_cannot(): void
    {
        $temporary = $this->temporaryUser();
        $member = User::factory()->create();

        $this->actingAs($temporary)->get(route('login'))->assertOk();
        $this->actingAs($member)->get(route('login'))->assertRedirect(route('home'));
    }

    public function test_a_second_draw_does_not_create_another_temporary_user(): void
    {
        Template::factory()->create([
            'slug' => 'art-deco',
            'is_active' => true,
        ]);
        $user = $this->temporaryUser();

        $this->actingAs($user)
            ->get(route('home', ['draw' => 1]))
            ->assertRedirect(route('home'));

        $this->assertSame(1, User::query()->count());
    }

    public function test_the_soft_prompt_is_wired_to_later_steps_only(): void
    {
        $js = file_get_contents(public_path('templates/art-deco/app.js'));

        $this->assertIsString($js);
        $this->assertStringContainsString('function offerAccount(run)', $js);
        $this->assertStringContainsString("offerAccount(() => requestReading({\n        mode: 'clarify'", $js);
        $this->assertStringContainsString("offerAccount(() => requestReading({\n        mode: 'expand'", $js);
        $this->assertStringContainsString('offerAccount(() => reset())', $js);
        $this->assertStringNotContainsString("offerAccount(() => requestReading({\n        mode: 'initial'", $js);
        $this->assertStringNotContainsString("offerAccount(() => requestReading({ mode: 'refine'", $js);
    }

    private function temporaryUser(): User
    {
        $user = User::factory()->create([
            'credits' => 10,
            'provisional_at' => now(),
        ]);
        $user->forceFill([
            'name' => 'Vendég '.$user->id,
            'email' => 'vendeg+'.$user->id.'@guest.astrotarot.invalid',
        ])->save();

        return $user->fresh();
    }
}
