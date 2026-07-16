<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_guest_visits_root_and_is_sent_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_guest_account_can_login_with_password(): void
    {
        $this->artisan('migrate:fresh');

        $plainPassword = 'password';

        $user = User::factory()->create([
            'name' => 'Guest Access',
            'email' => 'guest@perpuspranata.com',
            'password' => Hash::make($plainPassword),
            'role' => 'user',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => $plainPassword,
            'account_type' => 'user',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

}
