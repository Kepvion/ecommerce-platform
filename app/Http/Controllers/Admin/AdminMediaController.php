<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMediaController extends Controller
{
    public function index()
    {
        $mediaFiles = Media::latest()->paginate(24);
        return view('admin.media.index', compact('mediaFiles'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files.*' => 'required|image|max:5120',
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('media', 'public');
                $fullPath = storage_path('app/public/' . $path);
                
                $width = null;
                $height = null;
                if (function_exists('getimagesize')) {
                    $size = @getimagesize($fullPath);
                    if ($size) {
                        $width = $size[0];
                        $height = $size[1];
                    }
                }

                Media::create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                    'width' => $width,
                    'height' => $height,
                    'folder' => 'general',
                ]);
            }
        }

        return back()->with('success', 'Media uploaded successfully.');
    }

    public function destroy(int $id)
    {
        $media = Media::findOrFail($id);
        Storage::disk('public')->delete($media->file_path);
        if ($media->webp_path) {
            Storage::disk('public')->delete($media->webp_path);
        }
        $media->delete();

        return back()->with('success', 'Media file removed.');
    }

    public function convertToWebp(int $id)
    {
        $media = Media::findOrFail($id);
        $originalPath = storage_path('app/public/' . $media->file_path);

        if (!file_exists($originalPath)) {
            return back()->with('error', 'Original media file not found.');
        }

        $webpFilename = pathinfo($media->file_path, PATHINFO_FILENAME) . '.webp';
        $webpRelativePath = 'media/webp/' . $webpFilename;
        $webpFullPath = storage_path('app/public/' . $webpRelativePath);

        if (!file_exists(dirname($webpFullPath))) {
            mkdir(dirname($webpFullPath), 0755, true);
        }

        $info = @getimagesize($originalPath);
        if (!$info) {
            return back()->with('error', 'Cannot read image metadata.');
        }

        $image = match($info['mime']) {
            'image/jpeg' => imagecreatefromjpeg($originalPath),
            'image/png' => imagecreatefrompng($originalPath),
            default => null,
        };

        if ($image && function_exists('imagewebp')) {
            imagewebp($image, $webpFullPath, 85);
            imagedestroy($image);

            $media->webp_path = $webpRelativePath;
            $media->save();

            return back()->with('success', 'Image successfully converted to WebP format!');
        }

        return back()->with('error', 'WebP conversion not supported or format incompatible.');
    }
}
