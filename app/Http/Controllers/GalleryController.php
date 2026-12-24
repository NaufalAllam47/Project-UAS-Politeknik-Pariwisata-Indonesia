<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Support\DemoContent;
use App\Support\Format;
use App\Support\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $validKategori = ['fasilitas', 'praktik', 'event', 'wisata_edukasi'];
        $kategori = trim((string) $request->query('kategori', ''));

        if (! in_array($kategori, $validKategori, true)) {
            $kategori = '';
        }

        if ($this->hasTable('galleries')) {
            $base = Gallery::query();

            $counts = ['semua' => (clone $base)->count()];
            foreach ($validKategori as $item) {
                $counts[$item] = (clone $base)->where('kategori', $item)->count();
            }

            $galleries = (clone $base)
                ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
                ->orderByDesc('is_featured')
                ->latest('id')
                ->get();
        } else {
            $all = DemoContent::galleries();

            $counts = ['semua' => $all->count()];
            foreach ($validKategori as $item) {
                $counts[$item] = $all->where('kategori', $item)->count();
            }

            $galleries = $all
                ->when($kategori !== '', fn ($collection) => $collection->where('kategori', $kategori))
                ->sortByDesc('is_featured')
                ->values();
        }

        $lightboxItems = $galleries->values()->map(function (Gallery $gallery) {
            $isVideo = $gallery->media_type === 'video';

            return [
                'judul' => $gallery->judul,
                'caption' => $gallery->caption ?? '',
                'kategori' => Format::kategoriGaleri($gallery->kategori)['label'],
                'media_type' => $isVideo ? 'video' : 'image',
                'url' => $isVideo
                    ? Media::url($gallery->file_path, 'images/placeholder-video.svg')
                    : Media::url($gallery->file_path, 'images/placeholder-gallery.svg'),
                'embed_url' => $isVideo ? Media::videoEmbed($gallery->file_path) : null,
                'poster' => $isVideo ? Media::galleryThumbnail($gallery->file_path, 'video') : null,
            ];
        })->all();

        $kategoriTabs = [
            ['key' => '', 'label' => 'Semua', 'count' => $counts['semua']],
            ['key' => 'fasilitas', 'label' => 'Fasilitas', 'count' => $counts['fasilitas']],
            ['key' => 'praktik', 'label' => 'Praktik', 'count' => $counts['praktik']],
            ['key' => 'event', 'label' => 'Event', 'count' => $counts['event']],
            ['key' => 'wisata_edukasi', 'label' => 'Wisata Edukasi', 'count' => $counts['wisata_edukasi']],
        ];

        return view('galeri.index', compact(
            'galleries',
            'kategori',
            'kategoriTabs',
            'lightboxItems'
        ));
    }
}
