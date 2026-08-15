<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.gallery.index', [
            'albums' => Gallery::query()
                ->when($request->query('q'), fn ($q, $term) => $q->where('gallery_name', 'like', "%{$term}%"))
                ->withCount('images')
                ->latest('id')
                ->paginate(12)
                ->withQueryString(),
            'filters' => $request->query(),
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'gallery_name' => ['required', 'string', 'max:255'],
            'cover' => ['nullable', 'image', 'max:8192'],
        ]);

        $album = Gallery::create([
            'gallery_name' => $data['gallery_name'],
            'image_url' => Upload::image($request->file('cover'), 'gallery'),
            'user_id' => $request->user('admin')?->id,
            'created_on' => now()->format('F j, Y H:i:s'),
        ]);

        ActivityLog::record('create', [
            'username' => $request->user('admin')?->user,
            'details' => "Created album: {$album->gallery_name}",
        ]);

        return redirect()->route('admin.gallery.images', $album)->with('success', 'Album created. Add photos below.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.gallery.edit', ['album' => $gallery]);
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validate([
            'gallery_name' => ['required', 'string', 'max:255'],
            'cover' => ['nullable', 'image', 'max:8192'],
        ]);

        $gallery->update([
            'gallery_name' => $data['gallery_name'],
            'image_url' => Upload::image($request->file('cover'), 'gallery', $gallery->image_url),
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Album updated.');
    }

    public function destroy(Request $request, Gallery $gallery): RedirectResponse
    {
        $gallery->delete();

        ActivityLog::record('delete', [
            'username' => $request->user('admin')?->user,
            'details' => "Archived album: {$gallery->gallery_name}",
        ]);

        return back()->with('success', 'Album moved to trash.');
    }

    // --------------------------------------------------------------- photos

    public function images(Gallery $gallery): View
    {
        return view('admin.gallery.images', [
            'album' => $gallery,
            'images' => $gallery->images()->latest('id')->get(),
        ]);
    }

    /** Accepts several photos in one submission. */
    public function storeImage(Request $request, Gallery $gallery): RedirectResponse
    {
        $request->validate([
            'images' => ['required', 'array'],
            'images.*' => ['image', 'max:8192'],
        ]);

        foreach ($request->file('images') as $file) {
            $gallery->images()->create([
                'image_url' => Upload::image($file, 'gallery/'.$gallery->id),
            ]);
        }

        return back()->with('success', 'Photos uploaded.');
    }

    public function destroyImage(GalleryImage $image): RedirectResponse
    {
        Upload::remove($image->image_url);
        $image->delete();

        return back()->with('success', 'Photo removed.');
    }
}
