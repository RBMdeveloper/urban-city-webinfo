<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GalleryImage;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // Admin upload form
    public function index()
    {
        $images = GalleryImage::latest()->get();
        return view('admin.gallery.index', compact('images'));
    }

    // Store uploaded image
    public function store(Request $request)
{
    $request->validate([
        'folder' => 'required|string|max:255',
        'image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
    ]);

    $folder = $request->input('folder');
    $file = $request->file('image');

    // store inside storage/app/public/gallery/{folder}
    $path = $file->store("gallery/{$folder}", 'public');  

    $filename = basename($path);

    GalleryImage::create([
        'folder' => $folder,
        'filename' => $filename,
        'original_name' => $file->getClientOriginalName(),
    ]);

    return back()->with('success', 'Image uploaded successfully!');
}



    // Delete image
    public function destroy(GalleryImage $image)
    {
        Storage::delete("public/gallery/{$image->folder}/{$image->filename}");
        $image->delete();

        return back()->with('success', 'Image deleted successfully!');
    }



    // Public gallery page
    public function showGallery()
    {
        $images = GalleryImage::all();
        return view('pages.gallery', compact('images'));
    }
}
