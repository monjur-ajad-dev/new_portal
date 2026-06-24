<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * Upload Media file
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,pdf|max:20480', // 20MB max
            'type' => 'required|in:image,video,document'
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('media/' . $request->type, 'public');

            $media = Media::create([
                'file_path' => Storage::url($path),
                'file_type' => $request->type,
                'file_size' => $file->getSize(),
                'metadata' => [
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                ]
            ]);

            AuditService::log('uploaded_media', $media);

            return response()->json([
                'success' => true,
                'data' => $media,
                'message' => 'Media uploaded successfully'
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Upload failed'], 400);
    }
}
