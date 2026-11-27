<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display the specified user along with their media collections.
     */
    public function show(string $id): UserResource
    {
        $user = User::with('media')->findOrFail($id);

        return new UserResource($user);
    }

    /**
     * Add a media item to the user's collection.
     */
    public function addToCollection(Request $request, string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'media_id' => 'required|exists:media,id',
        ], [
            'media_id.required' => 'ID media wajib diisi.',
            'media_id.exists' => 'Media yang dipilih tidak ditemukan.',
        ]);

        $alreadyExists = $user->media()->where('media_id', $validated['media_id'])->exists();

        if ($alreadyExists) {
            return response()->json([
                'message' => 'Media sudah ada di dalam koleksi user.',
            ], 409);
        }

        $user->media()->attach($validated['media_id']);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi user.',
        ], 201);
    }

    /**
     * Remove a media item from the user's collection.
     */
    public function removeFromCollection(string $id, string $mediaId): JsonResponse
    {
        $user = User::findOrFail($id);

        $existsInCollection = $user->media()->where('media_id', $mediaId)->exists();

        if (! $existsInCollection) {
            return response()->json([
                'message' => 'Media tidak ditemukan di dalam koleksi user.',
            ], 404);
        }

        $user->media()->detach($mediaId);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi user.',
        ], 200);
    }
}
