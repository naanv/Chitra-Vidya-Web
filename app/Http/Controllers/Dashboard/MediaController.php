<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Media\UploadMediaRequest;
use App\Models\MediaFile;
use App\Services\ImageProcessor;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function __construct(
        protected ImageProcessor $imageProcessor
    ) {}

    public function upload(UploadMediaRequest $request): JsonResponse
    {
        $file = $request->file('file');
        $articleId = $request->input('article_id');

        $relativePath = $this->imageProcessor->processAndStore(
            $file,
            'media',
            1600
        );

        $media = MediaFile::create([
            'user_id' => $request->user()->id,
            'article_id' => $articleId,
            'path' => $relativePath,
            'created_at' => now(),
        ]);

        return response()->json([
            'location' => Storage::disk('public')->url($relativePath),
            'path' => $relativePath,
            'id' => $media->id,
        ]);
    }
}
