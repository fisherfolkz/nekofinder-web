<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login_before_entering_the_app(): void
    {
        $this->get(route('home'))
            ->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Welcome back')
            ->assertSee('Create an account');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Join the neighborhood')
            ->assertSee('Confirm password');
    }

    public function test_registration_stores_a_hashed_password_and_signs_in_the_user(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Mika Reyes',
            'email' => 'MIKA@example.com',
            'password' => 'correct-horse',
            'password_confirmation' => 'correct-horse',
        ])->assertRedirect(route('home'));

        $user = User::where('email', 'mika@example.com')->firstOrFail();

        $this->assertNotSame('correct-horse', $user->password);
        $this->assertTrue(Hash::check('correct-horse', $user->password));
        $this->assertAuthenticatedAs($user);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<div class="profile-name" id="profileName">Mika Reyes</div>', false);
    }

    public function test_user_can_log_in_and_log_out(): void
    {
        $user = User::create([
            'name' => 'Mika Reyes',
            'email' => 'mika@example.com',
            'password' => Hash::make('correct-horse'),
        ]);

        $this->post(route('login.store'), [
            'email' => 'MIKA@example.com',
            'password' => 'correct-horse',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_registration_rejects_duplicate_email_addresses(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'mika@example.com',
            'password' => Hash::make('correct-horse'),
        ]);

        $this->post(route('register.store'), [
            'name' => 'Another User',
            'email' => 'MIKA@example.com',
            'password' => 'another-password',
            'password_confirmation' => 'another-password',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_invalid_credentials_do_not_authenticate_the_user(): void
    {
        $this->post(route('login.store'), [
            'email' => 'missing@example.com',
            'password' => 'incorrect-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
