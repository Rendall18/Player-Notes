<?php

namespace App\Http\Controllers;

use App\Services\PlayerNoteMediaService;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

class PlayerNoteMediaController extends Controller
{
    public function __construct(
        private readonly PlayerNoteMediaService $mediaService,
    ) {
    }

    public function show(Request $request, Media $media): BinaryFileResponse
    {
        $resolvedMedia = $this->mediaService->resolveInlineMedia(
            media: $media,
            requestingUserId: (int) $request->user()?->id,
            conversion: $request->query('conversion'),
        );

        $response = response()->file($resolvedMedia['path']);
        $response->headers->set(
            'Content-Disposition',
            $response->headers->makeDisposition(
                ResponseHeaderBag::DISPOSITION_INLINE,
                $resolvedMedia['download_name'],
                $resolvedMedia['ascii_fallback']
            )
        );

        return $response;
    }
}
