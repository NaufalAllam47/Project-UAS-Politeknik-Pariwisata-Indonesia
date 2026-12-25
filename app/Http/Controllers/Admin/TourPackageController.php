<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TourPackageRequest;
use App\Models\ProgramStudi;
use App\Models\TourPackage;
use App\Support\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TourPackageController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $prodiFilter = filled($request->query('prodi')) ? (int) $request->query('prodi') : null;
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['1', '0'], true)) {
            $status = '';
        }

        $packages = TourPackage::query()
            ->with('programStudi')
            ->withCount('galleries')
            ->search($q)
            ->when($prodiFilter, fn (Builder $query) => $query->where('program_studi_id', $prodiFilter))
            ->when($status !== '', fn (Builder $query) => $query->where('is_active', $status === '1'))
            ->orderBy('nama_paket')
            ->paginate(10)
            ->withQueryString();

        $prodis = ProgramStudi::query()
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('admin.tour-packages.index', compact('packages', 'prodis', 'q', 'prodiFilter', 'status'));
    }

    public function create(): View
    {
        $tourPackage = new TourPackage([
            'harga' => 0,
            'is_active' => true,
        ]);
        $prodis = ProgramStudi::query()->orderBy('nama')->get(['id', 'nama']);

        return view('admin.tour-packages.create', compact('tourPackage', 'prodis'));
    }

    public function store(TourPackageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['thumbnail'], $data['hapus_thumbnail']);

        $data['fasilitas_termasuk'] = ! empty($data['fasilitas_termasuk']) ? $data['fasilitas_termasuk'] : null;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = MediaStorage::store($request->file('thumbnail'), 'uploads/tour-packages');
        }

        TourPackage::query()->create($data);

        return redirect()
            ->route('admin.tour-packages.index')
            ->with('success', 'Paket wisata edukasi berhasil ditambahkan.');
    }

    public function edit(TourPackage $tourPackage): View
    {
        $prodis = ProgramStudi::query()->orderBy('nama')->get(['id', 'nama']);

        return view('admin.tour-packages.edit', compact('tourPackage', 'prodis'));
    }

    public function update(TourPackageRequest $request, TourPackage $tourPackage): RedirectResponse
    {
        $data = $request->validated();
        unset($data['thumbnail'], $data['hapus_thumbnail']);

        $data['fasilitas_termasuk'] = ! empty($data['fasilitas_termasuk']) ? $data['fasilitas_termasuk'] : null;

        $oldThumbnail = $tourPackage->thumbnail_path;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = MediaStorage::store($request->file('thumbnail'), 'uploads/tour-packages');
            MediaStorage::delete($oldThumbnail);
        } elseif ($request->boolean('hapus_thumbnail')) {
            $data['thumbnail_path'] = null;
            MediaStorage::delete($oldThumbnail);
        }

        $tourPackage->update($data);

        return redirect()
            ->route('admin.tour-packages.index')
            ->with('success', 'Paket wisata edukasi berhasil diperbarui.');
    }

    public function destroy(TourPackage $tourPackage): RedirectResponse
    {
        MediaStorage::delete($tourPackage->thumbnail_path);
        $tourPackage->delete();

        return redirect()
            ->route('admin.tour-packages.index')
            ->with('success', 'Paket wisata edukasi berhasil dihapus.');
    }
}
