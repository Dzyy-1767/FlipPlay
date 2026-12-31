<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CreatorStudioAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_creator_studio_rejects_guests_and_regular_users(): void
    {
        Storage::fake('public');

        $this->postJson('/api/stories')->assertUnauthorized();

        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@flipplay.id',
            'password' => Hash::make('password123'),
        ]);
        $token = auth('api')->login($user);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/stories')
            ->assertForbidden();
    }

    public function test_creator_can_upload_public_poster_and_get_its_url(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $creator = User::create([
            'name' => 'FlipPlay Creator',
            'email' => 'creator@flipplay.id',
            'password' => Hash::make('password123'),
            'role' => 'creator',
        ]);
        $token = auth('api')->login($creator);

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/stories', [
                'title' => 'Creator Studio Story',
                'type' => 'Anime',
                'aura' => 'high-energy',
                'episodes' => 12,
                'score' => 8.5,
                'synopsis' => 'A story created through the protected Creator Studio.',
                'poster' => UploadedFile::fake()->image('poster.png'),
            ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('data.user_id', $creator->id);

        $posterUrl = $response->json('data.poster_url');
        $this->assertStringStartsWith('/storage/posters/', $posterUrl);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $posterUrl));

        $this->get($posterUrl)->assertOk();
    }
}
