<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadAndStorageTest extends TestCase
{
    use RefreshDatabase;

    private function authenticateUser(string $email = 'tester@flipplay.id'): array
    {
        $user = User::create([
            'name' => 'Tester FlipPlay',
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);

        $token = auth('api')->login($user);

        return [$user, $token];
    }

    public function test_user_can_upload_replace_and_delete_avatar_on_public_disk(): void
    {
        Storage::fake('public');
        [$user, $token] = $this->authenticateUser();

        $firstAvatar = UploadedFile::fake()->image('avatar-1.png', 200, 200);
        $res1 = $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/profile', [
                'name' => 'Tester Updated',
                'bio' => 'Suka anime mecha',
                'avatar' => $firstAvatar,
            ], ['Accept' => 'application/json']);

        $res1->assertOk()
            ->assertJsonPath('user.name', 'Tester Updated');

        $firstPath = $user->fresh()->avatar_path;
        $this->assertNotNull($firstPath);
        Storage::disk('public')->assertExists($firstPath);

        // Ganti avatar -> avatar lama harus terhapus dari storage
        $secondAvatar = UploadedFile::fake()->image('avatar-2.jpg', 200, 200);
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/profile', [
                'avatar' => $secondAvatar,
            ], ['Accept' => 'application/json'])
            ->assertOk();

        $secondPath = $user->fresh()->avatar_path;
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Hapus avatar
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/profile/avatar')
            ->assertOk();

        Storage::disk('public')->assertMissing($secondPath);
        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_story_upload_stores_poster_in_public_disk_and_attachment_in_private_disk(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        [$user, $token] = $this->authenticateUser();
        $user->forceFill(['role' => 'creator'])->save();

        $poster = UploadedFile::fake()->image('poster.png', 600, 800);
        $guide = UploadedFile::fake()->createWithContent('episode-guide.txt', "Episode 1\nEpisode 2\n");

        $create = $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/stories', [
                'title' => 'Cyber Shibuya',
                'type' => 'Anime',
                'aura' => 'high-energy',
                'genres' => 'Action, Cyberpunk',
                'episodes' => 12,
                'score' => 9.2,
                'synopsis' => 'Kisah hacker muda di Shibuya masa depan yang mengungkap konspirasi jaringan.',
                'poster' => $poster,
                'attachment' => $guide,
            ], ['Accept' => 'application/json']);

        $create->assertCreated()
            ->assertJsonPath('data.title', 'Cyber Shibuya')
            ->assertJsonPath('data.has_attachment', true);

        $storyId = $create->json('data.id');
        $posterPath = $create->json('data.poster_path');
        $attachmentPath = $create->json('data.attachment_path');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/stories', [
                'title' => 'Cyber Shibuya',
                'type' => 'Anime',
                'aura' => 'high-energy',
                'episodes' => 12,
                'score' => 9.2,
                'synopsis' => 'Kisah hacker muda di Shibuya masa depan yang mengungkap konspirasi jaringan.',
                'poster' => UploadedFile::fake()->image('duplicate.png'),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/collection/'.$storyId)
            ->assertCreated()
            ->assertJsonPath('data.id', $storyId);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/collection/'.$storyId)
            ->assertStatus(409);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/collection')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.title', 'Cyber Shibuya');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/collection/'.$storyId)
            ->assertOk();

        Storage::disk('public')->assertExists($posterPath);
        Storage::disk('local')->assertExists($attachmentPath);

        // Cek akses poster via route fallback /storage/{path}
        $this->get('/storage/'.$posterPath)->assertOk();

        // Cek download lampiran privat memerlukan JWT & mengembalikan konten file
        $download = $this->withHeader('Authorization', 'Bearer '.$token)
            ->get('/api/stories/'.$storyId.'/attachment');
        $download->assertOk();

        // Cek storage summary
        $summary = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/storage/summary');
        $summary->assertOk()
            ->assertJsonPath('summary.public_file_count', 1)
            ->assertJsonPath('summary.private_file_count', 1);

        // Hapus cerita -> kedua file di public dan local disk harus terhapus
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/stories/'.$storyId)
            ->assertOk();

        Storage::disk('public')->assertMissing($posterPath);
        Storage::disk('local')->assertMissing($attachmentPath);
    }

    public function test_story_upload_rejects_invalid_file_types(): void
    {
        Storage::fake('public');
        [$user, $token] = $this->authenticateUser();
        $user->forceFill(['role' => 'creator'])->save();

        $invalidPoster = UploadedFile::fake()->create('malware.exe', 100);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/stories', [
                'title' => 'Invalid File Test',
                'type' => 'Anime',
                'aura' => 'high-energy',
                'episodes' => 12,
                'score' => 8.0,
                'synopsis' => 'Sinopsis pengujian validasi tipe file upload.',
                'poster' => $invalidPoster,
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['poster']);
    }

    public function test_contact_form_accepts_optional_attachment_on_private_disk(): void
    {
        Storage::fake('local');
        $doc = UploadedFile::fake()->create('proposal.pdf', 120, 'application/pdf');

        $res = $this->post('/api/contact', [
            'name' => 'Nadia',
            'email' => 'nadia@example.com',
            'topic' => 'partnership',
            'message' => 'Ingin kolaborasi event komunitas anime.',
            'attachment' => $doc,
        ], ['Accept' => 'application/json']);

        $res->assertCreated()
            ->assertJsonPath('data.has_attachment', true)
            ->assertJsonPath('data.attachment_name', 'proposal.pdf');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'nadia@example.com',
            'attachment_original_name' => 'proposal.pdf',
        ]);
    }
}
