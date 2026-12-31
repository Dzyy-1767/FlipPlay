<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class JwtAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_jwt_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Alya Kusuma',
            'email' => 'alya@flipplay.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'creator',
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'message',
                'access_token',
                'token_type',
                'expires_in',
                'user' => ['id', 'name', 'email'],
            ])
            ->assertJsonPath('token_type', 'bearer')
            ->assertJsonPath('user.email', 'alya@flipplay.id');

        $this->assertDatabaseHas('users', ['email' => 'alya@flipplay.id']);
        $this->assertDatabaseHas('users', [
            'email' => 'alya@flipplay.id',
            'role' => 'user',
        ]);
    }

    public function test_user_can_login_access_me_refresh_and_logout(): void
    {
        User::create([
            'name' => 'Bima Saputra',
            'email' => 'bima@flipplay.id',
            'password' => Hash::make('sandi123'),
        ]);

        // Login
        $login = $this->postJson('/api/auth/login', [
            'email' => 'bima@flipplay.id',
            'password' => 'sandi123',
        ]);

        $login->assertOk();
        $token = $login->json('access_token');
        $this->assertNotEmpty($token);

        // Protected /me
        $me = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/auth/me');

        $me->assertOk()
            ->assertJsonPath('user.email', 'bima@flipplay.id')
            ->assertJsonStructure(['user', 'token_meta' => ['subject', 'issued_at', 'expires_at', 'algorithm']]);

        // Refresh token
        $refresh = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/auth/refresh');

        $refresh->assertOk();
        $newToken = $refresh->json('access_token');
        $this->assertNotEmpty($newToken);
        $this->assertNotSame($token, $newToken);

        // Logout
        $this->app['auth']->forgetGuards();
        $this->app['tymon.jwt']->unsetToken();
        $logout = $this->withHeader('Authorization', 'Bearer '.$newToken)
            ->postJson('/api/auth/logout');

        $logout->assertOk();

        $this->app['auth']->forgetGuards();
        $this->app['tymon.jwt']->unsetToken();
        $this->withHeader('Authorization', 'Bearer '.$newToken)
            ->getJson('/api/auth/me')
            ->assertUnauthorized();
    }

    public function test_protected_endpoint_rejects_unauthenticated_request(): void
    {
        $this->getJson('/api/auth/me')->assertUnauthorized();
        $this->getJson('/api/storage/summary')->assertUnauthorized();
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::create([
            'name' => 'Bima Saputra',
            'email' => 'bima@flipplay.id',
            'password' => Hash::make('sandi123'),
        ]);

        $this->postJson('/api/auth/login', [
            'email' => 'bima@flipplay.id',
            'password' => 'salah-password',
        ])->assertUnauthorized();
    }
}
