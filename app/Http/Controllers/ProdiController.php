<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Gallery;
use App\Models\ProgramStudi;
use App\Models\TourPackage;
use App\Support\DemoContent;
use App\Support\ProdiContent;
use Illuminate\Contracts\View\View;

class ProdiController extends Controller
{
    public function index(): View
    {
        if ($this->hasTable('program_studis')) {
            $prodis = ProgramStudi::query()
                ->where('is_active', true)
                ->withCount([
                    'fasilitas',
                    'tourPackages' => fn ($query) => $query->where('is_active', true),
                ])
                ->orderBy('nama')
                ->get();
        } else {
            $prodis = DemoContent::prodis();
        }

        return view('prodi.index', compact('prodis'));
    }

    public function show(ProgramStudi $programStudi): View
    {
        if (! $programStudi->is_active) {
            abort(404);
        }

        if ($this->hasTable('fasilitas')) {
            $fasilitas = Fasilitas::query()
                ->where('program_studi_id', $programStudi->id)
                ->orderBy('nama')
                ->get();
        } else {
            $fasilitas = DemoContent::fasilitas()
                ->where('program_studi_id', $programStudi->id)
                ->values();
        }

        if ($this->hasTable('tour_packages')) {
            $paket = TourPackage::query()
                ->where('is_active', true)
                ->where('program_studi_id', $programStudi->id)
                ->with('programStudi')
                ->orderBy('harga')
                ->get();
        } else {
            $paket = DemoContent::tourPackages()
                ->where('program_studi_id', $programStudi->id)
                ->values();
        }

        $galeri = collect();

        if ($paket->isNotEmpty()) {
            if ($this->hasTable('galleries')) {
                $galeri = Gallery::query()
                    ->whereIn('tour_package_id', $paket->pluck('id'))
                    ->orderByDesc('is_featured')
                    ->limit(6)
                    ->get();
            } else {
                $galeri = DemoContent::galleries()
                    ->whereIn('tour_package_id', $paket->pluck('id'))
                    ->take(6)
                    ->values();
            }
        }

        $kurikulum = ProdiContent::kurikulum($programStudi);
        $profilLulusan = ProdiContent::profilLulusan($programStudi);
        $prospek = ProdiContent::prospekList($programStudi);
        $gelar = ProdiContent::gelar($programStudi);
        $masaStudi = ProdiContent::masaStudi($programStudi);

        return view('prodi.show', compact(
            'programStudi',
            'fasilitas',
            'paket',
            'galeri',
            'kurikulum',
            'profilLulusan',
            'prospek',
            'gelar',
            'masaStudi'
        ));
    }
}
