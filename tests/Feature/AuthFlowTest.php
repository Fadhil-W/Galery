<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_register_and_is_redirected_to_gallery_feed(): void
    {
        $response = $this->post(route('register.store'), [
            'username' => 'andi_album',
            'email' => 'andi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('galeri.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'andi_album',
            'email' => 'andi@example.com',
        ]);
    }

    public function test_user_can_login_with_username_and_logout(): void
    {
        $user = User::factory()->create([
            'username' => 'dina.foto',
            'name' => 'dina.foto',
            'password' => Hash::make('password123'),
        ]);

        $loginResponse = $this->post(route('login.attempt'), [
            'login' => 'dina.foto',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(route('galeri.index'));
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post(route('logout'));

        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
