<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProgramStudiRequest;
use App\Models\ProgramStudi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['1', '0'], true)) {
            $status = '';
        }

        $prodis = ProgramStudi::query()
            ->withCount(['fasilitas', 'tourPackages'])
            ->search($q)
            ->when($status !== '', fn ($query) => $query->where('is_active', $status === '1'))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.prodi.index', compact('prodis', 'q', 'status'));
    }

    public function create(): View
    {
        $programStudi = new ProgramStudi([
            'jenjang' => 'D4',
            'is_active' => true,
        ]);

        return view('admin.prodi.create', compact('programStudi'));
    }

    public function store(ProgramStudiRequest $request): RedirectResponse
    {
        ProgramStudi::query()->create($request->validated());

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(ProgramStudi $programStudi): View
    {
        return view('admin.prodi.edit', compact('programStudi'));
    }

    public function update(ProgramStudiRequest $request, ProgramStudi $programStudi): RedirectResponse
    {
        $programStudi->update($request->validated());

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudi $programStudi): RedirectResponse
    {
        $programStudi->delete();

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
