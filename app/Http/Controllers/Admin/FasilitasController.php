<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FasilitasRequest;
use App\Models\Fasilitas;
use App\Models\ProgramStudi;
use App\Support\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FasilitasController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $prodiFilter = filled($request->query('prodi')) ? (int) $request->query('prodi') : null;

        $fasilitas = Fasilitas::query()
            ->with('programStudi')
            ->search($q)
            ->when($prodiFilter, fn ($query) => $query->where('program_studi_id', $prodiFilter))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $prodis = ProgramStudi::query()
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('admin.fasilitas.index', compact('fasilitas', 'prodis', 'q', 'prodiFilter'));
    }

    public function create(): View
    {
        $fasilitas = new Fasilitas;
        $prodis = ProgramStudi::query()->orderBy('nama')->get(['id', 'nama']);

        return view('admin.fasilitas.create', compact('fasilitas', 'prodis'));
    }

    public function store(FasilitasRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['gambar'], $data['hapus_gambar']);

        if ($request->hasFile('gambar')) {
            $data['gambar_path'] = MediaStorage::store($request->file('gambar'), 'uploads/fasilitas');
        }

        Fasilitas::query()->create($data);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Fasilitas $fasilitas): View
    {
        $prodis = ProgramStudi::query()->orderBy('nama')->get(['id', 'nama']);

        return view('admin.fasilitas.edit', compact('fasilitas', 'prodis'));
    }

    public function update(FasilitasRequest $request, Fasilitas $fasilitas): RedirectResponse
    {
        $data = $request->validated();
        unset($data['gambar'], $data['hapus_gambar']);

        $oldImage = $fasilitas->gambar_path;

        if ($request->hasFile('gambar')) {
            $data['gambar_path'] = MediaStorage::store($request->file('gambar'), 'uploads/fasilitas');
            MediaStorage::delete($oldImage);
        } elseif ($request->boolean('hapus_gambar')) {
            $data['gambar_path'] = null;
            MediaStorage::delete($oldImage);
        }

        $fasilitas->update($data);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas): RedirectResponse
    {
        MediaStorage::delete($fasilitas->gambar_path);
        $fasilitas->delete();

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }
}
