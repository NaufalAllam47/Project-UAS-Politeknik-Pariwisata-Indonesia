<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Gallery;
use App\Models\TourPackage;
use App\Support\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $mediaType = trim((string) $request->query('media_type', ''));

        $validKategori = config('portal.kategori_galeri', ['fasilitas', 'praktik', 'event', 'wisata_edukasi']);
        $validMedia = config('portal.media_type', ['image', 'video']);

        if (! in_array($kategori, $validKategori, true)) {
            $kategori = '';
        }

        if (! in_array($mediaType, $validMedia, true)) {
            $mediaType = '';
        }

        $galleries = Gallery::query()
            ->with('tourPackage')
            ->search($q)
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($mediaType !== '', fn ($query) => $query->where('media_type', $mediaType))
            ->orderByDesc('is_featured')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.galeri.index', compact('galleries', 'q', 'kategori', 'mediaType'));
    }

    public function create(): View
    {
        $galeri = new Gallery([
            'kategori' => 'fasilitas',
            'media_type' => 'image',
            'is_featured' => false,
        ]);
        $packages = TourPackage::query()->orderBy('nama_paket')->get(['id', 'nama_paket']);

        return view('admin.galeri.create', compact('galeri', 'packages'));
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $videoUrl = $data['video_url'] ?? null;
        unset($data['file'], $data['video_url']);

        if ($request->hasFile('file')) {
            $directory = $data['media_type'] === 'video' ? 'uploads/galeri/video' : 'uploads/galeri/gambar';
            $data['file_path'] = MediaStorage::store($request->file('file'), $directory);
        } else {
            $data['file_path'] = (string) $videoUrl;
        }

        Gallery::query()->create($data);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $galeri): View
    {
        $packages = TourPackage::query()->orderBy('nama_paket')->get(['id', 'nama_paket']);

        return view('admin.galeri.edit', compact('galeri', 'packages'));
    }

    public function update(GalleryRequest $request, Gallery $galeri): RedirectResponse
    {
        $data = $request->validated();
        $videoUrl = $data['video_url'] ?? null;
        unset($data['file'], $data['video_url']);

        $oldPath = $galeri->file_path;

        if ($request->hasFile('file')) {
            $directory = $data['media_type'] === 'video' ? 'uploads/galeri/video' : 'uploads/galeri/gambar';
            $newPath = MediaStorage::store($request->file('file'), $directory);
        } elseif ($data['media_type'] === 'video' && filled($videoUrl)) {
            $newPath = (string) $videoUrl;
        } else {
            $newPath = $oldPath;
        }

        if ($oldPath && $oldPath !== $newPath) {
            MediaStorage::delete($oldPath);
        }

        $data['file_path'] = $newPath;
        $galeri->update($data);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $galeri): RedirectResponse
    {
        MediaStorage::delete($galeri->file_path);
        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Item galeri berhasil dihapus.');
    }
}
