<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->get();
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240', // max 10MB
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $file = $request->file('image');
        $filename = 'gallery_' . uniqid() . '.' . strtolower($file->getClientOriginalExtension());
        $imagePath = 'gallery/' . $filename;

        // Resolve Hostinger public_html paths if they exist
        $hostingerPublicHtml = base_path('../public_html');
        $isHostinger = is_dir($hostingerPublicHtml);
        
        $directoriesToSave = [
            storage_path('app/public'),
        ];
        if ($isHostinger) {
            $directoriesToSave[] = $hostingerPublicHtml . '/storage';
        }
        $directoriesToSave[] = public_path('storage');
        $directoriesToSave = array_unique($directoriesToSave);

        foreach ($directoriesToSave as $baseDir) {
            $targetDir = $baseDir . '/gallery';
            if (!file_exists($targetDir)) {
                @mkdir($targetDir, 0755, true);
                @chmod($targetDir, 0755);
            }
            $destination = $targetDir . '/' . $filename;
            @copy($file->getRealPath(), $destination);
            @chmod($destination, 0644); // Fix 403 Forbidden
        }

        Gallery::create([
            'title' => $request->title,
            'image_path' => $imagePath,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? $request->is_active : true,
        ]);

        Cache::forget('landing.galleries');

        return redirect()->route('admin.gallery.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $imagePath = $gallery->image_path;

        if ($request->hasFile('image')) {
            // Delete old file
            $oldFilename = basename($gallery->image_path);
            $hostingerPublicHtml = base_path('../public_html');
            $isHostinger = is_dir($hostingerPublicHtml);
            
            $directoriesToDelete = [
                storage_path('app/public'),
            ];
            if ($isHostinger) {
                $directoriesToDelete[] = $hostingerPublicHtml . '/storage';
            }
            $directoriesToDelete[] = public_path('storage');
            $directoriesToDelete = array_unique($directoriesToDelete);

            foreach ($directoriesToDelete as $baseDir) {
                $oldFile = $baseDir . '/gallery/' . $oldFilename;
                if (file_exists($oldFile)) {
                    @unlink($oldFile);
                }
            }

            // Save new file
            $file = $request->file('image');
            $filename = 'gallery_' . uniqid() . '.' . strtolower($file->getClientOriginalExtension());
            $imagePath = 'gallery/' . $filename;

            foreach ($directoriesToDelete as $baseDir) {
                $targetDir = $baseDir . '/gallery';
                if (!file_exists($targetDir)) {
                    @mkdir($targetDir, 0755, true);
                    @chmod($targetDir, 0755);
                }
                $destination = $targetDir . '/' . $filename;
                @copy($file->getRealPath(), $destination);
                @chmod($destination, 0644);
            }
        }

        $gallery->update([
            'title' => $request->title,
            'image_path' => $imagePath,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? $request->is_active : $gallery->is_active,
        ]);

        Cache::forget('landing.galleries');

        return redirect()->route('admin.gallery.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $filename = basename($gallery->image_path);
        
        $hostingerPublicHtml = base_path('../public_html');
        $isHostinger = is_dir($hostingerPublicHtml);
        
        $directoriesToDelete = [
            storage_path('app/public'),
        ];
        if ($isHostinger) {
            $directoriesToDelete[] = $hostingerPublicHtml . '/storage';
        }
        $directoriesToDelete[] = public_path('storage');
        $directoriesToDelete = array_unique($directoriesToDelete);

        foreach ($directoriesToDelete as $baseDir) {
            $file = $baseDir . '/gallery/' . $filename;
            if (file_exists($file)) {
                @unlink($file);
            }
        }

        $gallery->delete();

        Cache::forget('landing.galleries');

        return redirect()->route('admin.gallery.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
