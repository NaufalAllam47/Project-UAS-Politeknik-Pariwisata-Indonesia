<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BeritaRequest;
use App\Models\Berita;
use App\Support\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $status = trim((string) $request->query('status', ''));

        $validKategori = config('portal.kategori_berita', ['berita', 'pengumuman', 'agenda']);

        if (! in_array($kategori, $validKategori, true)) {
            $kategori = '';
        }

        if (! in_array($status, ['published', 'draft'], true)) {
            $status = '';
        }

        $beritas = Berita::query()
            ->with('user')
            ->search($q)
            ->when($kategori !== '', fn (Builder $query) => $query->where('kategori', $kategori))
            ->when($status === 'published', fn (Builder $query) => $query->published())
            ->when($status === 'draft', fn (Builder $query) => $query->draft())
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.berita.index', compact('beritas', 'q', 'kategori', 'status', 'validKategori'));
    }

    public function create(): View
    {
        $berita = new Berita([
            'kategori' => 'berita',
            'published_at' => now(),
        ]);

        return view('admin.berita.create', compact('berita'));
    }

    public function store(BeritaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['thumbnail'], $data['hapus_thumbnail']);

        $data['user_id'] = $request->user()->getKey();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = MediaStorage::store($request->file('thumbnail'), 'uploads/berita');
        }

        Berita::query()->create($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita/agenda berhasil ditambahkan.');
    }

    public function edit(Berita $berita): View
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(BeritaRequest $request, Berita $berita): RedirectResponse
    {
        $data = $request->validated();
        unset($data['thumbnail'], $data['hapus_thumbnail']);

        $oldThumbnail = $berita->thumbnail_path;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = MediaStorage::store($request->file('thumbnail'), 'uploads/berita');
            MediaStorage::delete($oldThumbnail);
        } elseif ($request->boolean('hapus_thumbnail')) {
            $data['thumbnail_path'] = null;
            MediaStorage::delete($oldThumbnail);
        }

        $berita->update($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita/agenda berhasil diperbarui.');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        MediaStorage::delete($berita->thumbnail_path);
        $berita->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita/agenda berhasil dihapus.');
    }
}
