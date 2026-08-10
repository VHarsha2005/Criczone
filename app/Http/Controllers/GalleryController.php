<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Models\Tournament;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $albums = Gallery::withCount('photos')
            ->when($request->search, fn ($q) => $q->where('album_name', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('gallery.index', compact('albums'));
    }

    public function create()
    {
        $tournaments = Tournament::orderBy('name')->get();

        return view('gallery.create', compact('tournaments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'album_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tournament_id' => 'nullable|exists:tournaments,id',
            'photos' => 'required|array|min:1',
            'photos.*' => 'image|max:4096',
        ]);

        $album = Gallery::create([
            'album_name' => $validated['album_name'],
            'description' => $validated['description'] ?? null,
            'tournament_id' => $validated['tournament_id'] ?? null,
        ]);

        foreach ($request->file('photos', []) as $index => $photo) {
            $path = $photo->store('gallery', 'public');
            GalleryPhoto::create(['gallery_id' => $album->id, 'photo_path' => $path]);
            if ($index === 0) {
                $album->update(['cover_image' => $path]);
            }
        }

        return redirect()->route('gallery.show', $album)->with('success', 'Album created successfully.');
    }

    public function show(Gallery $gallery)
    {
        $gallery->load('photos');

        return view('gallery.show', compact('gallery'));
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();

        return redirect()->route('gallery.index')->with('success', 'Album deleted successfully.');
    }
}
