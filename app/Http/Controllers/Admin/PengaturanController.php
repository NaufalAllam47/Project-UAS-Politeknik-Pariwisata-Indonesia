<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePengaturanRequest;
use App\Models\Pengaturan;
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

        foreach (array_keys(SiteSettings::defaults()) as $kunci) {
            if (! array_key_exists($kunci, $validated)) {
                continue;
            }

            Pengaturan::query()->updateOrCreate(
                ['kunci' => $kunci],
                ['nilai' => (string) ($validated[$kunci] ?? '')]
            );
        }

        SiteSettings::flush();

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
