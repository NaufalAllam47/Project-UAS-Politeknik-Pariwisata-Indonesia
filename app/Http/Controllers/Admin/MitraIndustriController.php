<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MitraIndustriRequest;
use App\Models\MitraIndustri;
use App\Support\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class MitraIndustriController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $mitras = MitraIndustri::query()
            ->search($q)
            ->orderBy('nama_perusahaan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.mitra.index', compact('mitras', 'q'));
    }

    public function create(): View
    {
        $mitraIndustri = new MitraIndustri;

        return view('admin.mitra.create', compact('mitraIndustri'));
    }

    public function store(MitraIndustriRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['logo'], $data['hapus_logo']);

        if ($request->hasFile('logo')) {
            try {
                $data['logo_path'] = MediaStorage::store($request->file('logo'), 'uploads/mitra');
            } catch (Throwable $e) {
                report($e);

                return back()->withInput()->withErrors([
                    'logo' => 'Logo gagal diunggah ke penyimpanan media: ' . $e->getMessage(),
                ]);
            }
        }

        MitraIndustri::query()->create($data);

        return redirect()
            ->route('admin.mitra.index')
            ->with('success', 'Mitra industri berhasil ditambahkan.');
    }

    public function edit(MitraIndustri $mitraIndustri): View
    {
        return view('admin.mitra.edit', compact('mitraIndustri'));
    }

    public function update(MitraIndustriRequest $request, MitraIndustri $mitraIndustri): RedirectResponse
    {
        $data = $request->validated();
        unset($data['logo'], $data['hapus_logo']);

        $oldLogo = $mitraIndustri->logo_path;

        if ($request->hasFile('logo')) {
            try {
                $data['logo_path'] = MediaStorage::store($request->file('logo'), 'uploads/mitra');
            } catch (Throwable $e) {
                report($e);

                return back()->withInput()->withErrors([
                    'logo' => 'Logo gagal diunggah ke penyimpanan media: ' . $e->getMessage(),
                ]);
            }

            MediaStorage::delete($oldLogo);
        } elseif ($request->boolean('hapus_logo')) {
            $data['logo_path'] = null;
            MediaStorage::delete($oldLogo);
        }

        $mitraIndustri->update($data);

        return redirect()
            ->route('admin.mitra.index')
            ->with('success', 'Mitra industri berhasil diperbarui.');
    }

    public function destroy(MitraIndustri $mitraIndustri): RedirectResponse
    {
        MediaStorage::delete($mitraIndustri->logo_path);
        $mitraIndustri->delete();

        return redirect()
            ->route('admin.mitra.index')
            ->with('success', 'Mitra industri berhasil dihapus.');
    }
}
