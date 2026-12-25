<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JadwalPmbRequest;
use App\Models\JadwalPmb;
use App\Support\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class JadwalPmbController extends Controller
{
    public function index(): View
    {
        $jadwals = JadwalPmb::query()
            ->orderBy('tanggal_buka')
            ->orderBy('gelombang')
            ->paginate(10);

        return view('admin.jadwal-pmb.index', compact('jadwals'));
    }

    public function create(): View
    {
        $jadwalPmb = new JadwalPmb([
            'tanggal_buka' => now()->toDateString(),
            'tanggal_tutup' => now()->addMonth()->toDateString(),
            'biaya_daftar' => 0,
            'is_active' => true,
        ]);

        return view('admin.jadwal-pmb.create', compact('jadwalPmb'));
    }

    public function store(JadwalPmbRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $file = $request->file('brosur_file');
        unset($data['brosur_file']);

        if ($file) {
            $data['brosur_url'] = MediaStorage::store($file, 'uploads/brosur');
        }

        JadwalPmb::query()->create($data);

        return redirect()
            ->route('admin.jadwal-pmb.index')
            ->with('success', 'Jadwal PMB berhasil ditambahkan.');
    }

    public function edit(JadwalPmb $jadwalPmb): View
    {
        return view('admin.jadwal-pmb.edit', compact('jadwalPmb'));
    }

    public function update(JadwalPmbRequest $request, JadwalPmb $jadwalPmb): RedirectResponse
    {
        $data = $request->validated();
        $file = $request->file('brosur_file');
        unset($data['brosur_file']);

        $oldBrosur = $jadwalPmb->brosur_url;

        if ($file) {
            $data['brosur_url'] = MediaStorage::store($file, 'uploads/brosur');
            MediaStorage::delete($oldBrosur);
        } elseif (array_key_exists('brosur_url', $data) && $oldBrosur && $oldBrosur !== $data['brosur_url']) {
            MediaStorage::delete($oldBrosur);
        }

        $jadwalPmb->update($data);

        return redirect()
            ->route('admin.jadwal-pmb.index')
            ->with('success', 'Jadwal PMB berhasil diperbarui.');
    }

    public function destroy(JadwalPmb $jadwalPmb): RedirectResponse
    {
        MediaStorage::delete($jadwalPmb->brosur_url);
        $jadwalPmb->delete();

        return redirect()
            ->route('admin.jadwal-pmb.index')
            ->with('success', 'Jadwal PMB berhasil dihapus.');
    }
}
