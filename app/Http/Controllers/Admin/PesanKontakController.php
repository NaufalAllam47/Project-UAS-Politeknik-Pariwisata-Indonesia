<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PesanKontakStatusRequest;
use App\Models\PesanKontak;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PesanKontakController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $validStatus = config('portal.status_pesan', ['baru', 'dibaca', 'dibalas']);

        if (! in_array($status, $validStatus, true)) {
            $status = '';
        }

        $counts = ['semua' => PesanKontak::query()->count()];

        foreach ($validStatus as $item) {
            $counts[$item] = PesanKontak::query()->where('status', $item)->count();
        }

        $pesans = PesanKontak::query()
            ->search($q)
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pesan.index', compact('pesans', 'counts', 'q', 'status'));
    }

    public function show(PesanKontak $pesan): View
    {
        if ($pesan->status === 'baru') {
            $pesan->update(['status' => 'dibaca']);
        }

        $replyMailto = 'mailto:' . $pesan->email . '?subject=' . rawurlencode('Re: ' . $pesan->subjek);

        return view('admin.pesan.show', compact('pesan', 'replyMailto'));
    }

    public function updateStatus(PesanKontakStatusRequest $request, PesanKontak $pesan): RedirectResponse
    {
        $pesan->update(['status' => $request->validated('status')]);

        return redirect()
            ->route('admin.pesan.show', $pesan)
            ->with('success', 'Status pesan berhasil diperbarui.');
    }

    public function destroy(PesanKontak $pesan): RedirectResponse
    {
        $pesan->delete();

        return redirect()
            ->route('admin.pesan.index')
            ->with('success', 'Pesan kontak berhasil dihapus.');
    }
}
