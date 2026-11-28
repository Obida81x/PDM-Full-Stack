<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MediaRequest;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Dashboard media library. Files are stored in public/uploads/media under random names,
 * with the extension taken from the detected content type, never from the uploaded file name.
 */
class MediaController extends Controller
{
    private const EXTENSIONS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];

    // ───────── Index ─────────
    public function index()
    {
        return response()->json(Media::latest()->get()->map->toPanel()->values());
    }
    // ───────── End of Index ─────────

    // ───────── Store ─────────
    public function store(MediaRequest $request)
    {
        $upload = $request->file('file');
        $extension = self::EXTENSIONS[$upload->getMimeType()] ?? null;

        // the content must really be an image of an allowed type (not just a renamed file)
        if (!$extension || @getimagesize($upload->getRealPath()) === false) {
            return response()->json(['message' => 'الملف ليس صورة صالحة.'], 422);
        }

        $file = Str::random(40) . '.' . $extension;
        Storage::disk('uploads')->putFileAs('media', $upload, $file);

        $media = Media::create([
            'file' => $file,
            'name' => Str::limit(preg_replace('/[^\p{L}\p{N}._\- ]/u', '', $upload->getClientOriginalName()), 150, ''),
            'size' => $upload->getSize(),
        ]);

        return response()->json($media->toPanel(), 201);
    }
    // ───────── End of Store ─────────

    // ───────── Destroy ─────────
    public function destroy(Media $media)
    {
        Storage::disk('uploads')->delete('media/' . $media->file);
        $media->delete();

        return response()->noContent();
    }
    // ───────── End of Destroy ─────────
}
