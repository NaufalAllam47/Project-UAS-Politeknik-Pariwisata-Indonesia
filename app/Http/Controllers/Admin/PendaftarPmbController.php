<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PendaftarStatusRequest;
use App\Models\JadwalPmb;
use App\Models\PendaftarPmb;
use App\Models\ProgramStudi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PendaftarPmbController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $prodiFilter = filled($request->query('prodi')) ? (int) $request->query('prodi') : null;
        $jadwalFilter = filled($request->query('jadwal')) ? (int) $request->query('jadwal') : null;

        $validStatus = config('portal.status_pendaftar', ['baru', 'diproses', 'diterima', 'ditolak']);

        if (! in_array($status, $validStatus, true)) {
            $status = '';
        }

        $counts = ['semua' => PendaftarPmb::query()->count()];

        foreach ($validStatus as $item) {
            $counts[$item] = PendaftarPmb::query()->where('status', $item)->count();
        }

        $pendaftars = PendaftarPmb::query()
            ->with(['programStudi', 'jadwalPmb'])
            ->search($q)
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($prodiFilter, fn ($query) => $query->where('program_studi_id', $prodiFilter))
            ->when($jadwalFilter, fn ($query) => $query->where('jadwal_pmb_id', $jadwalFilter))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $prodis = ProgramStudi::query()->orderBy('nama')->get(['id', 'nama']);
        $jadwals = JadwalPmb::query()->orderBy('tanggal_buka')->get(['id', 'gelombang', 'jalur_masuk']);

        return view('admin.pendaftar.index', compact(
            'pendaftars',
            'counts',
            'q',
            'status',
            'prodiFilter',
            'jadwalFilter',
            'prodis',
            'jadwals'
        ));
    }

    public function show(PendaftarPmb $pendaftar): View
    {
        $pendaftar->load(['programStudi', 'jadwalPmb']);

        $waNumber = preg_replace('/\D+/', '', (string) $pendaftar->no_hp) ?? '';

        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }

        $waLink = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode(
            'Halo ' . $pendaftar->nama_lengkap . ', kami dari tim PMB Politeknik Pariwisata Indonesia terkait pendaftaran Anda dengan nomor ' . $pendaftar->nomor_pendaftaran . '.'
        );

        return view('admin.pendaftar.show', compact('pendaftar', 'waLink'));
    }

    public function updateStatus(PendaftarStatusRequest $request, PendaftarPmb $pendaftar): RedirectResponse
    {
        $pendaftar->update($request->validated());

        return redirect()
            ->route('admin.pendaftar.show', $pendaftar)
            ->with('success', 'Status pendaftar berhasil diperbarui.');
    }

    public function destroy(PendaftarPmb $pendaftar): RedirectResponse
    {
        $pendaftar->delete();

        return redirect()
            ->route('admin.pendaftar.index')
            ->with('success', 'Data pendaftar berhasil dihapus.');
    }
}
