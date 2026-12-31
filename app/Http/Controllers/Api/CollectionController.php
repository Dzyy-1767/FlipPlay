<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StoryResource;
use App\Models\Story;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();
        $stories = $user->collection()->with('user:id,name,avatar_path')->latest('stories.created_at')->get();

        return StoryResource::collection($stories)
            ->additional(['meta' => ['total' => $stories->count()]])
            ->response();
    }

    public function store(Request $request, Story $story): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();

        if ($user->collection()->whereKey($story->getKey())->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi Anda.',
            ], 409);
        }

        $user->collection()->attach($story);

        return StoryResource::make($story->load('user:id,name,avatar_path'))
            ->additional(['message' => 'Media berhasil ditambahkan ke koleksi.'])
            ->response()
            ->setStatusCode(201);
    }

    public function destroy(Story $story): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();

        if (! $user->collection()->whereKey($story->getKey())->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan di koleksi Anda.',
            ], 404);
        }

        $user->collection()->detach($story);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi.',
        ]);
    }
}
