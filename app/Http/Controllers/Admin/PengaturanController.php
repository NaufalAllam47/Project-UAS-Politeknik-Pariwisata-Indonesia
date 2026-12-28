<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePengaturanRequest;
use App\Models\Pengaturan;
use App\Support\MediaStorage;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PengaturanController extends Controller
{
    public function index(): View
    {
        $settings = SiteSettings::all();

        return view('admin.pengaturan.index', compact('settings'));
    }

    public function update(UpdatePengaturanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $fotoLama = (string) (SiteSettings::all()['foto_direktur'] ?? '');
        $fotoBaru = null;

        if ($request->hasFile('foto_direktur')) {
            $fotoBaru = MediaStorage::store($request->file('foto_direktur'), 'uploads/pengaturan');
        } elseif ($request->boolean('hapus_foto_direktur')) {
            $fotoBaru = '';
        }

        unset($validated['foto_direktur'], $validated['hapus_foto_direktur']);

        foreach (array_keys(SiteSettings::defaults()) as $kunci) {
            if (! array_key_exists($kunci, $validated)) {
                continue;
            }

            Pengaturan::query()->updateOrCreate(
                ['kunci' => $kunci],
                ['nilai' => (string) ($validated[$kunci] ?? '')]
            );
        }

        if ($fotoBaru !== null) {
            Pengaturan::query()->updateOrCreate(
                ['kunci' => 'foto_direktur'],
                ['nilai' => $fotoBaru]
            );

            if ($fotoLama !== '' && $fotoLama !== $fotoBaru) {
                MediaStorage::delete($fotoLama);
            }
        }

        SiteSettings::flush();

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
