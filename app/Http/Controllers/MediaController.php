<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MediaController extends Controller
{
    /**
     * Display a listing of the resource with optional title search and pagination.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $media = Media::query()
            ->searchTitle($request->query('title'))
            ->paginate(10);

        return MediaResource::collection($media);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource with eager loaded users.
     */
    public function show(string $id): MediaResource
    {
        $media = Media::with('users')->findOrFail($id);

        return new MediaResource($media);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreMediaRequest $request, string $id): MediaResource
    {
        $media = Media::findOrFail($id);
        $media->update($request->validated());

        return new MediaResource($media);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $media = Media::findOrFail($id);
        $media->delete();

        return response()->json([
            'message' => 'Data media berhasil dihapus.',
        ], 200);
    }
}
