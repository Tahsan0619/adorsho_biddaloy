<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Gallery, GalleryImage};
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::withCount('images')->latest()->paginate(12);
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:sports,cultural,academic,ceremony,general',
            'event_date' => 'nullable|date',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('gallery', 'public');
        }

        $gallery = Gallery::create($validated);
        return redirect()->route('admin.galleries.show', $gallery)->with('success', 'Album created. Upload images.');
    }

    public function show(Gallery $gallery)
    {
        $gallery->load('images');
        return view('admin.gallery.show', compact('gallery'));
    }

    public function storeImages(Request $request, Gallery $gallery)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:5120',
        ]);

        foreach ($request->file('images') as $image) {
            $path = $image->store('gallery/' . $gallery->id, 'public');
            GalleryImage::create([
                'gallery_id' => $gallery->id,
                'image_path' => $path,
            ]);
        }

        if (!$gallery->cover_image && $gallery->images()->exists()) {
            $gallery->update(['cover_image' => $gallery->images()->first()->image_path]);
        }

        return redirect()->route('admin.galleries.show', $gallery)->with('success', 'Images uploaded.');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return redirect()->route('admin.galleries.index')->with('success', 'Album deleted.');
    }

    public function destroyImage(GalleryImage $image)
    {
        $galleryId = $image->gallery_id;
        $image->delete();
        return redirect()->route('admin.galleries.show', $galleryId)->with('success', 'Image removed.');
    }
}
