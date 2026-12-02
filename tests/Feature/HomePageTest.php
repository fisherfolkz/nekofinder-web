<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_the_catster_app(): void
    {
        $user = User::create([
            'name' => 'Test Catster',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Catster')
            ->assertSee('Cat spots near you')
            ->assertSee('<div class="profile-name" id="profileName">Test Catster</div>', false);
    }

    public function test_profile_uses_each_signed_in_users_name_and_escapes_html(): void
    {
        foreach (['Lawrence Cambalon', 'Ana <script>alert(1)</script>'] as $index => $name) {
            $user = User::create([
                'name' => $name,
                'email' => "user{$index}@example.com",
                'password' => Hash::make('password123'),
            ]);

            $this->actingAs($user)->get(route('home'))
                ->assertOk()
                ->assertSee('<div class="profile-name" id="profileName">'.e($name).'</div>', false)
                ->assertViewHas('account', ['id' => $user->id, 'name' => $name]);
        }
    }
}
