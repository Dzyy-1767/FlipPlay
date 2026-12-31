<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStoryRequest;
use App\Http\Requests\UpdateStoryRequest;
use App\Http\Resources\StoryResource;
use App\Models\Story;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Story::query()->with(['user:id,name,avatar_path']);

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', '%'.$search.'%')
                    ->orWhere('synopsis', 'like', '%'.$search.'%')
                    ->orWhere('type', 'like', '%'.$search.'%');
            });
        }

        $aura = $request->query('aura');
        if ($aura && $aura !== 'all') {
            $query->where('aura', $aura);
        }

        if ($request->boolean('mine') && auth('api')->check()) {
            $query->where('user_id', auth('api')->id());
        }

        $stories = $query->latest()->get();

        return StoryResource::collection($stories)->additional([
            'meta' => [
                'total' => $stories->count(),
                'storage_disks' => [
                    'posters' => 'public',
                    'attachments' => 'local (private)',
                ],
            ],
        ])->response();
    }

    public function show(Story $story): JsonResponse
    {
        return StoryResource::make($story->load([
            'user:id,name,avatar_path',
            'collectors:id,name,avatar_path',
        ]))->response();
    }

    public function store(StoreStoryRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();

        $validated = $request->validated();

        // Simpan poster ke Public Disk (storage/app/public/posters)
        $posterFile = $request->file('poster');
        $posterExt = strtolower($posterFile->getClientOriginalExtension() ?: $posterFile->extension() ?: 'png');
        $posterPath = Storage::disk('public')->putFileAs(
            'posters',
            $posterFile,
            'poster-'.Str::uuid().'.'.$posterExt
        );

        // Simpan lampiran opsional ke Private Local Disk (storage/app/private/attachments)
        $attachmentPath = null;
        $attachmentOriginal = null;
        $attachmentMime = null;
        $attachmentSize = null;

        if ($request->hasFile('attachment')) {
            $attFile = $request->file('attachment');
            $attExt = strtolower($attFile->getClientOriginalExtension() ?: $attFile->extension() ?: 'txt');
            $attachmentPath = Storage::disk('local')->putFileAs(
                'attachments',
                $attFile,
                'guide-'.Str::uuid().'.'.$attExt
            );
            $attachmentOriginal = $attFile->getClientOriginalName();
            $attachmentMime = $attFile->getClientMimeType();
            $attachmentSize = $attFile->getSize();
        }

        $story = Story::create([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'type' => $validated['type'],
            'aura' => $validated['aura'],
            'genres' => $this->normalizeGenres($request->input('genres')),
            'episodes' => (int) $validated['episodes'],
            'score' => round((float) $validated['score'], 1),
            'synopsis' => $validated['synopsis'],
            'external_url' => $validated['external_url'] ?? null,
            'poster_path' => $posterPath,
            'poster_original_name' => $posterFile->getClientOriginalName(),
            'poster_mime' => $posterFile->getClientMimeType(),
            'poster_size' => $posterFile->getSize(),
            'attachment_path' => $attachmentPath,
            'attachment_original_name' => $attachmentOriginal,
            'attachment_mime' => $attachmentMime,
            'attachment_size' => $attachmentSize,
        ]);

        return StoryResource::make($story->load('user:id,name,avatar_path'))
            ->additional(['message' => 'Cerita dan file berhasil diunggah ke FlipPlay Storage.'])
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateStoryRequest $request, Story $story): JsonResponse
    {
        if ($story->user_id !== auth('api')->id()) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin untuk mengubah cerita ini.',
            ], 403);
        }

        $validated = $request->validated();

        $story->fill(collect($validated)->except(['poster', 'attachment', 'genres'])->all());

        if ($request->has('genres')) {
            $story->genres = $this->normalizeGenres($request->input('genres'));
        }

        if ($request->hasFile('poster')) {
            if ($story->poster_path && Storage::disk('public')->exists($story->poster_path)) {
                Storage::disk('public')->delete($story->poster_path);
            }

            $posterFile = $request->file('poster');
            $posterExt = strtolower($posterFile->getClientOriginalExtension() ?: $posterFile->extension() ?: 'png');
            $story->poster_path = Storage::disk('public')->putFileAs(
                'posters',
                $posterFile,
                'poster-'.Str::uuid().'.'.$posterExt
            );
            $story->poster_original_name = $posterFile->getClientOriginalName();
            $story->poster_mime = $posterFile->getClientMimeType();
            $story->poster_size = $posterFile->getSize();
        }

        if ($request->hasFile('attachment')) {
            if ($story->attachment_path && Storage::disk('local')->exists($story->attachment_path)) {
                Storage::disk('local')->delete($story->attachment_path);
            }

            $attFile = $request->file('attachment');
            $attExt = strtolower($attFile->getClientOriginalExtension() ?: $attFile->extension() ?: 'txt');
            $story->attachment_path = Storage::disk('local')->putFileAs(
                'attachments',
                $attFile,
                'guide-'.Str::uuid().'.'.$attExt
            );
            $story->attachment_original_name = $attFile->getClientOriginalName();
            $story->attachment_mime = $attFile->getClientMimeType();
            $story->attachment_size = $attFile->getSize();
        }

        $story->save();

        return StoryResource::make($story->fresh()->load('user:id,name,avatar_path'))
            ->additional(['message' => 'Cerita berhasil diperbarui.'])
            ->response();
    }

    public function destroy(Story $story): JsonResponse
    {
        if ($story->user_id !== auth('api')->id()) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin untuk menghapus cerita ini.',
            ], 403);
        }

        if ($story->poster_path && Storage::disk('public')->exists($story->poster_path)) {
            Storage::disk('public')->delete($story->poster_path);
        }

        if ($story->attachment_path && Storage::disk('local')->exists($story->attachment_path)) {
            Storage::disk('local')->delete($story->attachment_path);
        }

        $story->delete();

        return response()->json([
            'message' => 'Cerita beserta file tersimpan di Storage berhasil dihapus.',
        ]);
    }

    public function downloadAttachment(Story $story): StreamedResponse|JsonResponse
    {
        if (! $story->attachment_path || ! Storage::disk('local')->exists($story->attachment_path)) {
            return response()->json([
                'message' => 'Lampiran tidak ditemukan pada private File Storage.',
            ], 404);
        }

        return Storage::disk('local')->download(
            $story->attachment_path,
            $story->attachment_original_name ?: basename($story->attachment_path)
        );
    }

    /**
     * @return list<string>
     */
    protected function normalizeGenres(mixed $genres): array
    {
        if (is_array($genres)) {
            $list = $genres;
        } elseif (is_string($genres)) {
            $decoded = json_decode($genres, true);
            $list = is_array($decoded) ? $decoded : explode(',', $genres);
        } else {
            $list = [];
        }

        $cleaned = array_values(array_unique(array_filter(array_map(
            static fn ($item) => trim((string) $item),
            $list
        ))));

        return count($cleaned) > 0 ? array_slice($cleaned, 0, 5) : ['Anime', 'Curated'];
    }
}
