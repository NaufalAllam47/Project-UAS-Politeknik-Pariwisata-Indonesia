<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Support\DemoContent;
use App\Support\Format;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $validKategori = ['berita', 'pengumuman', 'agenda'];
        $kategori = trim((string) $request->query('kategori', ''));

        if (! in_array($kategori, $validKategori, true)) {
            $kategori = '';
        }

        $q = trim((string) $request->query('q', ''));
        $perPage = 6;

        if ($this->hasTable('beritas')) {
            $base = Berita::query()->published();

            $counts = ['semua' => (clone $base)->count()];
            foreach ($validKategori as $item) {
                $counts[$item] = (clone $base)->where('kategori', $item)->count();
            }

            $beritas = (clone $base)
                ->with('user')
                ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
                ->search($q)
                ->latest('published_at')
                ->paginate($perPage)
                ->withQueryString();

            $latest = Berita::query()
                ->published()
                ->latest('published_at')
                ->limit(4)
                ->get();
        } else {
            $all = DemoContent::beritas()->sortByDesc('published_at')->values();

            $counts = ['semua' => $all->count()];
            foreach ($validKategori as $item) {
                $counts[$item] = $all->where('kategori', $item)->count();
            }

            $filtered = $all
                ->when($kategori !== '', fn ($collection) => $collection->where('kategori', $kategori))
                ->when($q !== '', function ($collection) use ($q) {
                    $needle = mb_strtolower($q);

                    return $collection->filter(function (Berita $berita) use ($needle) {
                        return str_contains(mb_strtolower((string) $berita->judul), $needle)
                            || str_contains(mb_strtolower(strip_tags((string) $berita->konten)), $needle);
                    });
                })
                ->values();

            $page = max(1, (int) $request->query('page', 1));

            $beritas = new LengthAwarePaginator(
                $filtered->forPage($page, $perPage)->values(),
                $filtered->count(),
                $perPage,
                $page,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );

            $latest = $all->take(4);
        }

        $kategoriTabs = [
            ['key' => '', 'label' => 'Semua', 'count' => $counts['semua']],
            ['key' => 'berita', 'label' => 'Berita', 'count' => $counts['berita']],
            ['key' => 'pengumuman', 'label' => 'Pengumuman', 'count' => $counts['pengumuman']],
            ['key' => 'agenda', 'label' => 'Agenda', 'count' => $counts['agenda']],
        ];

        return view('berita.index', compact(
            'beritas',
            'latest',
            'kategori',
            'kategoriTabs',
            'q',
            'counts'
        ));
    }

    public function show(Berita $berita): View
    {
        if ($berita->published_at && $berita->published_at->isFuture()) {
            abort(404);
        }

        if ($this->hasTable('beritas')) {
            $berita->loadMissing('user');

            $related = Berita::query()
                ->published()
                ->whereKeyNot($berita->getKey())
                ->when($berita->kategori, fn ($query) => $query->where('kategori', $berita->kategori))
                ->latest('published_at')
                ->limit(3)
                ->get();

            if ($related->isEmpty()) {
                $related = Berita::query()
                    ->published()
                    ->whereKeyNot($berita->getKey())
                    ->latest('published_at')
                    ->limit(3)
                    ->get();
            }

            $latest = Berita::query()
                ->published()
                ->latest('published_at')
                ->limit(5)
                ->get();
        } else {
            $all = DemoContent::beritas()->sortByDesc('published_at')->values();
            $related = $all->where('id', '!=', $berita->id)->take(3)->values();
            $latest = $all->take(5)->values();
        }

        $paragraphs = Format::paragraphs($berita->konten);
        $kategoriInfo = Format::kategoriBerita($berita->kategori);
        $shareUrl = route('berita.show', $berita);
        $shareWa = 'https://wa.me/?text=' . rawurlencode($berita->judul . ' — ' . $shareUrl);

        return view('berita.show', compact(
            'berita',
            'related',
            'latest',
            'paragraphs',
            'kategoriInfo',
            'shareUrl',
            'shareWa'
        ));
    }
}
